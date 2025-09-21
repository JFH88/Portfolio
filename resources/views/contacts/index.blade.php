@extends('template.template-admin')

@section('content')
    <section id="" class="section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Contacts</h2>
          <p>Read and Delete contacts message</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row gy-4">
            @foreach($contacts as $contact)
                <x-admin-item-card-component>
                        Name: {{ $contact->name }} <br>
                        Email: {{ $contact->email }} <br>
                        Subject: {{ $contact->subject }} <br>
                        Message: {{ $contact->message }} <br>
                    </div>
                    <div style="display: flex; align-items: center;">
                        <form action="{{ route('contacts.destroy', $contact) }}" method="POST" style="display:inline;">
                </x-admin-item-card-component>
            @endforeach
          </div>
        </div>
      </section><!-- /Contact Section -->
@endsection
