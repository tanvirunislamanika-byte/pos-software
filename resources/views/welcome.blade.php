@extends('layouts.auth2')
@section('title', __('lang_v1.login'))
@inject('request', 'Illuminate\Http\Request')
@section('content')
    <style>
        .right-col > .row:first-child {
            display: none;
        }

        .right-col {
            padding-top: 40px !important;
        }

        .login-page-center {
            min-height: calc(100vh - 120px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-layout-row {
            display: flex;
            align-items: stretch;
            justify-content: center;
            width: 100%;
            max-width: 920px;
            margin-left: 0;
            margin-right: 0;
        }

        .login-layout-row-demo {
            max-width: 920px;
        }

        .login-layout-row-demo .login-demo-col {
            display: none;
        }

        .login-layout-row-demo .login-form-col,
        .login-layout-row-demo .login-side-col {
            flex: 0 0 50% !important;
            max-width: 50% !important;
            width: 50% !important;
        }

        .login-demo-col,
        .login-form-col,
        .login-side-col {
            float: none;
            padding-left: 0;
            padding-right: 0;
        }

        .login-form-col,
        .login-side-col {
            flex: 0 0 50% !important;
            max-width: 50% !important;
            width: 50% !important;
        }

        .login-form-col,
        .login-side-col {
            display: flex;
            align-items: stretch;
        }

        .login-form-card {
            height: 100%;
            margin-bottom: 0 !important;
            border-radius: 24px 0 0 24px !important;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.10) !important;
        }

        .login-form-card > .tw-flex {
            max-width: 100% !important;
        }
        .login-welcome-panel {
            width: 100%;
            height: 100%;
            min-height: 420px;
            padding: 34px 28px;
            border-radius: 0 24px 24px 0;
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-left: 0;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.10);
            overflow: hidden;
            position: relative;
        }

        .login-welcome-logo {
            width: 72px;
            height: 72px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        }

        .login-welcome-logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .login-welcome-title {
            margin: 26px 0 10px;
            text-align: center;
            color: #111827;
            font-size: 22px;
            line-height: 1.2;
            font-weight: 700;
        }

        .login-welcome-text {
            max-width: 320px;
            margin-left: auto;
            margin-right: auto;
            text-align: center;
            color: #64748b;
            font-size: 15px;
            line-height: 1.7;
            font-weight: 500;
        }

        .login-avatar-wrap {
            display: flex;
            justify-content: center;
            margin-top: 32px;
        }

        .login-floating-avatar {
            width: min(230px, 78%);
            aspect-ratio: 1;
            object-fit: contain;
            border-radius: 32px;
            filter: none;
            animation: loginAvatarFloat 4s ease-in-out infinite;
        }

        @keyframes loginAvatarFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-14px);
            }
        }

        @media (max-width: 991px) {
            .login-page-center {
                min-height: auto;
            }

            .login-layout-row {
                display: block;
                max-width: 520px;
            }

            .login-form-col,
            .login-side-col,
            .login-demo-col {
                flex: none;
                max-width: 100%;
                padding-left: 15px;
                padding-right: 15px;
                width: 100%;
            }

            .login-form-card {
                border-radius: 24px 24px 0 0 !important;
            }

            .login-welcome-panel {
                height: auto;
                min-height: auto;
                margin-top: 0;
                text-align: center;
                border-left: 1px solid rgba(148, 163, 184, 0.25);
                border-radius: 0 0 24px 24px;
            }

            .login-welcome-logo {
                margin: 0 auto;
            }

            .login-welcome-text {
                margin: 0 auto;
            }
        }
    </style>
@php
        $username = old('username');
        $password = null;
        if (config('app.env') == 'demo') {
            $username = 'admin';
            $password = '123456';

            $demo_types = [
                'all_in_one' => 'admin',
                'super_market' => 'admin',
                'pharmacy' => 'admin-pharmacy',
                'electronics' => 'admin-electronics',
                'services' => 'admin-services',
                'restaurant' => 'admin-restaurant',
                'superadmin' => 'superadmin',
                'woocommerce' => 'woocommerce_user',
                'essentials' => 'admin-essentials',
                'manufacturing' => 'manufacturer-demo',
            ];

            if (!empty($_GET['demo_type']) && array_key_exists($_GET['demo_type'], $demo_types)) {
                $username = $demo_types[$_GET['demo_type']];
            }
        }
    @endphp
    
    <div class="login-page-center">
        <div class="row login-layout-row {{ config('app.env') == 'demo' ? 'login-layout-row-demo' : '' }}" style="display:flex; align-items:stretch; justify-content:center; width:100%; max-width:920px; margin:0 auto; gap:0;">
        @if (config('app.env') == 'demo')
        <div class="col-md-4 login-demo-col">
        
                @component('components.widget', [
                    'class' => 'box-primary',
                    'header' =>
                        '<h4 class="text-center">Demo Shops <small><i> <br/>Demos are for example purpose only, this application <u>can be used in many other similar businesses.</u></i> <br/><b>Click button to login that business</b></small></h4>',
                ])
                    <a href="?demo_type=all_in_one" class="btn btn-app bg-olive demo-login" data-toggle="tooltip"
                        title="Showcases all feature available in the application."
                        data-admin="{{ $demo_types['all_in_one'] }}"> <i class="fas fa-star"></i> All In One</a>

                    <a href="?demo_type=pharmacy" class="btn bg-maroon btn-app demo-login" data-toggle="tooltip"
                        title="Shops with products having expiry dates." data-admin="{{ $demo_types['pharmacy'] }}"><i
                            class="fas fa-medkit"></i>Pharmacy</a>

                    <a href="?demo_type=services" class="btn bg-orange btn-app demo-login" data-toggle="tooltip"
                        title="For all service providers like Web Development, Restaurants, Repairing, Plumber, Salons, Beauty Parlors etc."
                        data-admin="{{ $demo_types['services'] }}"><i class="fas fa-wrench"></i>Multi-Service Center</a>

                    <a href="?demo_type=electronics" class="btn bg-purple btn-app demo-login" data-toggle="tooltip"
                        title="Products having IMEI or Serial number code." data-admin="{{ $demo_types['electronics'] }}"><i
                            class="fas fa-laptop"></i>Electronics & Mobile Shop</a>

                    <a href="?demo_type=super_market" class="btn bg-navy btn-app demo-login" data-toggle="tooltip"
                        title="Super market & Similar kind of shops." data-admin="{{ $demo_types['super_market'] }}"><i
                            class="fas fa-shopping-cart"></i> Super Market</a>

                    <a href="?demo_type=restaurant" class="btn bg-red btn-app demo-login" data-toggle="tooltip"
                        title="Restaurants, Salons and other similar kind of shops."
                        data-admin="{{ $demo_types['restaurant'] }}"><i class="fas fa-utensils"></i> Restaurant</a>
                    <hr>

                    <i class="icon fas fa-plug"></i> Premium optional modules:<br><br>

                    <a href="?demo_type=superadmin" class="btn bg-red-active btn-app demo-login" data-toggle="tooltip"
                        title="SaaS & Superadmin extension Demo" data-admin="{{ $demo_types['superadmin'] }}"><i
                            class="fas fa-university"></i> SaaS / Superadmin</a>

                    <a href="?demo_type=woocommerce" class="btn bg-woocommerce btn-app demo-login" data-toggle="tooltip"
                        title="WooCommerce demo user - Open web shop in minutes!!" style="color:white !important"
                        data-admin="{{ $demo_types['woocommerce'] }}"> <i class="fab fa-wordpress"></i> WooCommerce</a>

                    <a href="?demo_type=essentials" class="btn bg-navy btn-app demo-login" data-toggle="tooltip"
                        title="Essentials & HRM (human resource management) Module Demo" style="color:white !important"
                        data-admin="{{ $demo_types['essentials'] }}">
                        <i class="fas fa-check-circle"></i>
                        Essentials & HRM</a>

                    <a href="?demo_type=manufacturing" class="btn bg-orange btn-app demo-login" data-toggle="tooltip"
                        title="Manufacturing module demo" style="color:white !important"
                        data-admin="{{ $demo_types['manufacturing'] }}">
                        <i class="fas fa-industry"></i>
                        Manufacturing Module</a>

                    <a href="?demo_type=superadmin" class="btn bg-maroon btn-app demo-login" data-toggle="tooltip"
                        title="Project module demo" style="color:white !important"
                        data-admin="{{ $demo_types['superadmin'] }}">
                        <i class="fas fa-project-diagram"></i>
                        Project Module</a>

                    <a href="?demo_type=services" class="btn btn-app demo-login" data-toggle="tooltip"
                        title="Advance repair module demo" style="color:white !important; background-color: #bc8f8f"
                        data-admin="{{ $demo_types['services'] }}">
                        <i class="fas fa-wrench"></i>
                        Advance Repair Module</a>

                    <a href="{{ url('docs') }}" target="_blank" class="btn btn-app" data-toggle="tooltip"
                        title="Advance repair module demo" style="color:white !important; background-color: #2dce89">
                        <i class="fas fa-network-wired"></i>
                        Connector Module / API Documentation</a>
                @endcomponent
            
            
        
    </div>
        @endif
        <div class="col-md-6 login-form-col" style="flex:0 0 50%; max-width:50%; width:50%; padding-left:0; padding-right:0; display:flex; align-items:stretch;">
            <div
                class="login-form-card tw-p-5 md:tw-p-6 tw-mb-4 tw-rounded-2xl tw-transition-all tw-duration-200 tw-bg-white tw-shadow-sm tw-ring-1 tw-ring-gray-200" style="width:100%; height:100%; margin-bottom:0 !important; border-radius:24px 0 0 24px !important;">
                <div class="tw-flex tw-flex-col tw-gap-4 tw-dw-rounded-box tw-dw-p-6 tw-dw-max-w-md">
                    <div class="tw-flex tw-items-center tw-flex-col">
                        <h1 class="tw-text-lg md:tw-text-xl tw-font-semibold tw-text-[#1e1e1e]">
                            @lang('lang_v1.welcome_back')
                        </h1>
                        <h2 class="tw-text-sm tw-font-medium tw-text-gray-500">
                            @lang('lang_v1.login_to_your') {{ config('app.name', 'ultimatePOS') }}
                        </h2>
                    </div>

                    <form method="POST" action="{{ route('login') }}" id="login-form">
                        {{ csrf_field() }}
                        <div class="form-group has-feedback {{ $errors->has('username') ? ' has-error' : '' }}">
                            <label class="tw-dw-form-control">
                                <div class="tw-dw-label">
                                    <span
                                        class="tw-text-xs md:tw-text-sm tw-font-medium tw-text-black">@lang('Username')</span>
                                </div>

                                <input
                                    class="tw-border tw-border-[#D1D5DA] tw-outline-none tw-h-12 tw-bg-transparent tw-rounded-lg tw-px-3 tw-font-medium tw-text-black placeholder:tw-text-gray-500 placeholder:tw-font-medium"
                                    name="username" required autofocus placeholder="@lang('lang_v1.username')"
                                    data-last-active-input="" id="username" type="text" name="username"
                                    value="{{ $username }}" />
                                @if ($errors->has('username'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('username') }}</strong>
                                    </span>
                                @endif
                            </label>
                        </div>

                        <div class="form-group has-feedback {{ $errors->has('password') ? ' has-error' : '' }}">
                            <label class="tw-dw-form-control">
                                <div class="tw-dw-label">
                                    <span
                                        class="tw-text-xs md:tw-text-sm tw-font-medium tw-text-black">@lang('Password')</span>
                                    @if (config('app.env') != 'demo')
                                        <a href="{{ route('password.request') }}"
                                            class="tw-text-xs md:tw-text-sm tw-font-medium tw-bg-gradient-to-r tw-from-indigo-500 tw-to-blue-500 tw-inline-block tw-text-transparent tw-bg-clip-text hover:tw-text-[#467BF5]"
                                            tabindex="-1">@lang('lang_v1.forgot_your_password')</a>
                                    @endif
                                </div>

                                <input
                                    class="tw-border tw-border-[#D1D5DA] tw-outline-none tw-h-12 tw-bg-transparent tw-rounded-lg tw-px-3 tw-font-medium tw-text-black placeholder:tw-text-gray-500 placeholder:tw-font-medium"
                                    id="password" type="password" name="password" value="{{ $password }}" required
                                    placeholder="@lang('lang_v1.password')" />
                                <button type="button" id="show_hide_icon" class="show_hide_icon"
                                    style="position: absolute; top:48px;right:5px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye tw-w-6" viewBox="0 0 24 24" stroke-width="1.5" stroke="#000000" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                    </svg>
                                </button>
                            </label>
                            @if ($errors->has('password'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                            @endif
                        </div>


                        <div class="tw-dw-form-control">
                            <label class="tw-dw-cursor-pointer tw-dw-label tw-self-start tw-gap-2">
                                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}
                                    class="tw-dw-checkbox">
                                <span
                                    class="tw-text-xs md:tw-text-sm tw-font-medium tw-text-black tw-mt-[0.2rem]">@lang('lang_v1.remember_me')</span>
                            </label>
                        </div>
                        @if(config('constants.enable_recaptcha'))
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="g-recaptcha" data-sitekey="{{ config('constants.google_recaptcha_key') }}"></div>
                                        @if ($errors->has('g-recaptcha-response'))
                                            <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                        @endif
                                </div>  
                            </div>
                        </div>
                        @endif
                        <button type="submit"
                            class="tw-bg-gradient-to-r tw-from-indigo-500 tw-to-blue-500 tw-h-12 tw-rounded-xl tw-text-sm md:tw-text-base tw-text-white tw-font-semibold tw-w-full tw-max-w-full mt-2 hover:tw-from-indigo-600 hover:tw-to-blue-600 focus:tw-outline-none focus:tw-ring-2 focus:tw-ring-blue-500 focus:tw-ring-offset-2 active:tw-from-indigo-700 active:tw-to-blue-700">
                            @lang('lang_v1.login')
                        </button>
                    </form>
                    <!-- demo credentials start -->
                    <style>
                        .credential-input {
                            background-color: #e9ecef;
                            border: none;
                            color: #495057;
                            font-family: 'Courier New', monospace; /* Monospace font looks more like code/credentials */
                            font-size: 0.95rem;
                        }
                        .copy-btn {
                            transition: all 0.2s ease;
                        }
                        .copy-btn:active {
                            transform: scale(0.95);
                        }
                    </style>
                    <!-- Main Card Container -->
                        <div class="card-body p-4">
                            
                            <!-- Header -->
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="bi bi-person-lock text-primary fs-5"></i>
                                </div>
                                <h5 class="card-title m-0 text-uppercase fw-bold tw-text-red" style="font-size: 0.85rem; color:red; letter-spacing: 1px;">
                                    Demo Login Credentials
                                </h5>
                            </div>

                            <!-- Username Section -->
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold mb-1">Username</label>
                                <div class="d-flex" style="display:flex;">
                                    <input type="text" class="form-control me-2" id="usernameVal" value="demo.yessbd@gmail.com" readonly>
                                    <button class="btn btn-outline-secondary tw-text-white tw-bg-gradient-to-r tw-from-indigo-500 tw-to-blue-500 hover:tw-text-white" type="button"
                                            onclick="copyText('usernameVal', this)" title="Copy Username">
                                        Copy
                                    </button>
                                </div>
                            </div>

                            <!-- Password Section -->
                            <div class="mb-2">
                                <label class="form-label text-muted small fw-bold mb-1">Password</label>
                                <div class="d-flex" style="display:flex;">
                                    <input type="text" class="form-control me-2" id="passwordVal" value="demo@yessbd_111" readonly>
                                    <button class="btn btn-outline-secondary tw-text-white tw-bg-gradient-to-r tw-from-indigo-500 tw-to-blue-500 hover:tw-text-white" type="button"
                                            onclick="copyText('passwordVal', this)" title="Copy Password">
                                        Copy
                                    </button>
                                </div>
                            </div>

                            <!-- Hint Text -->
                            <div class="mt-3 text-center">
                                <small class="text-muted" style="font-size: 0.75rem;">Click the copy button to copy text</small>
                            </div>

                        </div>


                    <!-- Bootstrap JS Bundle -->
                    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

                    <!-- Custom Script for Copy Functionality -->
                    <script>
                        function copyText(elementId, btnElement) {
                            // 1. Get the text from the input field
                            var copyText = document.getElementById(elementId).value;

                            // 2. Use the Clipboard API
                            navigator.clipboard.writeText(copyText).then(function() {
                                
                                // 3. Visual Feedback: Change icon to Checkmark
                                var icon = btnElement.querySelector('i');
                                
                                // Store current class to revert later
                                var originalClass = icon.className;
                                
                                // Change to Success Checkmark
                                icon.className = "bi bi-check2-all text-success fw-bold";
                                
                                // Optional: Change button color temporarily
                                btnElement.classList.remove('btn-outline-secondary');
                                btnElement.classList.add('btn-success');

                                // 4. Revert icon after 2 seconds
                                setTimeout(function() {
                                    icon.className = originalClass; // Reverts to bi-files
                                    btnElement.classList.remove('btn-success');
                                    btnElement.classList.add('btn-outline-secondary');
                                }, 2000);

                            }, function(err) {
                                console.error('Could not copy text: ', err);
                            });
                        }
                    </script>

                    <!-- demo credentials end -->

                    <div class="tw-flex tw-items-center tw-flex-col">
                        <!-- Register Url -->

                        @if (!($request->segment(1) == 'business' && $request->segment(2) == 'register'))
                            <!-- Register Url -->
                            @if (config('constants.allow_registration'))
                                <a href="{{ route('business.getRegister') }}@if (!empty(request()->lang)) {{ '?lang=' . request()->lang }} @endif"
                                    class="tw-text-sm tw-font-medium tw-text-gray-500 hover:tw-text-gray-500 tw-mt-2">{{ __('business.not_yet_registered') }}
                                    <span
                                        class="tw-text-sm tw-font-medium tw-bg-gradient-to-r tw-from-indigo-500 tw-to-blue-500 tw-inline-block tw-text-transparent tw-bg-clip-text hover:tw-text-[#467BF5] hover:tw-underline">{{ __('business.register_now') }}</span></a>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 login-side-col" style="flex:0 0 50%; max-width:50%; width:50%; padding-left:0; padding-right:0; display:flex; align-items:stretch;">
            <div class="login-welcome-panel" style="width:100%; height:100%; margin:0; border-radius:0 24px 24px 0;">
                <div class="login-welcome-logo">
                    <img src="{{ asset('img/logo-small.png') }}" alt="{{ config('app.name', 'ultimatePOS') }}">
                </div>
                <h3 class="login-welcome-title">
                    Welcome to {{ config('app.name', 'ultimatePOS') }}
                </h3>
                <p class="login-welcome-text">
                    Manage sales, inventory, customers, and reports from one smart dashboard.
                </p>
                <div class="login-avatar-wrap">
                    <img src="{{ asset('images/login-image.png') }}" alt="Login avatar" class="login-floating-avatar">
                </div>
            </div>
        </div>
    </div>
    </div>

@stop
@section('javascript')
    <script type="text/javascript">
        $(document).ready(function() {
            $('#show_hide_icon').off('click');
            $('.change_lang').click(function() {
                window.location = "{{ route('login') }}?lang=" + $(this).attr('value');
            });
            $('a.demo-login').click(function(e) {
                e.preventDefault();
                $('#username').val($(this).data('admin'));
                $('#password').val("{{ $password }}");
                $('form#login-form').submit();
            });

            $('#show_hide_icon').on('click', function(e) {
            e.preventDefault();
            const passwordInput = $('#password');

            if (passwordInput.attr('type') === 'password') {
                passwordInput.attr('type', 'text');
                $('#show_hide_icon').html('<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye-off tw-w-6" viewBox="0 0 24 24" stroke-width="1.5" stroke="#000000" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.585 10.587a2 2 0 0 0 2.829 2.828"/><path d="M16.681 16.673a8.717 8.717 0 0 1 -4.681 1.327c-3.6 0 -6.6 -2 -9 -6c1.272 -2.12 2.712 -3.678 4.32 -4.674m2.86 -1.146a9.055 9.055 0 0 1 1.82 -.18c3.6 0 6.6 2 9 6c-.666 1.11 -1.379 2.067 -2.138 2.87"/><path d="M3 3l18 18"/></svg>');
            }
            else if (passwordInput.attr('type') === 'text') {
                passwordInput.attr('type', 'password');
                $('#show_hide_icon').html('<svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-eye tw-w-6" viewBox="0 0 24 24" stroke-width="1.5" stroke="#000000" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>');
            }
        });
        })
    </script>
@endsection
