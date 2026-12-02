<html lang="{{Helper::getLanguage() ? Helper::getLanguage()->code : 'en'}}">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="generator" content="{{Helper::getAppName() ? Helper::getAppName() : ''}}">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1">
    <link rel="shortcut icon" href="{{asset('front/img/favicon.png')}}" type="image/x-icon">
    <meta name="description" content="{{Helper::getAppName() ? Helper::getAppName() : ''}}">
    @yield('page_meta')
    <link rel="manifest" href="{{asset('front/css/manifest.json')}}">

    <title>{{Helper::getAppName() ? Helper::getAppName() . " | " : ''}} @yield('page_title')</title>
    <link rel="stylesheet" href="{{asset('front/css/bootstrap-reboot.min.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/fontawesome.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/slick.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/jquery-ui.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/cloudzoom.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/fonts.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/main.css')}}">
    <link rel="stylesheet" href="{{asset('front/css/media.css')}}">
    <style>
        .item-description-cell {
            font-size: 16px;
            color: #555;
            word-break: break-word;
            white-space: normal;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .item-description-text {
            display: block;
            width: 100%;
            margin: 0;
            text-align: justify;
            text-justify: inter-word;
        }
        .item-code-th,
        .total-price-th {
            white-space: nowrap;
        }
        .summary-table-head th {
            text-transform: uppercase;
            font-size: 16px;
            line-height: 1.1;
            letter-spacing: 0;
        }
        .desktop-customized-items {
            display: table;
            width: 100%;
        }
        .mobile-customized-items {
            display: none;
        }
        .cart-table-container {
            page-break-inside: auto;
        }
        .cart-list-table th {
            padding: 10px 5px !important;
        }
        .cart-list-table th.text-center,
        .cart-list-table td.text-center,
        .cart-list-table tr td.text-center {
            text-align: center !important;
        }
        .cart-list-table tr td {
            padding: 10px 5px !important;
        }
        .cart-list-table tbody tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .cart-list-table tbody tr:last-child td {
            border-bottom: none !important;
        }
        .cart-list-table tbody tr.item-product-row:last-child td {
            border-bottom: 1px solid #d7d7d7 !important;
        }
        .item-product-row td {
            padding-top: 10px !important;
            font-size: 16px !important;
        }
        .barcode-cell {
            min-width: 0 !important;
            max-width: 100% !important;
            word-break: break-all !important;
            overflow-wrap: anywhere !important;
            white-space: normal !important;
            line-height: 1.3 !important;
        }
        .qty-cell {
            text-align: center !important;
        }
        .prod-name {
            text-transform: uppercase !important;
        }
        .item-description {
            text-transform: uppercase !important;
            text-justify: inter-word;
            color: #555;
            font-size: 16px;
            margin-top: 6px;
            line-height: 1.5 !important;
        }

        /* =========================================================
           BILLING DETAILS & PO SUMMARY 3-COLUMN CONTINUOUS DIVIDER ARCHITECTURE
           ========================================================= */
        .order-details,
        .billing-summary-grid,
        .billing-summary-section {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) 32px minmax(0, 1fr) !important;
            column-gap: 0 !important;
            row-gap: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            margin-top: 24px !important;
            margin-bottom: 24px !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
            box-sizing: border-box !important;
            clear: both !important;
            align-items: stretch !important;
        }

        .billing-column,
        .summary-column {
            min-width: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: flex-start !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
        }

        .billing-column {
            grid-column: 1 !important;
        }

        .divider-column {
            grid-column: 2 !important;
            width: 32px !important;
            align-self: stretch !important;
            display: flex !important;
            justify-content: center !important;
            align-items: stretch !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            box-sizing: border-box !important;
        }

        .divider-column .grid-divider-line {
            width: 1px !important;
            height: 100% !important;
            min-height: 100% !important;
            background-color: #eeeeee !important;
            margin: 0 auto !important;
            display: block !important;
        }

        .summary-column {
            grid-column: 3 !important;
        }

        .column-heading {
            min-width: 0 !important;
            box-sizing: border-box !important;
            margin: 0 !important;
            padding: 0 0 14px 0 !important;
            border: none !important;
            display: flex !important;
            align-items: flex-end !important;
        }

        .column-heading .section-title,
        .column-heading h4,
        .prod-summary > h4,
        .prod-summary h4,
        .prod-summary .section-title,
        .section-title {
            margin: 0 !important;
            padding: 0 !important;
            font-size: 20px !important;
            font-weight: 600 !important;
            line-height: 1.2 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            color: #333 !important;
            white-space: nowrap !important;
            border: none !important;
            box-sizing: border-box !important;
        }

        .prod-summary > h4,
        .prod-summary h4,
        .prod-summary .section-title {
            margin-top: 0 !important;
            margin-bottom: 12px !important;
        }

        .column-heading .section-title span,
        .column-heading h4 span {
            font-size: 15px !important;
            font-weight: 400 !important;
            letter-spacing: normal !important;
            color: #666 !important;
            text-transform: uppercase !important;
        }

        .column-body {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        .billing-row-item {
            min-width: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            padding: 7px 0 !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            min-height: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            border: none !important;
            border-bottom: 1px solid #eeeeee !important;
            color: #555 !important;
            text-align: left !important;
        }

        .summary-row-item {
            min-width: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            align-items: baseline !important;
            justify-content: space-between !important;
            padding: 7px 0 !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            min-height: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            border: none !important;
            border-bottom: 1px solid #eeeeee !important;
        }

        .summary-row-item .summary-label {
            display: block !important;
            white-space: nowrap !important;
            flex: 0 0 auto !important;
            color: #555 !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            font-weight: 500 !important;
            text-align: left !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .summary-row-item .summary-value {
            display: block !important;
            white-space: nowrap !important;
            text-align: right !important;
            flex: 0 0 auto !important;
            width: auto !important;
            margin: 0 0 0 auto !important;
            padding: 0 !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            color: #333 !important;
            font-weight: 600 !important;
        }

        .summary-row-item .summary-value .price-amount {
            display: inline !important;
            line-height: 1.4 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .summary-row-item.grandtotal .summary-label,
        .summary-row-item.grandtotal .summary-value {
            font-weight: 700 !important;
            color: #111 !important;
        }

        .billing-row-inline {
            display: block !important;
            width: 100% !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            color: #555 !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
            white-space: normal !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .billing-customer-name {
            font-size: 15px !important;
            font-weight: 600 !important;
            color: #333 !important;
            display: inline !important;
            line-height: 1.4 !important;
        }

        .billing-field {
            display: inline !important;
            white-space: nowrap !important;
        }

        .billing-label {
            font-weight: 700 !important;
            color: #333 !important;
            margin-right: 2px !important;
            display: inline !important;
            white-space: nowrap !important;
            line-height: 1.4 !important;
        }

        .billing-val {
            font-weight: 400 !important;
            color: #555 !important;
            display: inline !important;
            line-height: 1.4 !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
        }

        .billing-comma {
            display: inline !important;
            color: #555 !important;
        }

        .billing-row-multiline {
            display: flex !important;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            gap: 6px !important;
            width: 100% !important;
            min-width: 0 !important;
            line-height: 1.4 !important;
        }

        .billing-row-multiline .billing-label {
            flex: 0 0 auto !important;
            white-space: nowrap !important;
            margin-right: 0 !important;
            align-self: flex-start !important;
            line-height: 1.4 !important;
            display: inline-block !important;
        }

        .billing-row-multiline .billing-val {
            flex: 1 1 auto !important;
            min-width: 0 !important;
            line-height: 1.4 !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
            display: inline-block !important;
        }

        .billing-row-multiline .billing-val.billing-val-url {
            word-break: break-all !important;
            overflow-wrap: anywhere !important;
        }

        .bank-transfer-box {
            margin-top: 20px;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 3px dashed #ccc;
            border-radius: 4px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
        }

        .bank-transfer-box .bank-transfer-title {
            margin: 0 0 10px 0;
            color: #333;
            font-weight: 700;
        }

        .bank-transfer-box table {
            width: 100%;
            border-collapse: collapse;
        }

        .bank-transfer-box td {
            padding: 3px 0;
            vertical-align: top;
        }

        .bank-transfer-box .bank-label {
            color: #666;
            width: 150px;
            flex-shrink: 0;
        }

        .bank-transfer-box .bank-value {
            color: #333;
            font-weight: 700;
            flex: 1;
            display: flex;
            flex: 1;
            min-width: 0;
            white-space: normal !important;
            overflow-wrap: anywhere !important;
            word-break: break-all;
            text-wrap: wrap !important;
        }

        .bank-transfer-box .bank-note {
            margin: 10px 0 0 0;
            color: #666;
            font-size: 16px;
            display: block;
            white-space: normal;
        }

                @media (max-width: 768px) {
            .billing-row-inline {
                word-break: normal !important;
                overflow-wrap: anywhere !important;
                white-space: normal !important;
            }
            .billing-field {
                white-space: normal !important;
            }
            .billing-val {
                word-break: break-word !important;
                overflow-wrap: anywhere !important;
            }
            .desktop-customized-items {
                display: none !important;
            }
            .mobile-customized-items {
                display: table !important;
                width: 100% !important;
                max-width: 100% !important;
                box-sizing: border-box !important;
                border-collapse: collapse !important;
                margin-bottom: 20px !important;
                border: none !important;
                background: transparent !important;
            }
            .customized-mobile-table tbody {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 8px !important;
                padding: 12px 14px !important;
                margin-bottom: 16px !important;
                background: #ffffff !important;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
            }
            .customized-mobile-table tbody:last-child {
                margin-bottom: 0 !important;
            }
            .customized-mobile-table tr {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
                padding: 8px 0 !important;
                border-bottom: 1px solid #f1f5f9 !important;
            }
            .customized-mobile-table tr:last-child {
                border-bottom: none !important;
                padding-bottom: 0 !important;
            }
            .customized-mobile-table th.mobile-th {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
                font-size: 11px !important;
                font-weight: 700 !important;
                text-transform: uppercase !important;
                letter-spacing: 0.5px !important;
                color: #64748b !important;
                margin-bottom: 4px !important;
                padding: 0 !important;
                border: none !important;
                background: transparent !important;
                text-align: left !important;
                line-height: 1.2 !important;
            }
            .customized-mobile-table td.mobile-td {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
                font-size: 14px !important;
                color: #0f172a !important;
                line-height: 1.4 !important;
                min-width: 0 !important;
                padding: 0 !important;
                border: none !important;
                background: transparent !important;
                text-align: left !important;
                white-space: normal !important;
                word-break: normal !important;
                overflow-wrap: anywhere !important;
            }
            .product-mobile-image {
                width: 60px !important;
                height: 60px !important;
                object-fit: cover !important;
                border: 1px solid #e2e8f0 !important;
                border-radius: 6px !important;
                padding: 2px !important;
                background: #fff !important;
                display: block !important;
            }
            .billing-summary-section {
                display: flex !important;
                flex-direction: column !important;
            }
            .divider-column {
                display: none !important;
            }
            .summary-column {
                margin-top: 20px !important;
            }
            .order-page-content-wrapper {
                display: flex !important;
                flex-direction: column !important;
            }
            .order-page-content-wrapper .order-page-bank-box {
                order: 3 !important;
                margin-top: 24px !important;
                margin-bottom: 0 !important;
            }
            .order-page-content-wrapper .order-page-actions {
                order: 2 !important;
            }
            .order-page-content-wrapper .billing-summary-section {
                order: 1 !important;
                margin-bottom: 10px !important;
            }
            .order .page-actions.order-page-actions {
                margin-bottom: 0px !important;
                margin-top: 0px !important;
            }
            .order-page-content-wrapper {
                display: flex !important;
                flex-direction: column !important;
            }
            .order-page-content-wrapper .order-page-bank-box {
                order: 3 !important;
                margin-top: 24px !important;
                margin-bottom: 0 !important;
            }
            .order-page-content-wrapper .order-page-actions {
                order: 2 !important;
            }
            .order-page-content-wrapper .billing-summary-section {
                order: 1 !important;
            }
            .order .page-actions.order-page-actions {
                margin-bottom: 0px !important;
                margin-top: 0px !important;
            }
        }
    </style>
</head>
<?php
$address = $order->getUserAddress();
$language = Helper::getLanguage();
$paymentMethod = Helper::getPaymentMethodByID($order->payment_method, $language->id);
$total = 0;
$currency = Helper::getDefaultCurrency();
$currencyCode = $currency ? $currency->code : config('custom.currency');
if ($order->currency_code) {
    $currencyCode = $order->currency_code;
}
$calc = \App\Services\PaymentCalculationService::calculateOrderPayments($order);
$confirmedPaidAmount = $calc['paid_amount'];
$advanceDisplay = ($confirmedPaidAmount > 0) ? $confirmedPaidAmount : (float)($order->paid_amount ?? 0);
$pendingAmount = max(0.0, round((float)$order->order_total - $advanceDisplay, 3));
$paidAmount = $advanceDisplay;
// if ($order->currency_rate) {
//     $order->order_price = $order->order_price * $order->currency_rate;
//     $order->coupon_discount_amount = $order->coupon_discount_amount * $order->currency_rate;
//     $order->delivery_price = $order->delivery_price * $order->currency_rate;
//     $order->discount = $order->discount * $order->currency_rate;
//     $order->order_total = $order->order_total * $order->currency_rate;
// }
$orderDetail = $order->getOrderDetail(true);
$deliveryTime = config('custom.default_delivery_time');
?>

<body class="menubg">
    <!-- <img style=" display: block; margin-top: 10px; margin-bottom: 40px; margin-left: auto;margin-right: auto;  width: 245px; height: 56px;"
        src="{{asset('front/img/logo.png')}}"> -->
    <img style=" display: block; margin-top: 10px; margin-bottom: 40px; margin-left: auto;margin-right: auto; height: 60px;"
        src="https://reehana.com/front/img/Rehana-Logo-HD.png">
    <div class="">
        <section class="order">
            <div class="confirmation">
                <div class="container text-center">
                    <p><img src="{{asset('front/img/icon-cart.svg')}}" width="40"></p>
                    <p class="line1">{{__('web.payment_review')}}</p>
                    <p class="line2">{{__('web.please_review_your_order_details_below_before_proceeding_with_payment')}}</p>
                </div>
                <div class="container">
                    <div class="payment-info">
                        <h4>{{__('web.payment_info')}}</h4>
                        <p class="mont">
                            <span>{{__('web.po_no')}}.: #{{ $order->id}}</span>
                            <span>Date: {{date("d M, Y", strtotime($order->created_at))}}</span>
                        </p>
                        <div class="instruction">
                            <?php
$paymentResponse = $order->payment_response;
$paymentId = "";
if ($paymentResponse) {
    $paymentResponse = json_decode($paymentResponse);
    $paymentId = isset($paymentResponse->PaymentID) ? $paymentResponse->PaymentID : (isset($paymentResponse->payment_id) ? $paymentResponse->payment_id : '');
}
                            ?>
                            <div class="row">
                                <div class="{{$order->transaction_id? 'col-md-3' : ' col-md-6'}}">
                                    <span>{{__('web.payment_method')}}</span>
                                    <label>{{$paymentMethod}}</label>
                                </div>
                                @if($order->transaction_id)
                                    <div class="col-md-3">
                                        <span>{{__('web.payment_id')}}</span>
                                        <label>{{$paymentId}}</label>
                                    </div>

                                    <div class="col-md-3">
                                        <span>{{__('web.transaction_id')}}</span>
                                        <label>{{$order->transaction_id ? $order->transaction_id : '-'}}</label>
                                    </div>
                                @endif
                                <div class="col-md-3">
                                    <span>{{__('web.date_time')}}</span>
                                    <label>{{date("d M Y h:i A", strtotime($order->created_at))}}</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
$conversationRate = 1;
if ($currency && $order->currency_code) {
    $currency->code = $order->currency_code;
    $conversationRate = $order->currency_rate;
} else {
    $order->currency_code = config('custom.currency_convert_default_country');
    $currency->code = config('custom.currency_convert_default_country');
}
                    ?>
                                <div class="prod-summary">
                <style>
                            .item-description-cell {
            font-size: 16px;
            color: #555;
            word-break: break-word;
            white-space: normal;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .item-description-text {
            display: block;
            width: 100%;
            margin: 0;
            text-align: justify;
            text-justify: inter-word;
        }
        .item-code-th,
        .total-price-th {
            white-space: nowrap;
        }
        .summary-table-head th {
            text-transform: uppercase;
            font-size: 16px;
            line-height: 1.1;
            letter-spacing: 0;
        }
        .desktop-customized-items {
            display: table;
            width: 100%;
        }
        .mobile-customized-items {
            display: none;
        }
        .cart-table-container {
            page-break-inside: auto;
        }
        .cart-list-table th {
            padding: 10px 5px !important;
        }
        .cart-list-table th.text-center,
        .cart-list-table td.text-center,
        .cart-list-table tr td.text-center {
            text-align: center !important;
        }
        .cart-list-table tr td {
            padding: 10px 5px !important;
        }
        .cart-list-table tbody tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        .cart-list-table tbody tr:last-child td {
            border-bottom: none !important;
        }
        .cart-list-table tbody tr.item-product-row:last-child td {
            border-bottom: 1px solid #d7d7d7 !important;
        }
        .item-product-row td {
            padding-top: 10px !important;
            font-size: 16px !important;
        }
        .barcode-cell {
            min-width: 0 !important;
            max-width: 100% !important;
            word-break: break-all !important;
            overflow-wrap: anywhere !important;
            white-space: normal !important;
            line-height: 1.3 !important;
        }
        .qty-cell {
            text-align: center !important;
        }
        .prod-name {
            text-transform: uppercase !important;
        }
        .item-description {
            text-transform: uppercase !important;
            text-justify: inter-word;
            color: #555;
            font-size: 16px;
            margin-top: 6px;
            line-height: 1.5 !important;
        }

        /* =========================================================
           BILLING DETAILS & PO SUMMARY 3-COLUMN CONTINUOUS DIVIDER ARCHITECTURE
           ========================================================= */
        .order-details,
        .billing-summary-grid,
        .billing-summary-section {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) 32px minmax(0, 1fr) !important;
            column-gap: 0 !important;
            row-gap: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            margin-top: 24px !important;
            margin-bottom: 24px !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
            box-sizing: border-box !important;
            clear: both !important;
            align-items: stretch !important;
        }

        .billing-column,
        .summary-column {
            min-width: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: flex-start !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            background: transparent !important;
        }

        .billing-column {
            grid-column: 1 !important;
        }

        .divider-column {
            grid-column: 2 !important;
            width: 32px !important;
            align-self: stretch !important;
            display: flex !important;
            justify-content: center !important;
            align-items: stretch !important;
            padding: 0 !important;
            margin: 0 !important;
            border: none !important;
            box-sizing: border-box !important;
        }

        .divider-column .grid-divider-line {
            width: 1px !important;
            height: 100% !important;
            min-height: 100% !important;
            background-color: #eeeeee !important;
            margin: 0 auto !important;
            display: block !important;
        }

        .summary-column {
            grid-column: 3 !important;
        }

        .column-heading {
            min-width: 0 !important;
            box-sizing: border-box !important;
            margin: 0 !important;
            padding: 0 0 14px 0 !important;
            border: none !important;
            display: flex !important;
            align-items: flex-end !important;
        }

        .column-heading .section-title,
        .column-heading h4,
        .prod-summary > h4,
        .prod-summary h4,
        .prod-summary .section-title,
        .section-title {
            margin: 0 !important;
            padding: 0 !important;
            font-size: 20px !important;
            font-weight: 600 !important;
            line-height: 1.2 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.5px !important;
            color: #333 !important;
            white-space: nowrap !important;
            border: none !important;
            box-sizing: border-box !important;
        }

        .prod-summary > h4,
        .prod-summary h4,
        .prod-summary .section-title {
            margin-top: 0 !important;
            margin-bottom: 12px !important;
        }

        .column-heading .section-title span,
        .column-heading h4 span {
            font-size: 15px !important;
            font-weight: 400 !important;
            letter-spacing: normal !important;
            color: #666 !important;
            text-transform: uppercase !important;
        }

        .column-body {
            display: flex !important;
            flex-direction: column !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        .billing-row-item {
            min-width: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            padding: 7px 0 !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            min-height: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            border: none !important;
            border-bottom: 1px solid #eeeeee !important;
            color: #555 !important;
            text-align: left !important;
        }

        .summary-row-item {
            min-width: 0 !important;
            box-sizing: border-box !important;
            display: flex !important;
            align-items: baseline !important;
            justify-content: space-between !important;
            padding: 7px 0 !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            min-height: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            border: none !important;
            border-bottom: 1px solid #eeeeee !important;
        }

        .summary-row-item .summary-label {
            display: block !important;
            white-space: nowrap !important;
            flex: 0 0 auto !important;
            color: #555 !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            font-weight: 500 !important;
            text-align: left !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .summary-row-item .summary-value {
            display: block !important;
            white-space: nowrap !important;
            text-align: right !important;
            flex: 0 0 auto !important;
            width: auto !important;
            margin: 0 0 0 auto !important;
            padding: 0 !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            color: #333 !important;
            font-weight: 600 !important;
        }

        .summary-row-item .summary-value .price-amount {
            display: inline !important;
            line-height: 1.4 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .summary-row-item.grandtotal .summary-label,
        .summary-row-item.grandtotal .summary-value {
            font-weight: 700 !important;
            color: #111 !important;
        }

        .billing-row-inline {
            display: block !important;
            width: 100% !important;
            font-size: 15px !important;
            line-height: 1.4 !important;
            color: #555 !important;
            word-break: normal !important;
            overflow-wrap: normal !important;
            white-space: normal !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .billing-customer-name {
            font-size: 15px !important;
            font-weight: 600 !important;
            color: #333 !important;
            display: inline !important;
            line-height: 1.4 !important;
        }

        .billing-field {
            display: inline !important;
            white-space: nowrap !important;
        }

        .billing-label {
            font-weight: 700 !important;
            color: #333 !important;
            margin-right: 2px !important;
            display: inline !important;
            white-space: nowrap !important;
            line-height: 1.4 !important;
        }

        .billing-val {
            font-weight: 400 !important;
            color: #555 !important;
            display: inline !important;
            line-height: 1.4 !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
        }

        .billing-comma {
            display: inline !important;
            color: #555 !important;
        }

        .billing-row-multiline {
            display: flex !important;
            align-items: flex-start !important;
            justify-content: flex-start !important;
            gap: 6px !important;
            width: 100% !important;
            min-width: 0 !important;
            line-height: 1.4 !important;
        }

        .billing-row-multiline .billing-label {
            flex: 0 0 auto !important;
            white-space: nowrap !important;
            margin-right: 0 !important;
            align-self: flex-start !important;
            line-height: 1.4 !important;
            display: inline-block !important;
        }

        .billing-row-multiline .billing-val {
            flex: 1 1 auto !important;
            min-width: 0 !important;
            line-height: 1.4 !important;
            word-break: break-word !important;
            overflow-wrap: anywhere !important;
            display: inline-block !important;
        }

        .billing-row-multiline .billing-val.billing-val-url {
            word-break: break-all !important;
            overflow-wrap: anywhere !important;
        }

        .bank-transfer-box {
            margin-top: 20px;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 3px dashed #ccc;
            border-radius: 4px;
            font-size: 16px;
            width: 100%;
            box-sizing: border-box;
        }

        .bank-transfer-box .bank-transfer-title {
            margin: 0 0 10px 0;
            color: #333;
            font-weight: 700;
        }

        .bank-transfer-box table {
            width: 100%;
            border-collapse: collapse;
        }

        .bank-transfer-box td {
            padding: 3px 0;
            vertical-align: top;
        }

        .bank-transfer-box .bank-label {
            color: #666;
            width: 150px;
            flex-shrink: 0;
        }

        .bank-transfer-box .bank-value {
            color: #333;
            font-weight: 700;
            flex: 1;
        }

        .bank-transfer-box .bank-note {
            margin: 10px 0 0 0;
            color: #666;
            font-size: 16px;
            display: block;
            white-space: normal;
        }

        @media (max-width: 767px) {
            .billing-summary-section {
                display: flex !important;
                flex-direction: column !important;
            }
            .divider-column {
                display: none !important;
            }
            .summary-column {
                margin-top: 20px !important;
            }
            .order-page-content-wrapper {
                display: flex !important;
                flex-direction: column !important;
            }
            .order-page-content-wrapper .order-page-bank-box {
                order: 3 !important;
                margin-top: 24px !important;
                margin-bottom: 0 !important;
            }
            .order-page-content-wrapper .order-page-actions {
                order: 2 !important;
            }
            .order-page-content-wrapper .billing-summary-section {
                order: 1 !important;
            }
            .order .page-actions.order-page-actions {
                margin-bottom: 0px !important;
                margin-top: 0px !important;
            }
        }
                </style>
                <h4>{{ __('web.customized_items') }}</h4>
                <div class="cart-table-container">
                    <?php
                    $customOrderDetails = !empty($order->custom_order_details) ? (is_array($order->custom_order_details) ? $order->custom_order_details : (json_decode($order->custom_order_details, true) ?: [])) : [];
                    $orderProductDetail = !empty($orderProductDetail) ? $orderProductDetail : (method_exists($order, "getOrderDetail") ? $order->getOrderDetail(true) : []);
                    $showColor = false;
                    $showSize  = false;
                    foreach ($orderProductDetail as $r) {
                        $attrs = [];
                        if (!empty($r->custom_attributes)) {
                            $attrs = json_decode($r->custom_attributes, true);
                            if (!is_array($attrs)) $attrs = [];
                        }
                        if (!empty($attrs['color'])) $showColor = true;
                        if (!empty($attrs['size']))  $showSize  = true;
                    }
                    $showItemCode = false;
                    foreach ($orderProductDetail as $r) {
                        $attrs = [];
                        if (!empty($r->custom_attributes)) {
                            $attrs = json_decode($r->custom_attributes, true);
                            if (!is_array($attrs)) $attrs = [];
                        }
                        if (!empty($attrs['item_code'])) $showItemCode = true;
                    }
                    $totalCols   = 5 + ($showColor ? 1 : 0) + ($showSize ? 1 : 0) + ($showItemCode ? 1 : 0);
                    $imageColPct = 10;
                    $itemColPct = 20;
                    $qtyColPct = 6;
                    $totalPriceColPct = 17;
                    $priceColPct = 15;
                    $dynamicColsCount = ($showItemCode ? 1 : 0) + ($showColor ? 1 : 0) + ($showSize ? 1 : 0);
                    $remainingPct = 100 - $imageColPct - $itemColPct - $qtyColPct - $totalPriceColPct - $priceColPct;
                    $rightColPct = $dynamicColsCount > 0 ? round($remainingPct / $dynamicColsCount, 2) : 0;
                    $visibleOrderProductDetail = collect($orderProductDetail)->map(function ($record, $recordIndex) use ($customOrderDetails) {
                        $customAttributes = [];
                        if (!empty($record->custom_attributes)) {
                            $customAttributes = json_decode($record->custom_attributes, true);
                            if (!is_array($customAttributes)) {
                                $customAttributes = [];
                            }
                        }

                        $itemImage = $customAttributes['image'] ?? ($customOrderDetails['items'][$recordIndex]['image'] ?? null);
                        $isPlaceholderName = trim(strtolower((string) $record->product_name)) === 'custom item';
                        $hasData = (!empty($record->product_name) && !$isPlaceholderName)
                            || !empty($customAttributes['item_code'])
                            || !empty($customAttributes['description'])
                            || !empty($itemImage)
                            || !empty($customAttributes['color'])
                            || !empty($customAttributes['size'])
                            || !empty($record->quantity)
                            || !empty($record->product_price)
                            || !empty($record->total_price);

                        return [
                            'record' => $record,
                            'recordIndex' => $recordIndex,
                            'hasData' => $hasData ? 1 : 0,
                        ];
                    })->sort(function ($a, $b) {
                        if ($a['hasData'] === $b['hasData']) {
                            return $a['recordIndex'] <=> $b['recordIndex'];
                        }

                        return $a['hasData'] <=> $b['hasData'];
                    })->values()->all();
                    ?>
                    <table class="cart-list-table desktop-customized-items" style="table-layout:fixed; width:100%;">
                        <colgroup>
                            <col style="width:{{ $imageColPct }}%;">
                            <col style="width:{{ $itemColPct }}%;">
                            @if($showItemCode)<col style="width:{{ $rightColPct }}%;">@endif
                            @if($showColor)<col style="width:{{ $rightColPct }}%;">@endif
                            @if($showSize)<col style="width:{{ $rightColPct }}%;">@endif
                            <col style="width:{{ $priceColPct }}%;">
                            <col style="width:{{ $qtyColPct }}%;">
                            <col style="width:{{ $totalPriceColPct }}%;">
                        </colgroup>
                        <thead style="display:table-header-group;">
                        <tr class="summary-table-head">
                            <th class="text-left" style="text-align: left !important;">{{ __('admin.image') }}</th>
                            <th>Item &amp; Description</th>
                            @if($showItemCode)<th style="white-space:nowrap;">{{__('web.item_code')}}</th>@endif
                            @if($showColor)<th class="text-center">{{__('web.color')}}</th>@endif
                            @if($showSize)<th class="text-center">{{__('web.size')}}</th>@endif
                            <th class="text-center">{{__('web.price')}}</th>
                            <th class="text-center">{{ __('web.qty') }}</th>
                            <th class="text-center" style="white-space:nowrap;">{{__('web.total_price')}}</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $productPrice = []; ?>
                        @forelse($visibleOrderProductDetail as $row)
                        <?php
                        $record = $row['record'];
                        $recordIndex = $row['recordIndex'];
                        $pricetotal = $record->quantity * $record->product_price;
                        $customAttributes = [];
                        if (!empty($record->custom_attributes)) {
                            $customAttributes = json_decode($record->custom_attributes, true);
                            if (!is_array($customAttributes)) $customAttributes = [];
                        }
                        $productName = Helper::formatCustomizedTitle(
                            $record->product_name
                            ?: ($customAttributes['item_code'] ?? null)
                            ?: ($customAttributes['description'] ?? null)
                            ?: 'Custom Item'
                        );
                        $itemImage = $customAttributes['image'] ?? ($customOrderDetails['items'][$recordIndex]['image'] ?? null);
                        $itemImage = $itemImage ? preg_replace('/^public\//', '', $itemImage) : null;
                        ?>
                        <tr class="item-product-row">
                            <td class="product-thumb-td text-left" style="vertical-align: top !important; text-align: left !important;">
                                <a href="{{ $itemImage ? asset(Storage::url($itemImage)) : asset(Storage::url('default.png')) }}" target="_blank" style="display:inline-flex;justify-content:flex-start;align-items:flex-start;">
                                    <img src="{{ $itemImage ? asset(Storage::url($itemImage)) : asset(Storage::url('default.png')) }}" alt="Reference Image" style="width:56px;height:56px;object-fit:cover;border:1px solid #ddd;border-radius:6px;padding:2px;" onerror="this.onerror=null;this.src='{{ asset(Storage::url('default.png')) }}'">
                                </a>
                            </td>
                            <td>
                                <div class="prod-name">{{$productName}}</div>
                                @if(!empty($customAttributes['description']))
                                    <div class="item-description">{{ Helper::formatCustomizedDescription($customAttributes['description']) }}</div>
                                @endif
                            </td>
                            @if($showItemCode)
                            <td class="barcode-cell">
                                @if(!empty($customAttributes['item_code']))
                                    {{ $customAttributes['item_code'] }}
                                @endif
                            </td>
                            @endif
                            @if($showColor)
                            <td class="text-center">{{ $customAttributes['color'] ?? '' }}</td>
                            @endif
                            @if($showSize)
                            <td class="text-center">{{ $customAttributes['size'] ?? '' }}</td>
                            @endif
                            <td class="text-center">
                                <span class="price-amount">{{Helper::formatNumber($record->product_price)}} {{$currency->code}}</span>
                            </td>
                            <td class="text-center qty-cell">{{$record->quantity}}</td>
                            <td class="text-center total-price-td">
                                <span class="price-amount">{{Helper::formatNumber($record->total_price)}} {{$currency->code}}</span>
                            </td>
                        </tr>
                        <?php if ($record->is_active) { $productPrice[] = $pricetotal; } ?>
                        @empty
                        <tr>
                            <td colspan="{{ $totalCols }}" class="text-center">No items found.</td>
                        </tr>
                        @endforelse
                        </tbody>
                    </table>
                    <table class="cart-list-table customized-mobile-table mobile-customized-items" style="width:100%;">
                        @forelse($visibleOrderProductDetail as $row)
                        <?php
                        $record = $row['record'];
                        $recordIndex = $row['recordIndex'];
                        $customAttributes = [];
                        if (!empty($record->custom_attributes)) {
                            $customAttributes = json_decode($record->custom_attributes, true);
                            if (!is_array($customAttributes)) $customAttributes = [];
                        }
                        $productName = Helper::formatCustomizedTitle(
                            $record->product_name
                            ?: ($customAttributes['item_code'] ?? null)
                            ?: ($customAttributes['description'] ?? null)
                            ?: 'Custom Item'
                        );
                        $itemImage = $customAttributes['image'] ?? ($customOrderDetails['items'][$recordIndex]['image'] ?? null);
                        $itemImage = $itemImage ? preg_replace('/^public\//', '', $itemImage) : null;
                        $itemImgUrl = $itemImage ? asset(Storage::url($itemImage)) : asset(Storage::url('default.png'));
                        ?>
                        <tbody class="mobile-product-tbody">
                            <tr>
                                <th class="mobile-th">{{ __('admin.image') }}</th>
                                <td class="mobile-td">
                                    <a href="{{ $itemImgUrl }}" target="_blank" style="display:inline-block;">
                                        <img class="product-mobile-image" src="{{ $itemImgUrl }}" alt="Reference Image" onerror="this.onerror=null;this.src='{{ asset(Storage::url('default.png')) }}'">
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <th class="mobile-th">Item &amp; Description</th>
                                <td class="mobile-td">
                                    <div class="prod-name" style="font-weight: 700; color: #111;">{{ $productName }}</div>
                                    @if(!empty($customAttributes['description']))
                                        <div class="item-description" style="margin-top: 4px; font-size: 13px; color: #555; text-transform: uppercase;">{{ Helper::formatCustomizedDescription($customAttributes['description']) }}</div>
                                    @endif
                                </td>
                            </tr>
                            @if($showItemCode && !empty($customAttributes['item_code']))
                            <tr>
                                <th class="mobile-th">{{ __('web.item_code') }}</th>
                                <td class="mobile-td barcode-cell">{{ $customAttributes['item_code'] }}</td>
                            </tr>
                            @endif
                            @if($showColor && !empty($customAttributes['color']))
                            <tr>
                                <th class="mobile-th">{{ __('web.color') }}</th>
                                <td class="mobile-td">{{ $customAttributes['color'] }}</td>
                            </tr>
                            @endif
                            @if($showSize && !empty($customAttributes['size']))
                            <tr>
                                <th class="mobile-th">{{ __('web.size') }}</th>
                                <td class="mobile-td">{{ $customAttributes['size'] }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th class="mobile-th">{{ __('web.price') }}</th>
                                <td class="mobile-td">{{ Helper::formatNumber($record->product_price) }} {{ $currency->code }}</td>
                            </tr>
                            <tr>
                                <th class="mobile-th">{{ __('web.qty') }}</th>
                                <td class="mobile-td qty-cell">{{ $record->quantity }}</td>
                            </tr>
                            <tr>
                                <th class="mobile-th">{{ __('web.total_price') }}</th>
                                <td class="mobile-td total-price-td" style="font-weight: 700; color: #111;">{{ Helper::formatNumber($record->total_price) }} {{ $currency->code }}</td>
                            </tr>
                        </tbody>
                        @empty
                        <tbody>
                            <tr>
                                <td class="mobile-td text-center" style="padding: 16px; color: #666;">No items found.</td>
                            </tr>
                        </tbody>
                        @endforelse
                    </table>
                </div>
            </div>
            @php
                $customOrderDetails = !empty($order->custom_order_details) ? (is_array($order->custom_order_details) ? $order->custom_order_details : (json_decode($order->custom_order_details, true) ?: [])) : [];
                $customerInfo = isset($customOrderDetails['customer']) ? $customOrderDetails['customer'] : null;

                if (!$customerInfo) {
                    $userAddr    = $order->getUserAddress() ?: $address;
                    $fbCity      = $order->custom_billing_city ?: ($userAddr->city ?? null);
                    $fbCountryId = $order->custom_billing_country_id ?: ($userAddr->country_id ?? null);
                    $fbBlock     = $order->custom_billing_block ?: ($userAddr->block ?? null);
                    $fbStreet    = $order->custom_billing_street ?: ($userAddr->street ?? null);
                    $fbHouse     = $order->custom_billing_house_number ?: ($userAddr->house_number ?? null);
                    $fbFloor     = $order->custom_billing_floor ?: ($userAddr->floor ?? null);
                    $fbDetail    = $order->custom_billing_address_detail ?: ($userAddr->address_detail ?? null);
                    $fbState     = !empty($userAddr->state_or_province_code) ? $userAddr->state_or_province_code : (!empty($userAddr->state) ? $userAddr->state : null);
                    $fbPinCode   = $order->pin_code ?: ($userAddr->pin_code ?? null);
                    $fbUrl       = $order->custom_billing_address_url ?: ($userAddr->address_url ?? null);
                    $fbEmail     = $order->email ?: ($userAddr->email ?? null);
                    $fbPhone     = $order->cphone ?: ($userAddr->phone ?? null);
                    $fbName      = $userAddr ? trim(($userAddr->first_name ?? '') . ' ' . ($userAddr->last_name ?? '')) : null;
                    if ($fbCity || $fbCountryId || $fbBlock || $fbStreet || $fbHouse || $fbFloor || $fbDetail || $fbEmail || $fbPhone || $fbState || $fbPinCode || $fbName) {
                        $customerInfo = [
                            'name'           => $fbName,
                            'email'          => $fbEmail,
                            'phone'          => $fbPhone,
                            'country_id'     => $fbCountryId,
                            'city'           => $fbCity,
                            'state'          => $fbState,
                            'state_or_province_code' => $fbState,
                            'pin_code'       => $fbPinCode,
                            'block'          => $fbBlock,
                            'street'         => $fbStreet,
                            'house_number'   => $fbHouse,
                            'floor'          => $fbFloor,
                            'address_detail' => $fbDetail,
                            'address_url'    => $fbUrl,
                        ];
                    }
                }

                $billingRows = [];
                if ($customerInfo) {
                    $cust = $customerInfo;
                    $countryName = '';
                    if (isset($cust['country_id']) && $cust['country_id']) {
                        $cn = App\AdminModel\AdminCountryDescription::where('country_id', $cust['country_id'])->first();
                        if ($cn) $countryName = $cn->country_name;
                    }

                    // 1. Customer Name
                    if (!empty($cust['name'])) {
                        $billingRows[] = '<span class="billing-customer-name">' . e(ucfirst($cust['name'])) . '</span>';
                    }

                    // 2. Phone + Email
                    $contactParts = [];
                    if (!empty($cust['phone'])) {
                        $contactParts[] = '<span class="billing-field"><strong class="billing-label">' . __('web.phone') . ':</strong>&nbsp;<span class="billing-val">' . e($cust['phone']) . '</span></span>';
                    }
                    if (!empty(trim((string)($cust['email'] ?? '')))) {
                        $contactParts[] = '<span class="billing-field"><strong class="billing-label">' . __('web.email') . ':</strong>&nbsp;<span class="billing-val">' . e($cust['email']) . '</span></span>';
                    }
                    if (!empty($contactParts)) {
                        $billingRows[] = implode('<span class="billing-comma">,</span> ', $contactParts);
                    }

                    // 3. Apartment + Street + Floor + House Number
                    $aptVal = !empty($cust['apartment']) ? $cust['apartment'] : (!empty($cust['block']) ? $cust['block'] : null);
                    $streetVal = !empty($cust['street']) ? $cust['street'] : null;
                    $floorVal = !empty($cust['floor']) ? $cust['floor'] : null;
                    $houseVal = !empty($cust['house_number']) ? $cust['house_number'] : null;

                    if (!empty($aptVal)) {
                        $billingRows[] = '<span class="billing-field"><strong class="billing-label">' . __('web.apartment') . ':</strong>&nbsp;<span class="billing-val">' . e($aptVal) . '</span></span>';
                    }
                    if (!empty($streetVal)) {
                        $billingRows[] = '<span class="billing-field"><strong class="billing-label">' . __('web.street') . ':</strong>&nbsp;<span class="billing-val">' . e($streetVal) . '</span></span>';
                    }
                    $subParts = [];
                    if (!empty($floorVal)) {
                        $subParts[] = '<span class="billing-field"><strong class="billing-label">' . __('web.floor') . ':</strong>&nbsp;<span class="billing-val">' . e($floorVal) . '</span></span>';
                    }
                    if (!empty($houseVal)) {
                        $subParts[] = '<span class="billing-field"><strong class="billing-label">' . __('web.house_number') . ':</strong>&nbsp;<span class="billing-val">' . e($houseVal) . '</span></span>';
                    }
                    if (!empty($subParts)) {
                        $billingRows[] = implode('<span class="billing-comma">,</span> ', $subParts);
                    }

                    // 4. Country + City + State
                    $locationParts = [];
                    if (!empty($countryName)) {
                        $locationParts[] = '<span class="billing-field"><strong class="billing-label">' . __('web.country') . ':</strong>&nbsp;<span class="billing-val">' . e($countryName) . '</span></span>';
                    }
                    if (!empty($cust['city'])) {
                        $locationParts[] = '<span class="billing-field"><strong class="billing-label">' . __('web.city') . ':</strong>&nbsp;<span class="billing-val">' . e(ucfirst($cust['city'])) . '</span></span>';
                    }
                    if (!empty($cust['state']) || !empty($cust['state_or_province_code'])) {
                        $stateVal = !empty($cust['state']) ? $cust['state'] : $cust['state_or_province_code'];
                        $locationParts[] = '<span class="billing-field"><strong class="billing-label">' . __('web.state') . ':</strong>&nbsp;<span class="billing-val">' . e($stateVal) . '</span></span>';
                    }
                    if (!empty($locationParts)) {
                        $billingRows[] = implode('<span class="billing-comma">,</span> ', $locationParts);
                    }

                    // 4.1 Pin Code
                    if (!empty($cust['pin_code'])) {
                        $billingRows[] = '<span class="billing-field"><strong class="billing-label">' . __('web.pin_code') . ':</strong>&nbsp;<span class="billing-val">' . e($cust['pin_code']) . '</span></span>';
                    }

                    // 5. Address Detail
                    if (!empty($cust['address_detail'])) {
                        $billingRows[] = [
                            'multiline' => true,
                            'label' => __('web.address_detail') . ':',
                            'value' => $cust['address_detail'],
                            'is_url' => false,
                        ];
                    }

                    // 6. Shipping Location
                    if (!empty($cust['address_url'])) {
                        $billingRows[] = [
                            'multiline' => true,
                            'label' => __('web.shipping_location') . ':',
                            'value' => $cust['address_url'],
                            'is_url' => true,
                        ];
                    }

                    // 7. Note
                    if (!empty($cust['note'])) {
                        $billingRows[] = [
                            'multiline' => true,
                            'label' => __('web.note') . ':',
                            'value' => $cust['note'],
                            'is_url' => false,
                        ];
                    }
                } elseif ($address && $address->is_billing_address == 0 && !empty($address->billing_first_name)) {
                    $billingRows[] = '<span class="billing-customer-name">' . e(ucfirst($address->billing_first_name) . ' ' . ucfirst($address->billing_last_name)) . '</span>';
                    $billingRows[] = Helper::showAddress('my_address', $address, true);
                } elseif ($address) {
                    $billingRows[] = '<span class="billing-customer-name">' . e(ucfirst($address->first_name) . ' ' . ucfirst($address->last_name)) . '</span>';
                    $billingRows[] = Helper::showAddress('my_address', $address);
                }

                // Prepare PO Summary Rows
                $summaryRows = [];
                $gift_wrap = $order->gift_wrap ? $order->gift_wrap : 0;
                $gift_box = $order->gift_box ? $order->gift_box : 0;
                $subtotal = $gift_wrap + $gift_box + $order->order_price;

                // 1. Sub Total
                $summaryRows[] = [
                    'label' => __('web.sub_total'),
                    'value' => Helper::formatNumber($subtotal) . ' ' . $currencyCode,
                    'is_grandtotal' => false,
                ];

                if ($order->delivery_price > 0) {
                    $summaryRows[] = [
                        'label' => __('web.shipping_charges'),
                        'value' => Helper::formatNumber($order->delivery_price) . ' ' . $currencyCode,
                        'is_grandtotal' => false,
                    ];
                }

                if ($order->discount > 0) {
                    $discLabel = __('web.discount') . ' (' . ucfirst($order->discount_type);
                    if ($order->discount_type === 'percentage' && $order->discount > 0) {
                        $discLabel .= ' - ' . $order->discount_per . '%';
                    }
                    $discLabel .= ')';
                    $summaryRows[] = [
                        'label' => $discLabel,
                        'value' => '- ' . Helper::formatNumber($order->discount) . ' ' . $currencyCode,
                        'is_grandtotal' => false,
                    ];
                }

                // Total Amount
                $summaryRows[] = [
                    'label' => __('web.total_amount'),
                    'value' => Helper::formatNumber($order->order_total) . ' ' . $currencyCode,
                    'is_grandtotal' => true,
                ];

                if ($order->custom_order_type === "purchase_order") {
                    $calc = \App\Services\PaymentCalculationService::calculateOrderPayments($order);
                    $paidAmount = $calc['paid_amount'];
                    $advanceDisplay = ($paidAmount > 0) ? $paidAmount : (float)($order->paid_amount ?? 0);
                    $pendingAmount = max(0.0, round((float)$order->order_total - $advanceDisplay, 3));

                    if ($advanceDisplay > 0) {
                        $summaryRows[] = [
                            'label' => __('admin.advance_payment'),
                            'value' => '- ' . Helper::formatNumber($advanceDisplay) . ' ' . $currencyCode,
                            'is_grandtotal' => false,
                        ];
                    }
                    $summaryRows[] = [
                        'label' => __('admin.pending_amount'),
                        'value' => Helper::formatNumber($pendingAmount) . ' ' . $currencyCode,
                        'is_grandtotal' => false,
                    ];
                }
            @endphp

            <div class="order-page-content-wrapper">
                <div class="billing-summary-section">
                    {{-- Left Column: Billing Details --}}
                    <div class="billing-column">
                    <div class="column-heading">
                        <h4 class="section-title">{{ __('web.shipping_details') }}</h4>
                    </div>
                    <div class="column-body">
                        @foreach($billingRows as $bRow)
                            <div class="billing-row-item">
                                @if(is_array($bRow) && !empty($bRow['multiline']))
                                    <div class="billing-row-multiline">
                                        <strong class="billing-label">{{ $bRow['label'] }}</strong>
                                        <span class="billing-val {{ $bRow['is_url'] ? 'billing-val-url' : '' }}">{{ $bRow['value'] }}</span>
                                    </div>
                                @else
                                    <div class="billing-row-inline">{!! $bRow !!}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Center Column: One Continuous Vertical Divider --}}
                <div class="divider-column">
                    <div class="grid-divider-line"></div>
                </div>

                {{-- Right Column: PO Summary --}}
                <div class="summary-column">
                    <div class="column-heading">
                        <h4 class="section-title">{{ __('web.po_summary') }} <span>({{ count($orderDetail) }} {{ __('web.items') }})</span></h4>
                    </div>
                    <div class="column-body">
                        @foreach($summaryRows as $sRow)
                            <div class="summary-row-item {{ $sRow['is_grandtotal'] ? 'grandtotal' : '' }}">
                                <div class="summary-label">{{ $sRow['label'] }}</div>
                                <div class="summary-value"><span class="price-amount">{{ $sRow['value'] }}</span></div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

                    <div class="page-actions order-page-actions">
                        <a href="{{ route('web.checkout.payment_reject', ['token' => $paymentLink->payment_request_id]) }}" 
                        class="btn btn-danger" 
                        onclick="return confirm('{{__('web.are_you_sure_you_want_to_reject_this_order')}}');"
                        style="padding: 12px 40px; font-size: 16px;">
                            {{__('web.reject_order')}}
                        </a>

                        <a href="{{ $paymentLink->payment_link }}" 
                        class="btn btn-success" 
                        style="padding: 12px 40px; font-size: 16px;"
                        onclick="markPaymentAttempt()">
                            {{__('web.pay_now')}}
                        </a>
                    </div>

            <div class="bank-transfer-box order-page-bank-box">
                <p class="bank-transfer-title text-uppercase">Having trouble with the link? Pay via Bank Transfer:</p>
                <table>
                    <tr>
                        <td class="bank-label">Bank Name:</td>
                        <td class="bank-value">Burgan Bank</td>
                    </tr>
                    <tr>
                        <td class="bank-label">Account Name:</td>
                        <td class="bank-value">Reehana General Trading and Contracting Co.</td>
                    </tr>
                    <tr>
                        <td class="bank-label">Account Number:</td>
                        <td class="bank-value">1460171196</td>
                    </tr>
                    <tr>
                        <td class="bank-label">IBAN:</td>
                        <td class="bank-value">KW28BRGN0000000000001460171196</td>
                    </tr>
                </table>
                <p class="bank-note">* Please share the transfer receipt via WhatsApp or Email once completed.</p>
            </div>
                </div>
                </div>
            </div>
        </section>
    </div>
    <!--Modal Ex: Forgot Password-->
    <!--Header-->
    <!--Footer Scripts-->
    @include('web/layout/footer_scripts')
    
    <script>
    // Mark that user clicked Pay Now
    function markPaymentAttempt() {
        sessionStorage.setItem('paymentAttempted', 'true');
        sessionStorage.setItem('paymentAttemptTime', Date.now());
    }
    
    // Auto-refresh when user returns from payment gateway
    window.addEventListener('focus', function() {
        // Check if payment was attempted
        if (sessionStorage.getItem('paymentAttempted') === 'true') {
            var attemptTime = parseInt(sessionStorage.getItem('paymentAttemptTime'));
            var currentTime = Date.now();
            
            // If more than 30 milliseconds have passed since clicking Pay Now, refresh the page
            if (currentTime - attemptTime > 30) {
                sessionStorage.removeItem('paymentAttempted');
                sessionStorage.removeItem('paymentAttemptTime');
                window.location.reload();
            }
        }
    });
    
    // Clear flags when page loads
    window.addEventListener('load', function() {
        // Clear old flags after page loads successfully
        setTimeout(function() {
            sessionStorage.removeItem('paymentAttempted');
            sessionStorage.removeItem('paymentAttemptTime');
        }, 1000);
    });
    </script>
</body>

</html>
