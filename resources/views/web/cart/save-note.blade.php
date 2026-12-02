
<?php
$setting = \App\Helpers\Helper::getSetting();
$currency = Helper::getDefaultCurrency();

$giftWrapSetting = $setting->firstWhere('setting_key', 'Gift Wrap Amount') ?: $setting->firstWhere('id', 33);
$giftWrapAmount = ($giftWrapSetting && is_numeric($giftWrapSetting->setting_val)) ? (float) $giftWrapSetting->setting_val : 0.0;
$gift_price = $giftWrapAmount * (float)($currency->value ?? 1);
$giftMinPrice = \App\Helpers\Helper::getGiftMinPrice();

$giftBoxSetting = $setting->firstWhere('setting_key', 'Gift Box Amount') ?: $setting->firstWhere('id', 44);
$giftBoxAmount = ($giftBoxSetting && is_numeric($giftBoxSetting->setting_val)) ? (float) $giftBoxSetting->setting_val : 0.0;
$gift_box_price = $giftBoxAmount * (float)($currency->value ?? 1);
$giftBoxMinPrice = \App\Helpers\Helper::getGiftBoxMinPrice();
?>
<script>

    $(document).ready(function ()
    {

        

        $(".qty_add").keyup(function ()
        {
            var quantity = 1;
            var id = $(this).attr("data-id");
            var productid = $(this).attr("data-productid");
            var q = 1;
            var qty = parseInt($(this).closest(".counter").attr("data-maximum"));

            var x = $(this).val();
            var selMonograms = 0;
            if ($(this).closest(".cart-item").length > 0) {
                selMonograms = $(".monogram-information-" + id).length;
            } else if ($(this).closest(".product-options").length > 0) {
                selMonograms = $(".monogram-information-" + id).length;
            }
//        alert(selMonograms);
//        alert(x);
            if ($.isNumeric(x)) {
                $(this).closest(".form-item").find(".remains").removeClass("red");
                if (x >= 1 && x < qty) {
                    if (x < selMonograms) {
                        alert("Please remove a Monogram Style before decreasing the quantity");
                        $(this).val($(this).closest(".counter").attr("data-quantity"));
                    } else if (x == selMonograms) {

                        if ($(this).closest(".cart-item").length > 0) {
                            $(this).closest(".cart-item").find(".addMonogramLink").find(".link-button").attr("disabled", "disabled");
                        } else if ($(this).closest(".product-options").length > 0) {
                            $(".addMonogramButton").attr("disabled", "disabled");
//                        if ($(".products-detail .applyMonogramStyles input[name='applyAll']").is(":checked")) {
//                            $(".addMonogramButton").attr("disabled", "disabled");
//                        } else {
//                            $(".addMonogramButton").removeAttr("disabled");
//                        }
                        }
                        $(this).closest(".counter").find(".decrease").removeAttr("disabled");
                        $(this).closest(".counter").attr("data-quantity", x);
                    } else if (x >= selMonograms) {
                        $(this).closest(".counter").find(".decrease").removeAttr("disabled");
                        if ($(this).closest(".cart-item").length > 0) {
                            $(this).closest(".cart-item").find(".addMonogramLink").find(".link-button").removeAttr("disabled");
                        } else if ($(this).closest(".product-options").length > 0) {
                            //$(".addMonogramButton").removeAttr("disabled");
                            if ($('input[name="applyAll_' + id + '"]').is(":checked")) {
                                $(".addMonogramButton").attr("disabled", "disabled");
                            } else {
                                $(".addMonogramButton").removeAttr("disabled");
                            }
                        }
                        $(this).closest(".counter").attr("data-quantity", x);
                    }

                    if (x == 1) {


                        $('input[name="applyAll_' + id + '"]').prop('checked', false);
                        $('input[name="applyAll_' + id + '"]').removeAttr('checked');
                        $('.applyMonogramStyles2').addClass("hide");
                        $('.applyMonogramStyles_' + id).addClass("hide");

                    } else
                    {
                        $('.applyMonogramStyles2').removeClass("hide");
                        $('.applyMonogramStyles_' + id).removeClass("hide");
                    }


                    if (selMonograms > 1)
                    {
                        $('input[name="applyAll_' + id + '"]').prop('checked', false);
                        $('input[name="applyAll_' + id + '"]').removeAttr('checked');
                        $('.applyMonogramStyles_' + id).addClass("hide");
                        $('.applyMonogramStyles2').addClass("hide");
                    }

                }


                if (x >= 1 && x < qty) {
                    quantity = x;
                } else {
                    $(this).closest(".form-item").find(".remains").addClass("show").addClass("red");
                    $(this).val(qty);
                    quantity = qty
                }
            } else {
                $(this).closest(".counter").find(".remains").addClass("red");
                $(this).val("");
                //alert("The number of quantities should be a number and cannot exceed the maximum available number of quantities.");
            }

            var currentId = $(this).attr("data-id") || $(this).attr("data-product");
            qty_update(currentId, quantity);

        });

        $(".qty_add").blur(function () {
            var quantity = 1;
            var id = $(this).attr("data-id");
            var productid = $(this).attr("data-productid");


            var selMonograms = 0;
            if ($(this).closest(".cart-item").length > 0) {
                selMonograms = $(".monogram-information-" + id).length;
            } else if ($(this).closest(".product-options").length > 0) {
                selMonograms = $(".monogram-information-" + id).length;
            }
            if ($(this).val() == "")
            {
                if (selMonograms > 0)
                {
                    quantity = selMonograms;
                }
                $(this).val(quantity);
            }
            var currentId = $(this).attr("data-id") || $(this).attr("data-product");
            qty_update(currentId, quantity);

        });

        $(".increase_cart").off('click.cartUpdate').on('click.cartUpdate', function (e) {
            var product_id = $(this).attr("data-id") || $(this).attr("data-product");
            if (activeQtyRequests[product_id]) {
                e.preventDefault();
                e.stopImmediatePropagation();
                return false;
            }
            var $counter = $(this).closest('.counter');
            var $input = $counter.find('input.prod-count');
            if (!$input.length) {
                $input = $('.quantity_' + product_id);
            }
            var x = parseInt($input.val(), 10);
            var max = parseInt($counter.attr("data-maximum"), 10);
            if (isNaN(x) || x < 1) {
                x = 1;
            }
            if (!isNaN(max) && x > max) {
                x = max;
            }
            $input.val(x);
            qty_update(product_id, x);
        });
        $(".decrease_cart").off('click.cartUpdate').on('click.cartUpdate', function (e) {
            var product_id = $(this).attr("data-id") || $(this).attr("data-product");
            if (activeQtyRequests[product_id]) {
                e.preventDefault();
                e.stopImmediatePropagation();
                return false;
            }
            var $counter = $(this).closest('.counter');
            var $input = $counter.find('input.prod-count');
            if (!$input.length) {
                $input = $('.quantity_' + product_id);
            }
            var x = parseInt($input.val(), 10);
            var max = parseInt($counter.attr("data-maximum"), 10);
            if (isNaN(x) || x < 1) {
                x = 1;
            }
            if (!isNaN(max) && x > max) {
                x = max;
            }
            $input.val(x);
            qty_update(product_id, x);
        });

    });

    function binding()
    {

    }

    var activeQtyRequests = {};

    function qty_update(product_id, qty)
    {
        var giftMinPrice = "{{$giftMinPrice *  $currency->value}}";
        var currency = "{{$currencyCode}}";
        var gift_price = "{{$gift_price }}";

        var safeQty = parseInt(qty, 10);
        if (isNaN(safeQty) || safeQty < 1) {
            safeQty = 1;
        }

        if (activeQtyRequests[product_id]) {
            return false;
        }

        var $itemCounter = $('input[name="quantity_' + product_id + '"]').closest('.counter');
        $itemCounter.find('.increase_cart, .decrease_cart').prop('disabled', true).css('pointer-events', 'none').css('opacity', '0.6');

        activeQtyRequests[product_id] = $.ajax({
            type: 'POST',
            url: "{{route('web.product.update_quantity')}}",
            beforeSend: function ()
            {
                $("#preloader").stop(true, true).removeAttr("style").addClass("show").show();
            },
            complete: function ()
            {
                $("#preloader").stop(true, true).removeClass("show").fadeOut("slow");
                var $c = $('input[name="quantity_' + product_id + '"]').closest('.counter');
                $c.find('.increase_cart, .decrease_cart').prop('disabled', false).css('pointer-events', '').css('opacity', '');
                delete activeQtyRequests[product_id];
            },
            data: {
                'id': product_id,
                'is_gift': $("#gift_wrap").is(":checked") ? 1 : 0,
                'quantity': safeQty,
                '_token': '{{ csrf_token()}}'
            },
            success: (data) => {
                if (data)
                {
                    if (data.status)
                    {
                        for (var i = 0; i < data.data.length; i++)
                        {
                            var sizeId = data.data[i].size_id;
                            var colorId = data.data[i].color_id;
                            if (!sizeId)
                            {
                                sizeId = "s";
                            }
                            if (!colorId)
                            {
                                colorId = "c";
                            }
                            var productPriceHtml = data.data[i].price + ' ' + currency;
                            if (data.data[i].is_active == 0)
                            {
                                productPriceHtml = "<s>" + productPriceHtml + "</s>";
                            }
                            if (parseFloat(data.data[i].total) < parseFloat(giftMinPrice))
                            {
                                $('.gift_wrap_price').html('');
                                $('.gift_wrap_price').html(parseFloat(gift_price).toFixed(3) + ' ' + currency);
                                $('.gift-amount').html('');
                                $('.gift-amount').html(parseFloat(gift_price).toFixed(3) + ' ' + currency);

                            } else
                            {
                                $('.gift_wrap_price').html('');
                                $('.gift-amount').html('');
                                $('.gift_wrap_price').html(parseFloat(0.000).toFixed(3) + ' ' + currency);
                                $('.gift-amount').html(parseFloat(0.000).toFixed(3) + ' ' + currency);
                            }
                            var shipping = data.shipping;
                           var productShipping = data.productShipping || {};
                           var shippingUnavailable = data.shippingUnavailable === true;
                            $('.product_price_' + data.data[i].id + '_' + sizeId + '_' + colorId).html(productPriceHtml);
                            $('.sub_total').html(data.data[i].regular_total + ' ' + currency);
                            $('.sub_total').attr('data-subtotal', data.data[i].regular_total);
                            $('.grand-total').html(data.data[i].final_total + ' ' + currency);
                            $('.grand-total').attr('data-grand-total', data.data[i].final_total);
                            $('.coupon-final-discount').html(data.data[i].couponDiscountFinal + ' ' + currency);

                            var itemCartId = data.data[i].id + '_' + sizeId + '_' + colorId;
                            var isSameApplied = $('input[name="applyAll_' + itemCartId + '"]').is(':checked');
                            var baseMonoPrice = parseFloat($('#monoPriceData').val()) || 2.500;
                            var itemQty = parseInt($('input[name="quantity_' + itemCartId + '"]').val()) || safeQty;
                            var displayMono = isSameApplied ? baseMonoPrice.toFixed(3) : baseMonoPrice.toFixed(3);
                            $('.monogramSummary-' + itemCartId).find('.monogram-price').text('(+' + displayMono + ' ' + currency + ')');
                            if (shippingUnavailable) {
                                // FedEx unavailable â€” hide product-box shipping labels and mark Price Detail as unavailable
                                $('.product-shipping-charge').closest('.delivery-information').hide();
                                $('.shipping-price').html('{{__("web.shipping_unavailable")}}');
                            } else {
                                $('.shipping-price').html(shipping + ' ' + currency);
                                // Apply per-product shipping to each product box individually
                                if (Object.keys(productShipping).length > 0) {
                                    $.each(productShipping, function(key, productShippingAmt) {
                                        var amt = parseFloat(String(productShippingAmt).replace(',', ''));
                                        var $span = $('.product-shipping-charge[data-item-id="' + key + '"]');
                                        if (!$span.length) {
                                            $span = $('.product-shipping-charge[data-product-id="' + key + '"]');
                                        }
                                        if ($span.length) {
                                            if (amt > 0) {
                                                $span.closest('.delivery-information').show();
                                                $span.html(parseFloat(amt).toFixed(3) + ' ' + currency);
                                            } else {
                                                $span.closest('.delivery-information').hide();
                                            }
                                        }
                                    });
                                } else {
                                    // Fallback: cart total to all boxes (KWD or no per-product data)
                                    $('.product-shipping-charge').html(shipping + ' ' + currency);
                                }
                            }
                            $('.tax').html(data.data[i].tax + ' ' + currency);
                        }
                        $('.user_cart').html(data.page.view);
                        cartActions();
                    } else
                    {

                    }
                }
            },
            error: function (xhr)
            {
            }
        });


        var selectedQty = $('input[name="quantity_' + product_id + '"]').val();

        var selMonograms = $(".monogram-information-" + product_id).length;


        if (parseInt(selectedQty) > 1 && parseInt(selMonograms) == 1) {
            $('.applyMonogramStyles_' + product_id).removeClass("hide").addClass("show");
        }
    }



    $(".apply_same2").click(function () {
        var cart_id = $(this).attr('data-id');
        var monocount = $('.monogram-information-' + cart_id).length;
        if (monocount > 0)
        {
            var isChecked = $(this).is(":checked");
            if (isChecked) {
                if (monocount == 1)
                {
                    $(this).closest(".product-options").find(".addMonogramButton").attr("disabled", "disabled");
                    $(this).closest(".cart-item").find(".addMonogramLink").find(".link-button").attr("disabled", "disabled");
                }
            } else {
                $(this).closest(".product-options").find(".addMonogramButton").removeAttr("disabled");
                $(this).closest(".cart-item").find(".addMonogramLink").find(".link-button").removeAttr("disabled");
            }

            var qty = parseInt($('input[name="quantity_' + cart_id + '"]').val()) || parseInt($('.quantity_' + cart_id).val()) || 1;
            var baseMonoPrice = parseFloat($('#monoPriceData').val()) || 2.500;
            var displayMonoPrice = isChecked ? baseMonoPrice.toFixed(3) : baseMonoPrice.toFixed(3);
            $('.monogramSummary-' + cart_id).find('.monogram-price').text('(+' + displayMonoPrice + ' ' + currency + ')');

            $.ajax({
                type: 'GET',
                url: $('#apply_same_url').val() + '/' + cart_id,
                data: {
                    'is_same': isChecked ? 1 : 0
                },
                success: (data) => {
                    if (data && data.status)
                    {
                        qty_update(cart_id, qty);
                    }
                }
            });
        } else
        {
            alert('please add monogram first');
            $(this).prop('checked', false);
            $(this).removeAttr('checked');
        }
    });




    $("#gift_wrap").change(function ()
    {
        giftwrap(0);
    });
    $("#gift_box").change(function ()
    {
        giftbox(0);
    });
    $(".place_order2").click(function ()
    {
        if (window.checkoutFlowBlocked || $(this).prop('disabled')) {
            return false;
        }
        $("#preloader").stop(true, true).removeAttr("style").addClass("show").show();
        giftwrap(1);

    });

    $(".buy_now2").click(function ()
    {
        if (window.checkoutFlowBlocked || $(this).prop('disabled')) {
            return false;
        }
        $("#preloader").stop(true, true).removeAttr("style").addClass("show").show();
        giftwrap(2);

    });



    $(".save_note").click(function ()
    {
        var id = $(this).attr("data-id");
        var note = $.trim($('.note_' + id).val());
        if (note == '')
        {
            $(".note-error-" + id).text("{{__('web.note-add-error-message')}}");
            $("#preloader").removeClass("show");

            setTimeout(function ()
            {
                $(".note-error-" + id).text("");
            }, 3000);
            return false;
        }

        $.ajax({
            type: 'POST',
            url: "{{route('web.product.add_note')}}",
            data: {
                'id': id,
                'note': note,
                '_token': '{{ csrf_token()}}'
            },
            success: (data) => {
                if (data)
                {

                    hideNote($("#addNote-" + id), id);
                    $(".custom-error2").show();
                    $(".note-success-" + id).text("{{__('web.note-add-message')}}");
                    // show_success("{{__('web.note-add-message')}}");
                } else
                {
                    //show_error("{{__('web.note-error-message')}}");
                }
            },
            error: function (xhr)
            {
            }
        });

    });

    $(".close-note").click(function ()
    {
        var id = $(this).attr("data-id");
        hideNote2($("#addNote-" + id), id);
    });


    $(".move_to_wishlist").click(function ()
    {
        var url = $(this).attr("data-href");
        window.location.href = url;
    });
    $(".delete_trash").click(function ()
    {
        var id = $(this).attr("data-id");
        var url = $(this).attr("data-href");
        var page = $(this).attr("data-page");
        var giftMinPrice = "{{$giftMinPrice *  $currency->value}}";
        var gift_price = "{{$gift_price }}";
        var regularCartItems = $('.cart-list > .cart-item.main-info').not('.gift-wrap-item').not('.custom-order-item').length;
        var isLastRegularItem = page == 'cart' && regularCartItems <= 1;

        if (isLastRegularItem) {
            $('.gift-wrap-item').addClass('hide');
            $('.cart-summary').addClass('hide');
        }

        $.ajax({
            url: url,
            beforeSend: function () {
                $("#preloader").stop(true, true).removeAttr("style").addClass("show").show();
            },
            complete: function () {
                $("#preloader").stop(true, true).removeClass("show").fadeOut("slow");
            },
            success: (data) => {
                if (data.status)
                {

                    var intlShippingStatusCount = parseInt($('#intlShippingStatusCount').val());
                    var intshipping =      $(this).attr('data-intshipping');
                    if(intshipping == 1)
                    {

                         if(intlShippingStatusCount >= 1)
                         {

                            intlShippingStatusCount = intlShippingStatusCount - 1;

                            $('#intlShippingStatusCount').val(intlShippingStatusCount);

                         }
                         if(intlShippingStatusCount == 0)
                            {

                                $('.not_deliver').hide();
                                $('.not_deliver').removeClass('sm-visible')


                            }

                    }

                    if(intlShippingStatusCount == 0)
                    {
                            $(".show_intl_box").unbind('click');
                            $('.show_intl_box_data').removeClass('show_intl_box');
                            $('.show_intl_box_data').addClass('buy_now2');
                              $(".buy_now2").unbind('click');
                              $(".buy_now2").click(function (e)
                                {
                                    e.preventDefault();
                                    $("#preloader").addClass("show");
                                    giftwrap(2);

                                });



                    }
                    var img = $('.image_' + id).attr('src');
                    $(".cart_remove_image").attr("src", img);
                    $("#itemRem").fadeIn();
                    setTimeout(() => {
                        $("#itemRem").fadeOut();
                    }, 3000);
                    $(".cart_" + id).remove();
                    if (data.count == 0)
                    {
                        if (page == 'cart')
                        {
                            if (window.customizedOrderState && Array.isArray(window.customizedOrderState.items) && window.customizedOrderState.items.length > 0) {
                                location.reload();
                            } else {
                                $('.cart-list').html('<p> Shopping Cart is Empty</p>');
                                $('.gift-wrap-item').addClass('hide');
                                $('.cart-summary').addClass('hide');
                            }
                        } else
                        {
                            location.reload();
                        }

                    } else
                    {
                        for (var i = 0; i < data.data.length; i++)
                        {
                            var sizeId = data.data[i].size_id;
                            if (!sizeId)
                            {
                                sizeId = "";
                            }
                            var productPriceHtml = data.data[i].price + ' ' + currency;
                            if (data.data[i].is_active == 0)
                            {
                                productPriceHtml = "<s>" + productPriceHtml + "</s>";
                            }

                            if (parseFloat(data.data[i].total) < parseFloat(giftMinPrice))
                            {

                                $('.gift_wrap_price').html('');
                                $('.gift_wrap_price').html(parseFloat(gift_price).toFixed(3) + ' ' + currency);
                                $('.gift-amount').html(parseFloat(gift_price).toFixed(3) + ' ' + currency);

                            }
                            $('.product_price_' + data.data[i].id + '_' + sizeId).html(productPriceHtml);
                            $('.sub_total').html(data.data[i].id).html(data.data[i].regular_total + ' ' + currency);
                            $('.grand-total').html(data.data[i].final_total + ' ' + currency);
                            $('.shipping-price').html(data.data[i].shipping + ' ' + currency);
                            var productShipping = data.productShipping || {};
                            if (Object.keys(productShipping).length > 0) {
                                $.each(productShipping, function(key, productShippingAmt) {
                                    var amt = parseFloat(String(productShippingAmt).replace(',', ''));
                                    var $span = $('.product-shipping-charge[data-item-id="' + key + '"]');
                                    if (!$span.length) {
                                        $span = $('.product-shipping-charge[data-product-id="' + key + '"]');
                                    }
                                    if ($span.length) {
                                        if (amt > 0) {
                                            $span.closest('.delivery-information').show();
                                            $span.html(parseFloat(amt).toFixed(3) + ' ' + currency);
                                        } else {
                                            $span.closest('.delivery-information').hide();
                                        }
                                    }
                                });
                            }


                            $('.coupon-final-discount').html(data.data[i].couponDiscountFinal + ' ' + currency);

                            $('.tax').html(data.data[i].tax + ' ' + currency);
                        }
                    }
                    $('.user_cart').html('');
                    $('.user_cart').html(data.view);
                }
            },
            error: function (xhr)
            {
            }
        });
        // window.location.href = url;
    });


    function hideNote(currentElement, id)
    {

        var ic = currentElement.children("i");
        ic.removeClass("icon-minus").addClass("icon-plus");
        var el = currentElement.parent().next(".textarea");


        $(".textarea_" + id).removeClass("show");
    }
    function hideNote2(currentElement, id)
    {

        var ic = currentElement.children("i");
        ic.removeClass("icon-minus").addClass("icon-plus");
        var el = currentElement.parent().next(".textarea");



    }


    function giftwrap(place_order)
    {
        var gift_price = "{{$gift_price}}";
        var gift_box_price = "{{$gift_box_price}}";
        var giftMinPrice = "{{$giftMinPrice *  $currency->value}}";
        var giftBoxMinPrice = "{{$giftBoxMinPrice *  $currency->value}}";
        var currencyCode = "{{$currencyCode}}";

        var is_gift = $("#gift_wrap").prop("checked") ? 1 : 0;
        var is_gift_box = $("#gift_box").prop("checked") ? 1 : 0;

        $.ajax({
            type: 'POST',
            url: "{{route('web.product.update_gift_warp')}}",
            beforeSend: function ()
            {
                $("#preloader").stop(true, true).removeAttr("style").addClass("show").show();
            },
            complete: function ()
            {
                $("#preloader").stop(true, true).removeClass("show").fadeOut("slow");
            },
            data: {
                'is_gift': is_gift,
                'title': $('.gift_title').val(),
                'message': $('.gift_message').val(),
                'is_gift_box': is_gift_box,
                'gift_box_title': $('.gift_box_title').val(),
                'gift_box_message': $('.gift_box_message').val(),
                '_token': '{{ csrf_token()}}'
            },
            success: (data) => {
                updateTotalsDOM(data, place_order);
            },
            error: function (xhr)
            {
            }
        });
    }

    function giftbox(place_order)
    {
        var gift_price = "{{$gift_price}}";
        var gift_box_price = "{{$gift_box_price}}";
        var giftMinPrice = "{{$giftMinPrice *  $currency->value}}";
        var giftBoxMinPrice = "{{$giftBoxMinPrice *  $currency->value}}";
        var currencyCode = "{{$currencyCode}}";

        var is_gift = $("#gift_wrap").prop("checked") ? 1 : 0;
        var is_gift_box = $("#gift_box").prop("checked") ? 1 : 0;

        $.ajax({
            type: 'POST',
            url: "{{route('web.product.update_gift_box')}}",
            beforeSend: function ()
            {
                $("#preloader").stop(true, true).removeAttr("style").addClass("show").show();
            },
            complete: function ()
            {
                $("#preloader").stop(true, true).removeClass("show").fadeOut("slow");
            },
            data: {
                'is_gift': is_gift,
                'title': $('.gift_title').val(),
                'message': $('.gift_message').val(),
                'is_gift_box': is_gift_box,
                'gift_box_title': $('.gift_box_title').val(),
                'gift_box_message': $('.gift_box_message').val(),
                '_token': '{{ csrf_token()}}'
            },
            success: (data) => {
                updateTotalsDOM(data, place_order);
            },
            error: function (xhr)
            {
            }
        });
    }

    function updateTotalsDOM(data, place_order)
    {
        var gift_price = "{{$gift_price}}";
        var gift_box_price = "{{$gift_box_price}}";
        var giftMinPrice = "{{$giftMinPrice *  $currency->value}}";
        var giftBoxMinPrice = "{{$giftBoxMinPrice *  $currency->value}}";
        var currency = "{{$currencyCode}}";

        var is_wrap_checked = $("#gift_wrap").prop("checked");
        var is_box_checked = $("#gift_box").prop("checked");

        if (is_wrap_checked) {
            $('.gift_wrap_item').removeClass('hide').addClass('show');
        } else {
            $('.gift_wrap_item').removeClass('show').addClass('hide');
            $('.gift_title').val('');
            $('.gift_message').val('');
        }

        if (is_box_checked) {
            $('.gift_box_item').removeClass('hide').addClass('show');
        } else {
            $('.gift_box_item').removeClass('show').addClass('hide');
            $('.gift_box_title').val('');
            $('.gift_box_message').val('');
        }

        for (var i = 0; i < data.data.length; i++)
        {
            var current_subtotal = parseFloat(data.data[i].regular_total || data.data[i].total);

            if (is_wrap_checked && current_subtotal < parseFloat(giftMinPrice)) {
                $('.gift_wrap_price').html(parseFloat(gift_price).toFixed(3) + ' ' + currency);
                $('.gift-amount').html(parseFloat(gift_price).toFixed(3) + ' ' + currency);
            } else {
                $('.gift_wrap_price').html(parseFloat(0.000).toFixed(3) + ' ' + currency);
                // $('.gift-amount').html(parseFloat(0.000).toFixed(3) + ' ' + currency);
            }

            if (is_box_checked && current_subtotal < parseFloat(giftBoxMinPrice)) {
                $('.gift_box_price').html(parseFloat(gift_box_price).toFixed(3) + ' ' + currency);
                $('.gift-box-amount').html(parseFloat(gift_box_price).toFixed(3) + ' ' + currency);
            } else {
                $('.gift_box_price').html(parseFloat(0.000).toFixed(3) + ' ' + currency);
                $('.gift-box-amount').html(parseFloat(0.000).toFixed(3) + ' ' + currency);
            }

            var newFinalTotal = parseFloat(data.data[i].final_total) || 0;
            $('.sub_total').html(data.data[i].regular_total + ' ' + currency);
            $('.sub_total').attr('data-subtotal', data.data[i].regular_total);
            $('.grand-total').html(data.data[i].final_total + ' ' + currency);
            $('.grand-total').attr('data-grand-total', data.data[i].final_total);
            $('.grand-total').attr('data-cart-base-total', data.data[i].final_total);
            $('.grand-total').data('cart-base-total', newFinalTotal);
            if (typeof window.customizedReviewSyncVisibleGrandTotal === 'function') {
                window.customizedReviewBaseGrandTotal = newFinalTotal;
                var currentAdvance = (typeof window.customizedReviewCurrentAdvance !== 'undefined') ? window.customizedReviewCurrentAdvance : 0;
                window.customizedReviewSyncVisibleGrandTotal(currentAdvance);
            }
            $('.coupon-final-discount').html(data.data[i].couponDiscountFinal + ' ' + currency);
            $('.shipping-price').html(data.shipping + ' ' + currency);
            var productShipping = data.productShipping || {};
            if (Object.keys(productShipping).length > 0) {
                $.each(productShipping, function(key, productShippingAmt) {
                    var amt = parseFloat(String(productShippingAmt).replace(',', ''));
                    var $span = $('.product-shipping-charge[data-item-id="' + key + '"]');
                    if (!$span.length) {
                        $span = $('.product-shipping-charge[data-product-id="' + key + '"]');
                    }
                    if ($span.length) {
                        if (amt > 0) {
                            $span.closest('.delivery-information').show();
                            $span.html(parseFloat(amt).toFixed(3) + ' ' + currency);
                        } else {
                            $span.closest('.delivery-information').hide();
                        }
                    }
                });
            }
            $('.tax').html(data.data[i].tax + ' ' + currency);
        }

        if (place_order == 1)
        {
            $("#preloader").removeClass("show");
            if (typeof checkoutUrl !== 'undefined') {
                window.location.href = checkoutUrl;
            } else {
                window.location.href = "{{route('web.checkout.index')}}";
            }
        }
        if (place_order == 2)
        {
            $("#preloader").removeClass("show");
            $('#cart_review_form').submit();
        }
    }

    $(document).ready(function() {
        window.storeUserOrderSubmitting = false;
        window.storeUserOrderAction = 'submit';
        window.storeUserOrderDeleteButton = null;
        window.storeUserOrderConfirmMessages = {
            submit: "{{ __('web.place_order_confirm_message') }}",
            delete: "{{ __('web.delete_invoice_confirm_message') }}"
        };

        function syncStoreUserConfirmModalContent() {
            var message = window.storeUserOrderAction === 'delete'
                ? window.storeUserOrderConfirmMessages.delete
                : window.storeUserOrderConfirmMessages.submit;
            var confirmLabel = window.storeUserOrderAction === 'delete'
                ? "{{ __('web.delete_action') }}"
                : "{{ __('web.confirmed') }}";

            $('#storeUserConfirmMessage').text(message);
            $('#confirmStoreOrderBtn').text(confirmLabel);
        }

        function openStoreUserConfirmModal() {
            var $modal = $('#storeUserConfirmModal');
            if (!$modal.length) {
                return;
            }

            $modal.modal('show');
        }

        function logBuyNowDebugState(actionSource) {
            var customState = window.customizedOrderState || {};
            var tempOrderId = customState.temporary_order_id || null;
            var actualOrderId = customState.order_id || null;
            var selectedPaymentMethod = $('input[name="paymentMethod"]:checked').val() || $('input[name="paymentMethod"]').val() || null;
            var cartItems = customState.items || [];
            var orderType = customState.type || null;
            var orderStatus = customState.status || null;

            var subTotal = 0;
            cartItems.forEach(function(item) {
                subTotal += parseFloat(item.total || 0) || 0;
            });
            var shipping = parseFloat(customState.shipping || 0) || 0;
            var advance = parseFloat((customState.payment && customState.payment.advance) || 0) || 0;
            var discount = (typeof getCustomizedCartDiscountAmount === 'function') ? getCustomizedCartDiscountAmount(subTotal) : 0;
            var totalAmount = Math.max(0, subTotal + shipping - discount);
            var pendingAmount = Math.max(0, totalAmount - advance);

            console.log('[BUY_NOW_DEBUG] Buy Now clicked', {
                actionSource: actionSource,
                temporaryOrderId: tempOrderId,
                actualOrderId: actualOrderId,
                selectedPaymentMethod: selectedPaymentMethod,
                totalAmount: totalAmount,
                advanceAmount: advance,
                pendingAmount: pendingAmount,
                cartItems: cartItems,
                orderType: orderType,
                orderStatus: orderStatus
            });

            console.log('[BUY_NOW_DEBUG] Validating payment method');
            if (!selectedPaymentMethod) {
                console.log('[BUY_NOW_DEBUG] Validation failed', {
                    reason: 'No payment method selected'
                });
            } else {
                console.log('[BUY_NOW_DEBUG] Validation passed');
            }

            console.log('[BUY_NOW_DEBUG] Preparing request payload');
            var $form = $('#cart_review_form');
            if ($form.length) {
                var formDataArray = $form.serializeArray();
                var payloadObject = {};
                $.each(formDataArray, function(i, field) {
                    if (payloadObject[field.name]) {
                        if (!Array.isArray(payloadObject[field.name])) {
                            payloadObject[field.name] = [payloadObject[field.name]];
                        }
                        payloadObject[field.name].push(field.value);
                    } else {
                        payloadObject[field.name] = field.value;
                    }
                });

                console.log('[BUY_NOW_DEBUG] API URL:', $form.attr('action') || window.location.href);
                console.log('[BUY_NOW_DEBUG] API PAYLOAD:', payloadObject);
                console.log('[BUY_NOW_DEBUG] API request starting');
            }
        }

        $('.buy_now').click(function(e) {
            logBuyNowDebugState('buy_now_button_click');

            if (window.checkoutFlowBlocked || $(this).prop('disabled')) {
                console.log('[BUY_NOW_DEBUG] Validation failed', {
                    reason: 'checkoutFlowBlocked or button disabled'
                });
                e.preventDefault();
                return false;
            }
            if ($(this).hasClass('delete-customized-invoice')) {
                e.preventDefault();
                window.storeUserOrderAction = 'delete';
                window.storeUserOrderDeleteButton = $(this);
                syncStoreUserConfirmModalContent();
                if ($('#storeUserConfirmModal').length > 0) {
                    openStoreUserConfirmModal();
                } else {
                    $("#preloader").addClass("show");
                }
                return false;
            }
            window.storeUserOrderAction = 'submit';
            window.storeUserOrderDeleteButton = null;
            syncStoreUserConfirmModalContent();
            if ($('#storeUserConfirmModal').length > 0) {
                e.preventDefault();
                openStoreUserConfirmModal();
            } else {
                 $("#preloader").addClass("show");
            }
        });

        $('#confirmStoreOrderBtn').click(function() {
            if (window.storeUserOrderAction === 'delete') {
                var $button = window.storeUserOrderDeleteButton || $('.delete-customized-invoice').first();
                if (!$button.length) {
                    return;
                }

                $("#preloader").addClass("show");
                $button.prop('disabled', true);

                $.ajax({
                    type: 'POST',
                    url: "{{ route('web.cart.remove_customized_order') }}",
                    data: {
                        _token: "{{ csrf_token() }}"
                    },
                    complete: function() {
                        $button.prop('disabled', false);
                        $("#preloader").removeClass("show");
                    },
                    success: function(response) {
                        $('#storeUserConfirmModal').modal('hide');
                        if (response && response.status) {
                            window.location.reload();
                        }
                    },
                    error: function() {
                        $('#storeUserConfirmModal').modal('hide');
                    }
                });
                return;
            }

            logBuyNowDebugState('confirm_store_order_modal_btn');
            window.storeUserOrderSubmitting = true;
            $("#preloader").addClass("show");
            $('#cart_review_form').submit();
            $('#storeUserConfirmModal').modal('hide');
        });

        $('#cart_review_form').on('submit', function(e) {
            logBuyNowDebugState('cart_review_form_submit');
        });

        $('#storeUserConfirmModal').on('show.bs.modal', function() {
            syncStoreUserConfirmModalContent();
        });

        $('#storeUserConfirmModal').on('click', '[data-dismiss="modal"]', function() {
            if (!window.storeUserOrderSubmitting) {
                $("#preloader").stop(true, true).removeClass("show").fadeOut("slow");
            }
        });

        $('#storeUserConfirmModal').on('hidden.bs.modal', function() {
            if (window.storeUserOrderSubmitting) {
                return;
            }
            window.storeUserOrderAction = 'submit';
            window.storeUserOrderDeleteButton = null;
            syncStoreUserConfirmModalContent();
            $("#preloader").stop(true, true).removeClass("show").fadeOut("slow");
        });
    });
</script>
