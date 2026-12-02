<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class UPaymentsService
{
    /**
     * Compute HMAC-SHA256 signature for outbound UPayments API requests.
     *
     * Official documentation:
     * payload = timestamp + HTTP_METHOD + API_PATH + RAW_REQUEST_BODY
     * signature = Base64Encode(HMAC-SHA256(payload, API_SECRET))
     *
     * Requirements:
     * - timestamp in UTC seconds (fresh for each call/retry)
     * - HTTP_METHOD uppercase (e.g. POST, GET)
     * - API_PATH is the path following '/api/v1/' (e.g. 'charge')
     * - RAW_REQUEST_BODY is the exact string passed in body (empty string for GET)
     * - Base64Encode(hash_hmac('sha256', $payload, $apiSecret, true))
     *
     * @param int|string $timestamp
     * @param string $method
     * @param string $endpointPath E.g. 'charge' or '/api/v1/charge'
     * @param string $rawBody
     * @param string $apiSecret
     * @return string
     */
    public static function generateOutboundSignature($timestamp, string $method, string $endpointPath, string $rawBody, string $apiSecret): string
    {
        $normalizedMethod = strtoupper(trim($method));
        $normalizedPath = self::normalizeOutboundApiPath($endpointPath);
        $payload = (string) $timestamp . $normalizedMethod . $normalizedPath . $rawBody;

        return base64_encode(hash_hmac('sha256', $payload, $apiSecret, true));
    }

    /**
     * Normalize endpoint path to only the path following /api/v1/.
     *
     * Examples:
     * - 'charge' -> 'charge'
     * - '/charge' -> 'charge'
     * - '/api/v1/charge' -> 'charge'
     * - 'https://uapi.upayments.com/api/v1/charge' -> 'charge'
     *
     * @param string $path
     * @return string
     */
    public static function normalizeOutboundApiPath(string $path): string
    {
        // If full URL was provided, strip scheme and host
        if (strpos($path, '://') !== false) {
            $parsed = parse_url($path, PHP_URL_PATH);
            $path = $parsed !== false ? $parsed : $path;
        }

        $trimmed = ltrim($path, '/');
        if (strpos($trimmed, 'api/v1/') === 0) {
            $trimmed = substr($trimmed, strlen('api/v1/'));
        }

        return ltrim($trimmed, '/');
    }

    /**
     * Build standard headers including HMAC authentication when secret is configured.
     *
     * @param string $method
     * @param string $endpointPath
     * @param string $rawBody
     * @param string|null $apiKey
     * @param string|null $hmacSecret
     * @param int|null $forcedTimestamp Optional timestamp for testing
     * @return array
     */
    public static function buildHeaders(
        string $method,
        string $endpointPath,
        string $rawBody = '',
        ?string $apiKey = null,
        ?string $hmacSecret = null,
        ?int $forcedTimestamp = null
    ): array {
        $apiKey = $apiKey ?? config('services.upayments.api_key', env('PAYMENT_API_KEY', ''));
        $hmacSecret = $hmacSecret ?? config('services.upayments.hmac_secret', env('PAYMENT_HMAC_SECRET_KEY', ''));

        $headers = [
            'Content-Type' => 'application/json',
            'Accept'       => 'application/json',
        ];

        if (!empty($apiKey)) {
            $headers['Authorization'] = 'Bearer ' . $apiKey;
        }

        if (!empty($hmacSecret)) {
            $timestamp = $forcedTimestamp !== null ? $forcedTimestamp : time();
            $signature = self::generateOutboundSignature($timestamp, $method, $endpointPath, $rawBody, $hmacSecret);

            $headers['X-Timestamp'] = (string) $timestamp;
            $headers['X-Signature'] = $signature;
        }

        return $headers;
    }

    /**
     * Format headers array into cURL CURLOPT_HTTPHEADER format ("Key: Value").
     *
     * @param array $headers
     * @return array
     */
    public static function formatCurlHeaders(array $headers): array
    {
        $curlHeaders = [];
        foreach ($headers as $key => $value) {
            $curlHeaders[] = $key . ': ' . $value;
        }
        return $curlHeaders;
    }

    /**
     * Execute an authenticated request to UPayments API with automatic retries for transient issues.
     *
     * @param string $method GET, POST, etc.
     * @param string $endpointPath E.g. 'charge'
     * @param array|null $payloadData Array data to be JSON-encoded (or null for GET)
     * @param array $options Optional timeouts, maxAttempts, etc.
     * @return array ['http_code' => int, 'response' => string|false, 'decoded' => mixed, 'error' => string]
     */
    public static function executeRequest(string $method, string $endpointPath, ?array $payloadData = null, array $options = []): array
    {
        $baseUrl = rtrim(config('services.upayments.base_url', env('PAYMENT_URL', 'https://uapi.upayments.com/api/v1/')), '/') . '/';
        $normalizedRelativePath = self::normalizeOutboundApiPath($endpointPath);
        $fullUrl = $baseUrl . $normalizedRelativePath;

        Log::warning('UPayments API full URL', ['fullUrl' => $fullUrl]);

        $apiKey = config('services.upayments.api_key', env('PAYMENT_API_KEY', ''));
        $hmacSecret = config('services.upayments.hmac_secret', env('PAYMENT_HMAC_SECRET_KEY', ''));

        $maxAttempts = $options['max_attempts'] ?? 3;
        $connectTimeout = $options['connect_timeout'] ?? 10;
        $timeout = $options['timeout'] ?? 30;

        $rawBody = '';
        if (strtoupper($method) !== 'GET' && $payloadData !== null) {
            // Encode exactly once to guarantee byte-for-byte HMAC match
            $rawBody = json_encode($payloadData);
        }

        $lastResponse = false;
        $lastHttpCode = 0;
        $lastError = '';

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            // Fresh timestamp & signature generated for EVERY attempt/retry
            $headers = self::buildHeaders($method, $normalizedRelativePath, $rawBody, $apiKey, $hmacSecret);
            $curlHeaders = self::formatCurlHeaders($headers);

            Log::warning('UPayments API request headers', ['headers' => $headers]);

            $curl = curl_init();
            $curlOpts = [
                CURLOPT_URL => $fullUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_CONNECTTIMEOUT => $connectTimeout,
                CURLOPT_TIMEOUT => $timeout,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => strtoupper($method),
                CURLOPT_HTTPHEADER => $curlHeaders,
            ];

            if (strtoupper($method) !== 'GET') {
                $curlOpts[CURLOPT_POSTFIELDS] = $rawBody;
            }

            curl_setopt_array($curl, $curlOpts);

            $lastResponse = curl_exec($curl);
            $lastHttpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $lastError = curl_error($curl);
            curl_close($curl);

            $shouldRetry = in_array($lastHttpCode, [502, 503, 504], true) || $lastHttpCode === 0;
            if (!$shouldRetry || $attempt === $maxAttempts) {
                break;
            }

            Log::warning('UPayments API transient failure, retrying', [
                'endpoint' => $normalizedRelativePath,
                'attempt' => $attempt,
                'max_attempts' => $maxAttempts,
                'http_code' => $lastHttpCode,
                'curl_error' => $lastError,
            ]);

            usleep($attempt * 500000); // 0.5s, 1.0s
        }

        $decoded = $lastResponse !== false ? json_decode($lastResponse) : null;

        // Structured diagnostic logging on failure or unexpected HTTP status
        if ($lastHttpCode >= 400 || $lastResponse === false) {
            $sanitizedError = '';
            if (is_object($decoded)) {
                if (isset($decoded->error)) {
                    $sanitizedError = is_string($decoded->error) ? $decoded->error : json_encode($decoded->error);
                } elseif (isset($decoded->message)) {
                    $sanitizedError = is_string($decoded->message) ? $decoded->message : json_encode($decoded->message);
                } elseif (isset($decoded->errors)) {
                    $sanitizedError = json_encode($decoded->errors);
                }
            }

            Log::error('UPayments API request failed', [
                'operation' => 'executeRequest',
                'method' => strtoupper($method),
                'endpoint' => $normalizedRelativePath,
                'http_code' => $lastHttpCode,
                'curl_error' => $lastError ?: null,
                'gateway_error' => $sanitizedError ?: null,
                'has_api_key' => !empty($apiKey),
                'has_hmac_secret' => !empty($hmacSecret),
                'raw_body_bytes' => strlen($rawBody),
                'raw_body_sha256' => hash('sha256', $rawBody),
                'attempts_executed' => $attempt,
            ]);
        }

        return [
            'http_code' => $lastHttpCode,
            'response'  => $lastResponse,
            'decoded'   => $decoded,
            'error'     => $lastError,
        ];
    }

    /**
     * Verify incoming webhook signature according to UPayments specification:
     * payload = timestamp + HTTP_METHOD + FULL_NOTIFICATION_URL + RAW_REQUEST_BODY
     * signature = Base64Encode(HMAC-SHA256(payload, API_SECRET))
     *
     * @param string $fullNotificationUrl Exact notification URL sent by provider / registered
     * @param string $method HTTP method (usually POST)
     * @param string $rawBody Raw php://input or $request->getContent()
     * @param string $headerTimestamp Incoming X-Timestamp header value
     * @param string $headerSignature Incoming X-Signature header value
     * @param string|null $apiSecret
     * @param int $toleranceSeconds Allowed timestamp skew (default: 300 seconds = 5 minutes)
     * @return array ['valid' => bool, 'reason' => string|null]
     */
    public static function verifyIncomingWebhook(
        string $fullNotificationUrl,
        string $method,
        string $rawBody,
        string $headerTimestamp,
        string $headerSignature,
        ?string $apiSecret = null,
        int $toleranceSeconds = 300
    ): array {
        $apiSecret = $apiSecret ?? config('services.upayments.hmac_secret', env('PAYMENT_HMAC_SECRET_KEY', ''));

        if (empty($apiSecret)) {
            return ['valid' => false, 'reason' => 'HMAC secret not configured'];
        }

        if (empty($headerTimestamp) || empty($headerSignature)) {
            return ['valid' => false, 'reason' => 'Missing X-Timestamp or X-Signature header'];
        }

        // Validate timestamp window
        $timestamp = (int) $headerTimestamp;
        $now = time();
        if (abs($now - $timestamp) > $toleranceSeconds) {
            return ['valid' => false, 'reason' => 'Timestamp expired or outside tolerance window'];
        }

        $normalizedMethod = strtoupper(trim($method));
        $payload = (string) $headerTimestamp . $normalizedMethod . $fullNotificationUrl . $rawBody;
        $expectedSignature = base64_encode(hash_hmac('sha256', $payload, $apiSecret, true));

        if (!hash_equals($expectedSignature, $headerSignature)) {
            return ['valid' => false, 'reason' => 'Signature mismatch'];
        }

        return ['valid' => true, 'reason' => null];
    }
}
