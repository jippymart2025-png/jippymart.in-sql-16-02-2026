@include('layouts.app')
<div class="home" id="home"></div>
@include('layouts.footer')
<script type="text/javascript">
    jQuery("#data-table_processing").show();

    // Data injected from MySQL-backed settings (no Firebase)
    @php
        $layerDataJson = $layerData ?? [
            'placeHolderImage' => [],
            'globalSettings' => [],
            'homepageTemplate' => '',
        ];
    @endphp
    var LAYER_DATA = @json($layerDataJson);

    (function () {
        var placeholderImageSrc = '';
        if (LAYER_DATA.placeHolderImage && LAYER_DATA.placeHolderImage.image) {
            placeholderImageSrc = LAYER_DATA.placeHolderImage.image;
        }

        var globalSettingsData = LAYER_DATA.globalSettings || {};
        var homepageTemplateHtml = LAYER_DATA.homepageTemplate || '';

        // Render homepage template into the container
        if (homepageTemplateHtml) {
            $('#home').html(homepageTemplateHtml);
        }

        // Apply global settings (logo, title, favicon, colors) if available
        if (globalSettingsData) {
            var src_new = globalSettingsData.appLogo || '';
            if (src_new) {
                $('#logo_web').html(
                    '<img onerror="this.onerror=null;this.src=\'' +
                    placeholderImageSrc +
                    '\'" alt="#" class="logo_web img-fluid" src="' + src_new + '">'
                );
                $("#logo_web").attr('src', src_new);
                $("#footer_logo_web").attr('src', src_new);
            }

            if (globalSettingsData.applicationName) {
                $('.hc-offcanvas-nav h2').html(globalSettingsData.applicationName);
                setCookie('application_name', globalSettingsData.applicationName, 365);
            }

            if (globalSettingsData.website_color) {
                setCookie('section_color', globalSettingsData.website_color, 365);
            }

            if (globalSettingsData.meta_title) {
                setCookie('meta_title', globalSettingsData.meta_title, 365);
                document.title = globalSettingsData.meta_title;
            }

            if (globalSettingsData.favicon) {
                setCookie('favicon', globalSettingsData.favicon, 365);
                var faviconLink = document.getElementById('favicon-link');
                if (faviconLink) {
                    faviconLink.href = globalSettingsData.favicon;
                } else {
                    var link = document.createElement('link');
                    link.rel = 'icon';
                    link.type = 'image/png';
                    link.id = 'favicon-link';
                    link.href = globalSettingsData.favicon;
                    document.head.appendChild(link);
                }
            }
        }

        // Attach locate-me click handler
        $('.location-group .locate-me').attr("onclick","getCurrentLocation()");

        // Initialize map based on configured mapType (global)
        if (typeof mapType !== 'undefined') {
            if (mapType === 'google' && typeof initialize === 'function') {
                initialize();
            } else if (typeof init === 'function') {
                init();
            }
        }

        jQuery("#data-table_processing").hide();
    })();

    $(document).ready(function () {
        $(document).on("click", ".btn-continue", function (e) {
            var element = $('.cat-slider .cat-item.section-selected');
            var section_id = element.attr('data-id');
            if($('#user_locationnew').val() == ''){
                Swal.fire({text: "{{trans('lang.select_your_address')}}", icon: "error"});
                return false;
            }
            window.location.href = "<?php echo url('/'); ?>";
        });
    });
</script>
