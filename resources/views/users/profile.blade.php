@include('layouts.app')
<?php
$countries = file_get_contents(public_path('countriesdata.json'));
$countries = json_decode($countries);
$countries = (array) $countries;
$newcountries = array();
$newcountriesjs = array();
foreach ($countries as $keycountry => $valuecountry) {
    $newcountries[$valuecountry->phoneCode] = $valuecountry;
    $newcountriesjs[$valuecountry->phoneCode] = $valuecountry->code;
}
?>
@include('layouts.header')
<style>
    .profile-hero {
        position: relative;
        margin-bottom: 2rem;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .profile-cover {
        height: 180px;
        background: linear-gradient(120deg, #c0392b, #8e44ad, #2980b9);
        background-size: 200% 200%;
        animation: profileCoverGradient 12s ease infinite;
    }
    @keyframes profileCoverGradient {
        0% {background-position: 0% 50%;}
        50% {background-position: 100% 50%;}
        100% {background-position: 0% 50%;}
    }
    .profile-hero-content {
        background: #ffffff;
        padding: 1.5rem 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .profile-hero-main {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }
    .profile-avatar-wrapper {
        margin-top: -60px;
        border-radius: 50%;
        border: 4px solid #ffffff;
        width: 120px;
        height: 120px;
        overflow: hidden;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .profile-avatar-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-avatar-initial {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        font-weight: 700;
        color: #ffffff;
        background: #9b59b6;
    }
    .profile-hero-text h4 {
        margin: 0 0 4px;
        font-weight: 600;
        font-size: 1.3rem;
    }
    .profile-hero-text p {
        margin: 0;
        font-size: 0.9rem;
        color: #6c757d;
    }
    .profile-stats {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        font-size: 0.85rem;
    }
    .profile-stat-item {
        text-align: center;
    }
    .profile-stat-value {
        font-weight: 600;
        display: block;
        font-size: 1rem;
    }
    .profile-stat-label {
        color: #6c757d;
    }
    .profile-hero-actions .btn-edit-profile {
        background-color: #ff4d6a;
        border-color: #ff4d6a;
        color: #ffffff;
        font-weight: 500;
        border-radius: 999px;
        padding: 0.4rem 1.1rem;
        font-size: 0.85rem;
    }
    .profile-hero-actions .btn-edit-profile:hover {
        background-color: #ff3254;
        border-color: #ff3254;
    }
    @media (max-width: 768px) {
        .profile-hero-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
 }
</style>
<div class="siddhi-profile">
    <div class="container position-relative">

        <!-- Top profile hero section -->
        <div class="profile-hero mt-4">
            <div class="profile-cover"></div>
            <div class="profile-hero-content">
                <div class="profile-hero-main">
                    <div class="profile-avatar-wrapper user_image">
                        @if(isset($user->profilePictureURL) && $user->profilePictureURL)
                            <img src="{{ $user->profilePictureURL }}" alt="{{ $user->name }}">
                        @elseif($user->profile_picture)
                            <img src="{{ $user->profile_picture }}" alt="{{ $user->name }}">
                        @else
                            <div class="profile-avatar-initial">
                                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <div class="profile-hero-text">

                        <h4 class="user_full_name">{{ $user->name }}</h4>

                        <p class="mb-1">
                            <span class="user_email_show">{{ $user->email }}</span>
                        </p>

                        <p class="mb-2 text-muted">
                            {{ trans('lang.wallet_amount') }}:
                            <strong class="user_wallet">{{ $walletAmount ?? 0 }}</strong>
                        </p>

                        <!-- Stats BELOW email -->
                        <div class="profile-stats">
                            <div class="profile-stat-item">
                                <span class="profile-stat-value">0</span>
                                <span class="profile-stat-label">Reviews</span>
                            </div>

                            <div class="profile-stat-item">
                                <span class="profile-stat-value">0</span>
                                <span class="profile-stat-label">Photos</span>
                            </div>

                            <div class="profile-stat-item">
                                <span class="profile-stat-value">0</span>
                                <span class="profile-stat-label">Followers</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-row flex-md-row align-items-md-center gap-md-4">
                    <div class="row pb-5">
                        <div class="col-md-12 mb-3 mx-auto">
                            <div class="rounded shadow-sm p-4 bg-white">
                                 <h5 class="mb-4">My Profile</h5>
                                <div id="edit_profile">
                                    <div class="error_top"></div>
                                    <div>
                                        <div class="form-group">
                                            <label>{{trans('lang.first_name')}}</label>
                                            <input type="text" class="form-control user_first_name" value="{{ $user->firstName ?? '' }}">
                                        </div>
                                        <div class="form-group">
                                            <label>{{trans('lang.last_name')}}</label>
                                            <input type="text" class="form-control user_last_name" value="{{ $user->lastName ?? '' }}">
                                        </div>
                                        <div class="form-group">
                                            <label>{{trans('lang.email')}}</label>
                                            <input type="text" class="form-control user_email" value="{{ $user->email }}">
                                        </div>
                                        <div class="form-group" id="phone-box">
                                            <div class="form-group form-material" >
                                                <label class="col-3 control-label">{{trans('lang.user_phone')}}</label>
                                                <div class="col-12">
                                                    <div class="phone-box position-relative" id="phone-box">
                                                        <select name="country" id="country_selector" disabled>
                                                            <?php foreach ($newcountries as $keycy => $valuecy) { ?>
                                                                <?php $selected = ""; ?>
                                                            <option <?php echo $selected; ?> code="<?php echo $valuecy->code; ?>"
                                                                    value="<?php echo $keycy; ?>">
                                                                +<?php echo $valuecy->phoneCode; ?> {{$valuecy->countryName}}</option>
                                                            <?php } ?>
                                                        </select>
                                                        <input class="form-control user_phone" disabled  placeholder="Phone" id="phone" type="phone"
                                                               name="phone" value="{{ old('phone') }}" required
                                                               autocomplete="phone" autofocus>
                                                        <div id="error2" class="err"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>{{trans('lang.restaurant_image')}}</label>
                                                <input type="file" onChange="handleFileSelect(event)"  accept="image/*">
                                            </div>
                                            <div class="form-group">
                                                <div class="placeholder_img_thumb user_image"></div>
                                                <div id="uploding_image"></div>
                                            </div>
                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary btn-block save_user_btn">{{ trans('lang.save')}}</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="change_password" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{trans('lang.change_password')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                    <div class="form-row">
                        <div class="col-md-12 error_top_pass"></div>
                        <div class="col-md-12 form-group">
                            <label class="form-label">{{trans('lang.old_password')}}</label>
                            <input type="password" class="form-control user_old_password">
                        </div>
                        <div class="col-md-12 form-group">
                            <label class="form-label">{{trans('lang.new_password')}}</label>
                            <input type="password" class="form-control user_new_password">
                        </div>
                    </div>
            </div>
            <div class="modal-footer p-0 border-0">
                <div class="col-6 m-0 p-0">
                    <button type="button" class="btn border-top btn-lg btn-block" data-dismiss="modal">{{ trans('lang.cancel')}}</button>
                </div>
                <div class="col-6 m-0 p-0">
                    <button type="button" class="btn btn-primary btn-lg btn-block change_user_password">{{ trans('lang.save')}}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@include('layouts.footer')
@include('layouts.nav')
<script>
    // Preview selected profile picture immediately (no Firebase, pure browser preview)
    function handleFileSelect(event) {
        const file = event.target.files && event.target.files[0];
        if (!file) {
            return;
        }

        const url = URL.createObjectURL(file);

        // Show preview in the thumb area on the right
        const thumbHtml = '<img src="' + url + '" alt="Profile preview" ' +
            'class="rounded-circle" style="width:80px;height:80px;object-fit:cover;">';
        $(".placeholder_img_thumb").html(thumbHtml);

        // Also update the avatar on the left card instantly
        $(".user_image").html(
            '<img src="' + url + '" alt="Profile preview" ' +
            'class="rounded-circle" style="width:60px;height:60px;object-fit:cover;">'
        );

        // Optional: show file name as simple feedback
        $("#uploding_image").text(file.name);
    }

    $(document).ready(function () {
        // Toggle password section based on login type cookie
        var loginType = typeof getCookie === 'function' ? getCookie("loginType") : null;
        if (loginType === "EmailPassword") {
            $(".password_div").show();
        } else {
            $(".password_div").hide();
        }

        // Initialize country selector (no Firebase needed)
        var newcountriesjs = '<?php echo json_encode($newcountriesjs); ?>';
        newcountriesjs = JSON.parse(newcountriesjs);

        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            var baseUrl = "<?php echo URL::to('/'); ?>/flags/120/";
            var $state = $(
                '<span><img src="' + baseUrl + '/' + newcountriesjs[state.element.value].toLowerCase() + '.png" class="img-flag" /> ' + state.text + '</span>'
            );
            return $state;
        }

        function formatState2(state) {
            if (!state.id) {
                return state.text;
            }
            var baseUrl = "<?php echo URL::to('/'); ?>/flags/120/";
            var $state = $(
                '<span><img class="img-flag" /> <span></span></span>'
            );
            $state.find("span").text(state.text);
            $state.find("img").attr("src", baseUrl + "/" + newcountriesjs[state.element.value].toLowerCase() + ".png");
            return $state;
        }

        jQuery("#country_selector").select2({
            templateResult: formatState,
            templateSelection: formatState2,
            placeholder: "Select Country",
            allowClear: true
        });

        // Load latest user data from Laravel (MySQL/AppUser)
        $.get('{{ route("profile.get.data") }}', function (response) {
            if (response.success && response.user) {
                var user = response.user;

                $(".user_email_show").text(user.email);
                $(".user_full_name").text(user.name);
                $(".user_wallet").text(user.wallet_amount);
                $(".user_first_name").val(user.firstName);
                $(".user_last_name").val(user.lastName);
                $(".user_email").val(user.email);

                if (user.countryCode) {
                    $("#country_selector").val(user.countryCode.replace('+', '')).trigger('change');
                }

                $(".user_phone").val(user.phone);

                if (user.profilePictureURL) {
                    $(".user_image").empty().append(
                        '<img class="rounded-circle" style="width:60px;height:60px;object-fit:cover;" src="' +
                        user.profilePictureURL +
                        '" alt="image">'
                    );
                }
            }
        });

        // Save profile via Laravel endpoint
        $(".save_user_btn").click(function () {
            var userFirstName = $(".user_first_name").val();
            var userLastName = $(".user_last_name").val();
            var email = $(".user_email").val();

            if (userFirstName === '') {
                $(".error_top").show().html("<p>{{trans('lang.user_firstname_error')}}</p>");
                window.scrollTo(0, 0);
                return;
            }
            if (email === '') {
                $(".error_top").show().html("<p>{{trans('lang.user_email_error')}}</p>");
                window.scrollTo(0, 0);
                return;
            }

            var formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('first_name', userFirstName);
            formData.append('last_name', userLastName);
            formData.append('email', email);

            var fileInput = $('input[type="file"][onChange="handleFileSelect(event)"]')[0];
            if (fileInput && fileInput.files[0]) {
                // Backend expects the field name "profilePictureURL"
                formData.append('profilePictureURL', fileInput.files[0]);
            }

            $.ajax({
                url: '{{ route("profile.update") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    $(".error_top").hide().html('');
                    // If server returned updated user, refresh avatar with stored URL
                    if (response.success && response.user) {
                        var pic = response.user.profile_picture || response.user.profilePictureURL || '';
                        if (pic) {
                            $(".user_image").html(
                                '<img class="rounded-circle" style="width:60px;height:60px;object-fit:cover;" src="' +
                                pic +
                                '" alt="image">'
                            );
                            $(".placeholder_img_thumb").html(
                                '<img class="rounded-circle" style="width:80px;height:80px;object-fit:cover;" src="' +
                                pic +
                                '" alt="image">'
                            );
                        }
                    }
                    if (typeof showAlertMessage === 'function') {
                        showAlertMessage("profile_updated_successfully", "green", 3);
                    }
                },
                error: function (xhr) {
                    $(".error_top").show().html('');
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        var errors = xhr.responseJSON.errors;
                        for (var field in errors) {
                            if (errors.hasOwnProperty(field)) {
                                $(".error_top").append("<p>" + errors[field][0] + "</p>");
                            }
                        }
                    } else {
                        // For any non-validation error (500, etc), always show translated default message
                        $(".error_top").append("<p>{{ trans('lang.default_error_message') }}</p>");
                    }
                    window.scrollTo(0, 0);
                }
            });
        });
    });
</script>
