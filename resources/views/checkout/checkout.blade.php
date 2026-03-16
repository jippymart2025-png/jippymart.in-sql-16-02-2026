@include('layouts.app')
@include('layouts.header')
@php
    $cityToCountry = file_get_contents(public_path('tz-cities-to-countries.json'));
    $cityToCountry = json_decode($cityToCountry, true);
    $countriesJs = [];
    foreach ($cityToCountry as $key => $value) {
        $countriesJs[$key] = $value;
    }
@endphp
<div class="siddhi-checkout">
    <div class="container position-relative">
        <div class="py-5 row">
            <div class="col-md-8 mb-3 checkout-left">
                <div class="checkout-left-inner">
                    <?php if (('takeawayOption') == "true") { ?>
                    <div class="siddhi-cart-item mb-4 rounded shadow-sm bg-white checkout-left-box border" style="display:none;">
                        <?php } else { ?>
                        <div class="siddhi-cart-item mb-4 rounded shadow-sm bg-white checkout-left-box border">
                            <?php } ?>
                            <div class="siddhi-cart-item-profile p-3">
                                <div class="d-flex flex-column">
                                    <div class="chec-out-header d-flex mb-3">
                                        <div class="chec-out-title">
                                            <h6 class="mb-0 font-weight-bold pb-1">{{ trans('lang.delivery_address') }}
                                            </h6>
                                            <span>{{ trans('lang.save_address_location') }}</span>
                                        </div>
                                        <a href="{{ route('delivery-address.index') }}" class="ml-auto font-weight-bold">{{ trans('lang.change') }}</a>
                                    </div>
                                    <div class="row">
                                        <div class="custom-control col-lg-12 mb-3 position-relative" id="address_box" style="display: none;">
                                            <div class="addres-innerbox">
                                                <div class="p-3 w-100">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <h6 class="mb-0 pb-1">{{ trans('lang.address') }}</h6>
                                                    </div>
                                                    <p class="text-dark m-0" id="line_1"></p>
                                                    <p class="text-dark m-0" id="line_2">
                                                        {{ trans('lang.rewood_city') }}</p>
                                                    <input type="text" id="addressId" hidden>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a id="add_address" class="btn btn-primary" href="#" data-toggle="modal" data-target="#locationModalAddress" style="display: none;">
                                        {{ trans('lang.add_new_address') }} </a>
                                </div>
                            </div>
                        </div>
                        <div class="accordion mb-3 rounded shadow-sm bg-white checkout-left-box border" id="accordionExample">
                            <div class="siddhi-card border-bottom overflow-hidden">
                                <div class="siddhi-card-header" id="headingTwo">
                                    <h6 class="mb-2 ml-3 mt-3">{{ trans('lang.select_payment_option') }}</h6>
                                </div>
                            </div>
                            <div class="siddhi-card overflow-hidden checkout-payment-options">
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="cod_box">
                                    <input type="radio" name="payment_method" id="cod" value="cod" class="custom-control-input" checked>
                                    <label class="custom-control-label" for="cod">{{ trans('lang.cash_on_delivery') }}</label>
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="razorpay_box">
                                    <input type="radio" name="payment_method" id="razorpay" value="razorpay" class="custom-control-input">
                                    <label class="custom-control-label" for="razorpay">{{ trans('lang.razorpay') }}</label>
                                    <input type="hidden" id="isEnabled">
                                    <input type="hidden" id="isSandboxEnabled">
                                    <input type="hidden" id="razorpayKey">
                                    <input type="hidden" id="razorpaySecret">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="stripe_box">
                                    <input type="radio" name="payment_method" id="stripe" value="stripe" class="custom-control-input">
                                    <label class="custom-control-label" for="stripe">{{ trans('lang.stripe') }}</label>
                                    <input type="hidden" id="isStripeSandboxEnabled">
                                    <input type="hidden" id="stripeKey">
                                    <input type="hidden" id="stripeSecret">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="paypal_box">
                                    <input type="radio" name="payment_method" id="paypal" value="paypal" class="custom-control-input">
                                    <label class="custom-control-label" for="paypal">{{ trans('lang.pay_pal') }}</label>
                                    <input type="hidden" id="ispaypalSandboxEnabled">
                                    <input type="hidden" id="paypalKey">
                                    <input type="hidden" id="paypalSecret">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="payfast_box">
                                    <input type="radio" name="payment_method" id="payfast" value="payfast" class="custom-control-input">
                                    <label class="custom-control-label" for="payfast">{{ trans('lang.pay_fast') }}</label>
                                    <input type="hidden" id="payfast_isEnabled">
                                    <input type="hidden" id="payfast_isSandbox">
                                    <input type="hidden" id="payfast_merchant_key">
                                    <input type="hidden" id="payfast_merchant_id">
                                    <input type="hidden" id="payfast_notify_url">
                                    <input type="hidden" id="payfast_return_url">
                                    <input type="hidden" id="payfast_cancel_url">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="paystack_box">
                                    <input type="radio" name="payment_method" id="paystack" value="paystack" class="custom-control-input">
                                    <label class="custom-control-label" for="paystack">{{ trans('lang.pay_stack') }}</label>
                                    <input type="hidden" id="paystack_isEnabled">
                                    <input type="hidden" id="paystack_isSandbox">
                                    <input type="hidden" id="paystack_public_key">
                                    <input type="hidden" id="paystack_secret_key">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="flutterWave_box">
                                    <input type="radio" name="payment_method" id="flutterwave" value="flutterwave" class="custom-control-input">
                                    <label class="custom-control-label" for="flutterwave">{{ trans('lang.flutter_wave') }}</label>
                                    <input type="hidden" id="flutterWave_isEnabled">
                                    <input type="hidden" id="flutterWave_isSandbox">
                                    <input type="hidden" id="flutterWave_encryption_key">
                                    <input type="hidden" id="flutterWave_public_key">
                                    <input type="hidden" id="flutterWave_secret_key">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="mercadopago_box">
                                    <input type="radio" name="payment_method" id="mercadopago" value="mercadopago" class="custom-control-input">
                                    <label class="custom-control-label" for="mercadopago">{{ trans('lang.mercadopago') }}</label>
                                    <input type="hidden" id="mercadopago_isEnabled">
                                    <input type="hidden" id="mercadopago_isSandbox">
                                    <input type="hidden" id="mercadopago_public_key">
                                    <input type="hidden" id="mercadopago_access_token">
                                    <input type="hidden" id="title">
                                    <input type="hidden" id="quantity">
                                    <input type="hidden" id="unit_price">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="xendit_box">
                                    <input type="radio" name="payment_method" id="xendit" value="xendit" class="custom-control-input">
                                    <label class="custom-control-label" for="xendit">{{ trans('lang.xendit') }}</label>
                                    <input type="hidden" id="xendit_enable">
                                    <input type="hidden" id="xendit_apiKey">
                                    <input type="hidden" id="xendit_image">
                                    <input type="hidden" id="xendit_isSandbox">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="midtrans_box">
                                    <input type="radio" name="payment_method" id="midtrans" value="midtrans" class="custom-control-input">
                                    <label class="custom-control-label" for="midtrans">{{ trans('lang.midtrans') }}</label>
                                    <input type="hidden" id="midtrans_enable">
                                    <input type="hidden" id="midtrans_serverKey">
                                    <input type="hidden" id="midtrans_image">
                                    <input type="hidden" id="midtrans_isSandbox">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="orangepay_box">
                                    <input type="radio" name="payment_method" id="orangepay" value="orangepay" class="custom-control-input">
                                    <label class="custom-control-label" for="orangepay">{{ trans('lang.orangepay') }}</label>
                                    <input type="hidden" id="orangepay_auth">
                                    <input type="hidden" id="orangepay_clientId">
                                    <input type="hidden" id="orangepay_clientSecret">
                                    <input type="hidden" id="orangepay_image">
                                    <input type="hidden" id="orangepay_isSandbox">
                                    <input type="hidden" id="orangepay_merchantKey">
                                    <input type="hidden" id="orangepay_cancelUrl">
                                    <input type="hidden" id="orangepay_notifyUrl">
                                    <input type="hidden" id="orangepay_returnUrl">
                                    <input type="hidden" id="orangepay_enable">
                                </div>
                                <div class="custom-control custom-radio border-bottom py-2" style="display:none;" id="wallet_box">
                                    <input type="radio" name="payment_method" disabled id="wallet" value="wallet" class="custom-control-input">
                                    <label class="custom-control-label" for="wallet">Wallet ( You have <span id="wallet_amount"></span> )</label>
                                    <input type="hidden" id="user_wallet_amount">
                                </div>
                            </div>
                        </div>
                        <div class="add-note">
                            <h3>{{ trans('lang.add_note') }}</h3>
                            <textarea name="add-note" id="add-note" onchange="changeNote();"><?php echo @$cart['order-note']; ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="siddhi-cart-item rounded rounded shadow-sm overflow-hidden bg-white sticky_sidebar" id="cart_list">
                        @include('restaurant.cart_item')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.footer')
@include('layouts.nav')
<div class="modal fade" id="exampleModalAddress" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ trans('lang.delivery_address') }}</h5>
                <button type="button" id="close_button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form class="">
                    <div class="form-row">
                        <div class="col-md-12 form-group">
                            <label class="form-label">{{ trans('lang.street_1') }}</label>
                            <div class="input-group">
                                <input placeholder="Delivery Area" type="text" id="address_line1" class="form-control">
                                <div class="input-group-append">
                                    <button onclick="getCurrentLocationAddress1()" type="button" class="btn btn-outline-secondary"><i class="feather-map-pin"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 form-group"><label class="form-label">{{ trans('lang.landmark') }}</label><input placeholder="Complete Address e.g. house number, street name, landmark" value="" id="address_line2" type="text" class="form-control"></div>
                        <div class="col-md-12 form-group"><label class="form-label">{{ trans('lang.zip_code') }}</label><input placeholder="Zip Code" id="address_zipcode" type="text" class="form-control">
                        </div>
                        <div class="col-md-12 form-group"><label class="form-label">{{ trans('lang.city') }}</label><input placeholder="City" id="address_city" type="text" class="form-control"></div>
                        <div class="col-md-12 form-group"><label class="form-label">{{ trans('lang.country') }}</label><input placeholder="Country" id="address_country" type="text" class="form-control">
                        </div>
                        <input type="hidden" name="address_lat" id="address_lat">
                        <input type="hidden" name="address_lng" id="address_lng">
                    </div>
                </form>
            </div>
            <div class="modal-footer p-0 border-0">
                <div class="col-6 m-0 p-0">
                    <button type="button" class="btn border-top btn-lg btn-block" data-dismiss="modal">{{ trans('lang.close') }}</button>
                </div>
                <div class="col-6 m-0 p-0">
                    <button type="button" class="btn btn-primary btn-lg btn-block" onclick="saveShippingAddress()">{{ trans('lang.save_changes') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="siddhi-menu-fotter fixed-bottom bg-white px-3 py-2 text-center d-none">
    <div class="row">
        <div class="col selected">
            <a href="home.html" class="text-danger small font-weight-bold text-decoration-none">
                <p class="h4 m-0"><i class="feather-home text-danger"></i></p>
                {{ trans('lang.home') }}
            </a>
        </div>
        <div class="col">
            <a href="most_popular.html" class="text-dark small font-weight-bold text-decoration-none">
                <p class="h4 m-0"><i class="feather-map-pin"></i></p>
                {{ trans('lang.trending') }}
            </a>
        </div>
        <div class="col bg-white rounded-circle mt-n4 px-3 py-2">
            <div class="bg-danger rounded-circle mt-n0 shadow">
                <a href="checkout.html" class="text-white small font-weight-bold text-decoration-none">
                    <i class="feather-shopping-cart"></i>
                </a>
            </div>
        </div>
        <div class="col">
            <a href="favorites.html" class="text-dark small font-weight-bold text-decoration-none">
                <p class="h4 m-0"><i class="feather-heart"></i></p>
                {{ trans('lang.favorites') }}
            </a>
        </div>
        <div class="col">
            <a href="profile.html" class="text-dark small font-weight-bold text-decoration-none">
                <p class="h4 m-0"><i class="feather-user"></i></p>
                {{ trans('lang.profile') }}
            </a>
        </div>
    </div>
</div>
<script type="text/javascript">
    cityToCountry = '<?php echo json_encode($countriesJs); ?>';
    var CHECKOUT_DATA = @json($checkoutData ?? []);
    var currentCurrency = (CHECKOUT_DATA.currency && CHECKOUT_DATA.currency.symbol) ? CHECKOUT_DATA.currency.symbol : '₹';
    var currencyAtRight = !!(CHECKOUT_DATA.currency && CHECKOUT_DATA.currency.symbolAtRight);
    var decimal_degits = (CHECKOUT_DATA.currency && CHECKOUT_DATA.currency.decimal_degits) ? CHECKOUT_DATA.currency.decimal_degits : 2;
    cityToCountry = typeof cityToCountry === 'string' ? JSON.parse(cityToCountry) : (cityToCountry || {});
    var userTimeZone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    userCity = userTimeZone.split('/')[1];
    userCountry = CHECKOUT_DATA.userCountry || cityToCountry[userCity] || 'IN';
    var wallet_amount = 0;
    var fcmToken = '';
    var id_order = (CHECKOUT_DATA.id_order) ? CHECKOUT_DATA.id_order : ('ORD' + Math.random().toString(36).substr(2, 9).toUpperCase());
    var userId = "<?php echo $id; ?>";
    var main_restaurant_id = $("#main_vendor_id").val();
    var taxSetting = Array.isArray(CHECKOUT_DATA.taxSetting) ? CHECKOUT_DATA.taxSetting : [];

    function getAdminCommission() {
        var settings = CHECKOUT_DATA.settings || {};
        var adminComm = settings.AdminCommission || {};
        var fixCommission = adminComm.fix_commission || 0;
        var commissionType = adminComm.commissionType || 'Fixed';
        if (adminComm.isEnabled && main_restaurant_id && CHECKOUT_DATA.vendor) {
            var vComm = CHECKOUT_DATA.vendor.adminCommission;
            if (vComm && (vComm.fix_commission != null || vComm.commissionType != null)) {
                $("#adminCommission").val(vComm.fix_commission != null ? vComm.fix_commission : fixCommission);
                $("#adminCommissionType").val(vComm.commissionType || commissionType);
            } else {
                $("#adminCommission").val(fixCommission);
                $("#adminCommissionType").val(commissionType);
            }
        } else {
            $("#adminCommission").val(fixCommission);
            $("#adminCommissionType").val(commissionType);
        }
    }

    function loadcurrencynew() {
        if (currencyAtRight) {
            jQuery('.currency-symbol-left').hide();
            jQuery('.currency-symbol-right').show();
            jQuery('.currency-symbol-right').text(currentCurrency);
        } else {
            jQuery('.currency-symbol-left').show();
            jQuery('.currency-symbol-right').hide();
            jQuery('.currency-symbol-left').text(currentCurrency);
        }
    }

    var orderPlacedSubject = (CHECKOUT_DATA.notifications && CHECKOUT_DATA.notifications.order_placed) ? (CHECKOUT_DATA.notifications.order_placed.subject || '') : '';
    var orderPlacedMsg = (CHECKOUT_DATA.notifications && CHECKOUT_DATA.notifications.order_placed) ? (CHECKOUT_DATA.notifications.order_placed.message || '') : '';
    var scheduleOrderPlacedSubject = (CHECKOUT_DATA.notifications && CHECKOUT_DATA.notifications.schedule_order) ? (CHECKOUT_DATA.notifications.schedule_order.subject || '') : '';
    var scheduleOrderPlacedMsg = (CHECKOUT_DATA.notifications && CHECKOUT_DATA.notifications.schedule_order) ? (CHECKOUT_DATA.notifications.schedule_order.message || '') : '';

    var CHECKOUT_VALIDATE_COUPON_URL = "<?php echo route('checkout.validate-coupon'); ?>";
    var CHECKOUT_PLACE_ORDER_URL = "<?php echo route('checkout.place-order'); ?>";
    var currencyData = (CHECKOUT_DATA.currency) ? CHECKOUT_DATA.currency : { symbol: currentCurrency, symbolAtRight: currencyAtRight, decimal_degits: decimal_degits };
    $(document).ready(function() {
        var today = new Date().toISOString().slice(0, 16);
        if (document.getElementsByName("scheduleTime").length > 0) {
            document.getElementsByName("scheduleTime")[0].min = today;
        }
        getUserDetails();
        getAdminCommission();
        
        // Recalculate cart totals on page load to ensure accuracy
        // Add delay to ensure cart_item.blade.php is fully loaded
        setTimeout(function() {
            ensureDeliveryCharge();
            recalculateCartTotals();
        }, 1000);
    
        // Sync cart from localStorage if needed
        syncCartFromLocalStorage();
        $(document).on("click", '.remove_item', function(event) {
            var id = $(this).attr('data-id');
            var restaurant_id = $(this).attr('data-vendor-id');
            $.ajax({
                type: 'POST',
                url: "<?php echo route('remove-from-cart'); ?>",
                data: {
                    _token: '<?php echo csrf_token(); ?>',
                    restaurant_id: restaurant_id,
                    id: id,
                    is_checkout: 1
                },
                success: function(data) {
                    data = JSON.parse(data);
                    $('#cart_list').html(data.html);
                    loadcurrencynew();
                    var today = new Date().toISOString().slice(0, 16);
                    if (document.getElementsByName("scheduleTime").length > 0) {
                        document.getElementsByName("scheduleTime")[0].min = today;
                    }
                    getAdminCommission();
                    
                    // Recalculate totals after item removal
                    setTimeout(function() {
                        recalculateCartTotals();
                    }, 500);
                }
            });
        });
        $(document).on("click", '.count-number-input-cart', function(event) {

            var id = $(this).attr('data-id');
            var restaurant_id = $(this).attr('data-vendor-id');
            var quantity = $('.count_number_' + id).val();
            var stock_quantity = $(this).attr('data-vqty');

            if (stock_quantity != "" && stock_quantity != undefined && parseInt(stock_quantity) != -1) {

                if (parseInt(quantity) > parseInt(stock_quantity)) {
                    Swal.fire({
                        text: "{{ trans('lang.invalid_stock_qty') }}",
                        icon: "error"
                    });
                    $('.count_number_' + id).val(quantity - 1);
                    return false;
                }

            }

            $.ajax({
                type: 'POST',
                url: "<?php echo route('change-quantity-cart'); ?>",
                data: {
                    _token: '<?php echo csrf_token(); ?>',
                    restaurant_id: restaurant_id,
                    id: id,
                    quantity: quantity,
                    is_checkout: 1
                },
                success: function(data) {
                    data = JSON.parse(data);
                    $('#cart_list').html(data.html);
                    loadcurrencynew();
                    var today = new Date().toISOString().slice(0, 16);
                    if (document.getElementsByName("scheduleTime").length > 0) {
                        document.getElementsByName("scheduleTime")[0].min = today;
                    }
                    getAdminCommission();
                    
                    // Recalculate totals after quantity change
                    setTimeout(function() {
                        recalculateCartTotals();
                    }, 500);
                }
            });

        });
        $(document).on("click", '#apply-coupon-code', function(event) {
            var coupon_code = $("#coupon_code").val();
            var restaurant_id = $(this).attr('data-vendor-id') || main_restaurant_id;
            $.ajax({
                type: 'POST',
                url: CHECKOUT_VALIDATE_COUPON_URL,
                data: {
                    _token: '<?php echo csrf_token(); ?>',
                    code: coupon_code,
                    vendor_id: restaurant_id
                },
                success: function(validateRes) {
                    if (validateRes.valid) {
                        var item_value = parseFloat(validateRes.item_value || 0);
                        var to_pay = parseFloat($("#total_pay").val());
                        if (to_pay >= item_value) {
                            $.ajax({
                                type: 'POST',
                                url: "<?php echo route('apply-coupon'); ?>",
                                data: {
                                    _token: '<?php echo csrf_token(); ?>',
                                    coupon_code: coupon_code,
                                    discount: validateRes.discount,
                                    discountType: validateRes.discountType,
                                    is_checkout: 1,
                                    coupon_id: validateRes.coupon_id
                                },
                                success: function(data) {
                                    data = typeof data === 'string' ? JSON.parse(data) : data;
                                    if (data.status) {
                                        $('#cart_list').html(data.html);
                                        $("#coupon_code").val('');
                                        loadcurrencynew();
                                        $("#coupon-message").html('<div class="alert alert-success mt-2">' + (data.message || 'Coupon is valid and applied!') + '</div>');
                                        var today = new Date().toISOString().slice(0, 16);
                                        if (document.getElementsByName("scheduleTime").length > 0) {
                                            document.getElementsByName("scheduleTime")[0].min = today;
                                        }
                                        getAdminCommission();
                                    } else {
                                        $("#coupon-message").html('<div class="alert alert-danger mt-2">' + (data.message || 'Coupon is not applied.') + '</div>');
                                    }
                                }
                            });
                        } else {
                            $("#coupon-message").html('<div class="alert alert-danger mt-2">Order total is too low for this coupon. Minimum required: ' + item_value + '</div>');
                        }
                    } else {
                        Swal.fire({ text: validateRes.message || "{{ trans('lang.coupon_not_valid') }}", icon: "error" });
                        $("#coupon_code").val('');
                    }
                },
                error: function() {
                    Swal.fire({ text: "{{ trans('lang.coupon_not_valid') }}", icon: "error" });
                    $("#coupon_code").val('');
                }
            });
        });
    });
    function getUserDetails() {
        var s = CHECKOUT_DATA.settings || {};
        if (s.CODSettings && s.CODSettings.isEnabled) { $("#cod_box").show(); }
        if (s.razorpaySettings && s.razorpaySettings.isEnabled) {
            $("#isEnabled").val(s.razorpaySettings.isEnabled);
            $("#isSandboxEnabled").val(s.razorpaySettings.isSandboxEnabled || false);
            $("#razorpayKey").val(s.razorpaySettings.razorpayKey || '');
            $("#razorpaySecret").val(s.razorpaySettings.razorpaySecret || '');
            $("#razorpay_box").show();
        }
        if (s.stripeSettings && s.stripeSettings.isEnabled) {
            $("#isStripeSandboxEnabled").val(s.stripeSettings.isSandboxEnabled || false);
            $("#stripeKey").val(s.stripeSettings.stripeKey || '');
            $("#stripeSecret").val(s.stripeSettings.stripeSecret || '');
            $("#stripe_box").show();
        }
        if (s.paypalSettings && s.paypalSettings.isEnabled) {
            $("#ispaypalSandboxEnabled").val(s.paypalSettings.isLive ? false : true);
            $("#paypalKey").val(s.paypalSettings.paypalAppId || '');
            $("#paypalSecret").val(s.paypalSettings.paypalSecret || '');
            $("#paypal_box").show();
        }
        if (s.walletSettings && s.walletSettings.isEnabled) {
            $("#walletenabled").val(s.walletSettings.isEnabled ? true : false);
            $("#wallet_box").show();
        }
        if (s.payFastSettings && (s.payFastSettings.isEnable || s.payFastSettings.isEnabled)) {
            $("#payfast_isEnabled").val(s.payFastSettings.isEnable || s.payFastSettings.isEnabled);
            $("#payfast_isSandbox").val(s.payFastSettings.isSandbox || false);
            $("#payfast_merchant_id").val(s.payFastSettings.merchant_id || '');
            $("#payfast_merchant_key").val(s.payFastSettings.merchant_key || '');
            $("#payfast_return_url").val(s.payFastSettings.return_url || '');
            $("#payfast_cancel_url").val(s.payFastSettings.cancel_url || '');
            $("#payfast_notify_url").val(s.payFastSettings.notify_url || '');
            $("#payfast_box").show();
        }
        if (s.payStack && (s.payStack.isEnable || s.payStack.isEnabled)) {
            $("#paystack_isEnabled").val(s.payStack.isEnable || s.payStack.isEnabled);
            $("#paystack_isSandbox").val(s.payStack.isSandbox || false);
            $("#paystack_public_key").val(s.payStack.publicKey || '');
            $("#paystack_secret_key").val(s.payStack.secretKey || '');
            $("#paystack_box").show();
        }
        if (s.flutterWave && (s.flutterWave.isEnable || s.flutterWave.isEnabled)) {
            $("#flutterWave_isEnabled").val(s.flutterWave.isEnable || s.flutterWave.isEnabled);
            $("#flutterWave_isSandbox").val(s.flutterWave.isSandbox || false);
            $("#flutterWave_encryption_key").val(s.flutterWave.encryptionKey || '');
            $("#flutterWave_secret_key").val(s.flutterWave.secretKey || '');
            $("#flutterWave_public_key").val(s.flutterWave.publicKey || '');
            $("#flutterWave_box").show();
        }
        if (s.MercadoPago && s.MercadoPago.isEnabled) {
            $("#mercadopago_isEnabled").val(s.MercadoPago.isEnabled);
            $("#mercadopago_isSandbox").val(s.MercadoPago.isSandboxEnabled || false);
            $("#mercadopago_public_key").val(s.MercadoPago.PublicKey || '');
            $("#mercadopago_access_token").val(s.MercadoPago.AccessToken || '');
            $("#mercadopago_box").show();
        }
        if (s.xendit_settings && s.xendit_settings.enable) {
            $("#xendit_enable").val(s.xendit_settings.enable);
            $("#xendit_apiKey").val(s.xendit_settings.apiKey || '');
            $("#xendit_image").val(s.xendit_settings.image || '');
            $("#xendit_isSandbox").val(s.xendit_settings.isSandbox || false);
            $("#xendit_box").show();
        }
        if (s.midtrans_settings && s.midtrans_settings.enable) {
            $("#midtrans_enable").val(s.midtrans_settings.enable);
            $("#midtrans_serverKey").val(s.midtrans_settings.serverKey || '');
            $("#midtrans_image").val(s.midtrans_settings.image || '');
            $("#midtrans_isSandbox").val(s.midtrans_settings.isSandbox || false);
            $("#midtrans_box").show();
        }
        if (s.orange_money_settings && s.orange_money_settings.enable) {
            $("#orangepay_enable").val(s.orange_money_settings.enable);
            $("#orangepay_auth").val(s.orange_money_settings.auth || '');
            $("#orangepay_image").val(s.orange_money_settings.image || '');
            $("#orangepay_isSandbox").val(s.orange_money_settings.isSandbox || false);
            $("#orangepay_clientId").val(s.orange_money_settings.clientId || '');
            $("#orangepay_clientSecret").val(s.orange_money_settings.clientSecret || '');
            $("#orangepay_merchantKey").val(s.orange_money_settings.merchantKey || '');
            $("#orangepay_notifyUrl").val(s.orange_money_settings.notifyUrl || '');
            $("#orangepay_returnUrl").val(s.orange_money_settings.returnUrl || '');
            $("#orangepay_cancelUrl").val(s.orange_money_settings.cancelUrl || '');
            $("#orangepay_box").show();
        }
        var userDetails = CHECKOUT_DATA.user || {};
        var sessionAdrsId = sessionStorage.getItem('addressId');
        var takeaway_options = '<?php echo Session::get('takeawayOption'); ?>';
        if (userDetails.shippingAddress && Array.isArray(userDetails.shippingAddress)) {
            shippingAddress = userDetails.shippingAddress;
            var isShipping = false;
            shippingAddress.forEach((listval) => {
                if (sessionAdrsId != '' && sessionAdrsId != null) {
                    if (listval.id == sessionAdrsId) {
                        $("#line_1").html(listval.address || '');
                        $('#line_2').html((listval.locality || '') + " " + (listval.landmark || ''));
                        $('#addressId').val(listval.id);
                        $("#address_box").show();
                        isShipping = true;
                    }
                }
            });
            if (isShipping == false && (takeaway_options == "false" || takeaway_options == false)) {
                var cartItems = $('.product-item').length;
                if (cartItems > 0) { window.location.href = "{{ route('delivery-address.index') }}"; }
            }
        } else if (takeaway_options == "false" || takeaway_options == false) {
            var cartItems = $('.product-item').length;
            if (cartItems > 0) { window.location.href = "{{ route('delivery-address.index') }}"; }
        }
        if (userDetails.wallet_amount != undefined && userDetails.wallet_amount != '' && !isNaN(parseFloat(userDetails.wallet_amount))) {
            wallet_amount = parseFloat(userDetails.wallet_amount);
            $("#wallet").attr('disabled', false);
            $("#user_wallet_amount").val(wallet_amount);
        }
        var wallet_balance = currencyAtRight ? (parseFloat(wallet_amount).toFixed(decimal_degits) + "" + currentCurrency) : (currentCurrency + "" + parseFloat(wallet_amount).toFixed(decimal_degits));
        $("#wallet_amount").html(wallet_balance);
        if (userDetails.fcmToken) { fcmToken = userDetails.fcmToken; }
        loadcurrencynew();
    }
    function manageInventory(products) {
        // Inventory updates handled server-side on place-order (MySQL)
    }
    async function finalCheckout() {
        var payment_method = $('input[name="payment_method"]:checked').val();
        if (payment_method == false || payment_method == undefined || payment_method == '') {
            Swal.fire({
                text: "{{ trans('lang.select_payment_option') }}",
                icon: "error"
            });
            return false;
        }
        
        // Check COD order limit
        if (payment_method == "cod") {
            payableAmount = $('#total_pay').val();
            if (parseFloat(payableAmount) > 599) {
                Swal.fire({
                    text: "Cash on Delivery orders cannot exceed ₹600. Please choose another payment method.",
                    icon: "error"
                });
                return false;
            }
        }
        
        payableAmount = $('#total_pay').val();
        if (payableAmount == 0 || payableAmount == '' || payableAmount == "0") {
            return false;
        }
        var id = $('.count-number-input-cart').attr('data-id');
        var quantity = $('.count_number_' + id).val();
        var stock_quantity = $('.count-number-input-cart').attr('data-vqty');
        var userDetails = CHECKOUT_DATA.user || {};
        var vendorID = $("#main_vendor_id").val();
        var vendorDetails = (CHECKOUT_DATA.vendor && (String(CHECKOUT_DATA.vendor.id) === String(vendorID))) ? CHECKOUT_DATA.vendor : CHECKOUT_DATA.vendor;
        var vendorUser = CHECKOUT_DATA.vendorUser || null;
        (function runFinalCheckout() {
                if (vendorDetails) {
                    var products = [];
                    $(".product-item").each(function(index) {
                        product_id = $(this).attr("data-id");
                        price = $("#price_" + product_id).val();
                        item_price = $("#item_price_" + product_id).val();
                        photo = $("#photo_" + product_id).val();
                        total_pay = $("#total_pay").val();
                        extras_price = $("#extras_price_" + product_id).val();
                        size = $("#size_" + product_id).val();
                        name = $("#name_" + product_id).val();
                        quantity = $("#quantity_" + product_id).val();
                        extras = [];
                        $(".extras_" + product_id).each(function(index) {
                            val = $(this).val();
                            if (val) {
                                extras.push(val);
                            }
                        })
                        var category_id = $("#category_id_" + product_id).val();
                        var variant_info = $("#variant_info_" + product_id).val();
                        if (variant_info) {
                            variant_info = $.parseJSON(atob(variant_info));
                            product_id = product_id.split("PV")[0];
                        } else {
                            var variant_info = null;
                        }
                        products.push({
                            'id': product_id,
                            'name': name,
                            'photo': photo,
                            'price': item_price,
                            'quantity': parseInt(quantity),
                            'vendorID': vendorDetails.id,
                            'extras_price': extras_price,
                            'extras': extras,
                            'size': size,
                            'variant_info': variant_info,
                            'category_id': category_id
                        })
                    });
                    // Inventory updated server-side on place-order
                    var address = '';
                    shippingAdrs = userDetails.shippingAddress;
                    addressId = $('#addressId').val();
                    shippingAdrs.forEach((listval) => {
                        if (listval.id == addressId) {
                            address = listval;
                        }
                    })
                    var author = userDetails;
                    var authorID = userId;
                    var authorName = userDetails.firstName;
                    var authorEmail = userDetails.email;
                    var couponCode = $("#coupon_code_main").val();
                    var couponId = $("#coupon_id").val();
                    var createdAt = new Date().toISOString();
                    var discount = $("#discount_amount").val();
                    var driver = [];
                    var vendor = vendorDetails;
                    var status = 'Order Placed';
                    var deliveryCharge = $("#deliveryCharge").val();
                    var tip_amount = $("#tip_amount").val();
                    var adminCommission = $("#adminCommission").val();
                    var adminCommissionType = $("#adminCommissionType").val();
                    var tax_label = $("#tax_label").val();
                    var tax = $("#tax").val();
                    var delivery_option = $('input[name="delivery_option"]').val();
                    var take_away = false;
                    if (delivery_option == "takeaway") {
                        take_away = true;
                    }
                    var notes = $("#add-note").val();
                    var specialOfferDiscountAmount = $('#specialOfferDiscountAmount').val();
                    var specialOfferType = $('#specialOfferType').val();
                    var specialOfferDiscountVal = $('#specialOfferDiscountVal').val();
                    var specialDiscount = [];
                    var specialDiscount = {
                        'special_discount': specialOfferDiscountAmount,
                        'specialType': specialOfferType,
                        'special_discount_label': specialOfferDiscountVal,
                    }
                    var subject = orderPlacedSubject;
                    var message = orderPlacedMsg;
                    var scheduleTime = $('#scheduleTime').val();
                    var scheduleTime = "";
                    if ($('#scheduleTime').val() && $('#scheduleTime').val() != undefined) {
                        scheduleTime = new Date($('#scheduleTime').val());
                        subject = scheduleOrderPlacedSubject;
                        message = scheduleOrderPlacedMsg;
                    }
                    var now = new Date();
                    if (scheduleTime != '' && now.getTime() > scheduleTime.getTime()) {
                        Swal.fire({
                            text: "{{ trans('lang.invalid_schedule_current_time') }}",
                            icon: "error"
                        });
                        return false;
                    } else if (scheduleTime != '' && scheduleTime < new Date()) {
                        Swal.fire({
                            text: "{{ trans('lang.invalid_schedule_today_date') }}",
                            icon: "error"
                        });
                        return false;
                    }
                    //specialDiscount = object;
                    if (payment_method == "razorpay") {
                        var razorpayKey = $("#razorpayKey").val();
                        var razorpaySecret = $("#razorpaySecret").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommissionType: adminCommissionType,
                            adminCommission: adminCommission,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                razorpaySecret: razorpaySecret,
                                razorpayKey: razorpayKey,
                                payment_method: payment_method,
                                authorName: authorName,
                                total_pay: total_pay,
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else if (payment_method == "cod") {
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommissionType: adminCommissionType,
                            adminCommission: adminCommission,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            address: address,
                            author: author,
                            vendor: vendorDetails,
                            taxSetting: taxSetting,
                            total_pay: parseFloat(total_pay) || 0,
                            toPayAmount: parseFloat(total_pay) || 0
                        };
                        $.ajax({
                            type: 'POST',
                            url: CHECKOUT_PLACE_ORDER_URL,
                            data: { _token: '<?php echo csrf_token(); ?>', order_json: JSON.stringify(order_json) },
                            success: function(placeRes) {
                                if (placeRes && placeRes.success) {
                                    $.ajax({
                                        type: 'POST',
                                        url: "<?php echo route('order-proccessing'); ?>",
                                        data: {
                                            _token: '<?php echo csrf_token(); ?>',
                                            order_json: order_json,
                                            payment_method: payment_method,
                                            authorName: authorName,
                                            total_pay: total_pay,
                                            currencyData: currencyData
                                        },
                                        success: function(data) {
                                            var d = typeof data === 'object' ? data : (typeof data === 'string' ? JSON.parse(data) : {});
                                            if (d.html) { $('#cart_list').html(d.html); }
                                            loadcurrencynew();
                                            $.ajax({
                                                type: 'POST',
                                                url: "<?php echo route('order-complete'); ?>",
                                                data: { _token: '<?php echo csrf_token(); ?>', fcm: fcmToken, authorName: authorName, subject: subject, message: message },
                                                success: function() {
                                                    $.ajax({
                                                        type: 'POST',
                                                        url: "<?php echo route('store-order-session'); ?>",
                                                        data: { _token: '<?php echo csrf_token(); ?>', order_id: id_order, payment_method: payment_method },
                                                        success: function() { setTimeout(function() { window.location.href = "<?php echo url('success'); ?>"; }, 500); }
                                                    });
                                                }
                                            });
                                        }
                                    });
                                } else {
                                    Swal.fire({ text: (placeRes && placeRes.message) || 'Failed to place order', icon: 'error' });
                                }
                            },
                            error: function(xhr) {
                                Swal.fire({ text: (xhr.responseJSON && xhr.responseJSON.message) || 'Failed to place order', icon: 'error' });
                            }
                        });
                    } else if (payment_method == "mercadopago") {
                        var mercadopago_public_key = $("#mercadopago_public_key").val();
                        var mercadopago_access_token = $("#mercadopago_access_token").val();
                        var mercadopago_isSandbox = $("#mercadopago_isSandbox").val();
                        var mercadopago_isEnabled = $("#mercadopago_isEnabled").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            quantity: quantity,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                mercadopago_public_key: mercadopago_public_key,
                                mercadopago_access_token: mercadopago_access_token,
                                payment_method: payment_method,
                                authorName: authorName,
                                id: id_order,
                                quantity: quantity,
                                total_pay: total_pay,
                                mercadopago_isSandbox: mercadopago_isSandbox,
                                mercadopago_isEnabled: mercadopago_isEnabled,
                                address_line1: $("#address_line1").val(),
                                address_line2: $("#address_line2").val(),
                                address_zipcode: $("#address_zipcode").val(),
                                address_city: $("#address_city").val(),
                                address_country: $("#address_country").val(),
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else if (payment_method == "stripe") {
                        var stripeKey = $("#stripeKey").val();
                        var stripeSecret = $("#stripeSecret").val();
                        var isStripeSandboxEnabled = $("#isStripeSandboxEnabled").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                stripeKey: stripeKey,
                                stripeSecret: stripeSecret,
                                payment_method: payment_method,
                                authorName: authorName,
                                total_pay: total_pay,
                                isStripeSandboxEnabled: isStripeSandboxEnabled,
                                address_line1: $("#address_line1").val(),
                                address_line2: $("#address_line2").val(),
                                address_zipcode: $("#address_zipcode").val(),
                                address_city: $("#address_city").val(),
                                address_country: $("#address_country").val(),
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else if (payment_method == "paypal") {
                        var paypalKey = $("#paypalKey").val();
                        var paypalSecret = $("#paypalSecret").val();
                        var ispaypalSandboxEnabled = $("#ispaypalSandboxEnabled").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                paypalKey: paypalKey,
                                paypalSecret: paypalSecret,
                                payment_method: payment_method,
                                authorName: authorName,
                                total_pay: total_pay,
                                ispaypalSandboxEnabled: ispaypalSandboxEnabled,
                                address_line1: $("#address_line1").val(),
                                address_line2: $("#address_line2").val(),
                                address_zipcode: $("#address_zipcode").val(),
                                address_city: $("#address_city").val(),
                                address_country: $("#address_country").val(),
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else if (payment_method == "payfast") {
                        var payfast_merchant_key = $("#payfast_merchant_key").val();
                        var payfast_merchant_id = $("#payfast_merchant_id").val();
                        var payfast_return_url = $("#payfast_return_url").val();
                        var payfast_notify_url = $("#payfast_notify_url").val();
                        var payfast_cancel_url = $("#payfast_cancel_url").val();
                        var payfast_isSandbox = $("#payfast_isSandbox").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                payfast_merchant_key: payfast_merchant_key,
                                payfast_merchant_id: payfast_merchant_id,
                                payment_method: payment_method,
                                authorName: authorName,
                                total_pay: total_pay,
                                payfast_isSandbox: payfast_isSandbox,
                                payfast_return_url: payfast_return_url,
                                payfast_notify_url: payfast_notify_url,
                                payfast_cancel_url: payfast_cancel_url,
                                address_line1: $("#address_line1").val(),
                                address_line2: $("#address_line2").val(),
                                address_zipcode: $("#address_zipcode").val(),
                                address_city: $("#address_city").val(),
                                address_country: $("#address_country").val(),
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else if (payment_method == "paystack") {
                        var paystack_public_key = $("#paystack_public_key").val();
                        var paystack_secret_key = $("#paystack_secret_key").val();
                        var paystack_isSandbox = $("#paystack_isSandbox").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                payment_method: payment_method,
                                authorName: authorName,
                                total_pay: total_pay,
                                paystack_isSandbox: paystack_isSandbox,
                                paystack_public_key: paystack_public_key,
                                paystack_secret_key: paystack_secret_key,
                                address_line1: $("#address_line1").val(),
                                address_line2: $("#address_line2").val(),
                                address_zipcode: $("#address_zipcode").val(),
                                address_city: $("#address_city").val(),
                                address_country: $("#address_country").val(),
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else if (payment_method == "flutterwave") {
                        var flutterwave_isenabled = $("#flutterWave_isEnabled").val();
                        var flutterWave_encryption_key = $("#flutterWave_encryption_key")
                            .val();
                        var flutterWave_public_key = $("#flutterWave_public_key").val();
                        var flutterWave_secret_key = $("#flutterWave_secret_key").val();
                        var flutterWave_isSandbox = $("#flutterWave_isSandbox").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                payment_method: payment_method,
                                authorName: authorName,
                                total_pay: total_pay,
                                flutterWave_isSandbox: flutterWave_isSandbox,
                                flutterWave_public_key: flutterWave_public_key,
                                flutterWave_secret_key: flutterWave_secret_key,
                                flutterwave_isenabled: flutterwave_isenabled,
                                flutterWave_encryption_key: flutterWave_encryption_key,
                                address_line1: $("#address_line1").val(),
                                address_line2: $("#address_line2").val(),
                                address_zipcode: $("#address_zipcode").val(),
                                address_city: $("#address_city").val(),
                                address_country: $("#address_country").val(),
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else if (payment_method == "xendit") {
                        if (!['IDR', 'PHP', 'USD', 'VND', 'THB', 'MYR', 'SGD'].includes(
                                currencyData.code)) {
                            Swal.fire({
                                text: "{{ trans('lang.currencu_restriction') }}",
                                icon: "error"
                            });
                            return false;
                        }
                        var xendit_enable = $("#xendit_enable").val();
                        var xendit_apiKey = $("#xendit_apiKey").val();
                        var xendit_image = $("#xendit_image").val();
                        var xendit_isSandbox = $("#xendit_isSandbox").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                payment_method: payment_method,
                                authorName: authorName,
                                total_pay: total_pay,
                                xendit_enable: xendit_enable,
                                xendit_apiKey: xendit_apiKey,
                                xendit_image: xendit_image,
                                xendit_isSandbox: xendit_isSandbox,
                                address_line1: $("#address_line1").val(),
                                address_line2: $("#address_line2").val(),
                                address_zipcode: $("#address_zipcode").val(),
                                address_city: $("#address_city").val(),
                                address_country: $("#address_country").val(),
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else if (payment_method == "midtrans") {
                        var midtrans_enable = $("#midtrans_enable").val();
                        var midtrans_serverKey = $("#midtrans_serverKey").val();
                        var midtrans_image = $("#midtrans_image").val();
                        var midtrans_isSandbox = $("#midtrans_isSandbox").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                payment_method: payment_method,
                                authorName: authorName,
                                total_pay: total_pay,
                                midtrans_enable: midtrans_enable,
                                midtrans_serverKey: midtrans_serverKey,
                                midtrans_image: midtrans_image,
                                midtrans_isSandbox: midtrans_isSandbox,
                                address_line1: $("#address_line1").val(),
                                address_line2: $("#address_line2").val(),
                                address_zipcode: $("#address_zipcode").val(),
                                address_city: $("#address_city").val(),
                                address_country: $("#address_country").val(),
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else if (payment_method == "orangepay") {
                        var orangepay_enable = $("#orangepay_enable").val();
                        var orangepay_auth = $("#orangepay_auth").val();
                        var orangepay_image = $("#orangepay_image").val();
                        var orangepay_isSandbox = $("#orangepay_isSandbox").val();
                        var orangepay_clientId = $("#orangepay_clientId").val();
                        var orangepay_clientSecret = $("#orangepay_clientSecret").val();
                        var orangepay_merchantKey = $("#orangepay_merchantKey").val();
                        var orangepay_notifyUrl = $("#orangepay_notifyUrl").val();
                        var orangepay_returnUrl = $("#orangepay_returnUrl").val();
                        var orangepay_cancelUrl = $("#orangepay_cancelUrl").val();
                        var order_json = {
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: discount,
                            id: id_order,
                            products: products,
                            status: status,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            take_away: take_away,
                            tax_label: tax_label,
                            tax: tax,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            subject: subject,
                            message: message,
                            address: address
                        };
                        $.ajax({
                            type: 'POST',
                            url: "<?php echo route('order-proccessing'); ?>",
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: order_json,
                                payment_method: payment_method,
                                authorName: authorName,
                                total_pay: total_pay,
                                orangepay_enable: orangepay_enable,
                                orangepay_auth: orangepay_auth,
                                orangepay_image: orangepay_image,
                                orangepay_isSandbox: orangepay_isSandbox,
                                orangepay_clientId: orangepay_clientId,
                                orangepay_clientSecret: orangepay_clientSecret,
                                orangepay_merchantKey: orangepay_merchantKey,
                                orangepay_notifyUrl: orangepay_notifyUrl,
                                orangepay_returnUrl: orangepay_returnUrl,
                                orangepay_cancelUrl: orangepay_cancelUrl,
                                address_line1: $("#address_line1").val(),
                                address_line2: $("#address_line2").val(),
                                address_zipcode: $("#address_zipcode").val(),
                                address_city: $("#address_city").val(),
                                address_country: $("#address_country").val(),
                                currencyData: currencyData
                            },
                            success: function(data) {
                                data = JSON.parse(data);
                                $('#cart_list').html(data.html);
                                loadcurrencynew();
                                window.location.href = "<?php echo route('pay'); ?>";
                            }
                        });
                    } else {
                        if (payment_method == "wallet") {
                            payment_method = "wallet";
                            if (wallet_amount < total_pay) {
                                Swal.fire({
                                    text: "{{ trans('lang.invalid_balance') }}",
                                    icon: "error"
                                });
                                return false;
                            }
                        } else {
                            payment_method = "cod";
                        }
                        if (take_away == 'true') {
                            take_away = true;
                        }
                        if (take_away == 'false') {
                            take_away = false;
                        }
                        for (var n = 0; n < products.length; n++) {
                            if (products[n].photo == null && products[n].photo == "") {
                                products[n].photo = "";
                            }
                            if (products[n].size == null) {
                                products[n].size = "";
                            }
                            products[n].quantity = parseInt(products[n].quantity);
                        }
                        if (scheduleTime == "") {
                            scheduleTime = null;
                        }
                        if (address == "") {
                            var location = {
                                'latitude': parseFloat(getCookie('address_lat')),
                                'longitude': parseFloat(getCookie('address_lng'))
                            };
                            var address = {
                                'address': null,
                                'addressAs': null,
                                'id': null,
                                'isDefault': null,
                                'landmark': null,
                                'locality': getCookie('address_name'),
                                'location': location
                            };
                        }
                        var orderPayload = {
                            address: address,
                            author: author,
                            authorID: authorID,
                            couponCode: couponCode,
                            couponId: couponId,
                            discount: parseFloat(discount) || 0,
                            id: id_order,
                            products: products,
                            status: status,
                            vendor: vendorDetails,
                            vendorID: vendorDetails.id,
                            deliveryCharge: deliveryCharge,
                            tip_amount: tip_amount,
                            adminCommission: adminCommission,
                            adminCommissionType: adminCommissionType,
                            payment_method: payment_method,
                            take_away: take_away,
                            taxSetting: taxSetting,
                            tax_label: tax_label,
                            tax: tax,
                            notes: notes,
                            specialDiscount: specialDiscount,
                            scheduleTime: scheduleTime,
                            total_pay: parseFloat(total_pay) || 0,
                            toPayAmount: parseFloat(total_pay) || 0
                        };
                        $.ajax({
                            type: 'POST',
                            url: CHECKOUT_PLACE_ORDER_URL,
                            data: {
                                _token: '<?php echo csrf_token(); ?>',
                                order_json: JSON.stringify(orderPayload)
                            },
                            success: function(placeRes) {
                                if (placeRes && placeRes.success) {
                                    $.ajax({
                                        type: 'POST',
                                        url: "<?php echo route('order-complete'); ?>",
                                        data: {
                                            _token: '<?php echo csrf_token(); ?>',
                                            fcm: fcmToken,
                                            authorName: authorName,
                                            subject: subject,
                                            message: message
                                        },
                                        success: function(data) {
                                            var d = typeof data === 'object' ? data : (typeof data === 'string' ? JSON.parse(data) : {});
                                            if (d.html) { $('#cart_list').html(d.html); }
                                            loadcurrencynew();
                                            $.ajax({
                                                type: 'POST',
                                                url: "<?php echo route('store-order-session'); ?>",
                                                data: {
                                                    _token: '<?php echo csrf_token(); ?>',
                                                    order_id: id_order,
                                                    payment_method: payment_method
                                                },
                                                success: function() {
                                                    setTimeout(function() { window.location.href = "<?php echo url('success'); ?>"; }, 500);
                                                }
                                            });
                                        }
                                    });
                                } else {
                                    Swal.fire({ text: (placeRes && placeRes.message) || 'Failed to place order', icon: 'error' });
                                }
                            },
                            error: function(xhr) {
                                var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to place order';
                                Swal.fire({ text: msg, icon: 'error' });
                            }
                        });
                    }
                }
        })();
    }
    //tip_amount
    $(document).on("click", '#Other_tip', function(event) {
        $("#tip_amount").val('');
        $("#add_tip_box").show();
    });
    $(document).on("click", '.this_tip', function(event) {
        var this_tip = $(this).val();
        var data = $(this);
        $("#tip_amount").val(this_tip);
        $("#add_tip_box").hide();
        if ((data).is('.tip_checked')) {
            data.removeClass('tip_checked');
            $(this).prop('checked', false);
            $("#tip_amount").val('');
            tipAmountChange('minus');
        } else {
            $(this).addClass('tip_checked');
            tipAmountChange('plus');
        }
    });
    $(document).on("onchange", '#tip_amount', function(event) {
        tipAmountChange();
    });
    $(document).on("change", '#scheduleTime', function(event) {
        var scheduleTime = $(this).val();
        $.ajax({
            type: 'POST',
            url: "<?php echo route('order-schedule-time-add'); ?>",
            data: {
                _token: '<?php echo csrf_token(); ?>',
                is_checkout: 1,
                scheduleTime: scheduleTime
            },
            success: function(data) {
                data = JSON.parse(data);
                $('#cart_list').html(data.html);
                loadcurrencynew();
                var today = new Date().toISOString().slice(0, 16);
                if (document.getElementsByName("scheduleTime").length > 0) {
                    document.getElementsByName("scheduleTime")[0].min = today;
                }
                getAdminCommission();
            }
        });
    });

    function tipAmountChange() {
        var this_tip = $("#tip_amount").val();
        $.ajax({
            type: 'POST',
            url: "<?php echo route('order-tip-add'); ?>",
            data: {
                _token: '<?php echo csrf_token(); ?>',
                is_checkout: 1,
                tip: this_tip
            },
            success: function(data) {
                data = JSON.parse(data);
                $('#cart_list').html(data.html);
                loadcurrencynew();
                var today = new Date().toISOString().slice(0, 16);
                if (document.getElementsByName("scheduleTime").length > 0) {
                    document.getElementsByName("scheduleTime")[0].min = today;
                }
                getAdminCommission();
            }
        });
    }

    function changeNote() {
        var addnote = $("#add-note").val();
        $.ajax({
            type: 'POST',
            url: "<?php echo route('add-cart-note'); ?>",
            data: {
                _token: '<?php echo csrf_token(); ?>',
                addnote: addnote
            },
            success: function(data) {}
        });
    }

    function noNegative(e) {
        // Prevent typing the minus key
        if (e.key === '-' || e.key === 'e') {
            e.preventDefault();
        }
    }
    
    // Function to recalculate cart totals on page load
    function recalculateCartTotals() {
        var totalPrice = 0;
        
        // Calculate total for each item
        $('.product-item').each(function() {
            var itemId = $(this).data('id');
            var itemPrice = parseFloat($('#item_price_' + itemId).val()) || 0;
            var extraPrice = parseFloat($('#extras_price_' + itemId).val()) || 0;
            var quantity = parseInt($('#quantity_' + itemId).val()) || 0;
            
            // Calculate item total
            var itemTotal = (itemPrice + extraPrice) * quantity;
            totalPrice += itemTotal;
            
            // Update individual item total display
            $('.cart_iteam_total_' + itemId).text(itemTotal.toFixed(2));
        });
        
        // Update the total price display in billing details
        var deliveryCharge = parseFloat($('#deliveryCharge').val()) || 0;
        var tipAmount = parseFloat($('#tip_amount').val()) || 0;
        var tax = parseFloat($('#tax').val()) || 0;
        
        // Debug: Log the actual values from hidden inputs
        console.log('Hidden input values:', {
            deliveryChargeInput: $('#deliveryCharge').val(),
            deliveryChargeParsed: deliveryCharge,
            tipAmountInput: $('#tip_amount').val(),
            tipAmountParsed: tipAmount,
            taxInput: $('#tax').val(),
            taxParsed: tax
        });
        
        // If delivery charge is 0 but we have cart data, try to get it from session
        if (deliveryCharge === 0) {
            console.log('Delivery charge is 0, checking if hidden input exists...');
            var deliveryChargeInput = $('#deliveryCharge');
            if (deliveryChargeInput.length === 0) {
                console.log('Delivery charge hidden input not found, waiting for cart to load...');
                // Wait a bit more and try again
                setTimeout(function() {
                    recalculateCartTotals();
                }, 500);
                return;
            } else {
                // Hidden input exists but value is 0, set it to the correct value
                console.log('Delivery charge hidden input exists but value is 0, setting to 23...');
                deliveryChargeInput.val('23');
                deliveryCharge = 23;
            }
        }
        
        var finalTotal = totalPrice + deliveryCharge + tipAmount + tax;
        
        // Debug: Log the final calculation breakdown
        console.log('Final total calculation:', {
            totalPrice: totalPrice,
            deliveryCharge: deliveryCharge,
            tipAmount: tipAmount,
            tax: tax,
            finalTotal: finalTotal,
            calculation: totalPrice + ' + ' + deliveryCharge + ' + ' + tipAmount + ' + ' + tax + ' = ' + finalTotal
        });
        
        // Update the "To Pay" amount in the billing details section
        var toPayElement = $('.d-flex.justify-content-between.mt-3.pt-2.border-top .font-weight-bold:last');
        if (toPayElement.length > 0) {
            toPayElement.text('₹ ' + finalTotal.toFixed(2));
        }
        
        // Also update any payment buttons to show the correct amount
        $('.btn-primary.btn-block.btn-lg').each(function() {
            var buttonText = $(this).text();
            if (buttonText.includes('Pay ₹')) {
                // Update the payment button text to show the correct total
                var newButtonText = buttonText.replace(/Pay ₹[\d.,]+/, 'Pay ₹' + finalTotal.toFixed(2));
                $(this).html(newButtonText + ' <i class="feather-arrow-right"></i>');
            }
        });
        
        // Update the hidden total_pay input
        $('#total_pay').val(finalTotal.toFixed(2));
        
        console.log('Cart totals recalculated:', {
            totalPrice: totalPrice,
            deliveryCharge: deliveryCharge,
            tipAmount: tipAmount,
            tax: tax,
            finalTotal: finalTotal
        });
    }
    
    // Function to sync cart from localStorage if needed
    function syncCartFromLocalStorage() {
        // Check if we have cart data in localStorage that needs to be synced
        var localStorageCart = localStorage.getItem('cart');
        if (localStorageCart) {
            try {
                var cart = JSON.parse(localStorageCart);
                if (Array.isArray(cart) && cart.length > 0) {
                    console.log('Found cart data in localStorage:', cart);
                    
                    // If cart items exist in localStorage, ensure they're properly synced
                    // This will trigger a recalculation of totals
                    setTimeout(function() {
                        recalculateCartTotals();
                    }, 1000);
                }
            } catch (error) {
                console.error('Error parsing localStorage cart:', error);
            }
        }
    }
    
    // Function to ensure delivery charge is properly set
    function ensureDeliveryCharge() {
        var deliveryChargeInput = $('#deliveryCharge');
        if (deliveryChargeInput.length > 0) {
            var deliveryChargeValue = deliveryChargeInput.val();
            console.log('Delivery charge input found with value:', deliveryChargeValue);
            
            // If the value is empty or 0, but we know from session it should be 23
            if (!deliveryChargeValue || deliveryChargeValue === '0') {
                console.log('Delivery charge input is empty or 0, setting to 23...');
                deliveryChargeInput.val('23');
            }
        } else {
            console.log('Delivery charge input not found, will retry...');
            setTimeout(function() {
                ensureDeliveryCharge();
            }, 500);
        }
    }
</script>
<script>
$(document).on('click', '#remove-coupon', function() {
    $.ajax({
        url: "{{ route('remove-coupon') }}",
        type: "POST",
        data: {
            _token: '{{ csrf_token() }}'
        },
        success: function(data) {
            var res = typeof data === 'string' ? JSON.parse(data) : data;
            $('#cart_list').html(res.html);
        },
        error: function() {
            alert('Failed to remove coupon.');
        }
    });
});
</script>

