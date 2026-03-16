@include('layouts.app')
@include('layouts.header')
<div class="siddhi-favorites">
    <div class="container most_popular py-5">
        <h2 class="font-weight-bold mb-3">{{ trans('lang.favorite_stores') }}</h2>
        <div class="text-center py-5 not_found_div" style="display:none">
            <p class="h4 mb-4"><i class="feather-search bg-primary rounded p-2"></i></p>
            <p class="font-weight-bold text-dark h5">{{ trans('lang.nothing_found') }} </p>
        </div>
        <div id="append_list1" class="row"></div>
        <div class="row fu-loadmore-btn">
            <a class="page-link loadmore-btn" href="javascript:void(0);" id="loadmore" onclick="moreload()"
                data-dt-idx="0" tabindex="0">{{ trans('lang.load_more') }} </a>
        </div>
    </div>
</div>
@include('layouts.footer')
@include('layouts.nav')
<script type="text/javascript">
    const FAVORITES_VENDORS_URL = '{{ route("favorites.vendors.list") }}';
    const FAVORITES_VENDORS_REMOVE_URL = '{{ route("favorites.vendors.remove") }}';

    let currentPage = 1;
    const perPage = 10;
    let hasMore = true;

    $(document).ready(function() {
        $("#loadmore").hide();
        $("#data-table_processing").show();
        loadVendors(true);
    });

    function buildVendorCard(v) {
        const photo = v.photo || "{{ asset('img/placeholder.png') }}";
        const url = '/restaurant/' + v.id + '/' + v.restaurant_slug + '/' + v.zone_slug;
        const ratingText = v.rating && v.reviews
            ? (v.rating.toFixed(1) + ' (' + v.reviews + '+)')
            : '';

        let html = '';
        html += '<div class="col-md-4 mb-3"><div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm grid-card">';
        html += '<div class="list-card-image">';
        html += '<div class="favourite-heart text-danger position-absolute"><a href="javascript:void(0);" onclick="unFeveroute(\'' + v.id + '\')"><i class="fa fa-heart" style="color:red"></i></a></div>';
        html += '<a href="' + url + '"><img alt="#" src="' + photo + '" class="img-fluid item-img w-100"></a>';
        html += '</div>';
        html += '<div class="p-3 position-relative">';
        html += '<div class="list-card-body">';
        html += '<h6 class="mb-1"><a href="' + url + '" class="text-black">' + (v.title || '') + '</a></h6>';
        html += '<p class="text-gray mb-3"><span class="fa fa-map-marker"></span> ' + (v.location || '') + '</p>';
        html += '</div>';
        if (ratingText) {
            html += '<div class="list-card-badge"><div class="star position-relative"><span class="badge badge-success"><i class="feather-star"></i> ' + ratingText + '</span></div></div>';
        }
        html += '</div>';
        html += '</div></div>';
        return html;
    }

    function loadVendors(reset = false) {
        if (!hasMore && !reset) return;
        $.get(FAVORITES_VENDORS_URL, { page: currentPage, per_page: perPage }, function(resp) {
            $("#data-table_processing").hide();
            const list = resp.data || [];
            if (reset) {
                $('#append_list1').empty();
            }
            if (list.length === 0 && currentPage === 1) {
                $('.not_found_div').show();
                $('#loadmore').hide();
                return;
            }
            $('.not_found_div').hide();
            let html = '';
            list.forEach(function(v) {
                html += buildVendorCard(v);
            });
            $('#append_list1').append(html);
            if (resp.next_page) {
                hasMore = true;
                currentPage = resp.next_page;
                $('#loadmore').show();
            } else {
                hasMore = false;
                $('#loadmore').hide();
            }
        }).fail(function() {
            $("#data-table_processing").hide();
            $('.not_found_div').show();
            $('#loadmore').hide();
        });
    }

    function moreload() {
        $("#data-table_processing").show();
        loadVendors(false);
    }

    function unFeveroute(vendorId) {
        $.post(FAVORITES_VENDORS_REMOVE_URL, {
            _token: '{{ csrf_token() }}',
            vendor_id: vendorId
        }, function() {
            // Simple reload of list after removal
            currentPage = 1;
            hasMore = true;
            $("#data-table_processing").show();
            loadVendors(true);
        });
    }
</script>
