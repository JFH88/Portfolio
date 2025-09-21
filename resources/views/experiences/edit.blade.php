@extends('template.template-admin')

@section('content')
    <div class="section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Add Experience</h2>
            <p>You can reach out to me through this form</p>
          </div><!-- End Section Title -->

          <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">
              <div class="col-lg-12">
                <form action="{{ route('experiences.update', $experience) }}" method="POST" class="form" data-aos="fade-up" data-aos-delay="200">
                  @csrf
                  @method('PUT')
                  <div class="row gy-4">

                    <div class="col-md-12">
                      <label for="title" class="pb-2">Title</label>
                      <input type="text" name="title" placeholder="Your experience title" id="title" class="form-control" value="{{ $experience->title }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="month_start" class="pb-2">Month Start</label>
                        <select name="month_start" id="month_start" class="form-control">
                            <option value="January">January</option>
                            <option value="February">February</option>
                            <option value="March">March</option>
                            <option value="April">April</option>
                            <option value="May">May</option>
                            <option value="June">June</option>
                            <option value="July">July</option>
                            <option value="August">August</option>
                            <option value="September">September</option>
                            <option value="October">October</option>
                            <option value="November">November</option>
                            <option value="December">December</option>
                        </select>
                      </div>

                    <div class="col-md-6">
                      <label for="year_start" class="pb-2">Year Start</label>
                      <input type="number" name="year_start" placeholder="Year start" class="form-control" id="year_start" value="{{ $experience->year_start }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="month_end" class="pb-2">Month End</label>
                        <select name="month_end" id="month_end" class="form-control">
                            <option value=""></option>
                            <option value="January">January</option>
                            <option value="February">February</option>
                            <option value="March">March</option>
                            <option value="April">April</option>
                            <option value="May">May</option>
                            <option value="June">June</option>
                            <option value="July">July</option>
                            <option value="August">August</option>
                            <option value="September">September</option>
                            <option value="October">October</option>
                            <option value="November">November</option>
                            <option value="December">December</option>
                        </select>
                      </div>

                    <div class="col-md-6">
                      <label for="year_end" class="pb-2">Year End</label>
                      <input type="text" name="year_end" placeholder="Year end" class="form-control" id="year_end" value="{{ $experience->year_end }}">
                    </div>

                    <div class="col-md-12">
                        <label for="organizer" class="pb-2">Organizer</label>
                        <input type="text" name="organizer" placeholder="Organizer" class="form-control" id="year_end" value="{{ $experience->organizer }}" required>
                    </div>

                    <div class="col-md-12">
                      <label for="description" class="pb-2">Description</label>
                      <textarea class="form-control" name="description" placeholder="Your description here" rows="10" id="description" required>{{ $experience->description }}</textarea>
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

                      <button type="submit" class="submit-button">Update</button>
                    </div>

                  </div>
                </form>
              </div><!-- End Contact Form -->
            </div>
          </div>
        </div>
@endsection
