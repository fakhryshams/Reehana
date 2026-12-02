<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $headPrefix }}{{ !empty($temporaryOrderId) ? ' #'.$temporaryOrderId.' ' : ' ' }}PREVIEW</title>
    <style>
        body {
            font-family: futura, 'Century Gothic', Arial, sans-serif;
            font-size: 8.5pt;
            color: #111111;
            line-height: 1.35;
        }

        /* Top Header - Perfect Alignment */
        .preview-header-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin: 0;
        }

        .preview-header-table td {
            vertical-align: top;
            border: none;
            padding: 0;
        }

        .logo-img {
            width: 150px;
            height: auto;
        }

        .meta-box {
            text-align: right;
            padding-top: 4px;
        }

        .meta-spacing-table {
            width: 100%;
            border-collapse: collapse;
            border: none;
        }

        .meta-spacing-table td {
            border: none;
            padding: 0;
            text-align: right;
            vertical-align: top;
        }

        .meta-spacing-table tr:nth-child(2) td {
            height: 8px;
            line-height: 8px;
            font-size: 1pt;
        }

        .meta-row {
            font-size: 10pt;
            text-align: right;
            margin: 0;
        }

        .meta-spacer {
            height: 50px;
            line-height: 50px;
        }

        .header-underline {
            width: 100%;
            border-bottom: 0.5px solid #ddd;
            height: 1px;
            margin-top: 12px;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 10.5pt;
            font-weight: bold;
            color: #111111;
            text-transform: uppercase;
            margin: 0 0 12px 0;
            padding: 0;
        }

        .meta-label {
            font-weight: bold;
            color: #111111;
            font-size: 10pt;
        }

        .meta-value {
            color: #222222;
            font-size: 9.5pt;
            margin-left: 2px;
        }

        .section-title {
            font-size: 10.5pt;
            font-weight: bold;
            color: #111111;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 12px 0;
            padding: 0;
        }

        /* Items Table */
        .cart-list-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 8pt;
        }

        .cart-list-table thead {
            display: table-header-group;
        }

        .cart-list-table thead th {
            background-color: #f0f0f0;
            color: #111111;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8.5pt;
            letter-spacing: 0.5px;
            padding: 10px 6px;
            text-align: center;
        }

        .cart-list-table thead th.text-left {
            text-align: left;
        }

        .cart-list-table tbody tr {
            page-break-inside: avoid;
        }

        .cart-list-table tbody td {
            padding: 11px 6px;
            border-bottom: 0.5px solid #ddd;
            vertical-align: top;
            text-align: center;
            color: #222222;
            font-size: 9pt;
        }

        .cart-list-table tbody td.text-left {
            text-align: left;
            line-height: 1.6;
        }

        .product-thumb {
            width: 50px;
            height: 50px;
            border: 1px solid #ddd;
            padding: 2px;
        }

        .prod-name, p.prod-name {
            font-family: poppinslight; 
            font-weight: normal;
            color: #111111;
            font-size: 10pt;
            line-height: 1.4;
            text-transform: uppercase;
            margin: 0 0 10px 0;
            padding: 0;
            letter-spacing: 0.5px;
        }

        .item-description {
            font-family: futura, Arial, sans-serif;
            text-transform: uppercase !important;
            page-break-inside: avoid !important;
            break-inside: avoid-page !important;
            /* text-align: justify; */
            text-justify: inter-word;
            color: #444444;
            font-size: 8pt;
            margin-top: 6px;
            line-height: 1.4 !important;
            letter-spacing: 0.3px;
        }

        .item-description span {
            line-height: 1.4;
        }

        .barcode-cell {
            font-size: 8pt;
            color: #333333;
            text-align: left !important;
            word-wrap: break-word;
            line-height: 1.4;
        }

        .price-text {
            white-space: nowrap;
            color: #111111;
            font-size: 9pt;
        }

        /* Two column layout: Shipping details & PO Summary */
        .summary-wrapper-table {
            width: 100%;
            border-collapse: collapse;
            page-break-inside: avoid;
            margin-top: 8px;
            margin-bottom: 16px;
        }

        .summary-wrapper-table > tbody > tr > td {
            vertical-align: top;
            padding: 0;
            border: none;
        }

        /* Left Shipping Column */
        .shipping-column {
            width: 48%;
            padding-right: 12px !important;
            vertical-align: top;
        }

        /* Middle Divider */
        .summary-divider {
            width: 1px;
            border-left: 0.5px solid #ddd;
            padding: 0 !important;
        }

        /* Right PO Summary Column */
        .po-summary-column {
            width: 46%;
            padding-left: 12px !important;
            vertical-align: top;
        }

        /* Both Section Headings */
        .column-heading {
            font-size: 12pt;
            font-weight: bold;
            color: #111111;
            text-transform: uppercase;
            margin: 0;
            padding: 0;
        }

        /* Space between heading and details */
        .shipping-table,
        .summary-table {
            margin-top: 10px;
        }

        .column-heading span {
            font-weight: normal;
            font-size: 8pt;
            color: #555555;
            text-transform: none;
        }

        /* Shipping Details */
        .shipping-table {
            width: 100%;
            border-collapse: collapse;
        }

        .shipping-table td {
            padding: 10px 0;
            border-bottom: 0.5px solid #ddd;
            font-size: 8pt;
            color: #222222;
        }

        .shipping-label {
            font-weight: bold;
            color: #111111;
        }

        /* PO Summary */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table td {
            padding: 10px 0;
            font-size: 8pt;
            color: #222222;
            border-bottom: 0.5px solid #ddd;
        }

        .summary-table .s-label {
            text-align: left;
        }

        .summary-table .s-val {
            text-align: right;
            white-space: nowrap;
            font-weight: normal;
        }

        .summary-table tr.total-row td {
            font-weight: bold;
            color: #111111;
            font-size: 8.5pt;
            padding-top: 7px;
            padding-bottom: 7px;
        }

        /* Bank Details Box */
        .bank-details-box {
            border: 0.1px dashed #cccccc;
            background-color: #f7f8fa;
            border-radius: 0;
            padding: 8px 10px;
            page-break-inside: avoid;
            margin-top: 14px;
            font-size: 7.5pt;
        }

        /* Bank Title */
        .bank-title {
            font-weight: bold;
            font-size: 7.5pt;
            color: #222222;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0;
        }

        /* Bank Table */
        .bank-table {
            border-collapse: collapse;
            width: 100%;
        }

        /* Bank Table Rows */
        .bank-table td {
            padding: 3px 0;
            font-size: 7.5pt;
            border: none;
            vertical-align: middle;
            line-height: 1.3;
        }

        /* Labels */
        .bank-label {
            width: 85px;
            color: #777777;
            font-weight: normal;
        }

        /* Values */
        .bank-val {
            color: #111111;
            font-weight: bold;
        }

        /* Bottom Note */
        .bank-note {
            margin-top: 7px;
            font-size: 7.2pt;
            color: #333333;
        }

        @page {
            margin-top: 32mm;
            margin-bottom: 25mm;
            margin-header: 5mm;
            margin-footer: 8mm;

            header: html_pageLogoHeader;
            footer: html_pageFooter;
        }

        @page :first {
            margin-top: 12mm;
            margin-bottom: 25mm;

            header: _blank;
            footer: html_pageFooter;
        }
    </style>
</head>
<body>
    <htmlpageheader name="pageLogoHeader">
        <table width="100%" cellpadding="0" cellspacing="0"
            style="border-collapse: collapse;">
            <tr>
                <td style="text-align:left; border:none; padding-top:8mm;">
                    @if(!empty($pdfLogo) && file_exists($pdfLogo))
                        <img src="{{ $pdfLogo }}"
                            style="width:150px; height:auto;"
                            alt="Reehana Logo">
                    @endif
                </td>
            </tr>
        </table>
    </htmlpageheader>
    <htmlpagefooter name="pageFooter">
        <table width="100%" style="width: 100%; border-top: 1.5px solid #b8860b; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 7pt; color: #222; border-collapse: collapse; padding-top: 5px;">
            <tr>
                <td style="width: 50%; vertical-align: top; text-align: left; line-height: 1.4; padding: 4px 0 0 0;">
                    <div>Reehana Home | T +965 2571 1588 / +965 6518 6816</div>
                    <div>P.O.Box: 2016 Salmiya / 22021 Salmiya - Kuwait</div>
                    <div>Salmiya | Salem Al-Mubarak St. | Mariam Complex | Floor 7 | Office 37</div>
                </td>
                <td style="width: 50%; vertical-align: top; text-align: right; line-height: 1.4; padding: 4px 0 0 0;">
                    <div>info@reehana.com | reehana.com</div>
                    <div dir="rtl"><span dir="rtl">ص. ب: السالمية ٢٠١٦ / الرمز ٢٢٠٢١ السالمية - الكويت</span></div>
                    <div dir="rtl"><span dir="rtl">السالمية | شارع سالم المبارك | مجمع مريم | الطابق السابع | مكتب ٣٧</span></div>
                </td>
            </tr>
        </table>
    </htmlpagefooter>

    {{-- Top Header: Logo + Meta (T-PO & Date) with Full-Width Line --}}
    <table class="preview-header-table">
        <tr>
            {{-- Logo --}}
            <td style="width: 52%; text-align: left;">
                @if(!empty($pdfLogo) && file_exists($pdfLogo))
                    <img class="logo-img"
                        src="{{ $pdfLogo }}"
                        alt="Reehana Logo">
                @endif
            </td>
            <td style="width: 48%; text-align: right;">
                <div class="meta-box">
                    @if(!empty($temporaryOrderId))
                        <table class="meta-spacing-table">
                            <tr>
                                <td>
                                    <span class="meta-label">{{ $headPrefix }}</span>
                                    <span class="meta-value">#{{ $temporaryOrderId }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td height="50"></td>
                            </tr>
                            <tr>
                                <td>
                                    <span class="meta-label">{{ __('web.date') }}:</span>
                                    <span class="meta-value">{{ $documentDate }}</span>
                                </td>
                            </tr>
                        </table>
                    @else
                        <div class="meta-row">
                            <span class="meta-label">{{ __('web.date') }}:</span>
                            <span class="meta-value">{{ $documentDate }}</span>
                        </div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <div class="header-underline"></div>

    {{-- Customized Items Heading --}}
    <div class="section-title">{{ __('web.customized_items') }}</div>

    {{-- Items Table --}}
    <table class="cart-list-table">
        <thead>
            <tr>
                <th class="text-left" style="width: 10%;">{{ __('web.image') }}</th>
                <th class="text-left" style="width: 26%;">Item &amp; Description</th>
                @if($showItemCode)<th class="text-left" style="width: 13%; text-align: left !important;" align="left">{{ __('web.item_code') }}</th>@endif
                @if($showColor)<th style="width: 9%;">{{ __('web.color') }}</th>@endif
                @if($showSize)<th style="width: 8%;">{{ __('web.size') }}</th>@endif
                <th style="width: 13%;">{{ __('web.price') }}</th>
                <th style="width: 6%;">{{ __('web.qty') }}</th>
                <th style="width: 15%;">{{ __('web.total_price') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($visibleItems as $item)
            <tr>
                <td class="text-left" style="width: 55px;">
                    @php
                        $thumbPath = $resolveImagePath($item['image'] ?? null);
                    @endphp
                    @if(!empty($thumbPath) && file_exists($thumbPath))
                        <img src="{{ $thumbPath }}" width="52" height="52" style="width:52px; height:52px; display:block;" alt="Image">
                    @elseif(!empty($defaultImagePath) && file_exists($defaultImagePath))
                        <img src="{{ $defaultImagePath }}" width="52" height="52" style="width:52px; height:52px; display:block;" alt="Image">
                    @endif
                </td>
                <td class="text-left">
                    <p class="prod-name">
                        {{ Helper::formatCustomizedTitle(!empty($item['product_title']) ? $item['product_title'] : (!empty($item['item_code']) ? $item['item_code'] : __('web.custom_item'))) }}
                    </p>
                    @if(!empty($item['description']))
                        <div class="item-description">
                            {!! nl2br(e(Helper::formatCustomizedDescription($item['description']))) !!}
                        </div>
                    @endif
                </td>
                @if($showItemCode)
                <td class="barcode-cell" style="text-align: left !important;" align="left">{{ !empty($item['item_code']) ? $item['item_code'] : '-' }}</td>
                @endif
                @if($showColor)
                <td>{{ !empty($item['color']) ? $item['color'] : '-' }}</td>
                @endif
                @if($showSize)
                <td>{{ !empty($item['size']) ? $item['size'] : '-' }}</td>
                @endif
                <td><span class="price-text">{{ Helper::formatNumber($item['price'] ?? 0) }} {{ $currencyCode }}</span></td>
                <td>{{ $item['quantity'] ?? 0 }}</td>
                <td><span class="price-text"><strong>{{ Helper::formatNumber($item['total'] ?? 0) }} {{ $currencyCode }}</strong></span></td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ 5 + ($showItemCode?1:0) + ($showColor?1:0) + ($showSize?1:0) }}" style="text-align:center; padding: 20px;">
                    {{ __('web.no_items_found') }}
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Two Column: Shipping Details (Left) + PO Summary (Right) --}}
    <table class="summary-wrapper-table">
        <tr>

            {{-- Left Column: Shipping Details --}}
            <td class="shipping-column">

                <div class="column-heading">
                    {{ __('web.shipping_details') }}
                </div>

                <table class="shipping-table">
                    @if(!empty($customer['name']))
                    <tr>
                        <td><strong>{{ $customer['name'] }}</strong></td>
                    </tr>
                    @endif

                    @php
                        $contact = [];
                        if (!empty($customer['phone'])) {
                            $contact[] = '<span class="shipping-label">' . __('web.phone') . ':</span> ' . e($customer['phone']);
                        }
                        if (!empty($customer['email'])) {
                            $contact[] = '<span class="shipping-label">' . __('web.email') . ':</span> ' . e($customer['email']);
                        }
                    @endphp
                    @if(!empty($contact))
                    <tr>
                        <td>{!! implode(', ', $contact) !!}</td>
                    </tr>
                    @endif

                    @php
                        $aptVal = !empty($customer['apartment']) ? $customer['apartment'] : (!empty($customer['block']) ? $customer['block'] : null);
                        $streetVal = !empty($customer['street']) ? $customer['street'] : null;
                        $floorVal = !empty($customer['floor']) ? $customer['floor'] : null;
                        $houseVal = !empty($customer['house_number']) ? $customer['house_number'] : null;
                    @endphp
                    @if(!empty($aptVal))
                    <tr>
                        <td><span class="shipping-label">{{ __('web.apartment') }}:</span> {{ $aptVal }}</td>
                    </tr>
                    @endif
                    @if(!empty($streetVal))
                    <tr>
                        <td><span class="shipping-label">{{ __('web.street') }}:</span> {{ $streetVal }}</td>
                    </tr>
                    @endif

                    @php
                        $subParts = [];
                        if (!empty($floorVal)) $subParts[] = '<span class="shipping-label">' . __('web.floor') . ':</span> ' . e($floorVal);
                        if (!empty($houseVal)) $subParts[] = '<span class="shipping-label">' . __('web.house_number') . ':</span> ' . e($houseVal);
                    @endphp
                    @if(!empty($subParts))
                    <tr>
                        <td>{!! implode(', ', $subParts) !!}</td>
                    </tr>
                    @endif

                    @php
                        $loc = [];
                        if (!empty($customerCountry)) $loc[] = '<span class="shipping-label">' . __('web.country') . ':</span> ' . e($customerCountry);
                        if (!empty($customer['city'])) $loc[] = '<span class="shipping-label">' . __('web.city') . ':</span> ' . e($customer['city']);
                        $stateVal = !empty($customer['state_or_province_code']) ? $customer['state_or_province_code'] : (!empty($customer['state']) ? $customer['state'] : null);
                        if (!empty($stateVal)) $loc[] = '<span class="shipping-label">' . __('web.state') . ':</span> ' . e($stateVal);
                    @endphp
                    @if(!empty($loc))
                    <tr>
                        <td>{!! implode(', ', $loc) !!}</td>
                    </tr>
                    @endif

                    @if(!empty($customer['pin_code']))
                    <tr>
                        <td><span class="shipping-label">{{ __('web.pin_code') }}:</span> {{ $customer['pin_code'] }}</td>
                    </tr>
                    @endif

                    @if(!empty($customer['address_detail']))
                    <tr>
                        <td><span class="shipping-label">{{ __('web.address_detail') }}:</span> {{ $customer['address_detail'] }}</td>
                    </tr>
                    @endif

                    @if(!empty($customer['address_url']))
                    <tr>
                        <td><span class="shipping-label">{{ __('web.shipping_location') }}:</span> {{ $customer['address_url'] }}</td>
                    </tr>
                    @endif

                    @if(!empty($customer['note']))
                    <tr>
                        <td><span class="shipping-label">{{ __('web.note') }}:</span> {{ $customer['note'] }}</td>
                    </tr>
                    @endif
                </table>
            </td>

            {{-- Vertical Divider --}}
            <td class="summary-divider"></td>

            {{-- Right Column: PO Summary --}}
            <td class="po-summary-column">

                <div class="column-heading">
                    {{ $summaryLabel }}
                    <span>({{ $itemsCount }} {{ __('web.items') }})</span>
                </div>

                <table class="summary-table">
                    <tr>
                        <td class="s-label">{{ __('web.sub_total') }}</td>
                        <td class="s-val">{{ Helper::formatNumber($subTotal) }} {{ $currencyCode }}</td>
                    </tr>
                    @if($shipping > 0)
                    <tr>
                        <td class="s-label">{{ __('web.shipping_charges') }}</td>
                        <td class="s-val">{{ Helper::formatNumber($shipping) }} {{ $currencyCode }}</td>
                    </tr>
                    @endif
                    @if($discountAmount > 0)
                    <tr>
                        <td class="s-label">{{ __('web.discount') }}</td>
                        <td class="s-val">- {{ Helper::formatNumber($discountAmount) }} {{ $currencyCode }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td class="s-label">{{ __('web.total_amount') }}</td>
                        <td class="s-val">{{ Helper::formatNumber($grandTotal) }} {{ $currencyCode }}</td>
                    </tr>
                    @if($isPurchaseOrder)
                    <tr>
                        <td class="s-label">{{ __('web.advance_payment') }}</td>
                        <td class="s-val">- {{ Helper::formatNumber($advance) }} {{ $currencyCode }}</td>
                    </tr>
                    <tr>
                        <td class="s-label">{{ __('web.pending_amount') }}</td>
                        <td class="s-val">{{ Helper::formatNumber($pendingAmount) }} {{ $currencyCode }}</td>
                    </tr>
                    @endif
                </table>

                {{-- Pay Now button temporarily commented out --}}
                @if(!empty($paymentLinkUrl))
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 15px; border-collapse: collapse; border: none;">
                    <tr>
                        <td align="center" style="border: none; padding: 0; text-align: center;">
                            <table width="80%" cellpadding="0" cellspacing="0" align="center" style="margin: 0 auto; border-collapse: collapse; border: none; background-color: #28a745; border-radius: 4px;">
                                <tr>
                                    <td align="center" style="background-color: #28a745; border-radius: 4px; padding: 11px 15px; text-align: center; border: none;">
                                        <a href="{{ $paymentLinkUrl }}"
                                        target="_blank"
                                        style="
                                                display: block;
                                                width: 80%;
                                                padding: 11px 15px;
                                                background-color: #28a745;
                                                color: #ffffff;
                                                text-decoration: none;
                                                font-size: 11pt;
                                                font-weight: bold;
                                                text-align: center;
                                                border-radius: 4px;
                                        ">
                                            {{ __('web.pay_now') }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                @endif
            </td>
        </tr>
    </table>

    {{-- Bank Details Box --}}
    @if(in_array($previewSource, ['review', 'cart', 'summary']))
    <div class="bank-details-box">
        <div class="bank-title">Having trouble with the link? Pay via Bank Transfer:</div>
        <table class="bank-table">
            <tr>
                <td class="bank-label">Bank Name:</td>
                <td class="bank-val">Burgan Bank</td>
            </tr>
            <tr>
                <td class="bank-label">Account Name:</td>
                <td class="bank-val">Reehana General Trading and Contracting Co.</td>
            </tr>
            <tr>
                <td class="bank-label">Account Number:</td>
                <td class="bank-val">1460171196</td>
            </tr>
            <tr>
                <td class="bank-label">IBAN:</td>
                <td class="bank-val">KW28BRGN0000000000001460171196</td>
            </tr>
        </table>
        <div class="bank-note">* Please share the transfer receipt via WhatsApp or Email once completed.</div>
    </div>
    @endif

</body>
</html>
