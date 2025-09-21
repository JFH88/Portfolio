@extends('template.template-admin')

@section('content')
<div class="section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Add Education</h2>
        <p>CRUD of Education</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
          <div class="col-lg-12">
            <form action="{{ route('educations.store') }}" method="POST" class="form" data-aos="fade-up" data-aos-delay="200">
              @csrf
              <div class="row gy-4">

                <div class="col-md-12">
                  <label for="degree_name" class="pb-2">Degree Name</label>
                  <input type="text" name="degree_name" placeholder="Your degree name here" id="degree_name" class="form-control" required>
                </div>

                <div class="col-md-6">
                  <label for="year_start" class="pb-2">Year Start</label>
                  <input type="number" name="year_start" placeholder="Year start" class="form-control" id="year_start" required>
                </div>

                <div class="col-md-6">
                  <label for="year_end" class="pb-2">Year End</label>
                  <input type="text" name="year_end" placeholder="Year end" class="form-control" id="year_end">
                </div>

                <div class="col-md-12">
                    <label for="institution" class="pb-2">Institution</label>
                    <input type="text" name="institution" placeholder="Your institution here" class="form-control" id="institution" required>
                </div>

                <div class="col-md-12">
                  <label for="description" class="pb-2">Description</label>
                  <textarea class="form-control" name="description" placeholder="Your description here" rows="10" id="description" required></textarea>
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
                  <button type="submit" class="submit-button">Save</button>
                </div>
              </div>
            </form>
          </div><!-- End Contact Form -->
        </div>
      </div>
    </div>
@endsection
