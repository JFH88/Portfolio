@extends('template.template')

@section('content')
    <!-- Skills Section -->
    <section id="skills" class="skills section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Skills</h2>
          <p>You can see all my skills here</p>
        </div><!-- End Section Title -->

        <div class="skillOuterContainer">
            <div class="skillContainer">
                <x-skill-card imageURL="{{ url('img/logo/html.png') }}" skillName="HTML"></x-skill-card>
                <x-skill-card imageURL="{{ url('img/logo/css.png') }}" skillName="CSS"></x-skill-card>
                <x-skill-card imageURL="{{ url('img/logo/sass.png') }}" skillName="SASS"></x-skill-card>
                <x-skill-card imageURL="{{ url('img/logo/js.png') }}" skillName="Javascript"></x-skill-card>
                <x-skill-card imageURL="{{ url('img/logo/bootstrap.png') }}" skillName="Bootstrap"></x-skill-card>
                <x-skill-card imageURL="{{ url('img/logo/laravel.png') }}" skillName="Laravel"></x-skill-card>
                <x-skill-card imageURL="{{ url('img/logo/c.png') }}" skillName="C"></x-skill-card>
                <x-skill-card imageURL="{{ url('img/logo/python.png') }}" skillName="Python"></x-skill-card>
                <x-skill-card imageURL="{{ url('img/logo/java.png') }}" skillName="Java"></x-skill-card>
            </div>
        </div>

      </section><!-- /Skills Section -->
@endsection
