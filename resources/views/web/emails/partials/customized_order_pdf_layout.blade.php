@php
    $effectiveOrder = $customOrder ?? $order ?? null;

    $rawCustomDetails = $customDetails ?? ($effectiveOrder && !empty($effectiveOrder->custom_order_details) ? $effectiveOrder->custom_order_details : []);
    if (is_string($rawCustomDetails)) {
        $decodedDetails = json_decode($rawCustomDetails, true);
        $rawCustomDetails = is_array($decodedDetails) ? $decodedDetails : [];
    } elseif (!is_array($rawCustomDetails)) {
        $rawCustomDetails = [];
    }

    if (empty($rawCustomDetails) && $effectiveOrder && !empty($effectiveOrder->id)) {
        try {
            $tempRow = \DB::table('temporary_orders')
                ->where('custom_order_details', 'like', '%"order_id":' . (int) $effectiveOrder->id . '%')
                ->orderBy('id', 'desc')
                ->first();
            if ($tempRow && !empty($tempRow->custom_order_details)) {
                $decodedTemp = is_array($tempRow->custom_order_details)
                    ? $tempRow->custom_order_details
                    : json_decode($tempRow->custom_order_details, true);
                if (is_array($decodedTemp)) {
                    $rawCustomDetails = $decodedTemp;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }

    $isQuotation = $isQuotation ?? (($effectiveOrder->custom_order_type ?? '') === 'quotation');
    $docLabel = $isQuotation ? 'QO' : 'PO';
    $docNumber = !empty($effectiveOrder->custom_order_number)
        ? $effectiveOrder->custom_order_number
        : ($effectiveOrder->id ?? '');

    $docDate = !empty($effectiveOrder->created_at)
        ? \Carbon\Carbon::parse($effectiveOrder->created_at)->format('d M, Y h:i A')
        : date('d M, Y h:i A');

    $currencyCode = $currency ?? ($effectiveOrder->currency_code ?? config('custom.currency', 'KWD'));

    $items = $rawCustomDetails['items'] ?? ($rawCustomDetails['products'] ?? []);
    if (!is_array($items)) {
        $items = [];
    }

    $customerData = $rawCustomDetails['customer'] ?? [];
    if (!is_array($customerData)) {
        $customerData = [];
    }

    if (empty($customerData) && $effectiveOrder && !empty($effectiveOrder->id)) {
        try {
            $tempCustRow = \DB::table('temporary_orders')
                ->where('custom_order_details', 'like', '%"order_id":' . (int) $effectiveOrder->id . '%')
                ->orderBy('id', 'desc')
                ->first();
            if ($tempCustRow && !empty($tempCustRow->custom_order_details)) {
                $decodedCustTemp = json_decode($tempCustRow->custom_order_details, true);
                if (!empty($decodedCustTemp['customer']) && is_array($decodedCustTemp['customer'])) {
                    $customerData = $decodedCustTemp['customer'];
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }

    if (empty($shipping_address) && $effectiveOrder && !empty($effectiveOrder->shipping_address_id)) {
        try {
            $shipping_address = \DB::table('user_addresses')->where('id', $effectiveOrder->shipping_address_id)->first();
        } catch (\Throwable $e) {
            $shipping_address = null;
        }
    }

    $shipUser = null;
    if ($effectiveOrder && !empty($effectiveOrder->user_id)) {
        try {
            $shipUser = \DB::table('users')->where('id', $effectiveOrder->user_id)->first();
        } catch (\Throwable $e) {
            $shipUser = null;
        }
    }

    $shipName = trim((string) ($customerData['name'] ?? ''));
    if (empty($shipName) && isset($shipping_address)) {
        $shipName = trim(($shipping_address->first_name ?? '') . ' ' . ($shipping_address->last_name ?? ''));
    }
    if (empty($shipName) && $shipUser) {
        $shipName = trim(($shipUser->first_name ?? '') . ' ' . ($shipUser->last_name ?? ''));
    }
    if (empty($shipName) && !empty($customerName) && strtolower(trim((string) $customerName)) !== 'customer') {
        $shipName = trim((string) $customerName);
    }
    if (empty($shipName)) {
        $shipName = 'Customer';
    }

    $shipPhone = $customerData['phone'] ?? ($customerData['mobile'] ?? ($shipping_address->mobile ?? ($shipping_address->phone ?? ($effectiveOrder->phone ?? ($shipUser->mobile ?? ($shipUser->phone ?? ''))))));
    $shipEmail = $customerData['email'] ?? ($shipping_address->email ?? ($effectiveOrder->email ?? ($shipUser->email ?? '')));
    $shipStreet = $customerData['street'] ?? ($customerData['address'] ?? ($shipping_address->street ?? ($shipping_address->address ?? '')));
    $shipBlock = $customerData['block'] ?? ($customerData['appartment'] ?? ($shipping_address->block ?? ''));
    $shipFloor = $customerData['floor'] ?? ($customerData['flat'] ?? ($shipping_address->floor ?? ''));
    $shipHouse = $customerData['house_number'] ?? ($customerData['house'] ?? ($shipping_address->house_number ?? ''));
    $shipCountry = $customerData['country'] ?? ($shipping_address->country_name ?? ($shipping_address->country ?? ''));
    $countryIdToLookup = $customerData['country_id'] ?? ($shipping_address->country_id ?? null);
    if (empty($shipCountry) && !empty($countryIdToLookup)) {
        try {
            $countryRow = \DB::table('admin_country_description')
                ->where('country_id', $countryIdToLookup)
                ->orderBy('language_id', 'asc')
                ->first();
            $shipCountry = $countryRow ? ($countryRow->country_name ?? ($countryRow->name ?? ($countryRow->title ?? ''))) : '';
        } catch (\Throwable $e) {
            $shipCountry = '';
        }
    }
    $shipCity = $customerData['city'] ?? ($shipping_address->city_name ?? ($shipping_address->city ?? ''));
    $shipState = $customerData['state'] ?? ($customerData['province'] ?? ($shipping_address->state ?? ''));
    $shipZip = $customerData['pin_code'] ?? ($customerData['zip_code'] ?? ($customerData['zip'] ?? ($shipping_address->zip_code ?? ($shipping_address->postal_code ?? ''))));

    $calcSubTotal = 0.0;
    foreach ($items as $it) {
        $itPrice = (float) ($it['price'] ?? 0);
        $itQty = (int) ($it['qty'] ?? ($it['quantity'] ?? 1));
        $itTotal = isset($it['total']) ? (float) $it['total'] : ($itPrice * $itQty);
        $calcSubTotal += $itTotal;
    }

    $summaryData = $rawCustomDetails['calculation'] ?? ($rawCustomDetails['summary'] ?? []);
    if (!is_array($summaryData)) {
        $summaryData = [];
    }

    $subTotal = (float) ($summaryData['sub_total'] ?? ($rawCustomDetails['subtotal'] ?? ($rawCustomDetails['sub_total'] ?? ($effectiveOrder->sub_total ?? $calcSubTotal))));
    $shippingCharge = (float) ($summaryData['shipping'] ?? ($rawCustomDetails['shipping'] ?? ($effectiveOrder->shipping_charge ?? 0)));
    $discountAmount = (float) ($summaryData['discount_amount'] ?? ($rawCustomDetails['discount_amount'] ?? ($effectiveOrder->discount_amount ?? 0)));
    $totalAmount = (float) ($summaryData['grand_total'] ?? ($summaryData['total_amount'] ?? ($rawCustomDetails['grand_total'] ?? ($rawCustomDetails['total_amount'] ?? ($effectiveOrder->total_amount ?? $subTotal)))));
    $advanceVal = (float) ($summaryData['advance'] ?? ($summaryData['advance_payment'] ?? ($rawCustomDetails['payment']['advance'] ?? ($rawCustomDetails['advance_payment'] ?? ($effectiveOrder->advance_payment ?? 0)))));
    $paidVal = (float) ($summaryData['paid'] ?? ($rawCustomDetails['paid_amount'] ?? ($effectiveOrder->paid_amount ?? 0)));
    $advancePayment = max($advanceVal, $paidVal);
    $pendingAmount = (float) ($effectiveOrder->pending_amount ?? ($summaryData['pending'] ?? ($summaryData['pending_amount'] ?? ($rawCustomDetails['pending_amount'] ?? max(0, $totalAmount - $advancePayment)))));

    $logoUrl = 'https://reehana.com/front/img/Rehana-Logo-HD-Left.png';
    $payUrl = $paymentLink ?? null;
    $showPayNow = !$isQuotation && !empty($payUrl);
    $showBankTransfer = true;

    $effectiveRegularOrder = $regularOrder ?? null;
    if (!$effectiveRegularOrder && $effectiveOrder && !empty($effectiveOrder->parent_id)) {
        try {
            $effectiveRegularOrder = \App\UserModel\Order::find($effectiveOrder->parent_id);
        } catch (\Throwable $e) {
            $effectiveRegularOrder = null;
        }
    }
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $docLabel }} #{{ $docNumber }}</title>
    <style>
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        table {
            border-collapse: collapse;
        }
        @media only screen and (max-width: 640px) {
            .email-wrapper {
                padding: 10px 6px !important;
            }
            .email-container {
                width: 100% !important;
                max-width: 100% !important;
            }
            .section-pad {
                padding-left: 14px !important;
                padding-right: 14px !important;
            }
            .header-logo-cell {
                width: 42% !important;
            }
            .header-logo-img {
                width: 115px !important;
                max-width: 115px !important;
            }
            .header-meta-cell {
                width: 58% !important;
            }
            .header-po {
                font-size: 12px !important;
                margin-bottom: 3px !important;
                white-space: nowrap !important;
            }
            .header-date {
                font-size: 10px !important;
                white-space: nowrap !important;
            }
            .stack-col {
                width: 50% !important;
                box-sizing: border-box !important;
            }
            .stack-col-gap {
                padding-right: 10px !important;
                padding-left: 0 !important;
            }
            .stack-col-right {
                padding-left: 10px !important;
                padding-right: 0 !important;
            }
            .stack-col table {
                font-size: 10.5px !important;
            }
            .items-table th,
            .items-table td {
                padding: 8px 4px !important;
                font-size: 11px !important;
            }
            .items-table .nowrap-mobile {
                white-space: normal !important;
            }
            .bank-label {
                width: 95px !important;
                font-size: 11px !important;
            }
            .bank-val {
                font-size: 11px !important;
                word-break: break-all !important;
                overflow-wrap: anywhere !important;
            }
            .footer-col {
                width: 55% !important;
                padding-left: 0 !important;
                padding-right: 4px !important;
                text-align: left !important;
                font-size: 6.5px !important;
                line-height: 10px !important;
                box-sizing: border-box !important;
            }
            .footer-col-rtl {
                width: 45% !important;
                direction: rtl !important;
                text-align: right !important;
                padding-left: 4px !important;
                padding-right: 0 !important;
                padding-top: 12px !important;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4; font-family: futura, 'Century Gothic', Arial, Helvetica, sans-serif; color:#111111; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%;">
    <table role="presentation" class="email-wrapper" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f4f4f4; padding:20px 0; font-family: futura, 'Century Gothic', Arial, Helvetica, sans-serif;">
        <tr>
            <td align="center">
                <table role="presentation" class="email-container" cellpadding="0" cellspacing="0" border="0" style="width:100%; max-width:760px; background-color:#ffffff; border:1px solid #e5e5e5; box-sizing:border-box;">
                    <!-- Header -->
                    <tr>
                        <td class="section-pad" style="padding:28px 32px 16px 32px; border-bottom:1px solid #e0e0e0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td valign="top" align="left" class="header-logo-cell" style="width:55%;">
                                        <img src="{{ $logoUrl }}" alt="REEHANA" class="header-logo-img" style="width:150px; max-width:150px; height:auto; display:block; border:0;">
                                    </td>
                                    <td valign="top" align="right" class="header-meta-cell" style="width:45%; text-align:right; font-size:13px; color:#111111;">
                                        <div class="header-po" style="font-weight:bold; font-size:14px; margin-bottom:6px;">{{ $docLabel }} #{{ $docNumber }}</div>
                                        <div class="header-date" style="font-size:12px; color:#222222;"><strong>Date:</strong> {{ $docDate }}</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Customized Items -->
                    @php
                        $hasBarcode = false;
                        $hasColor = false;
                        $hasSize = false;
                        foreach ($items as $itCheck) {
                            $bVal = trim((string) ($itCheck['item_code'] ?? ($itCheck['barcode'] ?? ($itCheck['sku'] ?? ''))));
                            $cVal = trim((string) ($itCheck['color'] ?? ''));
                            $sVal = trim((string) ($itCheck['size'] ?? ''));
                            if ($bVal !== '' && $bVal !== '-') $hasBarcode = true;
                            if ($cVal !== '' && $cVal !== '-') $hasColor = true;
                            if ($sVal !== '' && $sVal !== '-') $hasSize = true;
                        }
                        $totalCols = 5 + ($hasBarcode ? 1 : 0) + ($hasColor ? 1 : 0) + ($hasSize ? 1 : 0);
                    @endphp
                    <tr>
                        <td class="section-pad" style="padding:22px 32px 10px 32px;">
                            <div style="font-size:13px; font-weight:bold; text-transform:uppercase; color:#111111; margin-bottom:12px; letter-spacing:0.4px;">
                                CUSTOMIZED ITEMS
                            </div>
                            <table role="presentation" class="items-table" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; width:100%;">
                                <thead>
                                    <tr style="background-color:#ededed;">
                                        <th align="left" style="padding:10px 8px; font-size:11px; font-weight:bold; color:#111111; text-transform:uppercase; width:64px;">IMAGE</th>
                                        <th align="left" style="padding:10px 8px; font-size:11px; font-weight:bold; color:#111111; text-transform:uppercase;">ITEM &amp; DESCRIPTION</th>
                                        @if($hasBarcode)<th align="left" style="padding:10px 8px; font-size:11px; font-weight:bold; color:#111111; text-transform:uppercase;">BARCODE</th>@endif
                                        @if($hasColor)<th align="left" style="padding:10px 8px; font-size:11px; font-weight:bold; color:#111111; text-transform:uppercase;">COLOR</th>@endif
                                        @if($hasSize)<th align="left" style="padding:10px 8px; font-size:11px; font-weight:bold; color:#111111; text-transform:uppercase;">SIZE</th>@endif
                                        <th align="right" style="padding:10px 8px; font-size:11px; font-weight:bold; color:#111111; text-transform:uppercase;">PRICE</th>
                                        <th align="center" style="padding:10px 8px; font-size:11px; font-weight:bold; color:#111111; text-transform:uppercase;">QTY</th>
                                        <th align="right" style="padding:10px 8px; font-size:11px; font-weight:bold; color:#111111; text-transform:uppercase;">TOTAL PRICE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($items as $item)
                                        @php
                                            $itemImg = $item['image'] ?? ($item['product_image'] ?? '');
                                            if (!empty($itemImg) && !preg_match('/^https?:\/\//i', $itemImg)) {
                                                $itemImg = asset(\Storage::url(ltrim($itemImg, '/')));
                                            }
                                            $itemName = $item['product_title'] ?? ($item['name'] ?? ($item['product_name'] ?? 'Customized Item'));
                                            $itemDesc = $item['description'] ?? ($item['short_description'] ?? '');
                                            $itemBarcode = $item['item_code'] ?? ($item['barcode'] ?? ($item['sku'] ?? '-'));
                                            $itemColor = $item['color'] ?? '-';
                                            $itemSize = $item['size'] ?? '-';
                                            $itemPrice = (float) ($item['price'] ?? 0);
                                            $itemQty = (int) ($item['qty'] ?? ($item['quantity'] ?? 1));
                                            $itemTotal = isset($item['total']) ? (float) $item['total'] : ($itemPrice * $itemQty);
                                        @endphp
                                        <tr style="border-bottom:1px solid #eeeeee;">
                                            <td valign="top" style="padding:12px 8px;">
                                                @if(!empty($itemImg))
                                                    <img src="{{ $itemImg }}" alt="{{ $itemName }}" style="width:50px; height:50px; object-fit:cover; border:1px solid #e5e5e5; display:block;">
                                                @else
                                                    <div style="width:50px; height:50px; background-color:#f2f2f2; border:1px solid #e5e5e5; text-align:center; line-height:50px; font-size:10px; color:#999999;">IMG</div>
                                                @endif
                                            </td>
                                            <td valign="top" style="padding:12px 8px; font-size:12px; color:#222222; line-height:1.45; word-break:break-word; overflow-wrap:break-word;">
                                                <div style="font-weight:bold; color:#111111; text-transform:uppercase; margin-bottom:4px;">{{ $itemName }}</div>
                                                @if(!empty($itemDesc))
                                                    <div style="font-size:11px; color:#555555; text-transform:uppercase;">{!! nl2br(e($itemDesc)) !!}</div>
                                                @endif
                                            </td>
                                            @if($hasBarcode)<td valign="top" style="padding:12px 8px; font-size:12px; color:#222222; word-break:break-word; overflow-wrap:break-word;">{{ $itemBarcode }}</td>@endif
                                            @if($hasColor)<td valign="top" style="padding:12px 8px; font-size:12px; color:#222222;">{{ $itemColor }}</td>@endif
                                            @if($hasSize)<td valign="top" style="padding:12px 8px; font-size:12px; color:#222222;">{{ $itemSize }}</td>@endif
                                            <td valign="top" align="right" class="nowrap-mobile" style="padding:12px 8px; font-size:12px; color:#222222; white-space:nowrap;">{{ number_format($itemPrice, 3) }} {{ $currencyCode }}</td>
                                            <td valign="top" align="center" style="padding:12px 8px; font-size:12px; color:#222222;">{{ $itemQty }}</td>
                                            <td valign="top" align="right" class="nowrap-mobile" style="padding:12px 8px; font-size:12px; font-weight:bold; color:#111111; white-space:nowrap;">{{ number_format($itemTotal, 3) }} {{ $currencyCode }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ $totalCols }}" align="center" style="padding:16px; font-size:12px; color:#777777;">No customized items found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </td>
                    </tr>

                    <!-- Shipping Details & Summary -->
                    <tr>
                        <td class="section-pad" style="padding:18px 32px 20px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <!-- Left: Shipping Details -->
                                    <td valign="top" class="stack-col stack-col-gap" style="width:52%; padding-right:24px; border-right:1px solid #dddddd;">
                                        <div style="font-size:13px; font-weight:bold; text-transform:uppercase; color:#111111; border-bottom:1px solid #dddddd; padding-bottom:6px; margin-bottom:10px;">
                                            SHIPPING DETAILS
                                        </div>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:12px; color:#333333; width:100%;">
                                            <tr>
                                                <td style="padding:6px 0; border-bottom:1px solid #eeeeee; font-weight:bold; color:#111111;">{{ $shipName }}</td>
                                            </tr>
                                            @if(!empty($shipPhone) || !empty($shipEmail))
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #eeeeee;">
                                                    @if(!empty($shipPhone))<strong>Phone:</strong> {{ $shipPhone }}@endif @if(!empty($shipPhone) && !empty($shipEmail)), @endif @if(!empty($shipEmail))<strong>Email:</strong> {{ $shipEmail }}@endif
                                                </td>
                                            </tr>
                                            @endif
                                            @if(!empty($shipBlock))
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #eeeeee;"><strong>Block / Appartment:</strong> {{ $shipBlock }}</td>
                                            </tr>
                                            @endif
                                            @if(!empty($shipStreet))
                                            <tr>
                                                <td style="padding:6px 0; border-bottom:1px solid #eeeeee;"><strong>Street:</strong> {{ $shipStreet }}</td>
                                            </tr>
                                            @endif
                                            @if(!empty($shipFloor) || !empty($shipHouse))
                                            <tr>
                                                <td style="padding:6px 0; border-bottom:1px solid #eeeeee;">
                                                    @if(!empty($shipFloor))<strong>Floor / Flat:</strong> {{ $shipFloor }}@endif
                                                    @if(!empty($shipFloor) && !empty($shipHouse)), @endif
                                                    @if(!empty($shipHouse))<strong>House Number:</strong> {{ $shipHouse }}@endif
                                                </td>
                                            </tr>
                                            @endif
                                            @if(!empty($shipCountry) || !empty($shipCity) || !empty($shipState))
                                            <tr>
                                                <td style="padding:6px 0; border-bottom:1px solid #eeeeee;">
                                                    @if(!empty($shipCountry))<strong>Country:</strong> {{ $shipCountry }}@endif
                                                    @if(!empty($shipCity)), <strong>City:</strong> {{ $shipCity }}@endif
                                                    @if(!empty($shipState)), <strong>State Or Province Code:</strong> {{ $shipState }}@endif
                                                </td>
                                            </tr>
                                            @endif
                                            @if(!empty($shipZip))
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #eeeeee;"><strong>Zip Code:</strong> {{ $shipZip }}</td>
                                            </tr>
                                            @endif
                                        </table>
                                    </td>

                                    <!-- Right: PO / QO Summary -->
                                    <td valign="top" class="stack-col stack-col-right" style="width:48%; padding-left:24px;">
                                        <div style="font-size:13px; font-weight:bold; text-transform:uppercase; color:#111111; border-bottom:1px solid #dddddd; padding-bottom:6px; margin-bottom:10px;">
                                            {{ $docLabel }} SUMMARY ({{ count($items) }} ITEMS)
                                        </div>
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:12px; color:#333333; width:100%;">
                                            <tr>
                                                <td style="padding:6px 0; border-bottom:1px solid #eeeeee;">Sub Total</td>
                                                <td align="right" style="padding:6px 0; border-bottom:1px solid #eeeeee;">{{ number_format($subTotal, 3) }} {{ $currencyCode }}</td>
                                            </tr>
                                            @if($shippingCharge > 0)
                                            <tr>
                                                <td style="padding:6px 0; border-bottom:1px solid #eeeeee;">Shipping Charges</td>
                                                <td align="right" style="padding:6px 0; border-bottom:1px solid #eeeeee;">{{ number_format($shippingCharge, 3) }} {{ $currencyCode }}</td>
                                            </tr>
                                            @endif
                                            @if($discountAmount > 0)
                                            <tr>
                                                <td style="padding:6px 0; border-bottom:1px solid #eeeeee;">Discount</td>
                                                <td align="right" style="padding:6px 0; border-bottom:1px solid #eeeeee;">- {{ number_format($discountAmount, 3) }} {{ $currencyCode }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td style="padding:6px 0; border-bottom:1px solid #eeeeee; font-weight:bold; color:#111111;">Total Amount</td>
                                                <td align="right" style="padding:6px 0; border-bottom:1px solid #eeeeee; font-weight:bold; color:#111111;">{{ number_format($totalAmount, 3) }} {{ $currencyCode }}</td>
                                            </tr>
                                            @if(!$isQuotation)
                                            <tr>
                                                <td style="padding:6px 0; border-bottom:1px solid #eeeeee;">Advance Payment</td>
                                                <td align="right" style="padding:6px 0; border-bottom:1px solid #eeeeee;">- {{ number_format($advancePayment, 3) }} {{ $currencyCode }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding:8px 0; border-bottom:1px solid #eeeeee;">Pending Amount</td>
                                                <td align="right" style="padding:8px 0; border-bottom:1px solid #eeeeee;">{{ number_format($pendingAmount, 3) }} {{ $currencyCode }}</td>
                                            </tr>
                                            @endif
                                        </table>

                                        @if($effectiveRegularOrder && !$isQuotation && !empty($payUrl))
                                        <div style="margin-top:10px; font-size:11px; color:#555555; font-style:italic;">
                                            Note: Linked with Order #{{ $effectiveRegularOrder->id }}
                                        </div>
                                        @endif

                                        @if($showPayNow)
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:16px;">
                                            <tr>
                                                <td align="center" style="background-color:#2ea44f; border-radius:3px;">
                                                    <a href="{{ $payUrl }}" target="_blank" style="display:block; padding:12px 20px; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none; text-align:center;">
                                                        Pay Now
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Bank Transfer Box -->
                    @if($showBankTransfer)
                    <tr>
                        <td class="section-pad" style="padding:6px 32px 24px 32px;">
                            <div style="background-color:#fafafa; border:1.5px dashed #bbbbbb; padding:14px 16px; box-sizing:border-box; width:100%;">
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size:10px; color:#333333; line-height:18px;">
                                            <tr>
                                                <td colspan="2" style="padding:0 0 6px 0; font-weight:600; text-transform:uppercase; color:#333333; font-size:9.5px; line-height:16px;">
                                                    HAVING TROUBLE WITH THE LINK? PAY VIA BANK TRANSFER:
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="bank-label" style="width:115px; padding:3px 8px 3px 0; color:#666666; font-size:10px; line-height:16px;">Bank Name:</td>
                                                <td class="bank-val" style="padding:3px 0; font-weight:bold; color:#111111; font-size:10px; line-height:16px; word-break:break-word; overflow-wrap:break-word;">Burgan Bank</td>
                                            </tr>
                                            <tr>
                                                <td class="bank-label" style="width:115px; padding:3px 8px 3px 0; color:#666666; font-size:10px; line-height:16px;">Account Name:</td>
                                                <td class="bank-val" style="padding:3px 0; font-weight:bold; color:#111111; font-size:10px; line-height:16px; word-break:break-word; overflow-wrap:break-word;">Reehana General Trading and Contracting Co.</td>
                                            </tr>
                                            <tr>
                                                <td class="bank-label" style="width:115px; padding:3px 8px 3px 0; color:#666666; font-size:10px; line-height:16px;">Account Number:</td>
                                                <td class="bank-val" style="padding:3px 0; font-weight:bold; color:#111111; font-size:10px; line-height:16px; word-break:break-word; overflow-wrap:break-word;">1460171196</td>
                                            </tr>
                                            <tr>
                                                <td class="bank-label" style="width:115px; padding:3px 8px 3px 0; color:#666666; font-size:10px; line-height:16px;">IBAN:</td>
                                                <td class="bank-val" style="padding:3px 0; font-weight:bold; color:#111111; font-size:10px; line-height:16px; word-break:break-word; overflow-wrap:break-word;">KW28BRGN000000000001460171196</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="padding:6px 0 0 0; font-style:italic; color:#555555; font-size:10px; line-height:16px;">
                                                    * Please share the transfer receipt via WhatsApp or Email once completed.
                                                </td>
                                            </tr>
                                        </table>
                            </div>
                        </td>
                    </tr>
                    @endif

                    <!-- Footer -->
                    <tr>
                        <td class="section-pad" style="padding:10px 32px 22px 32px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:2px solid #c9a961; font-size:8.5px; color:#444444; line-height:13px;">
                                <tr>
                                    <td valign="top" align="left" class="footer-col" style="width:55%; padding-top:12px; padding-right:10px; font-size:8.5px; line-height:13px;">
                                        Reehana Home | T +965 2571 1588 / +965 6518 6816<br>
                                        P.O.Box: 2016 Salmiya / 22021 Salmiya - Kuwait<br>
                                        Salmiya | Salem Al-Mubarak St. | Mariam Complex | Floor 7 | Office 37
                                    </td>
                                    <td valign="top" align="right" class="footer-col footer-col-rtl" style="width:45%; padding-top:12px; padding-left:10px; text-align:right; direction:rtl; font-size:8.5px; line-height:13px;">
                                        info@reehana.com | reehana.com<br>
                                        ص. ب: السالمية ٢٠١٦ / الرمز ٢٢٠٢١ السالمية - الكويت<br>
                                        السالمية | شارع سالم المبارك | مجمع مريم | الطابق السابع | مكتب ٣٧
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
