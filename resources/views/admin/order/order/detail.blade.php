@extends('layout/main')
@section('page_title', trans('admin.order'))
@section('additional_css')
<link rel="stylesheet" href="{{asset('plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
<?php
$orderActionCount = count($orderProductDetail);
$conversationRate = 1;
if ($currency && $orderDetail->currency_code) {
    $currency->code = $orderDetail->currency_code;
    // $conversationRate = $orderDetail->currency_rate;
} else {
    $orderDetail->currency_code = config('custom.currency_convert_default_country');
    $currency->code = config('custom.currency_convert_default_country');
}
?>
@endsection
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            @include('layout/toaster')
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{__('admin.order')}}</h1>
                </div>
                <div class="col-sm-12">
                    <ol class="breadcrumb float-sm-left">
                        <li class="breadcrumb-item"><a href="{{route('admin.home.index')}}">{{__('admin.home')}}</a></li>
                        <li class="breadcrumb-item"><a href="{{route('admin.order.index')}}">{{__('admin.order')}}</a></li>
                        <li class="breadcrumb-item active">{{__('admin.view_order')}}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <!-- Main content -->
                    <div class="invoice p-3 mb-3">
                        <!-- title row -->
                        <div class="row">
                            <div class="col-12">
                                <h4>
                                    <i class="fa fa-cart-plus"></i> {{__('admin.order_no')}} {{$orderDetail->id}} |
                                    <small>{{__('admin.order-date')}} : {{\Carbon\Carbon::parse($orderDetail->created_at)->format(config('custom.php_datetime_format'))}}</small>
                                    @if($orderDetail->order_status != config('custom_web.Pending'))
                                    @if($orderDetail->order_status != config('custom_web.cancel'))
                                    @if($orderDetail->isFedexInTransit())
                                    <a class="cancel_order_btn hidden" onclick="showSweetAlertCancelInTransit('{{route('admin.order.cancel-order',['id'=>base64_encode($orderDetail->id)])}}')"><button type="button" class="{{config('custom.btn-danger-form','btn btn-danger')}} float-right" title="{{__('admin.cancel_order_title')}}">{{__('admin.cancel_order')}}</button></a>
                                    @else
                                    <a class="cancel_order_btn hidden" onclick="showSweetAlertCancel('{{route('admin.order.cancel-order',['id'=>base64_encode($orderDetail->id)])}}')"><button type="button" class="{{config('custom.btn-danger-form','btn btn-danger')}} float-right" title="{{__('admin.cancel_order_title')}}">{{__('admin.cancel_order')}}</button></a>
                                    @endif
                                    @else
                                    <button type="button" class="cancel_order_btn {{config('custom.btn-danger-form','btn btn-danger')}} float-right" title="{{__('admin.cancelled_order')}}">{{__('admin.cancelled_order')}}</button>
                                    @endif
                                    @endif
                                </h4>
                            </div>
                            <!-- /.col -->
                        </div>
                        <?php
                        $user = $orderDetail->getUser();
                        $userAddress = $orderDetail->getUserAddress();
                        //$shippingAddress = $orderDetail->getShippingAddress();
                        $billingAddress = $orderDetail->getBillingAddress();
                        $billingCity = $billingAddress ? ($billingAddress->billing_city ?? '') : '';
                        if ($billingAddress && $billingAddress->billing_city_id) {
                            $billingCity = $billingAddress->getUserBillingCity(1) ? $billingAddress->getUserBillingCity(1)->city_name : $billingCity;
                        }
                        $userAddressCountry = $userAddress ? $userAddress->getUserCountry() : '';
                        $shippingAddressCountry = $shippingAddress ? $shippingAddress->getUserCountry() : '';
                        $shippingCity = $shippingAddress ? ($shippingAddress->city ?? '') : '';
                        if ($shippingAddress && $shippingAddress->city_id) {
                            $shippingCity = $shippingAddress->getUserCity(1) ? $shippingAddress->getUserCity(1)->city_name : $shippingCity;
                        }
                        $billingAddressCountry = $billingAddress ? $billingAddress->getUserBillingCountry(1) : '';
                        ?>
    
                        <!-- info row -->
                        <div class="row invoice-info">
                            <div class="col-sm-3 invoice-col">
                                <b>{{__('admin.customer-info')}}</b>
                                <address>
                                    {{$user?ucfirst($user->first_name):''}} {{$user?ucfirst($user->last_name):''}}<br>
                                    {{__('admin.email')}} : {{$user->email}}<br>
                                    <strong>{{__('admin.phone')}} : </strong>{{$userAddress->phone}}
                                </address>
                            </div>
                            <!-- /.col -->
                            <div class="col-sm-3 invoice-col">
                                <b><u>{{$userAddress->pickupstore==0?__('admin.shipping-info'):'Pickup From Store'}}</u></b>
                                <address>
								 @if($userAddress->pickupstore==0)
                                    <strong>{{__('admin.email')}} </strong>: {{$userAddress->email}}<br>
								@endif
                                    {{$userAddress?ucfirst($userAddress->first_name):''}} {{$userAddress?ucfirst($userAddress->last_name):''}}<br>
                                    {!!$shippingAddress->appartment? '<strong>Appartment :</strong> '. $shippingAddress->appartment.'<br>':''!!}
                                    {!!$shippingAddress->floor? '<strong>Floor :</strong> '.$shippingAddress->floor."<br> ":''!!}
									@if($shippingAddress->area)
                                    {!!$shippingAddress->area? '<strong>Area :</strong> '.$shippingAddress->area."<br>":''!!}
									@endif
									@if($shippingAddress->block)
                                    {!!$shippingAddress->block? '<strong>Block :</strong> '.$shippingAddress->block."":''!!} <br>
								@endif
                                    {!! $shippingAddress->street? '<strong>Street :</strong> '.$shippingAddress->street."<br>":'' !!}
                                    {!!$shippingAddress->house_number? '<strong>House Number : </strong> '. $shippingAddress->house_number:''!!}<br>
                                    {!! $shippingCity ? '<strong>City :</strong> '. ucfirst($shippingCity).'<br>' : ''!!}
                                    {!!$shippingAddressCountry->country_name? '<strong>Country :</strong> '.$shippingAddressCountry->country_name." ":''!!}<br>
                                    {!!$shippingAddress->pin_code?'<strong> Pin Code :</strong> '. $shippingAddress->pin_code:""!!}<br>
                                    {!!$shippingAddress->address_detail?'<strong>Address Detail : </strong>'.$shippingAddress->address_detail ."<br>":''!!}
                                    <strong>{{__('admin.phone')}} : </strong>{{$shippingAddress->phone}}<br>
									@if($orderDetail->cphone && $userAddress->pickupstore==1)
									 <strong>Customer Phone : </strong>{{$orderDetail->cphone}}<br>
									@endif
                                    <strong> {{__('admin.shipping-cost')}} : </strong>{{Helper::formatNumber($orderDetail->delivery_price*$conversationRate)}} <small> {{$currency?$currency->code:config('custom.currency')}}</small><br>
                                </address>
                            </div>
                            
                 
                            <!-- /.col -->
                            <div class="col-sm-3 invoice-col">
                                <b>{{__('admin.billing-info')}}</b>
                                @if($shippingAddress->is_billing_address==0)
                                <address>
                                    {{$userAddress?ucfirst($userAddress->billing_first_name):''}} {{$userAddress?ucfirst($userAddress->billing_last_name):''}}<br>
                                    {!! $billingAddress->billing_appartment ? '<strong>Appartment :</strong> '.$billingAddress->billing_appartment."<br>" : ''!!}
                                    {!!$billingAddress->billing_floor?'<strong>Floor :</strong> '.$billingAddress->billing_floor."<br> ":''!!}
                                     {!! $billingAddress->billing_area? '<strong>Area :</strong> '. $billingAddress->billing_area."<br>":''!!}
                                    {!!$billingAddress->billing_block? '<strong>Block :</strong> '. $billingAddress->billing_block."<br>":''!!}
                                    {!! $billingAddress->billing_street? '<strong>Street : </strong>'. $billingAddress->billing_street."<br>":''!!}
                                    {!!$billingAddress->billing_house_number? '<strong>House Number : </strong>'.$billingAddress->billing_house_number."<br> ":''!!}
                                   
                                    {!!$billingCity ? '<strong>City : </strong>'. ucfirst($billingCity).'<br>' : ''!!}
                                    {!!isset($billingAddressCountry->country_name)? '<strong>Country :</strong> '.ucfirst($billingAddressCountry->country_name)." ":''!!}<br>
                                    {!!$billingAddress->pin_code? '<strong>Pin Code :</strong> '.$billingAddress->pin_code:""!!}
                                    {!!$shippingAddress->billing_address_detail?'<strong>Address Detail : </strong>'.$shippingAddress->billing_address_detail ."<br>":''!!}
                                    <strong>{{__('admin.phone')}} : </strong>{{$billingAddress->billing_phone}}<br>
                                </address>
                                @else
                                <address>
                                    
                                    {!!$shippingAddress->appartment? '<strong>Appartment :</strong> '. $shippingAddress->appartment.'<br>':''!!}
                                    {!!$shippingAddress->floor? '<strong>Floor :</strong> '.$shippingAddress->floor."<br> ":''!!}
                                    {!!$shippingAddress->area? '<strong>Area :</strong> '.$shippingAddress->area."<br>":''!!}
                                    {!!$shippingAddress->block? '<strong>Block :</strong> '.$shippingAddress->block."<br>":''!!}
                                    {!! $shippingAddress->street? '<strong>Street :</strong> '.$shippingAddress->street." <br>":'' !!}
                                   
                                   {!!$shippingAddress->house_number? '<strong>House Number : </strong> '. $shippingAddress->house_number:''!!}<br>
                                    {!! $shippingCity ? '<strong>City :</strong> '. ucfirst($shippingCity).'<br>' : ''!!}
                                    {!!$shippingAddressCountry->country_name? '<strong>Country :</strong> '.$shippingAddressCountry->country_name." ":''!!}<br>
                                    {!!$shippingAddress->pin_code?'<strong> Pin Code :</strong> '. $shippingAddress->pin_code:""!!}<br>
                                    {!!$shippingAddress->address_detail?'<strong>Address Detail : </strong>'.$shippingAddress->address_detail ."<br>":''!!}
                                    <strong>{{__('admin.phone')}} : </strong>{{$shippingAddress->phone}}<br>
                                </address>
                                @endif
                            </div>
                            <div class="col-sm-3 invoice-col">
                                @if($addressQr)
                                <img class="text-center p-0" width="300" src="{{$addressQr}}">
                                @endif
                            </div>
                            <!-- /.col -->
                        </div>
                        
    
                        <form method="POST" action="{{route('admin.order.update-order')}}" class="form-horizontal" id="update_order_status_form">
                            @csrf
                            <div class="row">
                                <div class="col-xs-12 table-responsive">
                                    <table class="table table-striped normal-table">
                                        <thead>
                                            <tr>
                                                <th class="text-center">{{__('admin.image')}}</th>
                                                <th>{{__('admin.product-name')}}</th>
                                                <th>{{__('admin.price')}}</th>
                                                <th class="text-center">{{__('admin.qty')}}</th>
                                                <th>{{__('admin.total')}}</th>
                                                <?php $issku = 0;

                                                $isbarcode = 0;

                                                ?>
                                                @foreach($orderProductDetail as $record)
                                                <?php
                                                $product = $record->getProduct();
                                                $size = $record->getSizeDetail();

                                                $color = $record->getColorDetail();
    
                                                $products = \App\AdminModel\Product\AdminProduct::find($product->products_id);
                                                $attributePrice = $products->getProductAttributeProductPage($product->products_id, $size ? $size->size_id : '', $color ? $color->color_id : '');
                                                if ($attributePrice) {
                                                    if ($attributePrice->sku) {
                                                        $issku = $issku + 1;
                                                    } else {
                                                        if ($product->product_sku) {
                                                            $issku = $issku + 1;
                                                        }
                                                    }

                                                    if ($attributePrice->barcode) {
                                                        $isbarcode = $isbarcode + 1;
                                                    } else {
                                                        if ($product->product_sku) {
                                                            $isbarcode = $isbarcode + 1;
                                                        }
                                                    }
                                                } else {
													
                                                    if ($products->product_sku) {
                                                        $issku = $issku + 1;
                                                    }

                                                    if ($products->product_barcode) {
                                                        $isbarcode = $isbarcode + 1;
                                                    }
                                                }
												
												
                                                
                                                ?>
                                                @endforeach

                                                @if($issku > 0)
                                                <th>SKU</th>
                                                @endif
                                                @if($isbarcode > 0)
                                                <th>Barcode</th>
                                                @endif
                                                <th>HS Code</th>
                                                @if($orderDetail->order_status != config('custom_web.Pending'))
                                                <th class="text-center">{{__('admin.action')}}
                                                    <div class="icheck-primary float-right custom-icheck hidden">
                                                        <input type="checkbox" id="chk_{{'all'}}" class="check_all">
                                                        <label title="{{__('admin.check_all')}}" class="custom-checkbox-lable" for="chk_{{'all'}}">
                                                        </label>
                                                    </div>
                                                </th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <?php
                                        $productPrice = [];
                                    
                                        ?>
                                        
                                        <tbody>
                                            @forelse($orderProductDetail as $record)
                                            <?php
                                            $product = $record->getProduct();
                                            $productImage = $record->getProductImage();

                                            $style = '';


                                            $pricetotal = $record->quantity * $record->product_price;

                                            $size = $record->getSizeDetail();

                                            $color = $record->getColorDetail();

                                            $productDetail = $record->getProductDetail();
                                            
                                             $product_main = \App\AdminModel\Product\AdminProduct::find($product->products_id);
                                            $style = '';
                                            
                                          

                                            $products = \App\AdminModel\Product\AdminProduct::find($product->products_id);
                                            $attributePrice = $products->getProductAttributeProductPage($product->products_id, $size ? $size->size_id : '', $color ? $color->color_id : '');
                                            if ($attributePrice) {
                                                $style = $attributePrice->style;
                                            }
                                            $monogram_price = 0;
                                            ?>
                                            @if($product)
                                            <tr>
                                                <td class="text-center">

                                                    <?php
                                                    $productImage2 = '';

                                                    if ($record['color_id'] && !$record['size_id']) {
                                                        $productImage2 = $products->getColorImage($record['color_id']);
                                                    } else if (!$record['color_id'] && $record['size_id']) {
                                                        $productImage2 = $products->getSizeImage($record['size_id']);
                                                    } else if ($record['color_id'] && $record['size_id']) {
                                                        $productImage2 = $products->getColorSizeImage($record['color_id'], $record['size_id']);
                                                    }

                                                    if (!$productImage2) {
                                                        $productImage2 = $productImage->image_url;
                                                    } else {
                                                        $productImage2 = $productImage2->image_url;
                                                    }
                                                    ?>
                                                    <img class="logo-table" src="{{asset(Storage::url($productImage2))}}" onclick="showDetails(this.src)" />
                                                </td>
                                                <td width="30%">{{$product?ucfirst($product->products_name):""}} {{ $style ? '('.$style.')': ''}}
                                                    {!! $size? '<br>Size : '.ucfirst($size->size_title).'':''!!}
                                                    {!! $color? '<br>Color : '.ucfirst($color->color_title).'':''!!}
                                                    @if($record->note)
                                                    <br />
                                                    {{__('admin.note')}} : {{$record->note}}<br>
                                                    @endif

                                                    @if($record->is_monogram)
                                                    <?php
                                                    $monogramVal = App\UserModel\OrderMonogramDetail::where('order_detail_id', $record->id)->get()->toArray();
                                                    ?>

                                                    @foreach($monogramVal as $key => $monogramVal)
                                                    <?php
                                                    $effectiveMonogramPrice = $monogramVal['monogram_price'];
                                                    if ($orderDetail->currency_rate) {
                                                        $effectiveMonogramPrice = $effectiveMonogramPrice * $orderDetail->currency_rate;
                                                    }
                                                    if ($record->is_same == 0) {
                                                        $monogram_price = $monogram_price + $effectiveMonogramPrice;
                                                    }
                                                    ?>
                                                    <br>
                                                    <br>
                                                    <span class="text-sm custom-font-monogram-title"><b>{{__('admin.selected_monogram')}}</b></span> <small>(+{{Helper::formatNumber($effectiveMonogramPrice)}} {{$currency?$currency->code:config('custom.currency')}})</small><br>
                                                    <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                                        <label class="btn btn-default text-center">
                                                            <input type="radio" name="color_option" id="color_option_b1" autocomplete="off">
                                                            <span class="text-sm custom-font-monogram">{{__('admin.monogram_style')}}</span>
                                                            <br>
                                                            <span class="custom-font-monogram-text">{{$monogramVal['font_style_name']}}</span>
                                                            <img height="50px" width="60px" src="{{asset(Storage::url($monogramVal['font_style_image']))}}" class="text-center">
                                                            @if(false)<img src="{{asset(Storage::url($monogramVal['font_style_image']))}}">@endif
                                                        </label>
                                                        <label class="btn btn-default text-center">
                                                            <input type="radio" name="color_option" id="color_option_b2" autocomplete="off">
                                                            <span class="text-sm custom-font-monogram">{{__('admin.monogram_initials')}}</span>
                                                            <br>
                                                            <span class="custom-font-monogram-text">{{Helper::getInitials($monogramVal['initials_count'],$monogramVal['left_text'],$monogramVal['center_text'],$monogramVal['right_text'],$monogramVal['text4'])}}</span>
                                                        </label>
                                                        <label class="btn btn-default text-center">
                                                            <input type="radio" name="color_option" id="color_option_b3" autocomplete="off">
                                                            <span class="text-sm custom-font-monogram">{{__('admin.monogram_color')}}</span>
                                                            <?php
                                                            //                                                            $monogramColor        = $record->getMonogramColorDetail();
                                                            $monogramColor = $monogramVal['monogram_color'];
                                                            ?>
                                                            <br>
                                                            <span class="custom-font-monogram-text">{{$monogramColor?ucfirst($monogramColor):'-'}}</span>
                                                            <span class="color-plate text-center" style="background-color: {{$monogramVal['monogram_color_hash']}}"></span>
                                                        </label>
                                                        <label class="btn btn-default text-center">
                                                            <input type="radio" name="color_option" id="color_option_b4" autocomplete="off">
                                                            <span class="text-sm custom-font-monogram">{{__('admin.monogram_placement')}}</span>
                                                            <br>
                                                            <span class="custom-font-monogram-text">{{$monogramVal['placement_desc']}}</span>
                                                            <img width="60px" src="{{asset(Storage::url($monogramVal['placement_image']))}}" class="text-center">
                                                        </label>
                                                    </div>
                                                    @if($monogramVal['monogram_note'])
                                                    <br>
                                                    <span class="text-sm custom-font-monogram-comment"><b>{{__('admin.monogram_comment')}} :</b> {{$monogramVal['monogram_note']}}</span><br>

                                                    @endif
                                                    @endforeach
                                                    @if($record->is_same == 1)

                                                    <div>
                                                        <br />
                                                        <div class="checkbox">
                                                            <input type="checkbox" name="applyAll" checked="checked" disabled="disabled">
                                                            <label>Applied same Monogram Styles to all quantities.</label>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    @endif
                                                    
                                                    
                                                </td>
                                                @if(false)
                                                <td title="{{$record->note}}">{{$record->note?substr($record->note,0,10).'...':' - '}}</td>
                                                @endif
                                                <td>{{Helper::formatNumber($record->product_price*$conversationRate)}} <small>{{$currency?$currency->code:config('custom.currency')}}</small></td>
                                                <td class="text-center">{{$record->quantity}}</td>
                                                <td>{{Helper::formatNumber($pricetotal*$conversationRate)}}<small> {{$currency?$currency->code:config('custom.currency')}}</small></td>
                                                  @if($issku > 0)
                                                <td>
                                                    @if($attributePrice && isset($attributePrice->sku))
                                                      
                                                    {{$attributePrice ?$attributePrice->sku :  $product_main->product_sku}}
                                                    @else
                                                    {{$product_main->product_sku}}
                                                    @endif
                                                    
                                                </td>
                                                @endif
                                                @if($isbarcode > 0)
                                                <td>{{$attributePrice ? $attributePrice->barcode :  $product_main->product_barcode}}</td>
                                                @endif
                                                <td>{{ $products->getHsCode($size ? $size->size_id : null, $color ? $color->color_id : null) }}</td>
                                                @if($orderDetail->order_status != config('custom_web.Pending'))
                                              
                                                <td class="text-center">
                                                    @if($record->is_active && !in_array($orderDetail->order_status,config('custom_web.cancel_return_status')) && $orderActionCount)
                                                    <div class="icheck-primary">
                                                        <input {{ (collect(old('cancel_return'))->contains($record->id)) ? 'checked':'' }} name="cancel_return[]" value="{{$record->id}}" type="checkbox" class="cancel_return_checkbox cancel_return chk_{{$product->id}}" id="chk_{{$record->id}}">
                                                        <label for="chk_{{$record->id}}">
                                                        </label>
                                                    </div>
                                                    @elseif($record->order_status)
                                                    <?php
                                                    $orderActionCount--;
                                                    $orderStatusPastForm = config('order.pastForm');
                                                    $orderStatusText = $orderStatusPastForm[$record->order_status];
                                                    ?>
                                                    <span class="badge {{ $badgeColor[$record->order_status] ?? 'badge-secondary' }}">{{$orderStatusText}}</span>
                                                    @endif
                                                </td>
                                                @endif
                                            </tr>
                                          
                                            <?php
                                            
                                            if ($record->is_active) {

                                                if ($record->is_same == 1) {
                                                    $monogram_price = $effectiveMonogramPrice * $record->quantity;
                                                }



                                                $productPrice[] = $pricetotal + $monogram_price;
                                            }
                                            ?>

                                            @endif
                                            <!--GiftWarp-->
                                            @if($loop->last)
                                            @if($orderDetail->is_gift ==1)
                                            <?php
                                            $setting = \App\Helpers\Helper::getSetting();
                                            $giftWrapImageSetting = $setting->firstWhere('setting_key', 'Gift Wrap Image');
                                            $giftWrapImageUrl = $giftWrapImageSetting && $giftWrapImageSetting->setting_val
                                                ? asset(Storage::url($giftWrapImageSetting->setting_val))
                                                : asset('front/img/giftwrap.png');
                                            ?>
                                            <tr>
                                                <td class="text-center">
                                                    <img class="logo-table" src="{{$giftWrapImageUrl}}" onclick="showDetails(this.src)" />
                                                </td>
                                                <td width="30%">
                                                    {{__('admin.gift_wrap')}}
                                                    @if($orderDetail->gift_title)
                                                    <br><b>Title</b>: {{$orderDetail->gift_title}}
                                                    @endif
                                                    @if($orderDetail->gift_message)
                                                    <br><b>Message</b>: {{$orderDetail->gift_message}}
                                                    @endif

                                                </td>
                                                <td>{{Helper::formatNumber($orderDetail->gift_wrap*$conversationRate)}} <small>{{$currency?$currency->code:config('custom.currency')}}</small></td>
                                                <td class="text-center">1</td>
                                                <td>{{Helper::formatNumber($orderDetail->gift_wrap*$conversationRate)}} <small>{{$currency?$currency->code:config('custom.currency')}}</small></td>
                                                @if($orderDetail->order_status != config('custom_web.Pending'))
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                @else
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                @endif
                                            </tr>
                                            @endif
                                            @endif
                                            <!--/.GiftWrap-->

                                            <!--GiftBox-->
                                            @if($loop->last)
                                            @if($orderDetail->is_gift_box == 1)
                                            <?php
                                            $setting = \App\Helpers\Helper::getSetting();
                                            $giftBoxImageSetting = $setting->firstWhere('setting_key', 'Gift Box Image');
                                            $giftBoxImageUrl = $giftBoxImageSetting && $giftBoxImageSetting->setting_val
                                                ? asset(Storage::url($giftBoxImageSetting->setting_val))
                                                : asset('front/img/giftwrap.png');
                                            ?>
                                            <tr>
                                                <td class="text-center">
                                                    <img class="logo-table" src="{{$giftBoxImageUrl}}" onclick="showDetails(this.src)" />
                                                </td>
                                                <td width="30%">
                                                    {{__('web.gift_box')}}
                                                    @if($orderDetail->gift_box_title)
                                                    <br><b>Title</b>: {{$orderDetail->gift_box_title}}
                                                    @endif
                                                    @if($orderDetail->gift_box_message)
                                                    <br><b>Message</b>: {{$orderDetail->gift_box_message}}
                                                    @endif
                                                </td>
                                                <td>{{Helper::formatNumber($orderDetail->gift_box*$conversationRate)}} <small>{{$currency?$currency->code:config('custom.currency')}}</small></td>
                                                <td class="text-center">1</td>
                                                <td>{{Helper::formatNumber($orderDetail->gift_box*$conversationRate)}} <small>{{$currency?$currency->code:config('custom.currency')}}</small></td>
                                                @if($orderDetail->order_status != config('custom_web.Pending'))
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                @else
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                @endif
                                            </tr>
                                            @endif
                                            @endif
                                            <!--/.GiftBox-->

                                            @empty
                                            @endforelse
                                        </tbody>
                                        <?php
                                           
                                        
                                        $sumProductPrice = array_sum($productPrice);
                                        if ($orderDetail->gift_wrap) {
                                            $sumProductPrice += $orderDetail->gift_wrap;
                                        }
                                        if ($orderDetail->gift_box) {
                                            $sumProductPrice += $orderDetail->gift_box;
                                        }
                                        
                                      
                                        $shippingTax = $sumProductPrice * $tax / 100;
                                        $deliveryPrice = $orderDetail->delivery_price;
                                        $discount = $orderDetail->discount;
                                        $couponCode = $orderDetail->coupon_code;
                                        
                                         
                                        $couponDiscountAmount = $orderDetail->coupon_discount_amount ? $orderDetail->coupon_discount_amount : 0;
                                        $total = $sumProductPrice + $shippingTax + $deliveryPrice - $discount - $couponDiscountAmount;
                                        $paymentResponse = $orderDetail->payment_response;
                                        $paymentId = "";
                                        
                                         
                                        if ($paymentResponse) {
                                            $paymentResponse = json_decode($paymentResponse);
                                            
                                           
                                            $y = date('Y', strtotime($orderDetail->created_at));
                                            
                                                $postDate =  !empty($paymentResponse->post_date) ? $paymentResponse->post_date : '';
                                            $paymentId = isset($paymentResponse->invoice_id) ? $y . $postDate . $paymentResponse->invoice_id : '';
                                            
                                             
                                        }
                                        
                                        
                                         
                                        ?>
                                    </table>
                                </div>
                                                   
    
                                <!-- /.col -->
                            </div>
                            <hr>
                            <div class="row mt-2">
                                <!-- accepted payments column -->
                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>{{__('admin.payment-method')}}</label>
                                            <?php
                                            $paymentMethod = $orderDetail->getPaymentMethodDetail();
                                            ?>
                                            <input type="text" class="form-control" readonly="" value="{{$paymentMethod?$paymentMethod->payment_method_name:''}}" disabled="" placeholder="">
                                        </div>
                                    </div>
                                    <div class="col-md-6 float-left">
                                        <div class="form-group">
                                            <label>{{__('admin.ref-number')}}</label>
                                            <input type="text" class="form-control" readonly="" value="{{$orderDetail->transaction_id}}" disabled="" placeholder="">
                                        </div>
                                    </div>
                                    <div class="col-md-6 float-left">
                                        <div class="form-group">
                                            <label>{{__('admin.payment-id')}}</label>
                                            <input type="text" class="form-control" readonly="" value="{{$paymentId}}" disabled="" placeholder="">
                                        </div>
                                    </div>
                                </div>
                                <!-- /.col -->
                                <div class="col-md-6">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tbody>
                                                <tr>
                                                    <th class="th-td-boarder-none">{{__('admin.subtotal')}}</th>
                                                    <td class="th-td-boarder-none">{{Helper::formatNumber($sumProductPrice*$conversationRate)}}<small> {{$currency?$currency->code:config('custom.currency')}}</small></td>
                                                </tr>
                                                @if($tax != 0)
                                                <tr>
                                                    <th>{{__('admin.tax')." " .'('.$tax."%".')'}}</th>
                                                    <td>{{Helper::formatNumber($shippingTax*$conversationRate)}}<small> {{$currency?$currency->code:config('custom.currency')}}</small></td>
                                                </tr>
                                                @endif
                                                @if($couponCode)
                                                <tr>
                                                    <th>{{__('admin.discount_code')}} : {{$couponCode}}</th>
                                                    <td>{{$couponDiscountAmount?"-":""}} {{Helper::formatNumber($couponDiscountAmount*$conversationRate)}}<small> {{$currency?$currency->code:config('custom.currency')}}</small> </td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th>{{__('admin.shipping')}}</th>
                                                    <td>{{Helper::formatNumber($orderDetail->delivery_price*$conversationRate)}}<small> {{$currency?$currency->code:config('custom.currency')}}</small> </td>
                                                </tr>
                                                @if($discount && $discount > 0)
                                                <tr>
                                                    <th>{{__('admin.discount')}}</th>
                                                    <td>{{Helper::formatNumber($discount*$conversationRate)}}<small> {{$currency?$currency->code:config('custom.currency')}}</small> </td>
                                                </tr>
                                                @endif
                                                <tr>
                                                    <th>{{__('admin.total')}}</th>
                                                    <td>{{Helper::formatNumber($total*$conversationRate)}}<small> {{$currency?$currency->code:config('custom.currency')}}</small></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <!-- /.col -->
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    @if($orderDetail->order_status == config('custom_web.Pending'))
                                    <div class="col-12 p-0">
                                        <div class="form-group">
                                            <label>{{__('admin.order-status')}}</label>
                                            <select disabled="" class="select2 select-status" id="status_id" name="orders_status" style="width: 100%;
                                                    " tabindex="-1" aria-hidden="true">
                                                @foreach($allOrderStatus as $record)
                                                <option value="{{$record->id}}" {{$orderDetail->order_status == $record->id ? 'selected':''}}> {{$record->order_status}}</option>
                                                @endforeach
                                            </select>
                                            @error('orders_status')
                                            <div class="text-red">{{ $message }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    @else
                                    @if(!in_array($orderDetail->order_status,config('custom_web.cancel_return_status')) && $orderActionCount)
                                    <input class="form-control" id="orders_id" name="orders_id" type="hidden" value="{{$orderDetail->id}}">
                                    <hr>
                                    <!--<p class="lead">{{__('admin.change-status')}}</p>-->
                                    <div class="row">
                                        <div class="col-md-3 col-sm-12 order-status-div">
                                            <div class="form-group">
                                                <label>{{__('admin.order-status')}}</label>
                                                <select class="select2 select-status" id="status_id" name="orders_status" style="width: 100%;
                                                        " tabindex="-1" aria-hidden="true">
                                                    @foreach($orderStatus as $record)
                                                    <option data-show="{{$record->show_on_cancel_return}}" value="{{$record->id}}" {{$orderDetail->order_status == $record->id ? 'selected':''}}> {{$record->order_status}}</option>
                                                    @endforeach
                                                </select>
                                                @error('orders_status')
                                                <div class="text-red">{{ $message }}</div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-12 hide-cancel-return">
                                            <div class="form-group">
                                                <label>{{__('admin.courier-company')}}</label>
                                                <select class="select2 select-courier" name="courier_id" style="width: 100%;
                                                        " tabindex="-1" aria-hidden="true">
                                                    <option selected="" disabled="">{{__('admin.select-courier')}}</option>
                                                    @foreach($courier as $record)
                                                    <option value="{{$record->id}}" {{$record->id == $orderDetail->courier_id ? 'selected':''}}> {{ucfirst($record->company_name)}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-sm-12 hide-cancel-return">
                                            <div class="form-group">
                                                <label>{{__('admin.tracking_number')}}</label>
                                                <input type="text" class="form-control" name='tracking_number' value="{{$orderDetail->tracking_number?$orderDetail->tracking_number:""}}" placeholder="">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="{{config('custom.btn-success-form')}} float-right" title="{{__('admin.update')}}">{{__('admin.update')}}</button>
                                    @endif
                                    @endif
                                </div>
                                <!-- this row will not appear when printing -->
                            </div>
                        </form>

                        <!-- Tracking Modal -->
                        <div class="modal fade" id="modal-tracking">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Shipment Tracking History</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body" id="tracking-content">
                                        <p>Loading...</p>
                                    </div>
                                    <div class="modal-footer justify-content-between">
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <form method="POST" action="{{route('admin.order.save-note')}}" class="form-horizontal">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="order_id" value="{{$orderDetail->id}}">
                                <div class="col-md-12">
                                    <p class="mb-3"><strong>Order Note</strong></p>
                                    <div class="form-group">
                                        <textarea class="textarea form-control " required="" placeholder="Order Note" name="order_note" rows="4" cols="300">{{$orderDetail->order_note?$orderDetail->order_note:""}}</textarea>
                                    </div>
                                    <button type="submit" class="{{config('custom.btn-success-form')}} float-right" title="Update">Update Note</button>
                                </div>
                            </div>
                        </form>



                        <hr>
                        <form method="POST" action="{{route('admin.order.update-address')}}" class="form-horizontal">
                            <div class="row">
                                @csrf
                                <input type="hidden" name="order_id" value="{{$orderDetail->id}}">
                                <div class="col-md-12">
                                    <p class="mb-3"><strong>Address URL</strong></p>
                                    <div class="form-group">
                                        <input type="url" class="form-control" name="address_url" placeholder="" value="{{$orderDetail->address_url}}">
                                    </div>
                                    <button type="submit" class="{{config('custom.btn-success-form')}} float-right" title="Update">Update Address</button>
                                </div>
                            </div>
                        </form>


                        @if($orderDetail->order_status != config('custom_web.Pending'))
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <p class="mb-3"><strong>{{__('admin.order-status-history')}}</strong></p>
                                <table id="example1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>{{__('admin.date')}}</th>
                                            <th>{{__('admin.time')}}</th>
                                            <th>{{__('admin.status')}}</th>
                                            @if(\App\Helpers\Helper::isFedexEnabled()) <th>{{__('admin.fedex_status')}}</th> @endif
                                            <th>{{__('admin.update_type')}}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orderStatusHistory as $record)
                                        <?php
                                        $orderStatus = $record->getOrderStatus();
                                        $orderStatus = $orderStatus ? $orderStatus->order_status : '';
                                        ?>
                                        <tr>
                                            <td>
                                                {{\Carbon\Carbon::parse($record->created_at)->format(config('custom.php_date_format'))}}
                                            </td>
                                            <td>
                                                {{\Carbon\Carbon::parse($record->created_at)->format(config('custom.php_time_format'))}}
                                            </td>
                                            <td>
                                                <span class="badge {{ $badgeColor[$record->order_status_id] ?? 'badge-secondary' }}">{{$orderStatus}}</span>
                                            </td>
                                            @if(\App\Helpers\Helper::isFedexEnabled()) <td>{{config('custom_web.fedex_status')[$record->fedex_status_code] ?? '-'}}</td> @endif
                                            <td>
                                                {{$record->type == 'admin' ? 'Admin' : 'FedEx API'}}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- /.row -->
                        <!-- this row will not appear when printing -->
                        <div class="row no-print">
                            <div class="col-12">
                                <a target="_blank" href="{{route('admin.order.print-order',['id'=>$orderDetail->id])}}" class="btn btn-default print"><i class="fas fa-print"></i> {{__('admin.print')}}</a>
                                <a target="_blank" href="{{route('admin.order.delivery-print-order',['id'=>$orderDetail->id])}}" class="btn btn-default print"><i class="fas fa-print"></i> Delivery Print</a>
                                @if(!empty($orderDetail->shipping_response) || !empty($orderDetail->fedex_label_url))
                                    <a target="_blank" href="{{route('admin.order.download-fedex-label',['id'=>$orderDetail->id])}}" class="btn btn-default print"><i class="fas fa-download"></i> Download FedEx Label</a>
                                @endif

                            </div>

                        </div>
                        @else
                        <div class="row">
                            <div class="col-12">
                                <a href="{{route('admin.order.process-order',['id'=>$orderDetail->id])}}"><button type="button" class="{{config('custom.btn-primary','btn btn-outline-primary btn-sm')}} float-right" title="{{__('admin.process-order')}}"><i class="fas fa-check"></i> {{__('admin.process-order')}}</button></a>
                            </div>
                        </div>
                        @endif
                        
                        @if($orderDetail->canRequestPickup())
                            <hr>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <a href="{{ route('admin.order.request-pickup', ['id' => $orderDetail->id]) }}" class="btn btn-outline-success btn-sm float-right" title="{{__('admin.request-fedex-pickup')}}">
                                        <i class="fas fa-truck"></i> {{__('admin.request-fedex-pickup')}}
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if($orderDetail->canRequestReturnToShipper())
                            <hr>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="alert alert-warning d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fas fa-exclamation-triangle mr-2"></i>
                                            <strong>FedEx Package In Transit:</strong>
                                            This package was picked up by FedEx. If customer wants to cancel/return, request a return to shipper.
                                        </div>
                                        <button type="button" class="btn btn-warning btn-sm" onclick="showSweetAlertReturnToShipper('{{ route('admin.order.return-to-shipper', ['id' => $orderDetail->id]) }}')">
                                            <i class="fas fa-undo"></i> Request Return to Shipper
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($orderDetail->trade_document)
                        <hr>
                        <div class="row">
                            <div class="col-12">
                                <p class="mb-3">
                                    <strong>{{ __('admin.trade_document') }}</strong>
                                </p>
                                <div class="alert alert-light border d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-file-pdf text-danger mr-2 fa-lg"></i>
                                        <strong>{{ basename($orderDetail->trade_document) }}</strong>
                                        @if($orderDetail->trade_document_uploaded_at)
                                            <small class="text-muted ml-2">({{ \Carbon\Carbon::parse($orderDetail->trade_document_uploaded_at)->format('d-M-Y H:i:s') }})</small>
                                        @endif
                                        <span class="badge badge-success ml-2">Uploaded to FedEx</span>
                                    </div>
                                    <div>
                                        <a href="{{ asset('storage/' . $orderDetail->trade_document) }}" target="_blank" class="btn btn-sm btn-success">
                                            <i class="fas fa-external-link-alt"></i> View Document
                                        </a>
                                        <a href="{{ asset('storage/' . $orderDetail->trade_document) }}" download class="btn btn-sm btn-dark ml-1">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($orderDetail->canUploadTradeDocuments())
                        <hr>

                        <form method="POST"
                            action="{{ route('admin.order.upload-documents', $orderDetail->id) }}"
                            enctype="multipart/form-data">

                            @csrf

                            <p class="mb-3">
                                <strong>{{ $orderDetail->trade_document ? __('admin.reupload_trade_documents') : __('admin.upload_trade_documents') }}</strong>
                                @if($orderDetail->trade_document)
                                    <small class="text-muted d-block mt-1"><i class="fas fa-info-circle text-info"></i> Uploading a new PDF will overwrite the previously uploaded invoice on FedEx for customs clearance.</small>
                                @endif
                            </p>

                            <input type="hidden" name="order_id" value="{{ $orderDetail->id }}">

                            <div class="form-group">
                                <label>{{ __('admin.trade_document') }}</label>

                                <input type="file"
                                    name="trade_document"
                                    class="form-control @error('trade_document') is-invalid @enderror"
                                    accept="application/pdf"
                                    required>

                                @error('trade_document')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="text-right">
                                <button type="submit"
                                        class="{{ config('custom.btn-success-form') }}">
                                    {{ $orderDetail->trade_document ? __('admin.reupload') : __('admin.upload') }}
                                </button>
                            </div>
                        </form>
                        @endif
                    </div>
                    <!-- /.invoice -->
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
@endsection
@section('page_specific_js')
@include('common/sorting')
@include('layout/sweetalert')
@include('layout/datatable')
@include('layout/image_preview')
@include('layout/select2')
<script>
    var currentOrderStatus = $("select[name=orders_status]").val();
    $(function() {
        $(".check_all").change(function() {
            if ($(this).is(':checked')) {
                $(".cancel_return_checkbox").prop('checked', true);
            } else {
                $(".cancel_return_checkbox").prop('checked', false);
            }
            orderStatus();
        });
        $(".cancel_return_checkbox").change(function() {
            if ($('.cancel_return_checkbox:checked').length == $('.cancel_return_checkbox').length) {
                $(".check_all").prop('checked', true);
            } else {
                $(".check_all").prop('checked', false);
            }
        });
        <?php
        if (!in_array($orderDetail->order_status, config('custom_web.cancel_return_status')) && $orderActionCount) {
        ?>
            $(".cancel_order_btn").show();
            $(".custom-icheck").show();
        <?php
        }
        ?>
        orderStatus();
        $(".select-courier").select2({
            placeholder: "{{__('admin.select-courier')}}",
            allowClear: true
        });
        $("select[name=orders_status]").select2({
            placeholder: "{{__('admin.select-order-status')}}"
        });
        $(".cancel_return").change(function() {
            orderStatus();
        });

        // Intercept order status dropdown submit if changing to Cancel or Return when in transit
        var isFedexInTransit = {{ $orderDetail->isFedexInTransit() ? 'true' : 'false' }};
        var cancelStatusId   = '{{ config("custom_web.cancel", 5) }}';
        var returnStatusId   = '{{ config("custom_web.return", 6) }}';

        $('#update_order_status_form').on('submit', function(e) {
            var selectedStatus = $('select[name=orders_status]').val();
            if (isFedexInTransit && selectedStatus == cancelStatusId) {
                e.preventDefault();
                Swal.fire({
                    title: 'Package is In Transit!',
                    html: 'This package has already been picked up by FedEx and is on its way.<br><br><strong>FedEx will NOT cancel in-transit shipments automatically.</strong><br>Do you want to proceed with cancelling the order in the system anyway?<br><small class="text-danger">Note: You should also request a Return to Shipper.</small>',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Cancel Order',
                    cancelButtonText: 'No, Keep It',
                    confirmButtonColor: '#d33'
                }).then((result) => {
                    if (result.value) {
                        $('#update_order_status_form').off('submit').submit();
                    }
                });
            }
        });
    });

    function orderStatus() {
        if ($('.cancel_return:checkbox:checked').length) {
            $(".hide-cancel-return").hide();
            $("select[name=orders_status]>option[data-show=0]").attr("disabled", "disabled");
            $("select[name=orders_status]>option[data-show=1]").removeAttr("disabled");
            //    $(".order-status-div").removeClass("col-md-3");
            //    $(".order-status-div").addClass("col-md-12");
            $("select[name=orders_status]").val("").trigger("change");
        } else {
            $(".hide-cancel-return").show();
            $("select[name=orders_status]>option[data-show=0]").removeAttr("disabled");
            $("select[name=orders_status]>option[data-show=1]").attr("disabled", "disabled");
            //    $(".order-status-div").removeClass("col-md-12");
            //    $(".order-status-div").addClass("col-md-3");
            $("select[name=orders_status]").val(currentOrderStatus);
        }
    }
    function createDHLShipment(orderId) {
        if(!confirm('Are you sure you want to create a DHL Shipment?')) return;
        
        $.ajax({
            url: '{{ route("admin.order.create-shipment") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                order_id: orderId
            },
            beforeSend: function() {
                 Swal.fire({
                    title: 'Creating Shipment...',
                    allowOutsideClick: false,
                    onBeforeOpen: () => {
                        Swal.showLoading()
                    },
                });
            },
            success: function(response) {
                if(response.status) {
                    Swal.fire('Success', response.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function(xhr) {
                Swal.fire('Error', 'Something went wrong', 'error');
            }
        });
    }

    function viewTrackingHistory(orderId) {
        $('#modal-tracking').modal('show');
        $('#tracking-content').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Loading tracking info...</div>');

        $.ajax({
            url: '{{ route("admin.order.get-tracking-history") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                order_id: orderId
            },
            success: function(response) {
                if(response.status) {
                    $('#tracking-content').html(response.html);
                } else {
                    $('#tracking-content').html('<div class="alert alert-warning">' + response.message + '</div>');
                }
            },
            error: function(xhr) {
                $('#tracking-content').html('<div class="alert alert-danger">Failed to load tracking info.</div>');
            }
        });
    }
    
    function readURL(input, imageClass)
    {
        if (input.files && input.files[0])
        {
            var reader = new FileReader();
            reader.onload = function (e)
            {
                $('.' + imageClass).attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
