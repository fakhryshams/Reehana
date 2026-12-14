<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=no;">
        <meta http-equiv="X-UA-Compatible" content="IE=9; IE=8; IE=7; IE=EDGE" />
        <title>::: {{__('web.orders')}} | {{Helper::getAppName()?Helper::getAppName():''}}  :::</title>

        <link rel="stylesheet" href="{{asset('front/css/fonts.css')}}">
    </head>
    <body style="background: #fff; font-family: 'Futura Bk BT'; font-size: 14px; color: #000000; line-height: 1.5em">
        <div style="margin: 0 auto; width: 100%; max-width: 600px; box-sizing: border-box; background: #ffffff;">
            <div style="padding: 20px 0;">
                <img src="https://reehana.com/front/img/logo.png" alt="REEHANA">
            </div>
            <?php
            $language = Helper::getLanguage();
            $payment_method = Helper::getPaymentMethodByID($order->payment_method);
            $country = $shipping_address->getUserCountry($language->id);
            ?>
            <div style="padding: 0 10px; border-top: 1px solid #d7d7d7;">
                <div>
                    <p style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.dear')}} {{$shipping_address->first_name}},</p>
                    <p style="font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 22px; line-height: 30px; color: #000; font-weight: bold; margin: 10px 0;">Payment Due for Order #{{ $order->id }}</p>
                    <p style="font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 14px; color: #000; line-height: 22px;">Your order #{{ $order->id }} ({{ date("d M Y", strtotime($order->created_at)) }}) is awaiting payment. Please complete your payment using the button below to confirm your order.</p>
                    <p style="font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 14px; color: #000;">{{__('web.payment_method')}} : <span>{{$payment_method}}</span></p>
                    <p style="font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 14px; color: #000;">{{__('web.estimated_delivery')}} : <span>{{$country->delivery_time}} Days</span></p>
                </div>

                @php
                    $linkedCustomOrder = \App\UserModel\Order::where('parent_id', $order->id)->where('order_type', 'custom')->first();
                @endphp

                @if(!empty($paymentLink))
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin: 20px 0; background-color: #f9f9f9; border: 1px solid #dfdfdf; border-radius: 4px; overflow: hidden;">
                    <tr>
                        <td style="padding: 14px 18px; font-family: 'Futura Bk BT', Arial, sans-serif; color: #111111;" valign="middle">
                            <div style="font-size: 11px; color: #666666; text-transform: uppercase; letter-spacing: 0.6px; margin-bottom: 4px; line-height: 1.2;">Amount Due</div>
                            <div style="font-size: 19px; font-weight: bold; color: #111111; line-height: 1.2;">{{ Helper::formatNumber($order->order_total ?? ($order->total_amount ?? 0)) }} {{ $order->currency_code ?? config('custom.currency', 'KWD') }}</div>
                        </td>
                        <td align="right" valign="middle" style="padding: 14px 18px; white-space: nowrap;">
                            <a href="{{ $paymentLink }}" target="_blank" style="display: inline-block; background-color: #2ea44f; color: #ffffff; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 14px; font-weight: bold; text-decoration: none; padding: 11px 24px; border-radius: 3px; white-space: nowrap; line-height: 1.2;">
                                Pay Now
                            </a>
                        </td>
                    </tr>
                    @if($linkedCustomOrder && ($linkedCustomOrder->custom_order_type ?? '') !== 'quotation')
                    <tr>
                        <td colspan="2" style="padding: 8px 18px; background-color: #f3f3f3; border-top: 1px solid #e6e6e6; font-family: 'Futura Bk BT', Arial, sans-serif; font-size: 11px; color: #555555; font-style: italic; line-height: 1.3;">
                            Note: Linked with Customized Order #{{ $linkedCustomOrder->id }}
                        </td>
                    </tr>
                    @endif
                </table>
                @endif
                <div style="border: 1px solid #dfdfdf; margin: 30px 0; background: #fff;">
                    <div style="padding: 10px; background: #f0f0f0;"><span>{{__('web.delivery_address')}}</span></div>
                    <div style="padding: 10px;">
                        {!! Helper::showAddress('mail',$shipping_address) !!}
                    </div>
                </div>


                <div style="border: 1px solid #dfdfdf; margin-bottom: 30px;">
                    <table style="border-collapse: collapse; width: 100%; background: #fff;">
                        <tr>
                            <th style="padding: 10px; text-align: left; background: #f0f0f0; font-weight: normal;" colspan="2">Product &amp; Description</th>
                        </tr>
                        <?php
                        $currency = Helper::getDefaultCurrency();
                        $currencyCode = $currency ? $currency->code : config('custom.currency');
                        if (!empty($order->currency_code)) {
                            $currencyCode = $order->currency_code;
                        }
                        ?>
                        @foreach($orderDetail as $record)
                        <?php
                        $product = $record->product_id ? $record->getProductDetail() : null;
                        
                        // Handle Regular Product
                        if ($product) {
                            $productDetail = $product->getProductDescription($language->id);
                            $productDefaultImage = $product->getProductImages(1);
                            $productImage2 = '';

                            if ($record['color_id'] && !$record['size_id'])
                            {
                                $productImage2 = $product->getColorImage($record['color_id']);
                            }
                            else if (!$record['color_id'] && $record['size_id'])
                            {
                                $productImage2 = $product->getSizeImage($record['size_id']);
                            }
                            else if ($record['color_id'] && $record['size_id'])
                            {
                                $productImage2 = $product->getColorSizeImage($record['color_id'], $record['size_id']);
                            }

                            if (!$productImage2)
                            {
                                $productImage2 = $productDefaultImage ? $productDefaultImage->image_thumb_url : '';
                            }
                            else
                            {
                                $productImage2 = is_object($productImage2) ? $productImage2->image_thumb_url : $productImage2;
                            }
                             $displayImage = asset(Storage::url($productImage2));
                             $displayName = $productDetail->products_name;
                        } 
                        // Handle Custom Item (No Product ID)
                        else {
                            $displayImage = asset('front/img/logo.png'); // Fallback or placeholder
                            $displayName = Helper::formatCustomizedTitle($record->product_name ?? 'Custom Item'); // Check if product_name saved in OrderDetail
                        }
                        
                        $sizeId = $record['size_id'];
                        $color_id = $record['color_id'];
                        $size = Helper::getSize($sizeId, $language->id);
                        $color = Helper::getColorName($color_id, $language->id);
                        $note = $record['note'];
                        $style = '';
                        
                        if($product) {
                            $attributePrice = $product->getProductAttributeProductPage($product->id, $sizeId, $color_id);
                            if ($attributePrice)
                            {
                                $style = $attributePrice->style;
                            }
                        }

                        // Prices are already saved in order's currency ($order->currency_code)
                        ?>
                        <tr style="border-bottom: 1px solid #eee8e0;">
                            <td style="padding: 10px; vertical-align: top;" colspan="2">
                                <div style="display: flex; align-items: flex-start;">
                                    <img src="{{$displayImage}}" width="90" height="90" style="margin-right: 10px; display: inline-block;">

                                    <div style="display: inline-block; line-height: 1.5em;">
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{$displayName}}</div>
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.quantity')}}: {{$record->quantity}}</div>
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.price')}}: {{Helper::formatNumber($record->total_price)}} {{$currencyCode}} {{ $style ? '('.$style.')': ''}}</div>
                                        @if($color)  <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.color')}}: {{ucfirst($color->color_title)}}</div> @endif
                                        @if($size)  <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.size')}}: {{ucfirst($size->size_title)}}</div>@endif
                                        
                                        {{-- Custom Attributes if available --}}
                                        @if(!empty($record->custom_attributes))
                                            <?php $cAttribs = json_decode($record->custom_attributes, true); ?>
                                             @if(isset($cAttribs['item_code']) && $cAttribs['item_code']) <div>Code: {{$cAttribs['item_code']}}</div> @endif
                                             @if(isset($cAttribs['description']) && $cAttribs['description']) <div>{{Helper::formatCustomizedDescription($cAttribs['description'])}}</div> @endif
                                        @endif
                                    </div>
                                </div>
                                
                                @if($record->is_monogram && $product) 
                                {{-- Monogram Logic Only for Products --}}
                                <?php
                                $monogramVal = App\UserModel\OrderMonogramDetail::where('order_detail_id', $record->id)->get()->toArray();
                                ?>
                                @foreach($monogramVal as $key =>  $monogramVal)
                                <?php
                                $font = \App\Helpers\Helper::getMonogramStyle($monogramVal['font']);
                                $fontStyleName = $font ? $font->style_name : ($monogramVal['font_style_name'] ?? '');
                                $fontStyleImage = $font ? ($font->style_image ?? '') : ($monogramVal['font_style_image'] ?? '');
                                $fontImageUrl = $fontStyleImage ? asset(Storage::url($fontStyleImage)) : '';
                                if (!empty($fontImageUrl) && strpos($fontImageUrl, 'http://localhost') === 0) {
                                    $fontImageUrl = str_replace('http://localhost/reehana-production', 'https://reehana.com', $fontImageUrl);
                                }
                                $initials = \App\Helpers\Helper::getInitials($monogramVal['initials_count'], $monogramVal['left_text'], $monogramVal['center_text'], $monogramVal['right_text'], $monogramVal['text4']);
                                $color = \App\Helpers\Helper::getMonogramColor($monogramVal['monogram_color_id']);
                                $placement = \App\Helpers\Helper::getPlacement($monogramVal['placement']);
                                ?>
                                <div style="padding: 0 10px; margin-top: 15px; overflow: hidden;">
                                    @if($record->is_same == 1)
                                    <label style="font-family: 'Futura Bk BT'; font-size: 12px; font-weight: bold; color: #000; margin-bottom: 5px; display: block;">SELECTED MONOGRAM: Applied same Monogram Styles to all quantities.</label>
                                    @else
                                    <label style="font-family: 'Futura Bk BT'; font-size: 12px; font-weight: bold; color: #000; margin-bottom: 5px; display: block;">SELECTED MONOGRAM: {{$key + 1}} </label>      
                                    @endif
                                    <div style="padding: 20px 5px; border: 1px solid #d7d7d7; border-radius: 5px;">
                                        <table style="width: 100%; border: none;">
                                            <tr>
                                                <td style="font-family: 'Futura Bk BT'; font-size: 12px; color: #aaa; text-align: center; width: 20%;">STYLE</td>
                                                <td style="font-family: 'Futura Bk BT'; font-size: 12px; color: #aaa; text-align: center; width: 20%;">INITIALS</td>
                                                <td style="font-family: 'Futura Bk BT'; font-size: 12px; color: #aaa; text-align: center; width: 20%;">COLOR</td>
                                                <td style="font-family: 'Futura Bk BT'; font-size: 12px; color: #aaa; text-align: center; width: 20%;">PLACEMENT</td>
                                            </tr>
                                            <tr>
                                                <td style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; font-size: 14px; text-align: center;">
                                                    @if($fontImageUrl)
                                                        <img style="width: 41px; max-height: 35px; display: block; margin: 0 auto;" src="{{$fontImageUrl}}" alt="{{$fontStyleName}}">
                                                    @endif
                                                    <span style="display: block; font-size: 12px; margin-top: 2px;">{{$fontStyleName}}</span>
                                                </td>
                                                <td style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; font-size: 14px; text-align: center;">{{$initials}}</td>
                                                <td style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; font-size: 14px; text-align: center;"> {{$color->color_name}}</td>
                                                <td style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; font-size: 14px; text-align: center;">{{$placement->placement_desc}}</td>
                                            </tr>
                                        </table>
                                    </div>

                                    @if($monogramVal['monogram_note'])
                                    <div style="clear: both; margin: 10px 0;">
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; clear: both; margin-bottom: 5px;">
                                            {{$monogramVal['monogram_note'] ? "Comment: ".$monogramVal['monogram_note']:''}}
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                                @endif

                                @if($note)
                                <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; clear: both">{{__('web.note')}}: {{$note}}</div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        
                        {{-- Logic for Sub-Order (Custom) in Email --}}
                        <?php
                            $subOrderEmail = null; // Regular order email only; customized order is sent separately
                        ?>
                        @if($subOrderEmail)
                             <?php $customDetails = json_decode($subOrderEmail->custom_order_details, true); ?>
                             @if(isset($customDetails['items']) && is_array($customDetails['items']))
                                <tr>
                                    <th style="padding: 10px; text-align: left; background: #e0e0e0; font-weight: bold;" colspan="2">Custom Order Details</th>
                                </tr>
                                @foreach($customDetails['items'] as $item)
                                <tr style="border-bottom: 1px solid #eee8e0;">
                                    <td style="padding: 10px; vertical-align: top;" colspan="2">
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{ Helper::formatCustomizedTitle($item['product_title'] ?? $item['description'] ?? 'Custom Item') }}</div>
                                        @if(!empty($item['description']))
                                        <div style="font-family: 'Futura Bk BT'; font-size: 13px; color: #555">{{ Helper::formatCustomizedDescription($item['description']) }}</div>
                                        @endif
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.quantity')}}: {{ $item['quantity'] ?? 1 }}</div>
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.price')}}: {{ Helper::formatNumber($item['total'] ?? 0) }} {{$currencyCode}}</div>
                                    </td>
                                </tr>
                                @endforeach
                             @endif
                        @endif

                        @if($order->is_gift == 1 )
                        <tr style="border-bottom: 1px solid #eee8e0;">
                            <td style="padding: 10px; vertical-align: top;" colspan="2">
                                <div style="display: flex; align-items: flex-start;">
                                    <img  src="{{asset('front/img/giftwrap.png')}}" width="90" style="margin-right: 10px; display: inline-block; width: 90px;
                                          height: 90px;">
                                    <div style="display: inline-block; line-height: 1.5em;">
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.gift_wrap')}}</div>
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.quantity')}}: 1</div>
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; margin-bottom: 15px;">{{__('web.price')}}: {{ Helper::formatNumber($order->gift_wrap ?: 0) }}  {{$currencyCode}}</div>
                                        @if($order->gift_title)
                                        <div style="font-family: 'Futura Bk BT'; font-size: 15px; color: #000">{{__('web.title')}}:<br>{{$order->gift_title}}</div>
                                        @endif
                                        @if($order->gift_message)
                                        <div style="font-family: 'Futura Bk BT'; font-size: 15px; color: #000">{{__('web.message')}}:<br>{{$order->gift_message}}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endif

                        @if($order->is_gift_box == 1)
                        <?php
                        $settingObj = \App\Helpers\Helper::getSetting();
                        $giftBoxImageSetting = $settingObj->firstWhere('setting_key', 'Gift Box Image');
                        $giftBoxImageUrl = $giftBoxImageSetting && $giftBoxImageSetting->setting_val
                            ? asset(Storage::url($giftBoxImageSetting->setting_val))
                            : asset('front/img/giftwrap.png');
                        ?>
                        <tr style="border-bottom: 1px solid #eee8e0;">
                            <td style="padding: 10px; vertical-align: top;" colspan="2">
                                <div style="display: flex; align-items: flex-start;">
                                    <img src="{{$giftBoxImageUrl}}" width="90" style="margin-right: 10px; display: inline-block; width: 90px; height: 90px;">
                                    <div style="display: inline-block; line-height: 1.5em;">
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.gift_box')}}</div>
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">{{__('web.quantity')}}: 1</div>
                                        <div style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; margin-bottom: 15px;">{{__('web.price')}}: {{ Helper::formatNumber($order->gift_box ?: 0) }}  {{$currencyCode}}</div>
                                        @if($order->gift_box_title)
                                        <div style="font-family: 'Futura Bk BT'; font-size: 15px; color: #000">{{__('web.title')}}:<br>{{$order->gift_box_title}}</div>
                                        @endif
                                        @if($order->gift_box_message)
                                        <div style="font-family: 'Futura Bk BT'; font-size: 15px; color: #000">{{__('web.message')}}:<br>{{$order->gift_box_message}}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <td style="padding: 10px;">
                                <div style="text-align: right; font-size: 14px;">
                                    <label style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; display: inline">{{__('web.subtotal')}}</label>
                                </div>
                            </td>
                            <?php
                            $gift_wrap = $order->gift_wrap ? $order->gift_wrap : 0;
                            $gift_box = $order->gift_box ? $order->gift_box : 0;
                            $subtotal = $order->order_price + $gift_wrap + $gift_box;
                            ?>
                            <td style="padding: 10px;">
                                <div style="text-align: right; font-size: 14px;">
                                    <span style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; display: inline-block; white-space: nowrap;">{{ Helper::formatNumber($subtotal)}} {{$currencyCode}}</span>
                                </div>
                            </td>
                        </tr>
                        <tr style="border-bottom: 1px solid #eee8e0;">
                            <td style="padding: 10px;">
                                <div style="text-align: right; font-size: 14px;">
                                    <label  style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; display: inline">{{__('web.shipping_charges')}}</label>
                                </div>
                            </td>
                            <td style="padding: 10px;">
                                <div style="text-align: right; font-size: 14px;">
                                    <span style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; display: inline-block; white-space: nowrap;">{{Helper::formatNumber($order->delivery_price)}} {{$currencyCode}}</span>
                                </div>
                            </td>
                        </tr>
                        @if($order->coupon_discount_amount)
                        <tr style="border-bottom: 1px solid #eee8e0;">
                            <td style="padding: 10px;">
                                <div style="text-align: right; font-size: 14px;">
                                    <label style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000;display: inline">{{__('web.discount_code')}}: {{$order->coupon_code}}</label>
                                </div>
                            </td>
                            <td style="padding: 10px;">
                                <div style="text-align: right; font-size: 14px;">
                                    <span style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000; display: inline-block; white-space: nowrap;">- {{Helper::formatNumber($order->coupon_discount_amount)}} {{$currencyCode}}</span>
                                </div>
                            </td>
                        </tr>
                        @endif
                        
                        <tr style="border-bottom: 1px solid #eee8e0;">
                            <td style="padding: 10px;">
                                <div style="text-align: right; font-size: 14px;">
                                    <label style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000;display: inline">Total Amount</label>
                                </div>
                            </td>
                            <td style="padding: 10px;">
                                <div style="text-align: right; font-size: 14px;">
                                    <span style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000;display: inline-block; white-space: nowrap;">{{Helper::formatNumber($order->order_total)}} {{$currencyCode}}</span>
                                </div>
                            </td>
                        </tr>
                        
                        {{-- Custom Order (Sub-Order) Totals --}}
                        @if($subOrderEmail)
                             <?php
                                   $customTotal = $subOrderEmail->order_total;
                                   $customAdvance = $subOrderEmail->paid_amount;
                                   $customPending = $subOrderEmail->pending_amount;
                             ?>
                            <tr style="border-bottom: 1px solid #eee8e0;">
                                <td style="padding: 10px;">
                                    <div style="text-align: right; font-size: 14px;">
                                        <label style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000;display: inline">Total Amount (Custom)</label>
                                    </div>
                                </td>
                                <td style="padding: 10px;">
                                    <div style="text-align: right; font-size: 14px;">
                                        <span style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000;display: inline-block; white-space: nowrap;">{{Helper::formatNumber($customTotal)}} {{$currencyCode}}</span>
                                    </div>
                                </td>
                            </tr>
                            <tr style="border-bottom: 1px solid #eee8e0;">
                                <td style="padding: 10px;">
                                    <div style="text-align: right; font-size: 14px;">
                                        <label style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000;display: inline">{{__('web.advance_payment')}}</label>
                                    </div>
                                </td>
                                <td style="padding: 10px;">
                                    <div style="text-align: right; font-size: 14px;">
                                        <span style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000;display: inline-block; white-space: nowrap;">{{Helper::formatNumber($customAdvance)}} {{$currencyCode}}</span>
                                    </div>
                                </td>
                            </tr>
                            @if($customPending > 0)
                            <tr style="border-bottom: 1px solid #eee8e0;">
                                <td style="padding: 10px;">
                                    <div style="text-align: right; font-size: 14px;">
                                        <label style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000;display: inline">{{__('web.due_amount')}}</label>
                                    </div>
                                </td>
                                <td style="padding: 10px;">
                                    <div style="text-align: right; font-size: 14px;">
                                        <span style="font-family: 'Futura Bk BT'; font-size: 14px; color: red; display: inline-block; white-space: nowrap;">{{Helper::formatNumber($customPending)}} {{$currencyCode}}</span>
                                    </div>
                                </td>
                            </tr>
                            @endif
                        @endif

                    </table>
                </div>
                <div>
                    <p style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">You will receive a notification at your registered email address when the vendor ships your order.</p>
                    <p style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">The team at {{Helper::getAppName()}} is at your service if you need any further assistance regarding the above order. Please drop us an email at <a href="mailto:{{$customerCareEmail}}" style="color: #caa42f;">{{$customerCareEmail}}</a></p>
                </div>
                <p style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">Thank you for shopping with {{Helper::getAppName()}}!</p>
                <div style="color: #caa42f;">
                    <p style="font-family: 'Futura Bk BT'; font-size: 14px; color: #000">Best Wishes,<br>{{Helper::getAppName()?Helper::getAppName():''}} Team</p>
                </div>
            </div>
            <div style="background-image: url({{asset('front/img/footer.png')}}); background-size: auto 100%; background-repeat: no-repeat; background-position: center; height: 137px; width: 100%; max-width: 100%;"></div>
            <?php
            $setting = Helper::getSetting();
            $facebookLink = isset($setting[3]) ? $setting[3]->setting_val : "";
            $instagramLink = isset($setting[5]) ? $setting[5]->setting_val : "";
            $twitterLink = isset($setting[19]) ? $setting[19]->setting_val : "";
            $whatsappLink = isset($setting[6]) ? $setting[6]->setting_val : "";
            ?>
            <div style="padding: 20px; text-align: center; font-size: 13px;">
                <span style="display: block; font-family: 'Futura Bk BT'; font-size: 14px; color: #000">ALL RIGHTS RESERVED.</span>
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" align="center" style="width: 100%; max-width: 400px; margin: 20px auto; border-collapse: collapse;">
                    <tr>
                        <td style="width: 28%; vertical-align: middle;"><div style="border-top: 1px solid #000000; height: 1px; line-height: 1px; font-size: 1px;">&nbsp;</div></td>
                        @if($instagramLink)
                        <td style="padding: 0 14px; vertical-align: middle; text-align: center; width: 1%; white-space: nowrap;">
                            <a href="{{$instagramLink}}" target="_blank" style="display: inline-block;"><img src="{{asset('images/mail/in.png')}}" alt="Instagram" style="display: block; border: 0;"></a>
                        </td>
                        @endif
                        <td style="width: 28%; vertical-align: middle;"><div style="border-top: 1px solid #000000; height: 1px; line-height: 1px; font-size: 1px;">&nbsp;</div></td>
                        @if($whatsappLink)
                        <td style="padding: 0 14px; vertical-align: middle; text-align: center; width: 1%; white-space: nowrap;">
                            <a href="{{$whatsappLink}}" target="_blank" style="display: inline-block;"><img src="{{asset('images/mail/wa.png')}}" alt="WhatsApp" style="display: block; border: 0;"></a>
                        </td>
                        @endif
                        <td style="width: 28%; vertical-align: middle;"><div style="border-top: 1px solid #000000; height: 1px; line-height: 1px; font-size: 1px;">&nbsp;</div></td>
                    </tr>
                </table>
            </div>
        </div>
    </body>
</html>
