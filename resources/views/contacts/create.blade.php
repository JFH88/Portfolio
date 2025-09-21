@extends('template.template')

@section('content')
    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Contact</h2>
          <p>You can reach out to me through this form</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

          <div class="row gy-4">

            <div class="col-lg-5">

              <div class="info-wrap">
                <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                  <i class="bi bi-telephone flex-shrink-0"></i>
                  <div>
                    <h3>Call Me</h3>
                    <p>+62 821 3231 3286</p>
                  </div>
                </div><!-- End Info Item -->
                <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                  <i class="bi bi-envelope flex-shrink-0"></i>
                  <div>
                    <h3>Email Me</h3>
                    <p>jeffreyhartono40@gmail.com</p>
                  </div>
                </div><!-- End Info Item -->
              </div>
            </div>

            <div class="col-lg-7">
              <form action="{{ route('contacts.store') }}" method="POST" class="form" data-aos="fade-up" data-aos-delay="200">
                @csrf
                <div class="row gy-4">

                  <div class="col-md-6">
                    <label for="name" class="pb-2">Your Name</label>
                    <input type="text" name="name" placeholder="Your name here" id="name" class="form-control" required>
                  </div>

                  <div class="col-md-6">
                    <label for="email" class="pb-2">Your Email</label>
                    <input type="email" name="email" placeholder="Your email here" class="form-control" id="email" required>
                  </div>

                  <div class="col-md-12">
                    <label for="subject" class="pb-2">Subject</label>
                    <input type="text" name="subject" placeholder="Your subject here" class="form-control" id="subject" required>
                  </div>

                  <div class="col-md-12">
                    <label for="message" class="pb-2">Message</label>
                    <textarea class="form-control" name="message" placeholder="Your message here" rows="10" id="message" required></textarea>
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

                    <button type="submit">Send Message</button>
                  </div>
                </div>
              </form>
            </div><!-- End Contact Form -->
          </div>
        </div>
    </section><!-- /Contact Section -->
@endsection
