<?php

namespace App\Services;

use App\Exceptions\FedExAddressValidationException;
use App\Exceptions\FedExRateException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\AdminModel\Master\WarehouseAddress;
use App\AdminModel\AdminCountry;
use Exception;
use App\AdminModel\City\AdminCityDescription;
use Illuminate\Support\Facades\Log;

class FedExService
{
    protected $baseUrl;
    protected $clientId;
    protected $clientSecret;
    protected $accountNumber;
    protected $documentUploadBaseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.fedex.base_url');
        $this->clientId = config('services.fedex.key');
        $this->clientSecret = config('services.fedex.secret');
        $this->accountNumber = config('services.fedex.account_number');
        $this->documentUploadBaseUrl = config('services.fedex.document_upload_base_url');
        $this->basicIntegratedVisibilityClientId = config('services.fedex.basic_integrated_visibility_client_id');
        $this->basicIntegratedVisibilityClientSecret = config('services.fedex.basic_integrated_visibility_client_secret');
    }

    /**
     * Get FedEx account number by destination/recipient country code.
     * Falls back to default accountNumber from config.
     *
     * @param string|null $countryCode
     * @return string
     */
    public function getAccountNumber($countryCode = null)
    {
        if (!empty($countryCode)) {
            $country = \App\AdminModel\AdminCountry::where('country_code', strtoupper(trim($countryCode)))->first();
            if ($country && !empty($country->fedex_account_number)) {
                return trim($country->fedex_account_number);
            }
        }

        return $this->accountNumber;
    }

    /**
     * Get the OAuth access token from FedEx.
     *
     * @return string
     * @throws Exception
     */
    public function getAccessToken()
    {
        if (Cache::has('fedex_access_token')) {
            return Cache::get('fedex_access_token');
        }

        try {
            $response = Http::asForm()->timeout(10)->post($this->baseUrl . '/oauth/token', [
                'grant_type' => 'client_credentials',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret
            ]);

            if ($response->successful()) {
                $data = $response->json();

                \Log::info('FedEx Auth: token obtained successfully', [
                    'expires_in' => $data['expires_in'] ?? 3600,
                ]);

                $token = $data['access_token'];
                // Default to 3600 seconds if not provided
                $expiresIn = $data['expires_in'] ?? 3600;

                // Cache the token, subtracting a buffer (e.g., 60 seconds) to ensure validity
                Cache::put('fedex_access_token', $token, $expiresIn - 60);

                return $token;
            }

            throw new Exception('FedEx Authentication Failed: ' . $response->body());
        } catch (Exception $e) {
            throw new Exception('FedEx Service Error: ' . $e->getMessage());
        }
    }

    /**
     * Test the connection by retreiving a token.
     *
     * @return array
     */
    public function testConnection()
    {
        try {
            $token = $this->getAccessToken();
            return [
                'success' => true,
                'message' => 'Successfully authenticated with FedEx.',
                'token' => substr($token, 0, 10) . '...' // Log only partial token for security
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    /**
     * Get rates from FedEx.
     *
     * @param array $recipientAddress
     * @param array $packages
     * @return array
     * @throws Exception
     */
    public function getRates($recipientAddress, $packages)
    {
        $token = $this->getAccessToken();

        $shipper = $this->getShipperAddress();

        \Log::info('FedEx Rate Shipper: ' . json_encode($shipper));

        // Recipient Address
        $streetLines = is_array($recipientAddress['address_lines'] ?? []) 
            ? $recipientAddress['address_lines'] 
            : [$recipientAddress['address_lines'] ?? ''];
            
        $streetLines = array_values(array_filter($streetLines));
        
        $postalCode = isset($recipientAddress['postal_code']) && !empty($recipientAddress['postal_code']) 
             ? $recipientAddress['postal_code'] 
             : '00000'; // Default if empty

        $requestCurrencyCode = strtoupper($recipientAddress['currency_code'] ?? 'KWD');

        $validatedRecipientAddress = $this->validateAddress($recipientAddress, $token);
        $recipientAddressForRate = $validatedRecipientAddress['address'] ?? $recipientAddress;
        $recipientResidential = $validatedRecipientAddress['residential'] ?? false;
        $streetLines = is_array($recipientAddressForRate['address_lines'] ?? [])
            ? $recipientAddressForRate['address_lines']
            : [$recipientAddressForRate['address_lines'] ?? ''];
        $streetLines = array_values(array_filter($streetLines));
        $postalCode = isset($recipientAddressForRate['postal_code']) && !empty($recipientAddressForRate['postal_code'])
            ? $recipientAddressForRate['postal_code']
            : $postalCode;

        $recipient = [
            'address' => [
                'city' => $recipientAddressForRate['city'] ?? '',
                'countryCode' => $recipientAddressForRate['country_code'] ?? 'KW',
                'postalCode' => $postalCode,
                'streetLines' => $streetLines,
                'residential' => $recipientResidential
            ]
        ];

        if (isset($recipientAddressForRate['postal_code']) && !empty($recipientAddressForRate['postal_code'])) {
            $recipient['address']['postalCode'] = $recipientAddressForRate['postal_code'];
        }

        // Rule: Only send stateOrProvinceCode for countries that strictly use it (US, CA, MX, BR, AU)
        $stateRequiredCountries = ['US', 'CA', 'MX', 'BR', 'AU'];
        $recipientCountryCode = strtoupper($recipientAddressForRate['country_code'] ?? 'KW');
        if (in_array($recipientCountryCode, $stateRequiredCountries) && !empty($recipientAddressForRate['state_or_province_code'])) {
            $recipient['address']['stateOrProvinceCode'] = strtoupper(trim($recipientAddressForRate['state_or_province_code']));
        } else {
            unset($recipient['address']['stateOrProvinceCode']);
        }

        // Add contact details if available
        if (isset($recipientAddress['first_name']) || isset($recipientAddress['phone'])) {
            $recipient['contact'] = [
                'personName' => trim(($recipientAddress['first_name'] ?? '') . ' ' . ($recipientAddress['last_name'] ?? '')),
                'phoneNumber' => $recipientAddress['phone'] ?? '',
                'companyName' => $recipientAddress['company'] ?? ''
            ];
        }

        $requestedPackageLineItems = [];
        $commodities = [];
        $totalCustomsValue = 0;

        foreach ($packages as $pkg) {
            $qty = isset($pkg['count']) && $pkg['count'] > 1 ? (int) $pkg['count'] : 1;
            // Rule: Min weight 0.1 KG, Max weight per parcel 68 KG
            $weightVal = min(max((float) ($pkg['weight'] ?? 1), 0.1), 68.0);

            // Rule: Realistic packaging box bounds (min 15x15x10, max 150cm to stay within girth)
            $length = min(max((int) ($pkg['length'] ?? 15), 15), 150);
            $width = min(max((int) ($pkg['width'] ?? 15), 15), 150);
            $baseHeight = min(max((int) ($pkg['height'] ?? 10), 10), 100);
            $effectiveHeight = ($qty > 1) ? min($baseHeight * $qty, 100) : $baseHeight;

            $price = isset($pkg['price']) ? (float)$pkg['price'] : 10.0;
            $lineTotalValue = round($price * $qty, 2);

            // One consolidated package line item per product
            $item = [
                'weight' => [
                    'units' => 'KG',
                    'value' => round($weightVal, 2)
                ],
                'dimensions' => [
                    'length' => $length,
                    'width' => $width,
                    'height' => $effectiveHeight,
                    'units' => 'CM'
                ]
            ];

            $requestedPackageLineItems[] = $item;

            // Commodity: Clean description (alphanumeric, max 400 chars)
            $rawDesc = $pkg['description'] ?? 'Merchandise Item';
            $cleanDesc = preg_replace('/[^A-Za-z0-9\s\-_,\.]/', '', $rawDesc);
            if (empty(trim($cleanDesc))) {
                $cleanDesc = 'Merchandise Item';
            }
            if (strlen($cleanDesc) > 400) {
                $cleanDesc = substr($cleanDesc, 0, 400);
            }

            $commodity = [
                'numberOfPieces' => $qty,
                'description' => $cleanDesc,
                'countryOfManufacture' => 'KW', 
                'weight' => [
                    'units' => 'KG',
                    'value' => round($weightVal, 2)
                ],
                'quantity' => $qty,
                'quantityUnits' => 'EA',
                'unitPrice' => [
                    'amount' => round($price, 2),
                    'currency' => $requestCurrencyCode
                ],
                'customsValue' => [
                    'amount' => round($lineTotalValue, 2),
                    'currency' => $requestCurrencyCode
                ]
            ];

            if (!empty($pkg['hs_code'])) {
                $commodity['harmonizedCode'] = preg_replace('/[^0-9]/', '', (string)$pkg['hs_code']);
            }

            $commodities[] = $commodity;
            $totalCustomsValue += $lineTotalValue;
        }

        $totalCustomsValue = round($totalCustomsValue, 2);

        $shipperCountry = $shipper['address']['countryCode'] ?? 'KW';
        $recipientCountry = $recipient['address']['countryCode'] ?? 'KW';
        $effectiveAccountNumber = $this->getAccountNumber($recipientCountry);
        
        $customsClearanceDetail = null;
        if ($shipperCountry !== $recipientCountry) {
             $customsClearanceDetail = [
                'dutiesPayment' => [
                    'paymentType' => 'SENDER',
                    'payor' => [
                        'responsibleParty' => [
                            'accountNumber' => [
                                'value' => $effectiveAccountNumber
                            ]
                        ]
                    ]
                ],
                'commodities' => $commodities,
                'totalCustomsValue' => [
                    'amount' => $totalCustomsValue,
                    'currency' => $requestCurrencyCode
                ]
            ];
        }

        // Rule: shipDateStamp must be a valid weekday (never Sunday)
        $shipDate = now()->addDay();
        if ($shipDate->isSunday()) {
            $shipDate = $shipDate->addDay(); // Move to Monday
        }

        $payload = [
            'accountNumber' => ['value' => $effectiveAccountNumber],
            'rateRequestControlParameters' => [
                'rateSortOrder' => 'SERVICENAMETRADITIONAL',
                'returnTransitTimes' => true
            ],
            'requestedShipment' => [
                'shipper' => $shipper,
                'recipient' => $recipient,
                'shipDateStamp' => $shipDate->format('Y-m-d'),
                'pickupType' => 'USE_SCHEDULED_PICKUP',
                'packagingType' => 'YOUR_PACKAGING',
                'rateRequestType' => ['ACCOUNT'],
                'requestedPackageLineItems' => $requestedPackageLineItems
            ]
        ];

        if ($customsClearanceDetail) {
             $payload['requestedShipment']['customsClearanceDetail'] = $customsClearanceDetail;
        }

        \Log::info('FedEx Rate Service Payload: ' . json_encode($payload));

        // Retry only the HTTP rate call — auth, address validation, and payload
        // building are done once above and do not need to repeat on transient failures.
        $transientCodes = ['SERVICE.UNAVAILABLE.ERROR', 'SYSTEM.UNAVAILABLE.EXCEPTION', 'SYSTEM.UNEXPECTED.ERROR'];
        $maxAttempts = 3;
        $attempt = 0;
        $lastException = null;

        while ($attempt < $maxAttempts) {
            $attempt++;
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json'
                ])->timeout(15)->post($this->baseUrl . '/rate/v1/rates/quotes', $payload);

                \Log::info('FedEx Rate Service Response (HTTP ' . $response->status() . '): ' . json_encode($response->json()));

                if ($response->successful()) {
                    return $response->json();
                }

                // On 401 Unauthorized, the cached token may be stale — bust it so the
                // next request re-authenticates rather than failing repeatedly.
                if ($response->status() === 401) {
                    Cache::forget('fedex_access_token');
                    \Log::warning('FedEx Rate: 401 Unauthorized — cleared cached token for re-auth');
                }

                $responseBody = $response->json();
                $errorCode = $responseBody['errors'][0]['code'] ?? 'UNKNOWN';
                $friendlyMessage = $this->extractFedexApiErrorMessage(
                    $responseBody,
                    $response->body(),
                    'FedEx could not return rates for the shipping address.'
                );

                $exceptionMessage = '[' . $errorCode . '] ' . $friendlyMessage;
                $isTransient = in_array($errorCode, $transientCodes, true);

                if ($isTransient && $attempt < $maxAttempts) {
                    \Log::warning('FedEx Rate Service error', [
                        'message' => $exceptionMessage,
                        'http_status' => $response->status(),
                    ]);
                    \Log::warning('FedEx rate retrying after transient error', [
                        'attempt' => $attempt,
                        'max_attempts' => $maxAttempts,
                        'error_code' => $errorCode,
                    ]);
                    usleep($attempt * 500000); // 0.5s × attempt
                    continue;
                }

                throw new FedExRateException($exceptionMessage);

            } catch (FedExRateException $e) {
                $lastException = $e;
                \Log::warning('FedEx Rate Service error', [
                    'message' => $e->getMessage(),
                    'http_status' => isset($response) ? $response->status() : null,
                    'attempt' => $attempt,
                ]);
                break; // Non-transient or exhausted — stop retrying
            } catch (Exception $e) {
                $lastException = $e;
                $isTransient = false;
                foreach ($transientCodes as $code) {
                    if (strpos($e->getMessage(), $code) !== false) { $isTransient = true; break; }
                }
                if ($isTransient && $attempt < $maxAttempts) {
                    \Log::warning('FedEx rate retrying after connection error', [
                        'attempt' => $attempt, 'error' => $e->getMessage()
                    ]);
                    usleep($attempt * 500000);
                    continue;
                }
                \Log::error('FedEx Rate Service unexpected error', ['message' => $e->getMessage()]);
                throw new Exception('FedEx Rate Service Error: ' . $e->getMessage());
            }
        }

        throw $lastException ?? new FedExRateException('[RETRY_EXHAUSTED] FedEx rate retries exhausted.');
    }

    public function validateAddress(array $recipientAddress, ?string $token = null): array
    {
        $this->validateRequiredRecipientAddressForFedex($recipientAddress);

        $streetLines = is_array($recipientAddress['address_lines'] ?? [])
            ? $recipientAddress['address_lines']
            : [$recipientAddress['address_lines'] ?? ''];

        $streetLines = array_values(array_filter($streetLines));

        if (empty($streetLines) || empty($recipientAddress['country_code'])) {
            return [
                'address' => $recipientAddress,
                'residential' => false,
                'validated' => false,
            ];
        }

        $token = $token ?: $this->getAccessToken();

        $payload = [
            'addressesToValidate' => [
                [
                    'address' => [
                        'streetLines' => $streetLines,
                        'city' => $recipientAddress['city'] ?? '',
                        'stateOrProvinceCode' => $recipientAddress['state_or_province_code'] ?? '',
                        'postalCode' => $recipientAddress['postal_code'] ?? '',
                        'countryCode' => strtoupper($recipientAddress['country_code']),
                    ],
                ],
            ],
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->post($this->baseUrl . '/address/v1/addresses/resolve', $payload);

            Log::info($response);

            if (!$response->successful()) {
                throw new FedExAddressValidationException(
                    $this->extractFedexAddressValidationErrorMessage($response->json(), $response->body())
                );
            }

            $responseBody = $response->json();
            $resolvedAddress = $responseBody['output']['resolvedAddresses'][0] ?? null;

            if (!$resolvedAddress) {
                $message = $this->extractFedexAddressValidationErrorMessage(
                    $responseBody,
                    'FedEx could not validate the shipping address.'
                );

                Log::warning('FedEx Address Validation returned no resolved address.', [
                    'recipient' => $recipientAddress,
                    'response' => $responseBody,
                ]);

                throw new FedExAddressValidationException($message);
            }

            if ($this->hasBlockingAddressValidationIssue($resolvedAddress)) {
                throw new FedExAddressValidationException(
                    $this->extractFedexAddressValidationErrorMessage(
                        $responseBody,
                        'FedEx could not validate the shipping address.'
                    )
                );
            }

            $normalizedAddress = [
                'address_lines' => array_values(array_filter(
                    $resolvedAddress['streetLinesToken']
                        ?? $resolvedAddress['streetLines']
                        ?? $streetLines
                )),
                'city' => $resolvedAddress['city'] ?? ($recipientAddress['city'] ?? ''),
                'state_or_province_code' => $resolvedAddress['stateOrProvinceCode'] ?? ($recipientAddress['state_or_province_code'] ?? ''),
                'postal_code' => $resolvedAddress['postalCode'] ?? ($recipientAddress['postal_code'] ?? ''),
                'country_code' => strtoupper($resolvedAddress['countryCode'] ?? $recipientAddress['country_code']),
                'currency_code' => $recipientAddress['currency_code'] ?? 'KWD',
            ];

            $classification = strtoupper($resolvedAddress['classification'] ?? 'UNKNOWN');
            $isResidential = in_array($classification, ['RESIDENTIAL', 'MIXED'], true);

            Log::info('FedEx Address Validation resolved recipient address.', [
                'input' => $recipientAddress,
                'resolved' => $normalizedAddress,
                'classification' => $classification,
            ]);

            return [
                'address' => $normalizedAddress,
                'residential' => $isResidential,
                'validated' => true,
                'response' => $responseBody,
            ];
        } catch (FedExAddressValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            Log::warning('FedEx Address Validation skipped, using original recipient address.', [
                'recipient' => $recipientAddress,
                'error' => $e->getMessage(),
            ]);

            throw new FedExAddressValidationException($e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    private function validateRequiredRecipientAddressForFedex(array $recipientAddress): void
    {
        $streetLines = is_array($recipientAddress['address_lines'] ?? [])
            ? $recipientAddress['address_lines']
            : [$recipientAddress['address_lines'] ?? ''];
        $streetLines = array_values(array_filter(array_map('trim', $streetLines)));

        $missingFields = [];

        if (empty($streetLines)) {
            $missingFields[] = 'street address';
        }

        if (empty(trim((string) ($recipientAddress['city'] ?? '')))) {
            $missingFields[] = 'city';
        }

        // Postal code is optional at pre-check; FedEx API will validate if required for a specific destination.

        if (empty(trim((string) ($recipientAddress['country_code'] ?? '')))) {
            $missingFields[] = 'country';
        }

        if (empty($missingFields)) {
            return;
        }

        throw new FedExAddressValidationException(
            'Please complete your shipping address before continuing. Missing: ' . implode(', ', $missingFields) . '.'
        );
    }

    private function extractFedexAddressValidationErrorMessage($responseBody, string $fallbackMessage): string
    {
        $message = $this->extractFedexApiErrorMessage(
            $responseBody,
            $fallbackMessage,
            $fallbackMessage,
            true
        );

        return $this->getFriendlyAddressErrorMessage($message, $fallbackMessage);
    }

    private function extractFedexApiErrorMessage($responseBody, string $rawFallbackMessage, string $fallbackMessage, bool $includeResolvedAddressAttributes = false): string
    {
        if (!is_array($responseBody)) {
            return $rawFallbackMessage ?: $fallbackMessage;
        }

        $messages = [];

        foreach (($responseBody['errors'] ?? []) as $error) {
            $message = trim((string) ($error['message'] ?? ''));
            if ($message !== '') {
                $messages[] = $message;
            }
        }

        foreach (($responseBody['output']['alerts'] ?? []) as $alert) {
            $message = trim((string) ($alert['alert'] ?? $alert['message'] ?? ''));
            if ($message !== '') {
                $messages[] = $message;
            }
        }

        if ($includeResolvedAddressAttributes) {
            foreach (($responseBody['output']['resolvedAddresses'][0]['attributes'] ?? []) as $attribute) {
                $attributeCode = strtoupper((string) ($attribute['name'] ?? $attribute['attributeType'] ?? ''));
                $attributeValue = strtoupper((string) ($attribute['value'] ?? ''));

                if (in_array($attributeCode, ['INVALID', 'INTERPOLATED.STREET.ADDRESS', 'MISSING_OR_AMBIGUOUS'], true)
                    || str_contains($attributeValue, 'FALSE')) {
                    $messages[] = trim((string) ($attribute['message'] ?? $attributeCode));
                }
            }
        }

        $messages = array_values(array_unique(array_filter($messages)));

        $message = !empty($messages) ? implode(' ', $messages) : $fallbackMessage;

        return $this->getFriendlyAddressErrorMessage($message, $fallbackMessage);
    }

    private function getFriendlyAddressErrorMessage(string $message, string $fallbackMessage): string
    {
        $normalizedMessage = strtolower(trim($message));

        if ($normalizedMessage === '') {
            return $fallbackMessage;
        }

        $addressRelatedPatterns = [
            'invalid service and packaging combination',
            'service is not available',
            'service is invalid',
            'destination postal code',
            'postal code',
            'postcode',
            'zip code',
            'city',
            'state',
            'province',
            'recipient address',
            'delivery address',
            'address is invalid',
            'address could not be resolved',
            'missing or ambiguous',
            'invalid address',
        ];

        foreach ($addressRelatedPatterns as $pattern) {
            if (str_contains($normalizedMessage, $pattern)) {
                return 'Please check your shipping address. The city, postal code, or address details appear to be invalid for delivery.';
            }
        }

        return $message;
    }

    private function hasBlockingAddressValidationIssue(array $resolvedAddress): bool
    {
        foreach (($resolvedAddress['attributes'] ?? []) as $attribute) {
            $attributeCode = strtoupper((string) ($attribute['name'] ?? $attribute['attributeType'] ?? ''));
            $attributeValue = strtoupper((string) ($attribute['value'] ?? ''));

            if (in_array($attributeCode, ['INVALID', 'INTERPOLATED.STREET.ADDRESS', 'MISSING_OR_AMBIGUOUS'], true)) {
                return true;
            }

            if (in_array($attributeValue, ['FALSE', 'UNAVAILABLE'], true)) {
                return true;
            }
        }

        return false;
    }


    /**
     * Helper to get Shipper Address from Warehouse Configuration
     */
    public function getShipperAddress()
    {
        $warehouse = WarehouseAddress::getAddress();
        if (!$warehouse) {
            $warehouse = WarehouseAddress::first(); // Fallback
        }
        
        // Defaults
        $city = 'Kuwait City';
        $countryCode = 'KW';
        $streetLines = ['Store Address'];
        $postalCode = '';
        $phone = '';

        if ($warehouse) {
            $cityId = $warehouse->area ?? $city;

            if($cityId) {
                $cityDesc = AdminCityDescription::where('city_id', $cityId)
                ->where('language_id', 1)
                ->first();
                if ($cityDesc) {
                    $city = $cityDesc->city_name;
                }
            }
            
            if ($warehouse->country_id) {
                $country = AdminCountry::find($warehouse->country_id);
                if ($country) {
                    $countryCode = $country->country_code;
                }
            }
            
            // Build FedEx-safe 2-line street format
            $line1Parts = array_filter([
                $warehouse->street,
                $warehouse->block ? $warehouse->block : null,
            ]);

            $line2Parts = array_filter([
                $warehouse->number,
                $warehouse->address_detail
            ]);

            $streetLines = [];

            if (!empty($line1Parts)) {
                $streetLines[] = implode(', ', $line1Parts);
            }

            if (!empty($line2Parts)) {
                $streetLines[] = implode(', ', $line2Parts);
            }

            if (empty($streetLines)) {
                $streetLines = ['Warehouse Address'];
            }

            $postalCode = $warehouse->pin_code ?? '';
            $phone = $warehouse->phone ?? '';
        }

        return [
            'address' => [
                'city' => $city,
                'countryCode' => $countryCode,
                'postalCode' => $postalCode,
                'streetLines' => $streetLines
            ],
            'contact' => [
                'phoneNumber' => $phone,
                'companyName' => config('app.name', 'Reehana')
            ]
        ];
    }

    /**
     * Create a Pickup Request
     */
    public function createPickupRequest($pickupDetails, $destinationCountryCode = null)
    {
        $token = $this->getAccessToken();
        
        $shipperAddress = $this->getShipperAddress();
        $effectiveAccountNumber = $this->getAccountNumber($destinationCountryCode);

        if (app()->environment('local', 'sandbox')) {
            $payload = [
                'associatedAccountNumber' => [
                    'value' => $effectiveAccountNumber
                ],
                'originDetail' => [
                    'pickupLocation' => [
                        'contact' => [
                            'personName'  => 'Warehouse Manager',
                            'phoneNumber' => $shipperAddress['contact']['phoneNumber']
                        ],
                        'address' => [
                            'streetLines' => $shipperAddress['address']['streetLines'],
                            'city' => $shipperAddress['address']['city'],
                            'stateOrProvinceCode' => 'KU', // ðŸ”¥ REQUIRED even in KW
                            'postalCode' => $shipperAddress['address']['postalCode'] ?? '00000',
                            'countryCode' => $shipperAddress['address']['countryCode']
                        ]
                    ],

                    'readyDateTimestamp' => now()->addHours(2)->format('Y-m-d\TH:i:s'),
                    'customerCloseTime' => '18:00:00'
                ],
                'carrierCode' => 'FDXE',
            ];
        }
        else {
            $payload = [
                'associatedAccountNumber' => [
                    'value' => $effectiveAccountNumber
                ],
                'originDetail' => [
                    'pickupLocation' => [
                        'contact' => [
                            'personName'  => 'Warehouse Manager',
                            'phoneNumber' => $shipperAddress['contact']['phoneNumber']
                        ],
                        'address' => [
                            'streetLines' => $shipperAddress['address']['streetLines'],
                            'city' => $shipperAddress['address']['city'],
                            // 'stateOrProvinceCode' => 'KU', // ðŸ”¥ REQUIRED even in KW
                            'postalCode' => $shipperAddress['address']['postalCode'] ?? '00000',
                            'countryCode' => $shipperAddress['address']['countryCode']
                        ]
                    ],

                    'packageLocation' => 'FRONT',
                    'buildingPartDescription' => 'RECEPTION',

                    'packageCount' => $pickupDetails['packageCount'],

                    'countryRelationships' => [
                        'originCountryCode' => 'KW',
                        'destinationCountryCode' => 'KW'
                    ],

                    'totalWeight' => [
                        'units' => $pickupDetails['totalWeight']['units'] ?? 'KG',
                        'value' => $pickupDetails['totalWeight']['value']
                    ],

                    'readyDateTimestamp' => now()->addHours(2)->format('Y-m-d\TH:i:s'),
                    'customerCloseTime' => '18:00:00'
                ],
                'carrierCode' => 'FDXE',
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json'
            ])->post($this->baseUrl . '/pickup/v1/pickups', $payload);

            Log::info($response);

            if ($response->successful()) {
                return $response->json();
            }
            throw new Exception('FedEx Pickup Error: ' . $response->body());
        } catch (Exception $e) {
            throw new Exception('FedEx Pickup Service Error: ' . $e->getMessage());
        }
    }

    /**
     * Create a Shipment
     */
    public function createShipment($shipmentDetails)
    {
        $token = $this->getAccessToken();
        
        // Merge default shipper if not provided
        if (!isset($shipmentDetails['requestedShipment']['shipper'])) {
            $shipper = $this->getShipperAddress();
            $shipmentDetails['requestedShipment']['shipper'] = $shipper;
        }

        // Extract recipient country safely
        $recipientCountry = $shipmentDetails['requestedShipment']['recipients']['address']['countryCode'] ?? 'KW';
        // $shipperCountry   = $shipper['address']['countryCode'] ?? 'KW';

        $shipper = $shipmentDetails['requestedShipment']['shipper'] ?? $this->getShipperAddress();
        $shipperCountry = $shipper['address']['countryCode'] ?? 'KW';
        
        $customsClearanceDetail = null;

        if ($recipientCountry && $shipperCountry !== $recipientCountry) {

            $commodities = [];
            $totalCustomsValue = 0;

            if (!empty($shipmentDetails['requestedShipment']['commodities'])) {

                foreach ($shipmentDetails['requestedShipment']['commodities'] as $item) {

                    $price = (float) ($item['price'] ?? 1);
                    $qty   = (int) ($item['quantity'] ?? 1);

                    $commodity = [
                        'numberOfPieces' => $qty,
                        'description' => substr($item['description'] ?? 'Item', 0, 400),
                        'countryOfManufacture' => $item['countryOfManufacture'] ?? 'KW',
                        'weight' => [
                            'units' => strtoupper($item['weight_unit']) ?? 'KG',
                            'value' => $item['weight'] ?? 1
                        ],
                        'quantity' => $qty,
                        'quantityUnits' => 'EA',
                        'unitPrice' => [
                            'amount' => $price,
                            'currency' => $item['currency'] ?? 'USD'
                        ],
                        'customsValue' => [
                            'amount' => $price * $qty,
                            'currency' => $item['currency'] ?? 'USD'
                        ]
                    ];

                    if (!empty($item['harmonizedCode'])) {
                        $commodity['harmonizedCode'] = $item['harmonizedCode'];
                    }

                    $commodities[] = $commodity;

                    $totalCustomsValue += round($price * $qty, 2);
                }
            }

            $totalCustomsValue = round($totalCustomsValue, 2);
            $effectiveAccountNumber = $this->getAccountNumber($recipientCountry);

            $customsClearanceDetail = [
                'dutiesPayment' => [
                    'paymentType' => 'SENDER',
                    'payor' => [
                        'responsibleParty' => [
                            'accountNumber' => [
                                'value' => $effectiveAccountNumber
                            ]
                        ]
                    ]
                ],
                'commodities' => $commodities,
                'totalCustomsValue' => [
                    'amount' => $totalCustomsValue,
                    'currency' => $shipmentDetails['requestedShipment']['commodities'][0]['currency'] ?? 'USD'
                ]
            ];
        }

        $effectiveAccountNumber = $this->getAccountNumber($recipientCountry);

        $basePayload = [
            'labelResponseOptions' => 'LABEL',
            'accountNumber' => [
                'value' => $effectiveAccountNumber
            ],
            'requestedShipment' => [
                'shipper' => $this->getShipperAddress(),

                'pickupType' => 'USE_SCHEDULED_PICKUP',
                'serviceType' => 'INTERNATIONAL_PRIORITY',
                'packagingType' => 'YOUR_PACKAGING',

                'shippingChargesPayment' => [
                    'paymentType' => 'SENDER',
                    'payor' => [
                        'responsibleParty' => [
                            'accountNumber' => [
                                'value' => $effectiveAccountNumber
                            ]
                        ]
                    ]
                ],

                'labelSpecification' => [
                    'imageType' => 'PDF',
                    'labelStockType' => 'PAPER_85X11_TOP_HALF_LABEL'
                ]
            ]
        ];

        if ($customsClearanceDetail) {
            $basePayload['requestedShipment']['customsClearanceDetail'] = $customsClearanceDetail;
        }

        if ($recipientCountry && $shipperCountry !== $recipientCountry) {
        //     // ✅ CORRECTED ETD IMPLEMENTATION
        //     // Based on documentation, POST_SHIPMENT_UPLOAD_REQUESTED belongs in shipmentSpecialServices -> etdDetail
        //     $basePayload['requestedShipment']['shipmentSpecialServices'] = [
        //         'etdDetail' => [
        //             'attributes' => ['POST_SHIPMENT_UPLOAD_REQUESTED']
        //         ]
        //     ];
            
        //     // Note: We are NOT adding shippingDocumentSpecification['shippingDocumentTypes'] => ['COMMERCIAL_INVOICE']
        //     // because we are uploading the invoice manually (POST_SHIPMENT_UPLOAD_REQUESTED).
        //     // Requesting generation would require setting correct image types (PDF) to avoid errors.

            $basePayload['requestedShipment']['shipmentSpecialServices'] = [
                'specialServiceTypes' => ['ELECTRONIC_TRADE_DOCUMENTS'],
                'etdDetail' => [
                    'attributes' => ['POST_SHIPMENT_UPLOAD_REQUESTED']
                ]
            ];
        }
        
        // Force recipients array
        if (isset($shipmentDetails['requestedShipment']['recipients'])
            && !isset($shipmentDetails['requestedShipment']['recipients'][0])) {
        
            $shipmentDetails['requestedShipment']['recipients'] = [
                $shipmentDetails['requestedShipment']['recipients']
            ];
        }
        
        // Fix streetLines
        $recipient = &$shipmentDetails['requestedShipment']['recipients'][0];
        
        if (isset($recipient['address']['streetLines'])) {
            $lines = array_values(array_filter($recipient['address']['streetLines']));
            if (empty($lines)) {
                $lines = ['N/A'];
            }
            if (strlen(trim($lines[0])) < 3) {
                $lines[0] = str_pad(trim($lines[0]), 3, '-', STR_PAD_RIGHT);
            }
            $recipient['address']['streetLines'] = $lines;
        }

        if (empty($recipient['address']['stateOrProvinceCode'])) {
            // Attempt to fetch the state via Address Validation
            try {
                $validatedData = $this->validateAddress([
                    'city' => $recipient['address']['city'] ?? '',
                    'country_code' => $recipient['address']['countryCode'] ?? '',
                    'state_or_province_code' => '',
                    'postal_code' => $recipient['address']['postalCode'] ?? '',
                    'address_lines' => $recipient['address']['streetLines'] ?? []
                ], $token);
                
                if (!empty($validatedData['address']['state_or_province_code'])) {
                    $recipient['address']['stateOrProvinceCode'] = $validatedData['address']['state_or_province_code'];
                }
                if (!empty($validatedData['address']['postal_code'])) {
                    $recipient['address']['postalCode'] = $validatedData['address']['postal_code'];
                }
            } catch (\Exception $e) {
                \Log::warning('Address Validation failed before shipping: ' . $e->getMessage());
            }

            if (empty($recipient['address']['stateOrProvinceCode'])) {
                if (($recipient['address']['countryCode'] ?? 'KW') === 'KW') {
                    $recipient['address']['stateOrProvinceCode'] = 'KU';
                } else {
                    unset($recipient['address']['stateOrProvinceCode']);
                }
            }
        }
        
        unset($shipmentDetails['requestedShipment']['commodities']);

        // ðŸ”¥ IMPORTANT: use recursive replace
        // $payload = array_replace_recursive($basePayload, $shipmentDetails);
        $payload = $basePayload;

        // Manually set only allowed fields
        $payload['requestedShipment']['recipients'] =
            $shipmentDetails['requestedShipment']['recipients'];
        
        $cleanPackages = [];

        foreach ($shipmentDetails['requestedShipment']['requestedPackageLineItems'] as $pkg) {
            $cleanPkg = [
                'groupPackageCount' => (int) ($pkg['quantity'] ?? 1),
                'weight' => [
                    'units' => 'KG',
                    'value' => (float) $pkg['weight']['value']
                ],
                'dimensions' => [
                    'length' => (int) $pkg['dimensions']['length'],
                    'width'  => (int) $pkg['dimensions']['width'],
                    'height' => (int) $pkg['dimensions']['height'],
                    'units'  => 'CM'
                ]
            ];

            $refs = $pkg['customerReferences'] ?? ($shipmentDetails['requestedShipment']['customerReferences'] ?? null);
            if (!empty($refs) && is_array($refs)) {
                $cleanPkg['customerReferences'] = $refs;
            }

            $cleanPackages[] = $cleanPkg;
        }
        
        $payload['requestedShipment']['requestedPackageLineItems'] = $cleanPackages;


        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json'
            ])->post($this->baseUrl . '/ship/v1/shipments', $payload);

            Log::info($response);

            \Log::info('FedEx Shipment Service Payload: ' . json_encode($payload));

            if ($response->successful()) {

                \Log::info('Tracking number saved:', [
                    'tracking' => $response->json()
                ]);

                return $response->json();
            }
            throw new Exception('FedEx Ship Error: ' . $response->body());
        } catch (Exception $e) {
            throw new Exception('FedEx Ship Service Error: ' . $e->getMessage());
        }
    }

    /**
     * Upload Trade Documents
     * 
     * @param array $files Array of ['name', 'contents', 'contentType']
     * @param array $metaData Array of ['workflowName', 'carrierCode', 'name', 'contentType']
     */
    public function uploadTradeDocument($trackingNumber, $fileName, $base64Content, $destinationCountryCode = 'US', $originCountryCode = null, $shipmentDate = null)
    {
        $token = $this->getAccessToken();

        $baseUrl = $this->documentUploadBaseUrl ?: 'https://documentapitest.prod.fedex.com/sandbox';
        $url = rtrim($baseUrl, '/') . '/documents/v1/etds/upload';

        if (!$originCountryCode) {
            $shipper = $this->getShipperAddress();
            $originCountryCode = $shipper['address']['countryCode'] ?? 'KW';
        }

        $formattedShipmentDate = $shipmentDate ? \Carbon\Carbon::parse($shipmentDate)->format('Y-m-d\TH:i:s') : now()->format('Y-m-d\TH:i:s');

        $binaryContent = base64_decode($base64Content);
        if ($binaryContent === false) {
            $binaryContent = $base64Content;
        }

        $documentMeta = [
            'workflowName' => 'ETDPostshipment',
            'carrierCode' => 'FDXE',
            'name' => $fileName,
            'contentType' => 'application/pdf',
            'meta' => [
                'shipDocumentType' => 'COMMERCIAL_INVOICE',
                'trackingNumber' => $trackingNumber,
                'shipmentDate' => $formattedShipmentDate,
                'originCountryCode' => strtoupper($originCountryCode),
                'destinationCountryCode' => strtoupper($destinationCountryCode)
            ]
        ];

        \Log::info('Uploading ETD for tracking:', [
            'url' => $url,
            'tracking' => $trackingNumber,
            'document' => $documentMeta
        ]);

        $response = Http::withToken($token)
            ->attach('attachment', $binaryContent, $fileName)
            ->post($url, [
                'document' => json_encode($documentMeta)
            ]);

        \Log::info('FedEx Document Upload Response: ' . $response->body());

        if (!$response->successful()) {
            throw new \Exception($response->body());
        }

        return $response->json();
    }

    public function getBasicIntegratedVisibilityAccessToken()
    {
        if (Cache::has('fedex_basic_integrated_visibility_access_token')) {
            return Cache::get('fedex_basic_integrated_visibility_access_token');
        }

        try {
            $response = Http::asForm()->post($this->baseUrl . '/oauth/token', [
                'grant_type' => 'client_credentials',
                'client_id' => $this->basicIntegratedVisibilityClientId,
                'client_secret' => $this->basicIntegratedVisibilityClientSecret
            ]);

            Log::info($response);

            if ($response->successful()) {
                $data = $response->json();
                $token = $data['access_token'];
                // Default to 3600 seconds if not provided
                $expiresIn = $data['expires_in'] ?? 3600;

                // Cache the token, subtracting a buffer (e.g., 60 seconds) to ensure validity
                Cache::put('fedex_basic_integrated_visibility_access_token', $token, $expiresIn - 60);

                return $token;
            }

            throw new Exception('FedEx Authentication Failed: ' . $response->body());
        } catch (Exception $e) {
            throw new Exception('FedEx Service Error: ' . $e->getMessage());
        }
    }


    /**
     * Track Status (Shipment or Pickup)
     * 
     * @param string $trackingNumber
     * @return array
    */
    public function trackStatus($trackingNumber)
    {
        $token = $this->getBasicIntegratedVisibilityAccessToken();
        
        $payload = [
            'includeDetailedScans' => true,
            'trackingInfo' => [
                [
                    'trackingNumberInfo' => [
                        'trackingNumber' => (string) trim($trackingNumber)
                    ]
                ]
            ]
        ];

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
                'X-locale' => 'en_US'
            ])->post($this->baseUrl . '/track/v1/trackingnumbers', $payload);

            Log::info($response);

            if ($response->successful()) {
                return $response->json();
            }
            throw new Exception('FedEx Tracking Error: ' . $response->body());
        } catch (Exception $e) {
            throw new Exception('FedEx Tracking Service Error: ' . $e->getMessage());
        }
    }

    /**
     * Cancel / Void a Shipment before pickup.
     *
     * @param string $trackingNumber
     * @param string|null $countryCode
     * @return array
     */
    public function cancelShipment($trackingNumber, $countryCode = null)
    {
        $token = $this->getAccessToken();
        $accountNumber = $this->getAccountNumber($countryCode);

        $payload = [
            'accountNumber' => [
                'value' => $accountNumber
            ],
            'trackingNumber' => $trackingNumber
        ];

        try {
            Log::info('FedEx Cancel Shipment Request:', [
                'url' => $this->baseUrl . '/ship/v1/shipments/cancel',
                'trackingNumber' => $trackingNumber,
                'accountNumber' => $accountNumber
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type'  => 'application/json'
            ])->put($this->baseUrl . '/ship/v1/shipments/cancel', $payload);

            Log::info('FedEx Cancel Shipment Response: ' . $response->body());

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data'   => $response->json()
                ];
            }

            return [
                'status'  => false,
                'message' => $response->body()
            ];
        } catch (Exception $e) {
            Log::error('FedEx Cancel Shipment Exception: ' . $e->getMessage());
            return [
                'status'  => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Cancel a Pickup Request before pickup.
     *
     * @param string $pickupConfirmationCode
     * @param string|null $scheduledDate (Y-m-d)
     * @param string|null $countryCode
     * @return array
     */
    public function cancelPickup($pickupConfirmationCode, $scheduledDate = null, $countryCode = null)
    {
        $token = $this->getAccessToken();
        $accountNumber = $this->getAccountNumber($countryCode);
        $pickupDate = $scheduledDate ? \Carbon\Carbon::parse($scheduledDate)->format('Y-m-d') : now()->format('Y-m-d');

        $payload = [
            'associatedAccountNumber' => [
                'value' => $accountNumber
            ],
            'pickupConfirmationCode' => $pickupConfirmationCode,
            'scheduledDate'          => $pickupDate,
            'carrierCode'            => 'FDXE',
            'remarks'                => 'Order cancelled by merchant'
        ];

        try {
            Log::info('FedEx Cancel Pickup Request:', [
                'url' => $this->baseUrl . '/pickup/v1/pickups/cancel',
                'code' => $pickupConfirmationCode,
                'accountNumber' => $accountNumber
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type'  => 'application/json'
            ])->put($this->baseUrl . '/pickup/v1/pickups/cancel', $payload);

            Log::info('FedEx Cancel Pickup Response: ' . $response->body());

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data'   => $response->json()
                ];
            }

            return [
                'status'  => false,
                'message' => $response->body()
            ];
        } catch (Exception $e) {
            Log::error('FedEx Cancel Pickup Exception: ' . $e->getMessage());
            return [
                'status'  => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
