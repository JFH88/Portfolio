@extends('template.template-admin')

@section('content')
    <section id="" class="section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
        <h2>Education</h2>
        <p>CRUD of educations</p>

        <a href="{{ route('educations.create') }}" class="btn-get-started">Add Education</a>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">
            @foreach($educations as $education)
                <x-admin-item-card-component>
                        Degree: {{ $education->degree_name }} <br>
                        Institution: {{ $education->institution }} <br>
                        Year Start: {{ $education->year_start }} <br>
                        Year End: {{ $education->year_end }} <br>
                        Description: {{ $education->description }} <br>
                    </div>
                    <div style="display: flex; align-items: center">
                        <a href="{{ route('educations.edit', $education) }}">
                            <button class="btn-get-started">Edit</button>
                        </a>
                        <form action="{{ route('educations.destroy', $education) }}" method="POST" style="display:inline;">
                </x-admin-item-card-component>
            @endforeach
        </div>
        </div>
    </section><!-- /Contact Section -->
@endsection
