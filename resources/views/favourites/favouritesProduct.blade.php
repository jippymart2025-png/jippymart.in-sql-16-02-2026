@include('layouts.app')
@include('layouts.header')
<div class="siddhi-favorites">
    <div class="container  py-5">
        <h2 class="font-weight-bold mb-3">{{ trans('lang.favorite_products') }}</h2>
        <div class="text-center py-5 not_found_div" style="display:none">
            <p class="h4 mb-4"><i class="feather-search bg-primary rounded p-2"></i></p>
            <p class="font-weight-bold text-dark h5">{{ trans('lang.nothing_found') }} </p>
        </div>
        <div class="product-list">
            <div id="append_list1" class="row"></div>
        </div>
        <div class="row fu-loadmore-btn">
            <a class="page-link loadmore-btn" href="javascript:void(0);" id="loadmore" onclick="moreload()"
                data-dt-idx="0" tabindex="0">{{ trans('lang.load_more') }} </a>
        </div>
    </div>
</div>
@include('layouts.footer')
@include('layouts.nav')
<script type="text/javascript">
    const FAVORITES_PRODUCTS_URL = '{{ route("favorites.products.list") }}';
    const FAVORITES_PRODUCTS_REMOVE_URL = '{{ route("favorites.products.remove") }}';

    let currentPage = 1;
    const perPage = 10;
    let hasMore = true;

    $(document).ready(function() {
        $("#loadmore").hide();
        $("#data-table_processing").show();
        loadProducts(true);
    });

    function buildProductCard(p) {
        const photo = p.photo || "{{ asset('img/placeholder.png') }}";
        let url = '{{ route("productDetail", ":id") }}';
        url = url.replace(':id', p.id);

        let priceHtml = '';
        const price = parseFloat(p.price || 0);
        const dis = parseFloat(p.disPrice || 0);
        if (dis > 0 && dis < price) {
            priceHtml = '<span>' + getProductFormattedPrice(dis) + ' <s>' + getProductFormattedPrice(price) + '</s></span>';
        } else {
            priceHtml = '<span>' + getProductFormattedPrice(price) + '</span>';
        }

        const ratingText = p.rating && p.reviews
            ? (p.rating.toFixed(1) + ' (' + p.reviews + '+)')
            : '';

        let html = '';
        html += '<div class="col-md-4 mb-3 product-list"><div class="list-card bg-white h-100 rounded overflow-hidden position-relative shadow-sm grid-card">';
        html += '<div class="list-card-image">';
        html += '<div class="favourite-heart text-danger position-absolute"><a href="javascript:void(0);" class="fav-remove" data-product-id="' + p.id + '"><i class="fa fa-heart" style="color:red"></i></a></div>';
        html += '<a href="' + url + '"><img alt="#" src="' + photo + '" class="img-fluid item-img w-100"></a>';
        html += '</div>';
        html += '<div class="py-2 position-relative">';
        html += '<div class="list-card-body">';
        html += '<h6 class="mb-1"><a href="' + url + '" class="text-black">' + (p.name || '') + '</a></h6>';
        html += '<span class="text-gray mb-0 pro-price">' + priceHtml + '</span>';
        if (ratingText) {
            html += '<div class="star position-relative"><span class="badge badge-success"><i class="feather-star"></i> ' + ratingText + '</span></div>';
        }
        html += '</div></div>';
        html += '</div></div>';
        return html;
    }

    function loadProducts(reset = false) {
        if (!hasMore && !reset) return;
        $.get(FAVORITES_PRODUCTS_URL, { page: currentPage, per_page: perPage }, function(resp) {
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
            list.forEach(function(p) {
                html += buildProductCard(p);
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
        loadProducts(false);
    }

    function unFeveroute(productId) {
        $.post(FAVORITES_PRODUCTS_REMOVE_URL, {
            _token: '{{ csrf_token() }}',
            product_id: productId
        }, function() {
            currentPage = 1;
            hasMore = true;
            $("#data-table_processing").show();
            loadProducts(true);
        });
    }

    // Delegate click for dynamically added favorite remove links
    $(document).on('click', '.fav-remove', function (e) {
        e.preventDefault();
        var pid = $(this).data('product-id');
        if (!pid) return;
        unFeveroute(pid);
    });
</script>