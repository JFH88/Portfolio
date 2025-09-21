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
  <link href="{{ URL::asset('css/bootstrap.css'); }}" rel="stylesheet">
  <link href="{{ URL::asset('css/addition.css'); }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ URL::asset('css/main.css'); }}" rel="stylesheet">
</head>

<body class="starter-page-page">
  <i class="mobile-nav-toggle"></i>
  <main class="main">

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Admin</h2>
          <p>Welcome to login admin page</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
              <div class="col-lg-8" style="display: flex; justify-content: center; width: 100%">
                <form action="{{ route('login') }}" method="POST" class="form" data-aos="fade-up" data-aos-delay="200">
                  @csrf
                  <div class="row gy-4">

                    <div class="col-md-12">
                        <label for="username" class="pb-2">Username</label>
                        <input type="text" name="username" placeholder="Your name here" id="username" class="form-control" required>
                      </div>

                      <div class="col-md-12">
                        <label for="password" class="pb-2">Password</label>
                        <input type="password" name="password" placeholder="Your subject here" class="form-control" id="password" required>
                      </div>

                    <div class="col-md-12 text-center">
                      <div class="loading">Loading</div>
                      @if(session('success'))
                          <div class="sent-message">Success: {{ session('success') }}</div>
                      @endif

                      @if ($errors->any())
                        @foreach ($errors->all() as $error)
                            <div class="error-message">{{ $error }}</div>
                        @endforeach
                      @endif

                      <button type="submit" class="submit-button">Login</button>
                    </div>

                  </div>
                </form>
              </div><!-- End Contact Form -->
          </div>
      </section><!-- /Contact Section -->
  </main>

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
