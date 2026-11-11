  <!-- Required meta tags -->
  <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta-description', $siteSetting->description ?? '')">
    <meta name="keywords" content="@yield('meta-keywords', $siteSetting->keyword ?? '')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteSetting->title ?? 'فروشگاه' }}">
    <meta property="og:title" content="@yield('og-title', $siteSetting->title ?? 'فروشگاه')">
    <meta property="og:description" content="@yield('og-description', $siteSetting->description ?? '')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og-image', $siteLogo ?? asset('customer-assets/images/logo/8.png'))">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('favicon.ico') }}">

    <!-- Bootstrap CSS -->

<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous"> -->

    <link rel="stylesheet" href="{{ asset('customer-assets/css/bootstrap/bootstrap-reboot.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/css/bootstrap/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/plugins/owlcarousel/assets/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/plugins/owlcarousel/assets/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/css/cart.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/css/address.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/css/payment.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/css/filter.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/css/product.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/css/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('customer-assets/css/login.css') }}">
