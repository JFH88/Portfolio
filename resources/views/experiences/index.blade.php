@extends('template.template-admin')

@section('content')
    <!-- Contact Section -->
    <section id="" class="section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Experience</h2>
          <p>CRUD of experience</p>

          <a href="{{ route('experiences.create') }}" class="btn-get-started">Add Experience</a>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row gy-4">
            @foreach($experiences as $experience)
                <x-admin-item-card-component>
                        Title: {{ $experience->title }} <br>
                        Organizer: {{ $experience->organizer }} <br>
                        Start: {{ $experience->month_start }} {{ $experience->year_start }} <br>
                        End: {{ $experience->month_end }} {{ $experience->year_end }} <br>
                        Description: {{ $experience->description }} <br>
                    </div>
                    <div style="display: flex; align-items: center">
                        <a href="{{ route('experiences.edit', $experience) }}">
                            <button class="btn-get-started">Edit</button>
                        </a>
                        <form action="{{ route('experiences.destroy', $experience) }}" method="POST" style="display:inline;">
                </x-admin-item-card-component>
            @endforeach
          </div>
        </div>
      </section><!-- /Contact Section -->
@endsection
