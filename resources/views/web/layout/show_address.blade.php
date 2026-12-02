@if($record)
<?php
$language = Helper::getLanguage();
?>
@if($isBilling)
<?php
$city = $record->billing_city;
if ($record->billing_city_id)
{
    $city = $record->getUserBillingCity($language->id) ? $record->getUserBillingCity($language->id)->city_name : '';
}
$bCountry = $record->getUserBillingCountry($language->id);
$isBillingKw = false;
if ($bCountry) {
    $bcName = strtolower($bCountry->country_name ?? '');
    if ($record->billing_country_id == 2 || $bcName == 'kuwait') {
        $isBillingKw = true;
    }
}
$bPinCodeVal = !empty($record->billing_pin_code) ? $record->billing_pin_code : $record->pin_code;
$bPin = (!$isBillingKw && !empty($bPinCodeVal)) ? " - " . $bPinCodeVal : '';
?>
<p>
    @if(trim((string)($record->billing_first_name ?? '')) !== '' || trim((string)($record->billing_last_name ?? '')) !== '')
    {{trim(($record->billing_first_name ?? '') . ' ' . ($record->billing_last_name ?? ''))}}<br>
    @endif
    @if(trim((string)($record->billing_email ?? '')) !== '')
    {{__('web.email')}}: {{$record->billing_email}}<br>
    @endif
    @if($bCountry)
    {{__('web.country')}}: {{$bCountry->country_name}}{{$bPin}}<br>
    @endif
    @if(!$isBillingKw && !empty($record->billing_state_or_province_code))
    {{__('web.state')}}: {{$record->billing_state_or_province_code}}<br>
    @endif
    @if(!$isBillingKw && $city)
    {{__('web.city')}}: {{$city}}<br>
    @endif
    @if($record->billing_area)
    {{__('web.area')}}: {{$record->billing_area}}<br>
    @endif
    @if($record->billing_block)
    {{__('web.block')}}: {{$record->billing_block}}<br>
    @endif
    @if($record->billing_street)
    {{__('web.street')}}: {{$record->billing_street}}<br>
    @endif
    @if($record->billing_house_number)
    {{__('web.house')}}: {{$record->billing_house_number}}<br>
    @endif
    @if($record->billing_floor)
    {{__('web.floor')}}: {{$record->billing_floor}}<br>
    @endif
    @if(!$isBillingKw && !empty($bPinCodeVal))
    {{__('web.pin_code')}}: {{$bPinCodeVal}}<br>
    @endif
    {{__('web.contact')}}: {{$record->billing_phone}}<br>
    @if($record->billing_address_detail)
    {{__('web.address_detail')}}: {!! $record->billing_address_detail !!}
    @endif

</p>
@if(false)
<p>{{$record->email}}, {{$record->billing_phone}},<p>
<p>{{$record->billing_house_number?$record->billing_house_number.", ":''}}{{$record->billing_appartment?$record->billing_appartment.", ":''}}{{$record->billing_floor?$record->billing_floor.", ":''}}{{$record->billing_street?$record->billing_street.", ":''}}<br>
    {{$record->billing_area?$record->billing_area.", ":''}}{{$city?$city.", ":''}}{{$record->getUserCountry($language->id) ? $record->getUserCountry($language->id)->country_name: ''}}{{$record->pin_code?" - ".$record->pin_code:''}}
    {!!$record->address_detail?"<br>".$record->address_detail:''!!}
</p>
@endif
@else
<?php
$city = $record->city;
$area = '';
if ($record->city_id)
{
    $area = $record->getUserCity($language->id) ? $record->getUserCity($language->id)->city_name : '';
}
$uCountry = $record->getUserCountry($language->id);
$isKw = false;
if ($uCountry) {
    $ucName = strtolower($uCountry->country_name ?? '');
    if ($record->country_id == 2 || $ucName == 'kuwait') {
        $isKw = true;
    }
}
$uPin = (!$isKw && !empty($record->pin_code)) ? " - " . $record->pin_code : '';
?>
@if($page=='my_address')

<p>
    <em>{{__('web.contact')}}</em>: {{$record->phone}},<br>
    @if(trim((string)($record->email ?? '')) !== '')
    <em>{{__('web.email')}}</em>: {{$record->email}},<br>
    @endif
    @if($uCountry)
    <em>{{__('web.country')}}</em>: {{$uCountry->country_name}}{{$uPin}}<br>
    @endif
    @if(!$isKw && $record->state_or_province_code)
    <em>{{__('web.state')}}</em>: {{$record->state_or_province_code}},<br>
    @endif
    @if(!$isKw && $city && $record->id != 43)
    <em>{{__('web.city')}} #</em>: {{$city}},<br>
    @endif
    @if($area)
    <em>{{__('web.area')}} #</em>: {{$area}},<br>
    @endif
    @if($record->block)
    <em>{{__('web.block')}} #</em>: {{$record->block}},<br>
    @endif
    @if($record->street)
    <em>{{__('web.street')}}</em>: {{$record->street}},<br>
    @endif
    @if($record->house_number)
    <em>{{__('web.house')}} #</em>: {{$record->house_number}},<br>
    @endif
    @if($record->floor)
    <em>{{__('web.floor')}}</em>: {{$record->floor}},<br>
    @endif
    @if(!$isKw && $record->pin_code)
    <em>{{__('web.pin_code')}}</em>: {{$record->pin_code}},<br>
    @endif
    @if($record->address_detail)
    <em>{{__('web.address_detail')}}</em>: {!! $record->address_detail !!},<br>
    @endif
	@if(!request()->routeIs('web.checkout.index'))
	@if($record->pickupstore==1 && session('cphone'))
		<em>Customer Phone </em>: {!! session('cphone') !!}<br>
	@endif
    @if($record->address_url)

    
    <?php
     $url = $record->address_url;
    if (!str_contains($record->address_url, 'http')) { 
   
    
 $url = 'https://'.$record->address_url;    
}
      ?>
    <em>{{__('web.shipping_location')}}</em>: <a href="{!! $url !!}" target="_blank" class="shippingLocationLink">Map Link</a> 
    @endif
	@endif

    @if(false)
    {{$record->email}},<br>
    {{$record->phone}}<br>
    {{$record->house_number?$record->house_number.", ":''}}{{$record->appartment?$record->appartment.", ":''}}{{$record->floor?$record->floor.", ":''}}{{$record->street?$record->street.", ":''}}<br>
    {{$record->area?$record->area.", ":''}}{{$city?$city.", ":''}}{{$record->getUserCountry($language->id) ? $record->getUserCountry($language->id)->country_name: ''}}{{$record->pin_code?" - ".$record->pin_code:''}}
    {!!$record->address_detail?"<br>".$record->address_detail:''!!}
    @endif
</p>
@elseif($page == 'mail')

<p>
    {{__('web.contact')}}: {{$record->phone}},<br>
    @if(trim((string)($record->email ?? '')) !== '')
    {{__('web.email')}}: {{$record->email}},<br>
    @endif
    @if($uCountry)
    {{__('web.country')}}: {{$uCountry->country_name}}{{$uPin}}<br>
    @endif
    @if(!$isKw && $city)
    {{__('web.city')}} #: {{$city}},<br>
    @endif
    @if($area)
    {{__('web.area')}} #: {{$area}},<br>
    @endif
    @if($record->block)
    {{__('web.block')}} #: {{$record->block}},<br>
    @endif
    @if($record->street)
    {{__('web.street')}}: {{$record->street}},<br>
    @endif
    @if($record->house_number)
    {{__('web.house')}} #: {{$record->house_number}},<br>
    @endif
    @if($record->floor)
    {{__('web.floor')}}: {{$record->floor}},<br>
    @endif
    @if($record->address_detail)
    {{__('web.address_detail')}}: {!! $record->address_detail !!}<br>
    @endif
	
    @if($record->address_url)
    {{__('web.shipping_location')}}: <a href="{!! $record->address_url !!}" target="_blank" style="color: #caa42f;" >Map Link</a> 
    @endif

    @if(false)
    {{$record->email}},<br>
    {{$record->phone}}<br>
    {{$record->house_number?$record->house_number.", ":''}}{{$record->appartment?$record->appartment.", ":''}}{{$record->floor?$record->floor.", ":''}}{{$record->street?$record->street.", ":''}}<br>
    {{$record->area?$record->area.", ":''}}{{$city?$city.", ":''}}{{$record->getUserCountry($language->id) ? $record->getUserCountry($language->id)->country_name: ''}}{{$record->pin_code?" - ".$record->pin_code:''}}
    {!!$record->address_detail?"<br>".$record->address_detail:''!!}
    @endif
</p>

@elseif($page == 'cart_review')
@if(trim((string)($record->email ?? '')) !== '')
<p>{{$record->email}},<br> 
    {{$record->phone}}</p>
@else
<p>{{$record->phone}}</p>
@endif
<p>{{$record->house_number?$record->house_number.", ":''}}{{$record->appartment?$record->appartment.", ":''}}{{$record->floor?$record->floor.", ":''}}{{$record->street?$record->street.", ":''}}
    {{$record->area?$record->area.", ":''}}<br>{{(!$isKw && $city)?$city.", ":''}}{{$uCountry ? $uCountry->country_name: ''}}{{$uPin}}
    {!!$record->address_detail?"<br>".$record->address_detail:''!!}
</p>
@elseif($page == 'email')
@if(trim((string)($record->email ?? '')) !== '')
{!! __('web.email').': '.$record->email.'<br>' !!}
@endif
{!! __('web.contact').': '.$record->phone.'<br>'!!}
{!! $record->house_number? __('web.house_number').' #: '.$record->house_number.'<br>':''!!}
{!! $record->appartment? __('web.apartment').':'.$record->appartment.'<br>':'' !!}
{!! $record->floor?__('web.floor').' #: '.$record->floor.'<br>':'' !!}
{!! $record->street?__('web.street').': '.$record->street.'<br>':''!!}
{!! $record->area?__('web.area').': '.$record->area.'<br>':'' !!}
{!! $city? __('web.city').': '.$city.'<br>':'' !!}
{!! $record->getUserCountry($language->id) ? __('web.country').': '.$record->getUserCountry($language->id)->country_name .'<br>' : ''!!}
{!! (!$isKw && $record->pin_code)?__('web.pin_code').': '.$record->pin_code .'<br>' :''!!}
{!!$record->address_detail? __('web.address_detail').': '.$record->address_detail:''!!}
@endif
@endif
@endif
