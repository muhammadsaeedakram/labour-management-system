<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Admin Login</title>
    <meta name="description" content="Login page example" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="{{ url('public/admin/css/pages/login/classic/login-4.css?v=7.0.6') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('public/admin/plugins/global/plugins.bundle.css?v=7.0.6') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('public/admin/plugins/custom/prismjs/prismjs.bundle.css?v=7.0.6') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('public/admin/css/style.bundle.css?v=7.0.6') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('public/admin/css/themes/layout/header/base/light.css?v=7.0.6') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('public/admin/css/themes/layout/header/menu/light.css?v=7.0.6') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ url('public/admin/css/themes/layout/brand/dark.css?v=7.0.6') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('public/admin/css/themes/layout/aside/dark.css?v=7.0.6') }}" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="{{ url('public/admin/media/logos/favicon.ico') }}" />
    <style>
        .invalid-feedback {
            display: block;
            text-align: left;
        }
    </style>
</head>
<body id="kt_body"
    class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
    <div class="d-flex flex-column flex-root">
        <div class="login login-4 login-signin-on d-flex flex-row-fluid" id="kt_login">
            <div class="d-flex flex-center flex-row-fluid bgi-size-cover bgi-position-top bgi-no-repeat"
                style="background-image: url('public/admin/media/bg/bg-3.jpg')">
                <div style=" background-color: white; border-radius: 10px; " class="login-form text-center p-7 position-relative overflow-hidden">
                    <div class="d-flex flex-center mb-15">
                        <a href="{{ url('') }}">
                            <img src="{{ url('public/admin') }}/media/logos/logo-letter-13.png" class="max-h-75px"
                                alt="" />
                        </a>
                    </div>
                    <div class="login-signin">
                        <div class="mb-20">
                            <h3>Sign In To Admin</h3>
                            <div class="text-muted font-weight-bold">Enter your details to login to your account:
                                @if ($errors->has('msg'))
                                    <span class="invalid-feedback text-center">
                                        <strong>{{ $errors->first('msg') }}</strong>
                                    </span>
                                @endif
                            </div>

                        </div>
                        <form class="form" method="POST" action="{{ url('admin/loginprocess') }}">
                            @csrf
                            <div class="form-group mb-5">
                                <input class="form-control h-auto form-control-solid py-4 px-8" name="email"
                                    type="email" placeholder="Email" name="username" autocomplete="off" />
                                @if ($errors->has('email'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="form-group mb-5">
                                <input class="form-control h-auto form-control-solid py-4 px-8" type="password"
                                    placeholder="Password" name="password" />
                                @if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                            <div class="form-group d-flex flex-wrap justify-content-between align-items-center">
                                <a href="javascript:;" class="text-muted text-hover-primary">Forget Password ?</a>
                            </div>
                            <button class="btn btn-primary font-weight-bold px-9 py-4 my-3 mx-4">Sign In</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="{{ url('public/admin/plugins/global/plugins.bundle.js?v=7.0.6') }}"></script>
    <script src="{{ url('public/admin/plugins/custom/prismjs/prismjs.bundle.js?v=7.0.6') }}"></script>
    <script src="{{ url('public/admin/js/scripts.bundle.js?v=7.0.6') }}"></script>
</body>
</html>
