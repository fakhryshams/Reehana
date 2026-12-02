@extends('layout/main')
@section('page_title',  trans('admin.order'))
@section('additional_css')
<link rel="stylesheet" href="{{asset('plugins/select2/css/select2.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="{{asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css')}}">
@endsection
@php
    $orderType = app('App\UserModel\Order')->getOrderTypes();
@endphp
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
                        <li class="breadcrumb-item active">{{__('admin.list')}}</li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <!-- /.row -->
            <div class="row">
                <div class="col-12">
                    <form class="list-table" method="get" action="{{route('admin.order.index')}}">
                        <div class="row">
                            <div class="col-12">
                                <section class="content">
                                    <div class="card {{config('custom.card-primary')}}">
                                        <div class="card-body pb-0">
                                            <div class="row">
                                                <div class="form-group col-md-4 col-sm-12">
                                                    <select name="_os[]"  class="form-control select2 select-status {{config('custom.select2-css')}}" data-dropdown-css-class="{{config('custom.select2-css')}}" multiple="" style="width: 100%">
                                                        @foreach($orderStatus as $ostatus)
                                                        <option value="{{$ostatus->id}}" {{ (collect($filter['orderStatus'])->contains($ostatus->id)) ? 'selected':'' }}>{{ucfirst($ostatus->order_status)}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>  
                                                <div class="form-group col-md-4 col-sm-12">
                                                    <select name="_c[]"  class="form-control select2 select-country {{config('custom.select2-css')}}" data-dropdown-css-class="{{config('custom.select2-css')}}" multiple="" style="width: 100%">
                                                        @foreach($country as $country)
                                                        @php
                                                        $description = $country->getCountryDescription();
                                                        @endphp
                                                        <option value="{{$country->id}}" {{ (collect($filter['country'])->contains($country->id)) ? 'selected':'' }}>{{$description?ucfirst($description->country_name):''}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>  
                                                <div class="form-group col-md-4 col-sm-12">
                                                    <select name="_ty[]"  class="form-control select2 select-type {{config('custom.select2-css')}}" data-dropdown-css-class="{{config('custom.select2-css')}}" multiple="" style="width: 100%">
                                                        @foreach($orderType as $key => $value)
                                                        <option value="{{$key}}" {{ (collect($filter['orderType'])->contains($key)) ? 'selected':'' }}>{{ucfirst($value)}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>  
                                            </div>  
                                        </div>
                                        <input type="hidden" name="coupon" value="{{$filter['coupon']}}">
                                        <div class="card-footer">
                                            <div class="btn-toolbar float-right">
                                                <div class="btn-group">
                                                    <button type="submit" class="{{config('custom.btn-success-form')}}" title="{{__('admin.search')}}">{{__('admin.search')}}</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                        <div class="card {{config('custom.card-primary')}}">
                            <div class="table-card card-header pl-0">   
                                <div class="card-tools w-100">
                                    @include('common/paginate')
                                    {!! Helper::printPageRecord($orders) !!}
                                    <div class="input-group input-group-sm float-right custom-search">
                                        <input type="text" name="q" class="form-control float-right float-sm-right" placeholder="{{__('admin.search')}}" value="{{isset($searchText)?$searchText:''}}">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-default" title="{{__('admin.search')}}"><i class="fas fa-search"></i></button>
                                            <a class="pl-2" href="{{route('admin.order.order-index-export')}}"><button type="button" class="{{config('custom.btn-primary','btn btn-outline-primary')}} add-new-btn" title="{{__('admin.export')}}">{{__('admin.export')}}</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <table class="table normal-table table-striped">
                                <thead>
                                    <tr>
                                        <th class="asc-desc" id="@if($sortKey=='id'){{$sortVal}}@endif">{{__('admin.order_no')}}<input @if($sortKey!='id')disabled=""@endif  type="hidden" name="id" value="@if($sortKey=='id'){{$sortVal}}@endif"></th>
                                        <th class="asc-desc" id="@if($sortKey=='name'){{$sortVal}}@endif">{{__('admin.name')}}<input @if($sortKey!='name')disabled=""@endif  type="hidden" name="name" value="@if($sortKey=='name'){{$sortVal}}@endif"></th>
                                        <th class="asc-desc" id="@if($sortKey=='email'){{$sortVal}}@endif">{{__('admin.email')}}<input @if($sortKey!='email')disabled=""@endif  type="hidden" name="email" value="@if($sortKey=='email'){{$sortVal}}@endif"></th>
                                        <th class="text-center asc-desc">{{__('admin.type')}}</th>
                                        <th class="text-center asc-desc" id="@if($sortKey=='paid_amount'){{$sortVal}}@endif">{{__('admin.advance_payment')}}<input @if($sortKey!='paid_amount')disabled=""@endif  type="hidden" name="paid_amount" value="@if($sortKey=='paid_amount'){{$sortVal}}@endif"></th>
                                        <th class="text-center asc-desc" id="@if($sortKey=='pending_amount'){{$sortVal}}@endif">{{__('admin.pending_amount')}}<input @if($sortKey!='pending_amount')disabled=""@endif  type="hidden" name="pending_amount" value="@if($sortKey=='pending_amount'){{$sortVal}}@endif"></th>
                                        <th class="text-center asc-desc" id="@if($sortKey=='order_total'){{$sortVal}}@endif">{{__('admin.total')}}<input @if($sortKey!='order_total')disabled=""@endif  type="hidden" name="order_total" value="@if($sortKey=='order_total'){{$sortVal}}@endif"></th>
                                        <th class="text-center asc-desc" id="@if($sortKey=='order_status'){{$sortVal}}@endif">{{__('admin.order_status')}}<input @if($sortKey!='order_status')disabled=""@endif  type="hidden" name="order_status" value="@if($sortKey=='order_status'){{$sortVal}}@endif"></th>
                                        <th class="text-center asc-desc" id="@if($sortKey=='country'){{$sortVal}}@endif">{{__('admin.country')}}<input @if($sortKey!='country')disabled=""@endif  type="hidden" name="country" value="@if($sortKey=='country'){{$sortVal}}@endif"></th>
                                        <th class="text-center asc-desc" id="@if($sortKey=='created_at'){{$sortVal}}@endif">{{__('admin.order-date')}}<input @if($sortKey!='created_at')disabled=""@endif  type="hidden" name="created_at" value="@if($sortKey=='created_at'){{$sortVal}}@endif"></th>
                                        <th class="text-center asc-desc" id="@if($sortKey=='payment_method'){{$sortVal}}@endif">{{__('admin.payment-method')}}<input @if($sortKey!='payment_method')disabled=""@endif  type="hidden" name="payment_method" value="@if($sortKey=='payment_method'){{$sortVal}}@endif"></th>
                                        <th class="text-center asc-desc" id="@if($sortKey=='user_agent_name'){{$sortVal}}@endif">{{__('admin.source')}}<input @if($sortKey!='user_agent_name')disabled=""@endif  type="hidden" name="user_agent_name" value="@if($sortKey=='user_agent_name'){{$sortVal}}@endif"></th>
                                        @canany([config('custom_middleware.view_order')])
                                        <th class="">{{__('admin.action')}}</th>
                                        @endcanany
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $record)
                                    <tr>
                                        <td class="text-center">{{$record->id}}</td>
                                        <?php
                                        $user               = $record->getUser();
                                        $userAddress        = $record->getUserAddress();
                                        $userAddressCountry = $userAddress ? $userAddress->getUserCountry() : '';
                                        $orderStatus        = $record->getOrderStatus();
                                        $orderStatus        = $orderStatus ? $orderStatus->order_status : '';
                                        $paymentMethod      = $record->getPaymentMethodDetail();
                                        $cDetails = json_decode($record->custom_order_details, true);
                                        $cCust = $cDetails['customer'] ?? null;
                                        $actualShippingAddr = $record->getShippingAddress();
                                        $sName = $actualShippingAddr ? ($actualShippingAddr->first_name . ' ' . $actualShippingAddr->last_name) : '';
                                        $sEmail = $actualShippingAddr ? $actualShippingAddr->email : '';
                                        $resolvedCustName = !empty($cCust['name']) ? ucfirst($cCust['name']) : (!empty(trim($sName)) ? ucfirst(trim($sName)) : ($user ? ucfirst($user->first_name . ' ' . $user->last_name) : ''));
                                        $resolvedCustEmail = !empty($cCust['email']) ? $cCust['email'] : (!empty($record->email) ? $record->email : (!empty($sEmail) ? $sEmail : ($user ? $user->email : '')));
                                        ?>
                                        <td>{{!empty($resolvedCustName) ? $resolvedCustName : ($user ? ucfirst($user->first_name.' '.$user->last_name) : '')}}</td>
                                        <td>{{!empty($resolvedCustEmail) ? $resolvedCustEmail : ($user ? $user->email : '')}}</td>
                                        <td class="text-center">
                                            @if($record->custom_order_type)
                                            <span class="badge {{ $customizedBadgeColor[$record->custom_order_type] ?? 'badge-secondary' }}">{{ ucfirst(str_replace('_', ' ', $record->custom_order_type)) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if(!empty($record->paid_amount) && $record->custom_order_type)
                                            {{Helper::formatNumber($record->paid_amount)}} <small> {{ $record->currency_code 
    ?? ($currency ? $currency->code : config('custom.currency')) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center text-danger font-weight-bold">
                                            @if(!empty($record->pending_amount) && $record->custom_order_type)
                                            {{Helper::formatNumber($record->pending_amount)}} <small> {{ $record->currency_code 
    ?? ($currency ? $currency->code : config('custom.currency')) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">{{Helper::formatNumber($record->order_total)}} <small> {{ $record->currency_code 
    ?? ($currency ? $currency->code : config('custom.currency')) }}</small></td>
                                        <td class="text-center"><span class="badge {{ $badgeColor[$record->order_status] ?? 'badge-secondary' }}">{{$orderStatus}}</span></td>
                                        <td class="text-center">{{$userAddressCountry?ucfirst($userAddressCountry->country_name):""}}</td>
                                        <td class="text-center">{{\Carbon\Carbon::parse($record->created_at)->format(config('custom.php_datetime_format'))}}</td>
                                        <td class="text-center">{{ Helper::getPaymentMethodByID($record->payment_method) ?: ($paymentMethod?$paymentMethod->payment_method_name:'') }}</td>
                                        <td class="text-center">{{$record->user_agent_name ? $record->user_agent_name : '-'}}</td>
                                        @canany([config('custom_middleware.view_order')])
                                        <td class="">
                                            @if($record->custom_order_type)
                                                <a href="{{route('admin.order.customized-order.vieworder',['id'=>$record->id])}}"><button type="button" class="{{config('custom.btn-primary','btn btn-outline-primary btn-sm')}}" title="{{__('admin.view_order')}}"><i class="fas fa-eye"></i></button></a>
                                            @else
                                                <a href="{{route('admin.order.vieworder',['id'=>$record->id])}}"><button type="button" class="{{config('custom.btn-primary','btn btn-outline-primary btn-sm')}}" title="{{__('admin.view_order')}}"><i class="fas fa-eye"></i></button></a>
                                            @endif
                                            @can(config('custom_middleware.delete_order_order'))
                                            @if(collect(config('custom_web.can_delete_status'))->contains($record->order_status))
                                            <a onclick="showSweetAlert('{{route('admin.order.delete',['id'=>$record->id,'page'=>'o'])}}')"><button type="button" class="{{config('custom.btn-danger','btn btn-outline-danger btn-sm')}}" title="{{__('admin.delete')}}"><i class="fas fa-trash"></i></button></a>
                                            @endif
                                            @endcan
                                        </td>
                                        @endcanany
                                    </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>

                            <!-- /.card-body -->
                        </div>
                      
						<div class="table-pagination pt20 float-right">
                            {{$orders->links('pagination::bootstrap-4')}}
                        </div>
                    </form>
                    <!-- /.card -->
                </div>
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
</div>
@endsection
@section('page_specific_js')
@include('common/sorting')
@include('layout/datatable')
@include('layout/sweetalert')
@include('layout/select2') 
<script>
    $(document).ready(function ()
    {
    $(".select-status").select2({
    placeholder: "{{__('admin.filter_by_order_status')}}",
            allowClear: true
    });
    $(".select-country").select2({
    placeholder: "{{__('admin.filter_by_country')}}",
            allowClear: true
    });
    $(".select-type").select2({
    placeholder: "{{__('admin.filter_by_order_type')}}",
            allowClear: true
    });
    });
</script>
@endsection
