@extends('template.template')

@section('content')
    <!-- About Section -->
    <section id="about" class="about section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>About</h2>
          <p>You can see my personal info here</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

          <div class="row gy-4 justify-content-center">
            <div class="col-lg-4">
              <img src="img/pas-foto.jpg" style="object-fit: contain; width: 80%; height: 80%;" class="img-fluid" alt="">
            </div>
            <div class="col-lg-8 content">
              <h2>Full Stack Developer.</h2>
              <p class="fst-italic py-3">
                Dealing with both front-end and back-end development
              </p>
              <div class="row">
                <div class="col-lg-6">
                  <ul>
                    <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span>+62821-3231-3286</span></li>
                    <li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong> <span>S1 (ongoing)</span></li>
                    <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span>jeffreyhartono40@gmail.com</span></li>
                  </ul>
                </div>
                <div class="col-lg-6">
                  <ul>
                    <li><i class="bi bi-chevron-right"></i> <strong>City:</strong> <span>Malang</span></li>
                    <li><i class="bi bi-chevron-right"></i> <strong>Province:</strong> <span>East Java</span></li>
                    <li><i class="bi bi-chevron-right"></i> <strong>Country:</strong> <span>Indonesia</span></li>
                  </ul>
                </div>
              </div>
              <p class="py-3">
                I am currently learning on Binus University, and I'm taking streaming on Digital Creative Technology
                (Full Stack) Streaming
              </p>
            </div>
          </div>
        </div>
      </section><!-- /About Section -->
@endsection
