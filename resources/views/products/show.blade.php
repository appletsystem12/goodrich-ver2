{{-- Generic product detail page rendered from product data. --}}
@extends('layouts.app')

@section('title', $product['name'] . ' | GoodRich Cereals')
@section('meta_description', 'Learn about ' . $product['name'] . ' from GoodRich Cereals - premium quality ' . $product['category'] . ' products.')

@section('content')
<section style="padding: 8rem 0; background: #EEE8E5; min-height: 60vh;">
  <div class="container">
    <div class="text-center">
      <div class="park-reg green-primary mb-2" style="text-transform: uppercase; letter-spacing: 2px;">{{ $product['category'] }}</div>
      <h1 class="heading-title green mb-4">{{ $product['name'] }}</h1>
      <p class="park-reg green-primary mx-auto" style="max-width: 600px; font-size: 1.1rem;">
        Full product details for <strong>{{ $product['name'] }}</strong> are coming soon.
        In the meantime, please <a href="{{ route('contact') }}" class="green">contact our team</a> for specifications, pricing, and samples.
      </p>
      <div class="d-flex justify-content-center gap-3 mt-5">
        <a href="{{ route('contact') }}" class="btn-green">Enquire Now <img src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="16"></a>
        <a href="{{ route('home') }}#products" class="btn-white">View All Products <img src="{{ asset('images/green-arrow.png') }}" class="ms-2" width="16"></a>
      </div>
    </div>
  </div>
</section>
@endsection
