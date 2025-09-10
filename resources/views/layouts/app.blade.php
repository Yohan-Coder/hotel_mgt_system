<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>ASIRI GRAND RETREAT</title>

<!-- Stylesheets -->
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/flatpickr.min.css') }}" rel="stylesheet">
<link href="{{ asset('css/style.css') }}" rel="stylesheet">
<link href="{{ asset('css/fontawesome.css') }}" rel="stylesheet">
<link href="{{ asset('css/slick-theme.css') }}" rel="stylesheet">
<link href="{{ asset('css/slick.css') }}" rel="stylesheet">

<link rel="shortcut icon" href="{{ asset('images/logo.jpg') }}" type="image/jpg">
<link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/jpg">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<!--[if lt IE 9]><script src="{{ asset('js/html5shiv.js') }}"></script><![endif]-->
<!--[if lt IE 9]><script src="{{ asset('js/respond.js') }}"></script><![endif]-->
</head>

<body>
<div class="page-wrapper">

  <!-- Preloader -->
  <div class="preloader"></div>

  <!-- Main Header -->
  @include('partials.header')

  <!-- Banner Section -->
  @include('partials.banner')

  <!-- Feature Section -->
  @include('partials.feature')

  <!-- About Section -->
  @include('partials.about')

  <!-- Service Section -->
  @include('partials.service')

  <!-- Pricing Section -->
  @include('partials.pricing')

  <!-- Video Section -->
  @include('partials.video')

  <!-- Testimonial Section -->
  @include('partials.testimonial')

  <!-- Map Section -->
  @include('partials.map')

  <!-- News Section -->
  @include('partials.news')

  <!-- Footer -->
  @include('partials.footer')

</div><!-- End Page Wrapper -->

<!-- Scripts -->
<script src="{{ asset('js/jquery.js') }}"></script>
<script src="{{ asset('js/popper.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/slick.min.js') }}"></script>
<script src="{{ asset('js/slick-animation.min.js') }}"></script>
<script src="{{ asset('js/jquery.fancybox.js') }}"></script>
<script src="{{ asset('js/wow.js') }}"></script>
<script src="{{ asset('js/appear.js') }}"></script>
<script src="{{ asset('js/flatpickr.js') }}"></script>
<script src="{{ asset('js/swiper.min.js') }}"></script>
<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
