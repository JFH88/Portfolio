<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Portfolio - Jeffrey Ferdinand H</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ URL::asset('vendor/bootstrap/css/bootstrap.min.css'); }}" rel="stylesheet">
  <link href="{{ URL::asset('vendor/bootstrap-icons/bootstrap-icons.css'); }}" rel="stylesheet">
  <link href="{{ URL::asset('vendor/aos/aos.css'); }}" rel="stylesheet">
  <link href="{{ URL::asset('vendor/swiper/swiper-bundle.min.css'); }}" rel="stylesheet">
  <link href="{{ URL::asset('vendor/glightbox/css/glightbox.min.css'); }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ URL::asset('css/main.css'); }}" rel="stylesheet">

  {{-- from other file --}}
  <link href="{{ URL::asset('css/bootstrap.css'); }}" rel="stylesheet">
  <link href="{{ URL::asset('css/addition.css'); }}" rel="stylesheet">
</head>

<body class="starter-page-page">

  <header id="header" class="header d-flex align-items-center light-background sticky-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">
      <nav id="navmenu" class="navmenu" style="display:flex;justify-content:center;width:100%">
        <ul>
          <li><a href="{{ url('admin/home') }}">Home</a></li>
          <li><a href="{{ route('educations.index') }}">Education</a></li>
          <li><a href="{{ route('experiences.index') }}">Experience</a></li>
          <li><a href="{{ route('contacts.index') }}">Contact</a></li>
          <li><a href="{{ route('logout') }}">Logout</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">

    @yield('content')

  </main>

  <footer id="footer" class="footer light-background">

    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">Jeffrey</strong> <span>All Rights Reserved<br></span></p>
      </div>
      <div class="social-links d-flex justify-content-center">
        <h1>"If the code doesn't bother you, don't bother it"</h1>
      </div>
      <div class="credits">
        Made by Jeffrey Ferdinand Hartono (2702221936) <br>
        class LB20 <br>
        For Web Programming Subject
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{ URL::asset('vendor/bootstrap/js/bootstrap.bundle.min.js'); }}"></script>
  <script src="{{ URL::asset('vendor/php-email-form/validate.js'); }}"></script>
  <script src="{{ URL::asset('vendor/aos/aos.js'); }}"></script>
  <script src="{{ URL::asset('vendor/waypoints/noframework.waypoints.js'); }}"></script>
  <script src="{{ URL::asset('vendor/purecounter/purecounter_vanilla.js'); }}"></script>
  <script src="{{ URL::asset('vendor/swiper/swiper-bundle.min.js'); }}"></script>
  <script src="{{ URL::asset('vendor/glightbox/js/glightbox.min.js'); }}"></script>
  <script src="{{ URL::asset('vendor/imagesloaded/imagesloaded.pkgd.min.js'); }}"></script>
  <script src="{{ URL::asset('vendor/isotope-layout/isotope.pkgd.min.js'); }}"></script>

  <!-- Main JS File -->
  <script src="{{ URL::asset('js/main.js'); }}"></script>
</body>

</html>
