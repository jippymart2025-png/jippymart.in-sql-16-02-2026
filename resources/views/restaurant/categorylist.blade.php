@include('layouts.app')
@include('layouts.header')
<div class="st-cats-page pt-5 bg-white category-listing-page">
    <div class="container">
        <div class="d-flex align-items-center mb-3 page-title">
            <h3 class="font-weight-bold text-dark title">
                {{trans('lang.categories')}}
            </h3>
        </div>
        <div id="brandlist"></div>
    </div>
</div>
@include('layouts.footer')
<script type="text/javascript">
    // MySQL-backed: categories and placeholder from controller
    var placeholderImageSrc = @json($placeHolderImageSrc ?? asset('img/placeholder.png'));
    var categoriesData = @json($categories ?? []);

    $(document).ready(function () {
        var html = buildHTMLFromList(categoriesData);
        jQuery("#data-table_processing").hide();
        if (html !== '') {
            var append_list = document.getElementById('brandlist');
            append_list.innerHTML = html;
            $("#data-table_processing").hide();
        }
    });

    function buildHTMLFromList(alldata) {
        var html = '';
        if (!alldata || alldata.length === 0) return html;
        html = html + '<div class="row">';
        alldata.forEach(function (val) {
            var photo = (val.photo && val.photo !== '') ? val.photo : placeholderImageSrc;
            var view_vendor_details = "{{ route('productList', [':type', ':id']) }}".replace(':type', 'category').replace(':id', val.id);
            html = html + '<div class="col-md-2 pb-3 brand-list mb-3"><div class="list-card position-relative"><div class="list-card-image">';
            html = html + '<a href="' + view_vendor_details + '"><img onerror="this.onerror=null;this.src=\'' + placeholderImageSrc + '\'" alt="#" src="' + photo + '" class="img-fluid item-img w-100"></a></div><div class="p-2 position-relative brand-title"><div class="list-card-body"><h6 class="mb-1"><a href="' + view_vendor_details + '" class="text-black">' + (val.title || '') + '</a></h6>';
            html = html + '</div></div></div></div>';
        });
        html = html + '</div>';
        return html;
    }
</script>
@include('layouts.nav')
