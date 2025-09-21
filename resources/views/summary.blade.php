@extends('template.template')

@section('content')
    <!-- Resume Section -->
    <section id="resume" class="resume section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Resume</h2>
          <p>You can see my education and experience here</p>
        </div><!-- End Section Title -->

        <div class="container">

          <div class="row">

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
              <h3 class="resume-title">Education</h3>
              @foreach($educations as $education)
                <div class="resume-item">
                    <h4>{{ $education->degree_name }}</h4>
                    <h5>{{ $education->year_start }} -
                        @if ($education->year_end)
                            {{$education->year_end}}
                        @else
                            now
                        @endif
                    </h5>
                    <p><em>{{ $education->institution }}</em></p>
                    <p>{{ $education->description }}</p>
                </div>
              @endforeach
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
              <h3 class="resume-title">Experience</h3>

              @foreach($experiences as $experience)
                <div class="resume-item">
                    <h4>{{ $experience->title }}</h4>
                    <h5>{{ $experience->month_start }} {{ $experience->year_start }} -
                        @if ($experience->year_end)
                            {{$experience->month_end}} {{$experience->year_end}}
                        @else
                            now
                        @endif
                    </h5>
                    <p><em>{{ $experience->organizer }}</em></p>
                    <p>{{ $experience->description }}</p>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </section>
@endsection
