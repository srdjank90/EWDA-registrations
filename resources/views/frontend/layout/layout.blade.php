<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ get_option('app_name', 'Sofi Registration') }}</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css'
        integrity='sha512-jnSuA4Ss2PkkikSOLtYs8BlYIeeIK1h99ty4YfvRPAlzr377vr3CXDb7sb7eEEBYjDtcYj+AjBH3FLv5uSJuXg=='
        crossorigin='anonymous' />
        
        <script>
window._browsee = window._browsee || function () { (_browsee.q = _browsee.q || []).push(arguments) };
_browsee('init', '85f3940042decf80b186111c5516a19457fb76643e99b161');
</script>
<script async src='https://cdn.browsee.io/js/browsee.min.js'></script>
<noscript>
    <style>
        main {
            display: none;
        }
        .noscript{
            display:flex!important;
            justify-content:center;
            align-items:center;
            height:100vh;
            font-size:24px;
        }
    </style>
</noscript>
</head>
<style>
    .noscript{
        display:none;
    }
    p {
        margin: 0;
        padding: 0;
    }

    .card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 1px solid rgba(0, 0, 0, .125);
        border-radius: 1.25rem;
        margin-bottom: 1.25rem;
    }

    .h-0 {
        height: 0px;
    }

    img[src*="/uploads/settings/"],
    img[src*="/assets/images/all-logo.png"] {
        max-width: 70%;
        height: auto;
    }

    @media (max-width: 768px) {
        img[src*="/uploads/settings/"],
        img[src*="/assets/images/all-logo.png"] {
            max-width: 100%;
            width: 100%;
        }

        .captcha-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .captcha-wrapper label {
            font-size: 14px;
        }

        .captcha-wrapper span {
            font-size: 14px;
        }

        .captcha-wrapper input {
            width: 100px;
        }

        .form-submit-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    }
</style>

<body>
    <div class="noscript">You need to enable JavaScript</div>
    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    <main>
        @yield('page')
    </main>
    @yield('scripts')
</body>

</html>
