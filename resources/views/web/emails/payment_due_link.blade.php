<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Payment Request</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f6f6f6;
            -webkit-print-color-adjust: exact;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 35px;
            background: #ffffff;
            border: 1px solid #e5e5e5;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #000000;
            text-transform: uppercase;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            margin-top: 30px;
            margin-bottom: 15px;
            letter-spacing: 0.5px;
        }
        
        /* Header Layout: Logo Left, Address Center, Info Right */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            border-bottom: 1px solid #eeeeee;
            padding-bottom: 20px;
        }
        .header-table td {
            vertical-align: top;
        }
        .logo-cell {
            width: 32%;
        }
        .center-info-cell {
            width: 36%;
            text-align: left;
            padding-left: 15px;
        }
        .right-info-cell {
            width: 32%;
            text-align: right;
        }

        .company-name {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 6px;
            color: #111;
        }
        .company-details {
            font-size: 11px;
            line-height: 1.5;
            color: #555;
        }

        .meta-line {
            margin-bottom: 6px;
            line-height: 1.4;
            white-space: nowrap;
        }
        .meta-label {
            font-size: 12px;
            font-weight: bold;
            color: #111;
            letter-spacing: 0.3px;
        }
        .meta-value {
            font-size: 13px;
            font-weight: 500;
            color: #222;
            margin-left: 4px;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 20px;
        }
        .items-table th {
            border-top: 1px solid #ccc;
            border-bottom: 1px solid #ccc;
            padding: 8px 10px;
            text-transform: uppercase;
            color: #555;
            font-weight: bold;
            font-size: 11px;
            background-color: #fafafa;
        }
        .items-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        .item-main {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 4px;
            color: #111;
        }
        .item-sub {
            color: #666;
            font-size: 11px;
            line-height: 1.4;
        }

        /* 2-Column Split: Shipping Details (Left) + PO Summary (Right) */
        .split-section-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            margin-bottom: 25px;
        }
        .split-section-table td {
            vertical-align: top;
        }
        .split-col-left {
            width: 48%;
        }
        .split-col-divider {
            width: 4%;
            text-align: center;
        }
        .split-col-right {
            width: 48%;
        }
        .vertical-divider-line {
            width: 1px;
            background-color: #eeeeee;
            height: 100%;
            margin: 0 auto;
            min-height: 150px;
        }

        .col-heading {
            font-size: 14px;
            font-weight: bold;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            margin-bottom: 0px;
        }
        .col-heading span {
            font-size: 12px;
            font-weight: normal;
            color: #777;
        }

        .detail-row {
            padding: 8px 0;
            border-bottom: 1px solid #eeeeee;
            font-size: 12px;
            line-height: 1.4;
            color: #555;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 8px 0;
            font-size: 12px;
            line-height: 1.4;
            border-bottom: 1px solid #eeeeee;
        }
        .summary-table tr:last-child td {
            border-bottom: none;
        }
        .summary-table .summary-label {
            color: #555;
            text-align: left;
        }
        .summary-table .summary-value {
            text-align: right;
            font-weight: 600;
            white-space: nowrap;
            color: #222;
        }
        .summary-table .grandtotal td {
            font-weight: bold;
            color: #000;
        }

        /* Pay Button */
        .pay-btn-container {
            text-align: center;
            margin: 25px 0;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 4px;
            border: 1px solid #eee;
        }
        .pay-btn {
            background-color: #000000; 
            color: #ffffff !important; 
            padding: 12px 30px; 
            border-radius: 4px; 
            text-decoration: none; 
            font-weight: bold; 
            font-size: 15px; 
            display: inline-block;
        }

        /* Bank Transfer Box */
        .bank-transfer-box {
            margin-top: 25px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px dashed #ccc;
            border-radius: 4px;
            font-size: 12px;
        }

        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
                max-width: 100% !important;
                padding: 15px 10px !important;
                box-sizing: border-box !important;
            }
            .header-table {
                width: 100% !important;
            }
            .right-info-cell {
                text-align: right !important;
            }
            .right-info-cell .meta-line {
                text-align: right !important;
            }
            .summary-table {
                width: 100% !important;
                max-width: 320px !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
            $targetOrder = isset($customOrder) && $customOrder ? $customOrder : ($order ?? null);
            
            if (empty($regularOrder) && !empty($targetOrder) && $targetOrder->order_type !== 'custom') {
                $regularOrder = $targetOrder;
            } elseif (empty($regularOrder) && !empty($targetOrder) && !empty($targetOrder->parent_id)) {
                $regularOrder = \App\UserModel\Order::find($targetOrder->parent_id);
            }
            
            // Setup Currency
            $currencyCode = 'KWD';
            if (isset($currency) && is_string($currency)) {
                $currencyCode = $currency;
            } elseif ($targetOrder && $targetOrder->currency_code) {
                $currencyCode = $targetOrder->currency_code;
            } else {
                $cObj = Helper::getDefaultCurrency();
                $currencyCode = $cObj ? $cObj->code : config('custom.currency');
            }

            // Order-level amounts for PO Summary
            $totalAmount = $targetOrder ? (float)$targetOrder->order_total : 0;
            $advancePaid = $targetOrder ? (float)$targetOrder->paid_amount : 0;
            $pendingAmount = $targetOrder ? max(0.0, round($totalAmount - $advancePaid, 3)) : 0;
            
            $docPrefix = ($targetOrder && ($targetOrder->custom_order_type ?? '') === 'quotation') ? 'QO' : 'PO';
            $poNumber = $targetOrder && $targetOrder->order_type == "custom" ? $targetOrder->id : '' ;
            $orderDate = $targetOrder ? date('d M Y h:i A', strtotime($targetOrder->created_at)) : date('d M Y h:i A');
            $paymentMethod = $targetOrder ? Helper::getPaymentMethodByID($targetOrder->payment_method, 1) : '';
        ?>

        <!-- Header: Logo Left, Address Center, Info Right -->
        <table class="header-table" width="100%" style="width: 100%; border-collapse: collapse; margin-bottom: 25px; border-bottom: 1px solid #eeeeee; padding-bottom: 20px;">
            <tr>
                <td class="logo-cell" style="width: 28%; vertical-align: top;">
                    <img src="https://reehana.com/front/img/Rehana-Logo-HD-Left.png" width="180" alt="REEHANA" style="max-width: 180px; width: 100%; height: auto; display: block;" onerror="this.onerror=null;this.src='https://reehana.com/front/img/Rehana-Logo-HD-Left.png'">
                </td>
                <td class="center-info-cell" style="width: 32%; text-align: left; padding-left: 15px; vertical-align: top;">
                    <div class="company-name">Reehana General Trading &amp; Contracting Co.</div>
                    <div class="company-details">
                        Salmiya, Salem Al Mubarak Street<br>
                        Mariam Center<br>
                        Floor 07, office 37<br>
                        25711588
                    </div>
                </td>
                <td class="right-info-cell" align="right" style="width: 40%; text-align: right; vertical-align: top;">
                    @if(isset($regularOrder) && $regularOrder)
                    <div class="meta-line" style="text-align: right; margin-bottom: 6px; line-height: 1.4; white-space: nowrap;">
                        <span class="meta-label">Order Ref:</span>
                        <span class="meta-value">#{{ $regularOrder->id }}</span>
                    </div>
                    @endif
                    @if($poNumber)
                    <div class="meta-line" style="text-align: right; margin-bottom: 6px; line-height: 1.4; white-space: nowrap;">
                        <span class="meta-label">{{ $docPrefix }}</span>
                        <span class="meta-value">#{{ $poNumber }}</span>
                    </div>
                    @endif
                    @if(!empty($paymentMethod))
                    <div class="meta-line" style="text-align: right; margin-bottom: 6px; line-height: 1.4; white-space: nowrap;">
                        <span class="meta-label">Payment Method:</span>
                        <span class="meta-value">{{ $paymentMethod }}</span>
                    </div>
                    @endif
                    <div class="meta-line" style="text-align: right; margin-bottom: 6px; line-height: 1.4; white-space: nowrap;">
                        <span class="meta-label">Date &amp; Time:</span>
                        <span class="meta-value">{{ $orderDate }}</span>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Message & Payment Links -->
        
<!-- Message & Separate Payment Links -->
<div class="pay-btn-container">

    <p style="margin: 0 0 10px 0; font-size: 14px;">
        Dear <strong>{{ $customerName ?? 'Customer' }}</strong>,
    </p>

    <p style="margin: 0 0 18px 0; color: #555; font-size: 13px;">
        We have processed your order(s). Please review the details below.
        To finalize your purchase, kindly use the respective payment button.
    </p>

    {{-- REGULAR ORDER PAYMENT --}}
    @if(
        !empty($regularOrder) &&
        !empty($regularPaymentLink) &&
        $regularPaymentLinkModel
    )
        <div style="margin-bottom: 15px;">

            <p style="font-size: 13px; font-weight: bold; margin-bottom: 8px;">
                Regular Order #{{ $regularOrder->id }}
            </p>

            <a href="{{ $regularPaymentLink }}"
               target="_blank"
               class="pay-btn">
                PAY {{ $currencyCode }}
                {{ number_format((float)$regularPaymentLinkModel->amount, 3) }}
            </a>

        </div>
    @endif

    {{-- CUSTOMIZED ORDER PAYMENT --}}
    @if(
        !empty($customOrder) &&
        !empty($customPaymentLink) &&
        $customPaymentLinkModel && empty($regularOrder)
    )
        <div style="margin-top: 15px;">

            <p style="font-size: 13px; font-weight: bold; margin-bottom: 8px;">
                Customized Order #{{ $customOrder->id }}
            </p>

            <a href="{{ $customPaymentLink }}"
               target="_blank"
               class="pay-btn">
                PAY {{ $currencyCode }}
                {{ number_format((float)$customPaymentLinkModel->amount, 3) }}
            </a>

        </div>
    @endif

</div>



        <!-- REGULAR ORDER SECTION (If applicable) -->
        @if(isset($regularOrder) && $regularOrder)
        <?php 
            $regItems = \App\UserModel\OrderDetail::where('order_id', $regularOrder->id)->get(); 
        ?>
        <div class="section-title">Order Ref: #{{ $regularOrder->id }}</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 45%; text-align: left;">ITEM</th>
                    <th style="width: 15%; text-align: left;">DETAILS</th>
                    <th style="width: 15%; text-align: center;">PRICE</th>
                    <th style="width: 10%; text-align: center;">QTY</th>
                    <th style="width: 15%; text-align: center; white-space: nowrap;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($regItems as $item)
                <tr>
                    <td style="vertical-align: top;">
                        <div class="item-main">{{ $item->product_name ?? ($item->getProduct(1) ? $item->getProduct(1)->products_name : 'Item') }}</div>
                        @if($item->is_monogram)
                        <?php
                            $monogramList = \App\UserModel\OrderMonogramDetail::where('order_detail_id', $item->id)->get();
                        ?>
                        @if($monogramList && count($monogramList) > 0)
                            @foreach($monogramList as $mKey => $mVal)
                            <?php
                                $font = \App\Helpers\Helper::getMonogramStyle($mVal->font);
                                $initials = \App\Helpers\Helper::getInitials($mVal->initials_count, $mVal->left_text, $mVal->center_text, $mVal->right_text, $mVal->text4);
                                $color = \App\Helpers\Helper::getMonogramColor($mVal->monogram_color_id);
                                $placement = \App\Helpers\Helper::getPlacement($mVal->placement);
                                $fontImg = $font ? ($font->style_image ?? $font->style_image_svg ?? '') : ($mVal->font_style_image ?? '');
                                $fontUrl = $fontImg ? asset(Storage::url($fontImg)) : '';
                                $colorName = $color ? $color->color_name : ($mVal->monogram_color ?? '');
                                $colorHash = $color ? $color->color_hash : ($mVal->monogram_color_hash ?? '');
                                $placeDesc = $placement ? ($placement->placement_desc ?: $placement->placement_name) : ($mVal->placement_desc ?: ($mVal->placement_name ?: $mVal->placement));
                                $monoPrice = (float)($mVal->monogram_price ?? \App\Helpers\Helper::getMonogramPrice());
                                if ($regularOrder && $regularOrder->currency_rate) {
                                    $monoPrice = $monoPrice * $regularOrder->currency_rate;
                                }
                            ?>
                            <table style="width: 100%; margin-top: 8px; border: 1px solid #e0dbd3; border-radius: 4px; background-color: #faf8f5; border-collapse: collapse; font-family: 'Futura Bk BT', Arial, sans-serif;">
                                <tr>
                                    <td colspan="4" style="padding: 6px 8px; font-size: 11px; font-weight: bold; color: #333; border-bottom: 1px solid #eee8e0;">
                                        @if($item->is_same == 1)
                                            SELECTED MONOGRAM: Applied same to all quantities
                                        @else
                                            SELECTED MONOGRAM: #{{ $mKey + 1 }}
                                        @endif
                                        @if($monoPrice > 0)
                                            <span style="color: #666; font-weight: normal; margin-left: 5px;">(+{{ Helper::formatNumber($monoPrice) }} {{ $currencyCode }})</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td style="width: 25%; text-align: center; color: #888; font-size: 10px; padding: 4px 2px 2px 2px; border: none;">STYLE</td>
                                    <td style="width: 25%; text-align: center; color: #888; font-size: 10px; padding: 4px 2px 2px 2px; border: none;">INITIALS</td>
                                    <td style="width: 25%; text-align: center; color: #888; font-size: 10px; padding: 4px 2px 2px 2px; border: none;">COLOR</td>
                                    <td style="width: 25%; text-align: center; color: #888; font-size: 10px; padding: 4px 2px 2px 2px; border: none;">PLACEMENT</td>
                                </tr>
                                <tr>
                                    <td style="text-align: center; vertical-align: middle; padding: 2px 2px 6px 2px; border: none;">
                                        @if($fontUrl)
                                            <img src="{{ $fontUrl }}" alt="Font" style="max-height: 24px; max-width: 40px; display: inline-block; vertical-align: middle;">
                                        @else
                                            <span style="font-weight: bold; color: #000; font-size: 11px;">{{ $font ? $font->style_name : ($mVal->font_style_name ?: '-') }}</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; font-weight: bold; color: #000; font-size: 11px; padding: 2px 2px 6px 2px; border: none;">
                                        {{ $initials ?: '-' }}
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; padding: 2px 2px 6px 2px; border: none; font-size: 11px; color: #000;">
                                        @if($colorHash)
                                            <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background-color: {{ $colorHash }}; border: 1px solid #ccc; vertical-align: middle; margin-right: 3px;"></span>
                                        @endif
                                        {{ $colorName ?: '-' }}
                                    </td>
                                    <td style="text-align: center; vertical-align: middle; padding: 2px 2px 6px 2px; border: none; font-size: 11px; color: #000;">
                                        {{ $placeDesc ?: '-' }}
                                    </td>
                                </tr>
                                @if(!empty($mVal->monogram_note))
                                <tr>
                                    <td colspan="4" style="padding: 4px 8px; font-size: 10px; color: #555; border-top: 1px dashed #e0dbd3;">
                                        <strong>Comment:</strong> {{ $mVal->monogram_note }}
                                    </td>
                                </tr>
                                @endif
                            </table>
                            @endforeach
                        @endif
                        @endif
                        @if(!empty($item->note))
                            <div style="margin-top: 5px; font-size: 11px; color: #666;">
                                <strong>Note:</strong> {{ $item->note }}
                            </div>
                        @endif
                    </td>
                    <td style="vertical-align: top;">
                         @if($item->size_id) <div class="item-sub">Size: {{ \App\Helpers\Helper::getSize($item->size_id, 1)->size_title ?? '' }}</div> @endif
                         @if($item->color_id) <div class="item-sub">Color: {{ \App\Helpers\Helper::getColorName($item->color_id, 1)->color_title ?? '' }}</div> @endif
                    </td>
                    <td style="text-align: center; white-space: nowrap; vertical-align: top;">{{ number_format($item->product_price, 3) }} {{ $currencyCode }}</td>
                    <td style="text-align: center; vertical-align: top;">{{ $item->quantity }}</td>
                    <td style="text-align: center; white-space: nowrap; font-weight: bold; vertical-align: top;">{{ number_format($item->total_price, 3) }} {{ $currencyCode }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <?php
        $gift_wrap = $regularOrder->gift_wrap ? $regularOrder->gift_wrap : 0;
        $gift_box = $regularOrder->gift_box ? $regularOrder->gift_box : 0;
        $subtotal = $regularOrder->order_price + $gift_wrap + $gift_box;
        ?>

        @if($regularOrder->is_gift == 1 || $regularOrder->is_gift_box == 1)
        <table class="split-section-table" style="width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 15px;">
            @if($regularOrder->is_gift == 1 )
            <tr style="border-bottom: 1px solid #eee8e0;">
                <td style="padding: 10px; vertical-align: top;">
                    <div style="display: flex; align-items: flex-start;">
                        <img  src="{{asset('front/img/giftwrap.png')}}" width="90" style="margin-right: 10px; display: inline-block; width: 90px;
                              height: 90px;">
                        <div style="display: inline-block; line-height: 1.5em;">
                            <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.gift_wrap')}}</div>
                            <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.quantity')}}: 1</div>
                            <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; margin-bottom: 15px;">{{__('web.price')}}: {{ Helper::formatNumber($regularOrder->gift_wrap ?: 0) }}  {{$currencyCode}}</div>
                            @if($regularOrder->gift_title)
                            <div style="font-family: 'Futura Bk BT'; font-size: 15px; color: #000">{{__('web.title')}}:<br>{{$regularOrder->gift_title}}</div>
                            @endif
                            @if($regularOrder->gift_message)
                            <div style="font-family: 'Futura Bk BT'; font-size: 15px; color: #000">{{__('web.message')}}:<br>{{$regularOrder->gift_message}}</div>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
            @endif

            @if($regularOrder->is_gift_box == 1)
            <?php
            $settingObj = \App\Helpers\Helper::getSetting();
            $giftBoxImageSetting = $settingObj->firstWhere('setting_key', 'Gift Box Image');
            $giftBoxImageUrl = $giftBoxImageSetting && $giftBoxImageSetting->setting_val
                ? asset(Storage::url($giftBoxImageSetting->setting_val))
                : asset('front/img/giftwrap.png');
            ?>
            <tr style="border-bottom: 1px solid #eee8e0;">
                <td style="padding: 10px; vertical-align: top;">
                    <div style="display: flex; align-items: flex-start;">
                        <img src="{{$giftBoxImageUrl}}" width="90" style="margin-right: 10px; display: inline-block; width: 90px; height: 90px;">
                        <div style="display: inline-block; line-height: 1.5em;">
                            <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.gift_box')}}</div>
                            <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.quantity')}}: 1</div>
                            <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; margin-bottom: 15px;">{{__('web.price')}}: {{ Helper::formatNumber($regularOrder->gift_box ?: 0) }}  {{$currencyCode}}</div>
                            @if($regularOrder->gift_box_title)
                            <div style="font-family: 'Futura Bk BT'; font-size: 15px; color: #000">{{__('web.title')}}:<br>{{$regularOrder->gift_box_title}}</div>
                            @endif
                            @if($regularOrder->gift_box_message)
                            <div style="font-family: 'Futura Bk BT'; font-size: 15px; color: #000">{{__('web.message')}}:<br>{{$regularOrder->gift_box_message}}</div>
                            @endif
                        </div>
                    </div>
                </td>
            </tr>
            @endif
        </table>
        @endif

        {{-- REGULAR ORDER SUMMARY (Aligned to Right with no big gap) --}}
        <table class="summary-table" style="width: 100%; max-width: 320px; margin-left: auto; margin-right: 0; margin-top: 15px; margin-bottom: 25px; border-collapse: collapse;" align="right">
            <tr>
                <td class="summary-label" style="padding: 8px 10px; text-align: left; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 13px; color: #555; border-bottom: 1px solid #eeeeee;">
                    {{__('web.subtotal')}}
                </td>
                <td class="summary-value" style="padding: 8px 10px; text-align: right; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 13px; font-weight: 600; color: #222; white-space: nowrap; border-bottom: 1px solid #eeeeee;">
                    {{ Helper::formatNumber($subtotal)}} {{$currencyCode}}
                </td>
            </tr>
            <tr>
                <td class="summary-label" style="padding: 8px 10px; text-align: left; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 13px; color: #555; border-bottom: 1px solid #eeeeee;">
                    {{__('web.shipping_charges')}}
                </td>
                <td class="summary-value" style="padding: 8px 10px; text-align: right; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 13px; font-weight: 600; color: #222; white-space: nowrap; border-bottom: 1px solid #eeeeee;">
                    {{Helper::formatNumber($regularOrder->delivery_price)}} {{$currencyCode}}
                </td>
            </tr>
            @if($regularOrder->coupon_discount_amount)
            <tr>
                <td class="summary-label" style="padding: 8px 10px; text-align: left; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 13px; color: #555; border-bottom: 1px solid #eeeeee;">
                    {{__('web.discount_code')}}: {{$regularOrder->coupon_code}}
                </td>
                <td class="summary-value" style="padding: 8px 10px; text-align: right; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 13px; font-weight: 600; color: #222; white-space: nowrap; border-bottom: 1px solid #eeeeee;">
                    - {{Helper::formatNumber($regularOrder->coupon_discount_amount)}} {{$currencyCode}}
                </td>
            </tr>
            @endif
            <tr class="grandtotal">
                <td class="summary-label" style="padding: 10px; text-align: left; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 14px; font-weight: bold; color: #000; border-top: 1px solid #111;">
                    Total Amount
                </td>
                <td class="summary-value" style="padding: 10px; text-align: right; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 14px; font-weight: bold; color: #000; white-space: nowrap; border-top: 1px solid #111;">
                    {{Helper::formatNumber($regularOrder->order_total)}} {{$currencyCode}}
                </td>
            </tr>
        </table>
        <div style="clear: both;"></div>
        @endif

        <!-- CUSTOM ORDER SECTION -->
        @if($targetOrder && $targetOrder->order_type == "custom")
        <?php 
            $customDetails = json_decode($targetOrder->custom_order_details, true);
            if (!is_array($customDetails)) {
                $customDetails = [];
            }
            $cItems = $customDetails['items'] ?? [];
            
            $dbItems = method_exists($targetOrder, 'getOrderDetail') ? $targetOrder->getOrderDetail(true) : [];
            $hasDbItems = count($dbItems) > 0;
            
            // Detect dynamic columns
            $showColor = false;
            $showSize  = false;
            $showItemCode = false;
            
            if ($hasDbItems) {
                foreach ($dbItems as $r) {
                    $attrs = !empty($r->custom_attributes) ? json_decode($r->custom_attributes, true) : [];
                    if (!empty($attrs['color'])) $showColor = true;
                    if (!empty($attrs['size'])) $showSize = true;
                    if (!empty($attrs['item_code'])) $showItemCode = true;
                }
            } else {
                foreach ($cItems as $item) {
                    if (!empty($item['color'])) $showColor = true;
                    if (!empty($item['size'])) $showSize = true;
                    if (!empty($item['item_code']) || !empty($item['sku'])) $showItemCode = true;
                }
            }
        ?>
        <div class="section-title">CUSTOMIZED ITEMS</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 10%; text-align: left; padding-left: 10px;">IMAGE</th>
                    <th style="width: {{ ($showColor || $showSize || $showItemCode) ? '32%' : '45%' }}; text-align: left;">ITEM &amp; DESCRIPTION</th>
                    @if($showItemCode)<th style="width: 12%; text-align: center; white-space: nowrap;">BARCODE</th>@endif
                    @if($showColor)<th style="width: 10%; text-align: center;">COLOR</th>@endif
                    @if($showSize)<th style="width: 10%; text-align: center;">SIZE</th>@endif
                    <th style="width: 15%; text-align: center;">PRICE</th>
                    <th style="width: 8%; text-align: center;">QTY</th>
                    <th style="width: 15%; text-align: center; white-space: nowrap;">TOTAL PRICE</th>
                </tr>
            </thead>
            <tbody>
                @if($hasDbItems)
                    @foreach($dbItems as $recordIndex => $record)
                    <?php
                        $customAttributes = !empty($record->custom_attributes) ? json_decode($record->custom_attributes, true) : [];
                        if (!is_array($customAttributes)) $customAttributes = [];
                        
                        $productName = Helper::formatCustomizedTitle(
                            $record->product_name ?: ($customAttributes['item_code'] ?? 'Custom Item')
                        );
                        $itemImage = $customAttributes['image'] ?? ($cItems[$recordIndex]['image'] ?? null);
                        $itemImage = $itemImage ? preg_replace('/^public\//', '', $itemImage) : null;
                        $imageUrl = $itemImage ? asset(Storage::url($itemImage)) : asset(Storage::url('default.png'));
                        
                        $unit = (float)$record->product_price;
                        $qty = (int)$record->quantity;
                        $total = (float)$record->total_price;
                        $desc = $customAttributes['description'] ?? ($cItems[$recordIndex]['description'] ?? '');
                    ?>
                    <tr>
                        <td style="text-align: left; vertical-align: top; padding-left: 10px;">
                            <img src="{{ $imageUrl }}" alt="Thumbnail" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px; display: block;" onerror="this.onerror=null;this.src='{{ asset(Storage::url('default.png')) }}'">
                        </td>
                        <td>
                            <div class="item-main">{{ $productName }}</div>
                            @if(!empty($desc))
                                <div class="item-sub">{{ Helper::formatCustomizedDescription($desc) }}</div>
                            @endif
                        </td>
                        @if($showItemCode)
                            <td style="text-align: center; font-size: 11px; color: #555;">{{ $customAttributes['item_code'] ?? '-' }}</td>
                        @endif
                        @if($showColor)
                            <td style="text-align: center; font-size: 11px; color: #555;">{{ $customAttributes['color'] ?? '-' }}</td>
                        @endif
                        @if($showSize)
                            <td style="text-align: center; font-size: 11px; color: #555;">{{ $customAttributes['size'] ?? '-' }}</td>
                        @endif
                        <td style="text-align: center; white-space: nowrap;">{{ number_format($unit, 3) }} {{ $currencyCode }}</td>
                        <td style="text-align: center;">{{ $qty }}</td>
                        <td style="text-align: center; white-space: nowrap; font-weight: bold;">{{ number_format($total, 3) }} {{ $currencyCode }}</td>
                    </tr>
                    @endforeach
                @elseif(!empty($cItems))
                    @foreach($cItems as $item)
                    <?php
                        $qty = isset($item['quantity']) ? (int)$item['quantity'] : 1;
                        $unit = isset($item['unit_price']) ? (float)$item['unit_price'] : (float)($item['price'] ?? 0); 
                        $total = isset($item['total']) ? (float)$item['total'] : ($unit * $qty);
                        
                        $itemImage = $item['image'] ?? null;
                        $itemImage = $itemImage ? preg_replace('/^public\//', '', $itemImage) : null;
                        $imageUrl = $itemImage ? asset(Storage::url($itemImage)) : asset(Storage::url('default.png'));
                        
                        $productName = Helper::formatCustomizedTitle($item['product_title'] ?? $item['description'] ?? 'Custom Item');
                        $desc = $item['description2'] ?? ($item['description'] ?? '');
                    ?>
                    <tr>
                        <td style="text-align: left; vertical-align: top; padding-left: 10px;">
                            <img src="{{ $imageUrl }}" alt="Thumbnail" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid #ddd; border-radius: 4px; display: block;" onerror="this.onerror=null;this.src='{{ asset(Storage::url('default.png')) }}'">
                        </td>
                        <td>
                            <div class="item-main">{{ $productName }}</div>
                            @if(!empty($desc))
                                <div class="item-sub">{{ Helper::formatCustomizedDescription($desc) }}</div>
                            @endif
                        </td>
                        @if($showItemCode)
                            <td style="text-align: center; font-size: 11px; color: #555;">{{ $item['item_code'] ?? ($item['sku'] ?? '-') }}</td>
                        @endif
                        @if($showColor)
                            <td style="text-align: center; font-size: 11px; color: #555;">{{ $item['color'] ?? '-' }}</td>
                        @endif
                        @if($showSize)
                            <td style="text-align: center; font-size: 11px; color: #555;">{{ $item['size'] ?? '-' }}</td>
                        @endif
                        <td style="text-align: center; white-space: nowrap;">{{ number_format($unit, 3) }} {{ $currencyCode }}</td>
                        <td style="text-align: center;">{{ $qty }}</td>
                        <td style="text-align: center; white-space: nowrap; font-weight: bold;">{{ number_format($total, 3) }} {{ $currencyCode }}</td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <!-- 2-COLUMN SECTION: Left = SHIPPING DETAILS, Right = PO SUMMARY -->
        <?php
            $address = $targetOrder->getUserAddress();
            $customerInfo = $customDetails['customer'] ?? null;
            
            // Build customer details - EXACT same format and row separation as print summary
            $billingRows = [];
            if ($customerInfo) {
                $cust = $customerInfo;
                $countryName = '';
                if (!empty($cust['country_id'])) {
                    $cn = App\AdminModel\AdminCountryDescription::where('country_id', $cust['country_id'])->first();
                    if ($cn) $countryName = $cn->country_name;
                }
                
                // 1. Customer Name
                if (!empty($cust['name'])) {
                    $billingRows[] = '<strong>' . e(ucfirst($cust['name'])) . '</strong>';
                }
                
                // 2. Phone + Email
                $contactParts = [];
                if (!empty($cust['phone'])) {
                    $contactParts[] = '<strong>' . __('web.phone') . ':</strong> ' . e($cust['phone']);
                }
                if (!empty(trim((string)($cust['email'] ?? '')))) {
                    $contactParts[] = '<strong>' . __('web.email') . ':</strong> ' . e($cust['email']);
                }
                if (!empty($contactParts)) {
                    $billingRows[] = implode(', ', $contactParts);
                }
                
                // 3. Apartment (separate row)
                $aptVal = !empty($cust['apartment']) ? $cust['apartment'] : (!empty($cust['block']) ? $cust['block'] : null);
                if (!empty($aptVal)) {
                    $billingRows[] = '<strong>' . __('web.apartment') . ':</strong> ' . e($aptVal);
                }
                
                // 3.1 Street (separate row)
                $streetVal = !empty($cust['street']) ? $cust['street'] : null;
                if (!empty($streetVal)) {
                    $billingRows[] = '<strong>' . __('web.street') . ':</strong> ' . e($streetVal);
                }
                
                // 4. Floor + House Number (separate row)
                $floorVal = !empty($cust['floor']) ? $cust['floor'] : null;
                $houseVal = !empty($cust['house_number']) ? $cust['house_number'] : null;
                $subParts = [];
                if (!empty($floorVal)) {
                    $subParts[] = '<strong>' . __('web.floor') . ':</strong> ' . e($floorVal);
                }
                if (!empty($houseVal)) {
                    $subParts[] = '<strong>' . __('web.house_number') . ':</strong> ' . e($houseVal);
                }
                if (!empty($subParts)) {
                    $billingRows[] = implode(', ', $subParts);
                }
                
                // 5. Country + City
                $locationParts = [];
                if (!empty($countryName)) {
                    $locationParts[] = '<strong>' . __('web.country') . ':</strong> ' . e($countryName);
                }
                if (!empty($cust['city'])) {
                    $locationParts[] = '<strong>' . __('web.city') . ':</strong> ' . e(ucfirst($cust['city']));
                }
                if (!empty($cust['state']) || !empty($cust['state_or_province_code'])) {
                    $stateVal = !empty($cust['state']) ? $cust['state'] : $cust['state_or_province_code'];
                    $locationParts[] = '<strong>' . __('web.state') . ':</strong> ' . e($stateVal);
                }
                if (!empty($locationParts)) {
                    $billingRows[] = implode(', ', $locationParts);
                }
                
                // 5.1 Pin Code
                if (!empty($cust['pin_code'])) {
                    $billingRows[] = '<strong>' . __('web.pin_code') . ':</strong> ' . e($cust['pin_code']);
                }
                
                // 6. Address Detail
                if (!empty($cust['address_detail'])) {
                    $billingRows[] = '<strong>' . __('web.address_detail') . ':</strong> ' . e($cust['address_detail']);
                }
                // 7. Shipping Location
                if (!empty($cust['address_url'])) {
                    $billingRows[] = '<strong>' . __('web.shipping_location') . ':</strong> <a href="' . e($cust['address_url']) . '" target="_blank" style="color: #0066cc; word-break: break-all;">' . e($cust['address_url']) . '</a>';
                }
                // 8. Note
                if (!empty($cust['note'])) {
                    $billingRows[] = '<strong>' . __('web.note') . ':</strong> ' . e($cust['note']);
                }
            } elseif ($address) {
                // Determine billing vs shipping
                $useBilling = ($address->is_billing_address == 0 && !empty($address->billing_first_name));
                
                $cName = $useBilling 
                    ? ucfirst($address->billing_first_name) . ' ' . ucfirst($address->billing_last_name)
                    : ucfirst($address->first_name) . ' ' . ucfirst($address->last_name);
                if (!empty(trim($cName))) {
                    $billingRows[] = '<strong>' . e($cName) . '</strong>';
                }
                
                // Phone + Email
                $cPhone = $useBilling ? $address->billing_phone : $address->phone;
                $cEmail = $useBilling ? $address->billing_email : $address->email;
                $contactParts = [];
                if (!empty($cPhone)) {
                    $contactParts[] = '<strong>' . __('web.phone') . ':</strong> ' . e($cPhone);
                }
                if (!empty(trim((string)$cEmail))) {
                    $contactParts[] = '<strong>' . __('web.email') . ':</strong> ' . e($cEmail);
                }
                if (!empty($contactParts)) {
                    $billingRows[] = implode(', ', $contactParts);
                }
                
                // Apartment
                $aptVal = $useBilling ? ($address->billing_appartment ?: $address->billing_block) : ($address->appartment ?: $address->block);
                if (!empty($aptVal)) {
                    $billingRows[] = '<strong>' . __('web.apartment') . ':</strong> ' . e($aptVal);
                }
                
                // Street
                $cStreet = $useBilling ? $address->billing_street : $address->street;
                if (!empty($cStreet)) {
                    $billingRows[] = '<strong>' . __('web.street') . ':</strong> ' . e($cStreet);
                }
                
                // Floor + House
                $floorVal = $useBilling ? $address->billing_floor : $address->floor;
                $houseVal = $useBilling ? $address->billing_house_number : $address->house_number;
                $subParts = [];
                if (!empty($floorVal)) {
                    $subParts[] = '<strong>' . __('web.floor') . ':</strong> ' . e($floorVal);
                }
                if (!empty($houseVal)) {
                    $subParts[] = '<strong>' . __('web.house_number') . ':</strong> ' . e($houseVal);
                }
                if (!empty($subParts)) {
                    $billingRows[] = implode(', ', $subParts);
                }
                
                // Country + City
                $cCountryId = $useBilling ? $address->billing_country_id : $address->country_id;
                $countryName = '';
                if (!empty($cCountryId)) {
                    $cn = App\AdminModel\AdminCountryDescription::where('country_id', $cCountryId)->first();
                    if ($cn) $countryName = $cn->country_name;
                }
                $cCity = $useBilling ? $address->billing_city : $address->city;
                $cState = $useBilling ? ($address->billing_state_or_province_code ?? ($address->billing_state ?? null)) : ($address->state_or_province_code ?? ($address->state ?? null));
                $locationParts = [];
                if (!empty($countryName)) {
                    $locationParts[] = '<strong>' . __('web.country') . ':</strong> ' . e($countryName);
                }
                if (!empty($cCity)) {
                    $locationParts[] = '<strong>' . __('web.city') . ':</strong> ' . e(ucfirst($cCity));
                }
                if (!empty($cState)) {
                    $locationParts[] = '<strong>' . __('web.state') . ':</strong> ' . e($cState);
                }
                if (!empty($locationParts)) {
                    $billingRows[] = implode(', ', $locationParts);
                }
                
                // Pin Code
                $cPinCode = $useBilling ? ($address->billing_pin_code ?? ($address->pin_code ?? null)) : ($address->pin_code ?? null);
                if (!empty($cPinCode)) {
                    $billingRows[] = '<strong>' . __('web.pin_code') . ':</strong> ' . e($cPinCode);
                }
                
                // Address Detail
                $detailVal = $useBilling ? $address->billing_address_detail : $address->address_detail;
                if (!empty($detailVal)) {
                    $billingRows[] = '<strong>' . __('web.address_detail') . ':</strong> ' . e($detailVal);
                }
                // Shipping Location
                if (!empty($address->address_url)) {
                    $billingRows[] = '<strong>' . __('web.shipping_location') . ':</strong> <a href="' . e($address->address_url) . '" target="_blank" style="color: #0066cc; word-break: break-all;">' . e($address->address_url) . '</a>';
                }
            }
            
            // PO Summary Rows
            $subtotal = (float)$targetOrder->order_price;
            $itemsCount = $hasDbItems ? count($dbItems) : count($cItems);
        ?>
        <table class="split-section-table">
            <tr>
                <!-- Left: Shipping Details -->
                <td class="split-col-left">
                    <div class="col-heading">SHIPPING DETAILS</div>
                    @if(!empty($billingRows))
                        @foreach($billingRows as $bRow)
                            <div class="detail-row">{!! $bRow !!}</div>
                        @endforeach
                    @else
                        <div class="detail-row" style="color: #777;">{{ $customerName ?? 'Customer' }}</div>
                    @endif
                </td>
                
                <!-- Center: Divider Line -->
                <td class="split-col-divider">
                    <div class="vertical-divider-line"></div>
                </td>
                
                <!-- Right: PO Summary -->
                <td class="split-col-right">
                    @if($targetOrder && ($targetOrder->custom_order_type ?? '') == 'quotation')
                    <div class="col-heading">QO SUMMARY <span>({{ $itemsCount }} {{ $itemsCount === 1 ? 'ITEM' : 'ITEMS' }})</span></div>
                    @else
                    <div class="col-heading">PO SUMMARY <span>({{ $itemsCount }} {{ $itemsCount === 1 ? 'ITEM' : 'ITEMS' }})</span></div>
                    @endif
                    <table class="summary-table">
                        <tr>
                            <td class="summary-label">Sub Total</td>
                            <td class="summary-value">{{ number_format($subtotal, 3) }} {{ $currencyCode }}</td>
                        </tr>
                        @if((float)$targetOrder->delivery_price > 0)
                        <tr>
                            <td class="summary-label">Shipping Charges</td>
                            <td class="summary-value">{{ number_format((float)$targetOrder->delivery_price, 3) }} {{ $currencyCode }}</td>
                        </tr>
                        @endif
                        @if((float)$targetOrder->discount > 0)
                        <?php
                            $discLabel = 'Discount';
                            if (!empty($targetOrder->discount_type)) {
                                $discLabel .= ' (' . ucfirst($targetOrder->discount_type);
                                if ($targetOrder->discount_type === 'percentage' && (float)$targetOrder->discount_per > 0) {
                                    $discLabel .= ' - ' . $targetOrder->discount_per . '%';
                                }
                                $discLabel .= ')';
                            }
                        ?>
                        <tr>
                            <td class="summary-label">{{ $discLabel }}</td>
                            <td class="summary-value">- {{ number_format((float)$targetOrder->discount, 3) }} {{ $currencyCode }}</td>
                        </tr>
                        @endif
                        <tr class="grandtotal">
                            <td class="summary-label">Total Amount</td>
                            <td class="summary-value">{{ number_format($totalAmount, 3) }} {{ $currencyCode }}</td>
                        </tr>
                        @if($advancePaid > 0)
                        <tr>
                            <td class="summary-label">Advance Payment</td>
                            <td class="summary-value">- {{ number_format($advancePaid, 3) }} {{ $currencyCode }}</td>
                        </tr>
                        @endif
                        @if($targetOrder && ($targetOrder->custom_order_type ?? '') != 'quotation')
                        <tr>
                            <td class="summary-label" style="font-weight: bold; color: #000;">Pending Amount</td>
                            <td class="summary-value" style="font-weight: bold; color: #000;">{{ number_format($pendingAmount, 3) }} {{ $currencyCode }}</td>
                        </tr>
                        @endif
                    </table>
                </td>
            </tr>
        </table>
        @endif

        <!-- Alternative Payment: IBAN -->
        <div class="bank-transfer-box">
            <p style="margin: 0 0 8px 0; color: #333; font-weight: bold; text-transform: uppercase;">Having trouble with the link? Pay via Bank Transfer:</p>
            <table style="width: 100%; border-collapse: collapse; font-size: 12px;">
                <tr>
                    <td style="padding: 3px 0; color: #666; width: 130px;">Bank Name:</td>
                    <td style="padding: 3px 0; color: #111; font-weight: bold;">Burgan Bank</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0; color: #666;">Account Name:</td>
                    <td style="padding: 3px 0; color: #111; font-weight: bold;">Reehana General Trading and Contracting Co.</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0; color: #666;">Account Number:</td>
                    <td style="padding: 3px 0; color: #111; font-weight: bold;">1460171196</td>
                </tr>
                <tr>
                    <td style="padding: 3px 0; color: #666;">IBAN:</td>
                    <td style="padding: 3px 0; color: #111; font-weight: bold;">KW28BRGN0000000000001460171196</td>
                </tr>
            </table>
            <p style="margin: 8px 0 0 0; color: #888; font-size: 11px;">* Please share the transfer receipt via WhatsApp or Email once completed.</p>
        </div>

    </div>
</body>
</html>
