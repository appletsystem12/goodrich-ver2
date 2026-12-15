{{-- Product page: Dehydrated Vegetables (Daucus Carota). --}}
{{-- Product page: Dehydrated Vegetables (Daucus Carota). --}}
@extends('layouts.app')

@section('title', 'Dehydrated Vegetables | GoodRich Cereals')

@push('styles')
<link href="https://cdn.jsdelivr.net/foundation/5.5.0/css/foundationn.css" rel="stylesheet">
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen">
    <div class="text-center">
      <img src="{{ asset('images/daucus-carota-bg.jpeg') }}" class="img-fluid" style="width: 100%" />
    </div>
    <div class="inner_banner_content">
       <h1 class="banner-heading-title mb-3 font-92">Dehydrated Vegetables</h1>
       <h3 class="banner-heading-title-1">ingredient solutions<br> for consistent food <br>processing</h3>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="frozen_list_wrapp">
        <div class="frozen_list_tab">
          <a href="#">Dehydrated Potato</a>
          <a href="#">Dehydrated Vegetables</a>
          <a href="#">Frozen Potatoes</a>
          <a href="#">Frozen Vegetables</a>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <div class="row g-4 g-lg-5 text-center">
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'carrot') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-carrot.png') }}" class="img-fluid mb-3" alt="Dehydrated Carrot">
            <p class="daucus-title">Dehydrated Carrot</p>
          </a>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'dehydrated-cabbage') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-cabbage_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Cabbage">
            <p class="daucus-title">Dehydrated Cabbage</p>
          </a>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'dehydrated-beans') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-beans_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Beans">
            <p class="daucus-title">Dehydrated Beans</p>
          </a>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'dehydrated-ginger') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-ginger_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Ginger">
            <p class="daucus-title">Dehydrated Ginger</p>
          </a>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'dehydrated-spinach') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-spinach_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Spinach">
            <p class="daucus-title">Dehydrated Spinach</p>
          </a>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'dehydrated-tomato') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-tomato_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Tomato">
            <p class="daucus-title">Dehydrated Tomato</p>
          </a>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'dehydrated-onion') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-onion_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Onion">
            <p class="daucus-title">Dehydrated Onion</p>
          </a>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'dehydrated-garlic') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-garlic_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Garlic">
            <p class="daucus-title">Dehydrated Garlic</p>
          </a>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'dehydrated-beetroot') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-beetroot_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Beetroot">
            <p class="daucus-title">Dehydrated Beetroot</p>
          </a>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'dehydrated-banana') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-banana_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Banana">
            <p class="daucus-title">Dehydrated Banana</p>
          </a>
        </div>
      </div>
    </div>
  </section>

</div>
@endsection
