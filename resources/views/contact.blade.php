{{-- Contact Us page with enquiry form. --}}
@extends('layouts.app')

@section('title', 'Contact Us | GoodRich Cereals')
@section('meta_description', 'Get in touch with GoodRich Cereals for business enquiries, product information, or to speak with our team.')

@push('styles')
<link href="{{ asset('css/new.css') }}" rel="stylesheet">
@endpush

@section('content')

  <section class="position-relative">
    <div class="text-center">
      <img src="{{ asset('images/contact-banner.png') }}" style="width: 100%" class="img-fluid inner-banner-contact" />
    </div>
    <div class="c-centered font-3">
      <div class="text-uppercase sequel green-primary">Your Trusted Partner in</div>
      <div class="text-uppercase sequel green-primary">Quality Food Solutions</div>
      <div class="quality-badges">
        <span class="quality-texts">Let's Connect</span>
      </div>
    </div>
  </section>

  <section>
    <div class="container my-5 container-fluid">
      <div class="d-lg-flex gap-5 justify-content-between align-items-center">
        <div class="col-lg-5 mb-lg-0 mb-5">
          <h3 class="sequel text-uppercase green heading-title-inq">Have a question, business inquiry, or looking to collaborate?</h3>
        </div>
        <div class="col-lg-4">
          <div class="park-reg green-primary" style="font-weight: 800;">We'd love to hear from you. Reach out to us and
            our team will get back to you at the earliest.</div>
        </div>
      </div>
    </div>
  </section>

  <section style="background: #EFEAE8; padding: 6rem 0;">
    <div class="container container-fluid">
      <div class="d-lg-flex gap-4 justify-content-center">
        <div class="col-lg-4 font-16 mb-5 mb-lg-0">
          <div class="green-box px-lg-5" style="height: 100%;">
            <div class="d-flex gap-4 text-white py-5">
              <div><img src="{{ asset('images/y-mail.png') }}"></div>
              <div>
                <div class="park-semibold">Email</div>
                <div class="park-reg font-12">info@goodrichworld.com</div>
              </div>
            </div>
            <div class="d-flex gap-4 text-white pb-5">
              <div><img src="{{ asset('images/y-loc.png') }}"></div>
              <div>
                <div class="park-semibold">Our Location</div>
                <div class="park-reg font-12">01, Meerut Road, Nagla, Karnal, Haryana, 132001 </div>
              </div>
            </div>
            <div class="d-flex gap-4 text-white pb-3 mb-5">
              <div><img src="{{ asset('images/y-phone.png') }}"></div>
              <div>
                <div class="park-semibold">Contact</div>
                <div class="park-reg font-12">+91-8059800945 ,<br> +91-9991466627</div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6 white-box">
          <div class="green park-semibold mb-4">Just fill out the form and our experts will be in touch.</div>
          @if(session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
          @endif
          @if($errors->any())
            <div class="alert alert-danger mb-3">
              <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
          @endif
          <form id="contactForm" action="{{ route('contact.submit') }}" method="POST">
            @csrf
            <div class="row">
              <div class="col mb-3">
                <input class="form-control form-control-lg" type="text" name="name" placeholder="Your Name" value="{{ old('name') }}">
              </div>
              <div class="col mb-3">
                <input class="form-control form-control-lg" type="email" name="email" placeholder="Email Address" value="{{ old('email') }}">
              </div>
            </div>
            <div class="row">
              <div class="col mb-3">
                <input class="form-control form-control-lg" type="text" name="company" placeholder="Company Name" value="{{ old('company') }}">
              </div>
              <div class="col mb-3">
                <input class="form-control form-control-lg" type="text" name="phone" placeholder="Phone Number" value="{{ old('phone') }}">
              </div>
            </div>
            <div class="mb-3">
              <textarea class="form-control" style="resize: none;" name="message" rows="8"
                placeholder="Kindly provide enough information about your farm business...">{{ old('message') }}</textarea>
            </div>
            <div>
              <button type="submit" class="btn-green w-100 btn-submit">Submit Request</button>
            </div>
          </form>
        </div>
      </div>
      <div class="mt-5"><img src="{{ asset('images/map.png') }}" class="img-fluid" /></div>
    </div>
  </section>

  <section class="idea-bg">
    <div class="container container-fluid my-5">
      <div class="text-uppercase sequel font-22 green mb-5">Latest ideas AND FEATURED RECIPES</div>
      <div class="d-lg-flex justify-content-between gap-4">
        <div class="col">
          <div class="position-relative">
            <img src="{{ asset('images/field.png') }}" class="img-fluid" />
            <div class="field-text">
              <div class="park-semibold text-white">Potato Flakes in Modern Baking: Improving</div>
              <div class="park-semibold text-white">Texture, Shelf Life & Dough Performance</div>
            </div>
          </div>
        </div>
        <div class="col d-flex flex-column gap-5 mt-lg-0 mt-4">
          <div class="d-flex gap-3">
            <div><img src="{{ asset('images/field.png') }}" width="160" class="img-fluid" /></div>
            <div class="lime park-semibold">
              <div class="green park-semibold mb-3">April, 16, 2026</div>
              <div>Potato Flakes in Modern</div>
              <div>Baking: Improving Texture,</div>
              <div>Shelf Life & Dough</div>
              <div>Performance</div>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div><img src="{{ asset('images/field.png') }}" width="160" class="img-fluid" /></div>
            <div class="lime park-semibold">
              <div class="green park-semibold mb-3">April, 16, 2026</div>
              <div>Potato Flakes in Modern</div>
              <div>Baking: Improving Texture,</div>
              <div>Shelf Life & Dough</div>
              <div>Performance</div>
            </div>
          </div>
          <div class="d-flex gap-3">
            <div><img src="{{ asset('images/field.png') }}" width="160" class="img-fluid" /></div>
            <div class="lime park-semibold">
              <div class="green park-semibold mb-3">April, 16, 2026</div>
              <div>Potato Flakes in Modern</div>
              <div>Baking: Improving Texture,</div>
              <div>Shelf Life & Dough</div>
              <div>Performance</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection
