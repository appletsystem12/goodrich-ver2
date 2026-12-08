{{-- Product page: Pet Food Ingredients. --}}
@extends('layouts.app')

@section('title', 'Pet Food Ingredients | GoodRich Cereals')
@section('meta_description', 'Premium pet food ingredients from GoodRich Cereals — pet grade potato flakes, granules, rice protein, dehydrated vegetables, and more.')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" rel="stylesheet">
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen">
    <div class="text-center">
      <img src="{{ asset('images/pet_banner.png') }}" class="img-fluid frenchfries_banner" style="width: 100%;" />
    </div>
    <div class="inner_banner_content">
      <h1 class="banner-heading-title mb-3 font-92">Pet Food Ingredients</h1>
      <h3 class="banner-heading-title-1">Premium Ingredients for <br> Modern Pet Nutrition</h3>
    </div>
  </section>

  <section class="frozen_Specialities_sect mt-5">
    <div class="container">
      <div class="row justify-content-space">
        <div class="col-lg-12 col-md-12">
          <h3>Modern Pet Nutrition</h3>
          <p>Most fries are seasoned only on the surface. Our Potato Stix are different. Every stix is crafted with flavour blended into the product itself - creating a richer, more consistent taste experience from the first bite to the last.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="petgrade_sect">
    <div class="container">
      <div class="petgrade_wrapp">
        <div class="card_bx">
          <div class="img_bx">
            <img src="{{ asset('images/pet01.png') }}" />
          </div>
          <h3>Pet Grade Potato Flakes</h3>
          <p>Highly digestible source of carbohydrates offering excellent binding, texture and energy for pet food formulations.</p>
          <div class="ic_bx">
            <img src="{{ asset('images/pet06.png') }}" />
          </div>
        </div>
        <div class="card_bx">
          <div class="img_bx">
            <img src="{{ asset('images/pet02.png') }}" />
          </div>
          <h3>Pet Grade Potato Granules</h3>
          <p>Pet Grade Potato Granules provide a reliable source of carbohydrates while supporting excellent structure and mouthfeel across a range of applications.</p>
          <div class="ic_bx">
            <img src="{{ asset('images/pet06.png') }}" />
          </div>
        </div>
        <div class="card_bx">
          <div class="img_bx">
            <img src="{{ asset('images/pet03.png') }}" />
          </div>
          <h3>Rice Protein 70%</h3>
          <p>Rice Protein 70% is a concentrated plant-based protein ingredient designed to support nutritional balance, protein enrichment and formulation flexibility across modern pet food applications.</p>
          <div class="ic_bx">
            <img src="{{ asset('images/pet06.png') }}" />
          </div>
        </div>
        <div class="card_bx">
          <div class="img_bx">
            <img src="{{ asset('images/pet04.png') }}" />
          </div>
          <h3>Dehydrated Vegetables</h3>
          <p>Dehydrated vegetables are a practical way to add natural plant-based nutrition, fiber, color, and texture to pet food formulations. Through controlled dehydration, vegetables retain their essential nutritional value while offering improved shelf stability and easy handling.</p>
          <div class="ic_bx">
            <img src="{{ asset('images/pet06.png') }}" />
          </div>
        </div>
        <div class="card_bx">
          <div class="img_bx">
            <img src="{{ asset('images/pet05.png') }}" />
          </div>
          <h3>Dehydrated Potato Ingredients</h3>
          <p>Dehydrated vegetables are a practical way to add natural plant-based nutrition, fiber, color, and texture to pet food formulations. Through controlled dehydration, vegetables retain their essential nutritional value while offering improved shelf stability and easy handling.</p>
          <div class="ic_bx">
            <img src="{{ asset('images/pet06.png') }}" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="Application_sect">
    <div class="container">
      <h3>Application</h3>
      <p>Most fries are seasoned only on the surface. Our Potato Stix are different. Every stix is crafted with flavour blended into the product itself - creating a richer, more consistent taste experience from the first bite to the last.</p>
      <div class="row">
        <div class="col-lg-12">
          <div class="Application_wrapp">
            <img src="{{ asset('images/pet07.png') }}" />
            <ul>
              <li>Dry Pet Food (Kibble)</li>
              <li>Pet Treats</li>
              <li>Soft &amp; Semi-Moist Foods</li>
              <li>Functional Chews</li>
              <li>Freeze-Dried Pet Food</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="Application_wrapp">
            <img src="{{ asset('images/pet08.png') }}" />
            <ul>
              <li>Wet Food</li>
              <li>Fresh Pet Food</li>
              <li>Veterinary Diets</li>
              <li>Premium Formulations</li>
              <li>Hypoallergenic recipes</li>
            </ul>
          </div>
        </div>
        <div class="col-lg-12">
          <div class="Application_wrapp">
            <img src="{{ asset('images/pet09.png') }}" />
            <ul>
              <li>Fibre - Enrichment</li>
              <li>Visual Appeal</li>
              <li>Natural Nutrition</li>
              <li>Premium Recipes</li>
              <li>Extruded Formulations</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="aquafeed_sect">
    <div class="container">
      <div class="header_title">
        <h3>Potato Flakes for Fish <br> Bait &amp; Aquafeed</h3>
        <p>Our Red Potato Flakes deliver distinctive visual appeal, while Quick-Dissolving Potato Flakes offer rapid hydration and dispersion in water providing a versatile potato-based ingredient for effective bait and aquafeed formulations.</p>
      </div>
    </div>
    <div class="pototo_pet_wrapp">
      <img src="{{ asset('images/pet10.png') }}" class="img_bx" />
      <div class="pototo_pet_inner">
        <table class="table">
          <thead>
            <tr>
              <th>Ingredient</th>
              <th>Forms Available</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>Pet Grade Potato Flakes</td><td>Flakes, Milled</td></tr>
            <tr><td>Pet Grade Potato Granules</td><td>Granules</td></tr>
            <tr><td>Rice Protein</td><td>70%</td></tr>
            <tr><td>Potato Peel</td><td>Dried</td></tr>
            <tr><td>Potato Cubes</td><td>Various Sizes</td></tr>
            <tr><td>Potato Slices</td><td>Various Thickness</td></tr>
            <tr><td>Potato Shreds</td><td>Multiple Cuts</td></tr>
            <tr><td>Potato Powder</td><td>Fine Powder</td></tr>
            <tr><td>Carrot</td><td>Flakes &amp; Powder</td></tr>
            <tr><td>Cabbage</td><td>Flakes</td></tr>
            <tr><td>Green Beans</td><td>Cut Pieces</td></tr>
            <tr><td>Mixed Vegetables</td><td>Custom Blends</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <section class="industries_sect">
    <img src="{{ asset('images/pet12.png') }}" class="indust_img_bg" />
    <div class="industries_inner">
      <div class="container">
        <h3>Industries Served</h3>
        <div class="industries_wrapp">
          <div class="industries_bx">
            <img src="{{ asset('images/pet11.png') }}" />
            <h4>Pet Food Manufacturers</h4>
          </div>
          <div class="industries_bx">
            <img src="{{ asset('images/pet11.png') }}" />
            <h4>Pet Treat Manufacturers</h4>
          </div>
          <div class="industries_bx">
            <img src="{{ asset('images/pet11.png') }}" />
            <h4>Private Label Brands</h4>
          </div>
          <div class="industries_bx">
            <img src="{{ asset('images/pet11.png') }}" />
            <h4>Contract Manufacturers</h4>
          </div>
          <div class="industries_bx">
            <img src="{{ asset('images/pet11.png') }}" />
            <h4>Premium Nutrition Brands</h4>
          </div>
          <div class="industries_bx">
            <img src="{{ asset('images/pet11.png') }}" />
            <h4>Veterinary Nutrition Companies</h4>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
@endpush
