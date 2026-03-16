@include('layouts.app')
@include('layouts.header')
<div class="siddhi-popular">
	<div class="container">
		<div class="p-4 rounded">
            <div class="row align-items-center text-center">
                <h3 class="font-weight-bold text-dark">{{trans('lang.coupons_list')}}</h3>
            </div>
        </div>
		<div class="text-center py-5" style="display:none" >
			<p class="h4 mb-4"><i class="feather-search bg-primary rounded p-2"></i></p>
			<p class="font-weight-bold text-dark h5">{{trans('lang.nothing_found')}}</p>
			<p>{{trans('lang.please_try_again')}}</p>
		</div>
		<div style="display:none" class="coupon_code_copied_div mt-4"><h5 class="font-weight-bold text-success text-center">{{trans('lang.coupon_code_copied')}}</h5></div>
		<div id="coupons_list" class="res-search-list"></div>
        <div class="row fu-loadmore-btn">
            <a class="page-link loadmore-btn" href="javascript:void(0);" id="loadmore" onclick="moreload()"  data-dt-idx="0" tabindex="0">{{trans('lang.load_more')}}</a>
        </div>
	</div>
</div>
@include('layouts.footer')
@include('layouts.nav')
<script type="text/javascript">
    var pagesize = 10;
    var currentPage = 1;
    var currentCurrency = @json($currentCurrency ?? '₹');
    var currencyAtRight = @json($currencyAtRight ?? false);
    var placeholderImage = @json($placeHolderImage ?? asset('img/placeholder.png'));
    var API_COUPONS_URL = @json($apiCouponsUrl ?? route('offers.coupons'));
    var coupons_list = document.getElementById('coupons_list');

    $(document).ready(function() {
        jQuery("#loadmore").hide();
        $("#data-table_processing").show();
        setTimeout(function() { getCouponsList(1); }, 500);
    });

    async function getCouponsList(page) {
        page = page || 1;
        currentPage = page;
        coupons_list = document.getElementById('coupons_list');
        coupons_list.innerHTML = '';
        var zoneId = (typeof user_zone_id !== 'undefined') ? user_zone_id : '';
        var url = API_COUPONS_URL + '?zone_id=' + encodeURIComponent(zoneId) + '&page=' + page + '&pagesize=' + pagesize;
        try {
            var r = await fetch(url);
            var json = r.ok ? await r.json() : { data: [] };
            var list = json.data || [];
            if (list.length > 0) {
                var html = buildHTMLFromList(list);
                coupons_list.innerHTML = html;
                jQuery("#loadmore").toggle(!!json.has_more);
                list.forEach(function(val) {
                    if (val.resturant_id && val.restaurant_title) {
                        $('.restaurant_' + val.resturant_id).html("<span class='fa fa-map-marker'>&nbsp;</span>").append(document.createTextNode(val.restaurant_title));
                    }
                });
            } else {
                coupons_list.innerHTML = "<h5 class='font-weight-bold text-center mx-auto p-3'>{{ trans('lang.no_results') }}</h5>";
                jQuery("#loadmore").hide();
            }
        } catch (e) {
            coupons_list.innerHTML = "<h5 class='font-weight-bold text-center mx-auto p-3'>{{ trans('lang.no_results') }}</h5>";
            jQuery("#loadmore").hide();
        }
        $("#data-table_processing").hide();
    }
    function buildHTMLFromList(alldata) {
        var html = '';
        (alldata || []).forEach(function(val) {
            var date = '', time = '';
            if (val.expiresAt) {
                try {
                    var d = new Date(val.expiresAt);
                    date = d.toDateString();
                    time = d.toLocaleTimeString('en-US');
                } catch (err) {}
            }
            var dt = (val.discountType || '').toLowerCase();
            var price_val = (dt === 'percent' || dt === 'percentage') ? (val.discount + '%') : (currencyAtRight ? (val.discount + '' + currentCurrency) : (currentCurrency + '' + val.discount));
            html += '<div class="transactions-list-wrap mt-4"><div class="bg-white px-4 py-3 border rounded-lg mb-3 transactions-list-view shadow-sm"><div class="gold-members d-flex align-items-center transactions-list">';
            if (val.image && val.image !== '') {
                html += '<img onerror="this.onerror=null;this.src=\'' + placeholderImage + '\'" class="mr-3 rounded-circle img-fluid" style="width:65px;height:65px;" src="' + val.image + '">';
            } else {
                html += '<img class="mr-3 rounded-circle img-fluid" style="width:65px;height:65px;" src="' + placeholderImage + '">';
            }
            html += '<div class="media-body"><h6 class="date">Expires At: ' + date + ' ' + time + '</h6><span class="offercoupan"><p class="mb-0 badge">' + (val.code || '') + '</p><a href="javascript:void(0)" onclick="copyToClipboard(`' + (val.code || '') + '`)"><i class="fa fa-copy"></i></a></span><p class="text-dark offer-des mt-2">' + (val.description || '') + '</p>';
            if (val.resturant_id && val.resturant_id !== '') {
                var view_vendor_route = '/restaurant/' + val.resturant_id + '/' + (val.restaurant_slug || 'restaurant') + '/' + (val.zone_slug || 'zone');
                html += "<p class='text-dark mb-0 offer-address'><a class='restaurant_" + val.resturant_id + "' href='" + view_vendor_route + "'></a></p>";
            } else {
                html += "<p class='text-light mb-0 app-off-btn'><a style='pointer-events:none;cursor:default;'>App Offer</a></p>";
            }
            html += '</div></div><div class="float-right ml-auto mt-4"><span class="price font-weight-bold h4">' + price_val + '</span></div></div></div>';
        });
        return html;
    }

    function moreload() {
        var nextPage = currentPage + 1;
        var zoneId = (typeof user_zone_id !== 'undefined') ? user_zone_id : '';
        var url = API_COUPONS_URL + '?zone_id=' + encodeURIComponent(zoneId) + '&page=' + nextPage + '&pagesize=' + pagesize;
        jQuery("#data-table_processing").show();
        fetch(url).then(function(r) { return r.json(); }).then(function(json) {
            var list = json.data || [];
            if (list.length > 0) {
                var html = buildHTMLFromList(list);
                coupons_list.innerHTML = coupons_list.innerHTML + html;
                list.forEach(function(val) {
                    if (val.resturant_id && val.restaurant_title) {
                        $('.restaurant_' + val.resturant_id).html("<span class='fa fa-map-marker'>&nbsp;</span>").append(document.createTextNode(val.restaurant_title));
                    }
                });
                currentPage = nextPage;
            }
            jQuery("#loadmore").toggle(!!json.has_more);
            $("#data-table_processing").hide();
        }).catch(function() { $("#data-table_processing").hide(); });
    }

    function copyToClipboard(text) {
        if (!text) return;
        navigator.clipboard.writeText(text).then(function() {
            $(".coupon_code_copied_div").show();
            window.scrollTo(0, 0);
            setTimeout(function() { $(".coupon_code_copied_div").hide(); }, 4000);
        });
    }
</script>
