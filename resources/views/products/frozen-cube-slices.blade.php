{{-- Product page: Frozen Slices / Cubes / Dices. --}}
@extends('layouts.app')

@section('title', 'Frozen Slices / Cubes / Dices | GoodRich Cereals')
@section('meta_description', 'Goodrich Frozen Potato Slices, Cubes & Shreds — precision-cut potatoes for industrial kitchens, fast-paced menus and modern food manufacturing.')

@section('content')
<div style="overflow-x:hidden">
  <section class="inner_banner_Frozen">
    <div class="text-center">
     <img src="{{ asset('images/frozen-cube-banner.png') }}" class="img-fluid d-none d-lg-block" />
      <img src="{{ asset('images/frozen-cube-banner-mob.png') }}" class="img-fluid d-lg-none" />
    </div>
    <div class="inner_banner_content m-0 w-100">
      <h1 class="banner-heading-title mb-3 font-92">Frozen Slices/ cubes/ Dices</h1>
       <!-- <h3 class="banner-heading-title-1">Precision-Cut Potatoes.</h3> -->
    </div>
  </section>

  <section>
    <div class="container">
      <div class="frozen_list_wrapp">
        <div class="frozen_list_tab">
          <a href="{{ route('products.show', 'potato-flakes') }}">Dehydrated Potato</a>
          <a href="{{ route('products.show', 'carrot') }}">Dehydrated Vegetables</a>
          <a href="{{ route('products.show', 'potato-stix') }}">Frozen Potatoes</a>
          <a href="{{ route('frozen-vegetables') }}">Frozen Vegetables</a>
        </div>
      </div>
    </div>
  </section>

  <section class="frozen_Specialities_sect">
    <div class="frozen_Specialities_wrapp">
      <div class="row">
        <div class="col-lg-7 col-md-12">
          <h3>Built for Industrial Kitchens, <br> Fast-Paced Menus &amp; Modern Food Manufacturing.</h3>
          <p>Not every potato product needs to shout. <br> Some simply need to perform, consistently, efficiently, and flawlessly.</p>
          <p>Our Frozen Potato Slices, Cubes & Shreds are designed for 
businesses that demand convenience without compromising 
on quality, texture, or appearance.</p>
<p>Processed from carefully selected potatoes and frozen at peak 
freshness, these products deliver dependable performance 
across foodservice, industrial processing, QSR, and ready-meal 
applications.</p>
        </div>
        <div class="col-lg-5 col-md-12 p-0">
          <img src="{{ asset('images/cube-slices.png') }}" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>

  <section class="slices_sect">
    <img src="{{ asset('images/yellow-ribbon.png') }}" class="slices_bg_img" />
    <div class="container">
      <div class="slices_row">
        <div class="slices_cont">
          <h3>Every product in our speciality range is developed to deliver: Crafted for Cravings</h3>
          <p>Simple in form. Powerful in application.</p>
          <h4>Whether it's a breakfast hash, loaded bowl, casserole, stuffing, patty, filling, or industrial food formulation, our frozen potato cuts are made to integrate seamlessly into modern food systems</h4>
        </div>
        <div class="rgt_bx_slices">
          <div class="list_wrap_slices">
            <div class="list_slices">
              <img src="{{ asset('images/ribbon-rings.png') }}" width="80" class="img-fluid" />
              <p>Uniform<br>sizing.</p>
            </div>
            <div class="list_slices">
              <img src="{{ asset('images/ribbon-curve.png') }}" width="80" class="img-fluid" />
              <p>reliable<br>texture</p>
            </div>
            <div class="list_slices">
              <img src="{{ asset('images/ribbon-setting.png') }}" width="80" class="img-fluid" />
              <p>efficient<br>preparation.</p>
            </div>
          </div>
          <!-- <div class="bowl_bx">
            <img src="{{ asset('images/samosa-bowl.png') }}" width="450" class="img-fluid" />
          </div> -->
        </div>
      </div>
    </div>
  </section>

  <section class="container consistency-section">
    <h2 class="text-center consistency-title">EVERY BATCH IS BUILT FOR CONSISTENCY AT SCALE.</h2>

    <div class="row g-4 mb-5 align-items-stretch">
      <div class="col-lg-4">
        <div class="custom-slider" id="slider1">
          <div class="consistency-card-left">
            <div class="slide-images text-center w-100">
              <img src="{{ asset('images/cube-slices.png') }}" class="img-fluid slide-img active" alt="Frozen Potato Slices 1">
              <img src="{{ asset('images/frozen-vegetable.png') }}" class="img-fluid slide-img" alt="Frozen Potato Slices 2" style="display:none;">
              <img src="{{ asset('images/cube-slices.png') }}" class="img-fluid slide-img" alt="Frozen Potato Slices 3" style="display:none;">
              <img src="{{ asset('images/frozen-vegetable.png') }}" class="img-fluid slide-img" alt="Frozen Potato Slices 4" style="display:none;">
            </div>
            <button type="button" class="custom-slider-arrow custom-slider-prev" onclick="changeSlide('slider1', -1)" aria-label="Previous slide">
             <img src="{{ asset('images/previous.png') }}" class="img-fluid" alt="Previous slide">
            </button>
            <button type="button" class="custom-slider-arrow custom-slider-next" onclick="changeSlide('slider1', 1)" aria-label="Next slide">
              <img src="{{ asset('images/next.png') }}" class="img-fluid" alt="Next slide">
            </button>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="consistency-card-right">
          <h3 class="consistency-card-title">FROZEN POTATO SLICES</h3>
          <div class="consistency-card-subtitle">Clean-cut. Uniform. Versatile.</div>
          <div class="row">
            <div class="col-md-6 mb-4 mb-md-0">
              <div class="consistency-list-title">PERFECT FOR:</div>
              <ul class="consistency-list">
                <li>Gratins</li>
                <li>Potato bakes</li>
                <li>Casseroles</li>
                <li>Layered dishes</li>
                <li>Breakfast applications</li>
                <li>Industrial meal assemblies</li>
              </ul>
            </div>
            <div class="col-md-6">
              <div class="consistency-list-title">DESIGNED TO DELIVER:</div>
              <ul class="consistency-list">
                <li>Consistent thickness</li>
                <li>Attractive appearance</li>
                <li>Excellent cooking behaviour</li>
                <li>Better yield and plate presentation</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mb-5 align-items-stretch">
      <div class="col-lg-4">
        <div class="custom-slider" id="slider2">
          <div class="consistency-card-left">
            <div class="slide-images text-center w-100">
              <img src="{{ asset('images/potato-shred.png') }}" class="img-fluid slide-img active" alt="Frozen Potato Shreds 1">
              <img src="{{ asset('images/potato-shred-mob.png') }}" class="img-fluid slide-img" alt="Frozen Potato Shreds 2" style="display:none;">
              <img src="{{ asset('images/potato-shred.png') }}" class="img-fluid slide-img" alt="Frozen Potato Shreds 3" style="display:none;">
              <img src="{{ asset('images/potato-shred-mob.png') }}" class="img-fluid slide-img" alt="Frozen Potato Shreds 4" style="display:none;">
            </div>
            <button type="button" class="custom-slider-arrow custom-slider-prev" onclick="changeSlide('slider2', -1)" aria-label="Previous slide">
              <img src="{{ asset('images/previous.png') }}" class="img-fluid" alt="Previous slide">
            </button>
            <button type="button" class="custom-slider-arrow custom-slider-next" onclick="changeSlide('slider2', 1)" aria-label="Next slide">
              <img src="{{ asset('images/next.png') }}" class="img-fluid" alt="Next slide">
            </button>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="consistency-card-right">
          <h3 class="consistency-card-title">FROZEN POTATO SHREDS</h3>
          <div class="consistency-card-subtitle">Light, fluffy, and engineered for crispness.</div>
          <div class="row">
            <div class="col-md-6 mb-4 mb-md-0">
              <div class="consistency-list-title">PERFECT FOR:</div>
              <ul class="consistency-list">
                <li>Hash brown manufacturing</li>
                <li>Breakfast products</li>
                <li>Potato patties</li>
                <li>Coated snack applications</li>
                <li>Stuffed products</li>
                <li>Industrial processing</li>
              </ul>
            </div>
            <div class="col-md-6">
              <div class="consistency-list-title">DESIGNED TO DELIVER:</div>
              <ul class="consistency-list">
                <li>Reduced preparation time</li>
                <li>Lower labour dependency</li>
                <li>Minimal wastage</li>
                <li>Consistent cooking performance</li>
                <li>Better portion control</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
       <div class="row g-4 align-items-stretch">
      <div class="col-lg-4">
        <div class="custom-slider" id="slider3">
          <div class="consistency-card-left">
            <div class="slide-images text-center w-100">
              <img src="{{ asset('images/potato-shred.png') }}" class="img-fluid slide-img active" alt="Frozen Potato Shreds 1">
              <img src="{{ asset('images/potato-shred-mob.png') }}" class="img-fluid slide-img" alt="Frozen Potato Shreds 2" style="display:none;">
              <img src="{{ asset('images/potato-shred.png') }}" class="img-fluid slide-img" alt="Frozen Potato Shreds 3" style="display:none;">
              <img src="{{ asset('images/potato-shred-mob.png') }}" class="img-fluid slide-img" alt="Frozen Potato Shreds 4" style="display:none;">
            </div>
            <button type="button" class="custom-slider-arrow custom-slider-prev" onclick="changeSlide('slider3', -1)" aria-label="Previous slide">
              <img src="{{ asset('images/previous.png') }}" class="img-fluid" alt="Previous slide">
            </button>
            <button type="button" class="custom-slider-arrow custom-slider-next" onclick="changeSlide('slider3', 1)" aria-label="Next slide">
              <img src="{{ asset('images/next.png') }}" class="img-fluid" alt="Next slide">
            </button>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="consistency-card-right">
          <h3 class="consistency-card-title">Frozen Potato DICED</h3>
          <div class="consistency-card-subtitle">Light, fluffy, and engineered for crispness.</div>
          <div class="row">
            <div class="col-md-6 mb-4 mb-md-0">
              <div class="consistency-list-title">PERFECT FOR:</div>
              <ul class="consistency-list">
                <li>Hash brown manufacturing</li>
                <li>Breakfast products</li>
                <li>Potato patties</li>
                <li>Coated snack applications</li>
                <li>Stuffed products</li>
                <li>Industrial processing</li>
              </ul>
            </div>
            <div class="col-md-6">
              <div class="consistency-list-title">DESIGNED TO DELIVER:</div>
              <ul class="consistency-list">
                <li>Reduced preparation time</li>
                <li>Lower labour dependency</li>
                <li>Minimal wastage</li>
                <li>Consistent cooking performance</li>
                <li>Better portion control</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="tailored-section">
   
      <h2 class="tailored-title text-center">TAILORED AROUND YOUR REQUIREMENT</h2>

      <div class="tailored-green-box">
         <div class="container">
        <div class="tailored-item-wrap">
          <div class="tailored-item">Custom cut<br>dimensions</div>
          <div class="tailored-item">Different<br>blanching profiles</div>
          <div class="tailored-item">Coated and<br>uncoated options</div>
          <div class="tailored-item">Retail and bulk<br>formats</div>
          <div class="tailored-item">Foodservice and<br>industrial packaging</div>
          <div class="tailored-item">Private label<br>development</div>
        </div>
       
      <div class="tailored-banner-wrapper">
        <div class="yellow-banner-overlap">
          BECAUSE EVERY MARKET, MENU, AND<br class="d-none d-md-block">MANUFACTURING LINE WORKS DIFFERENTLY.
        </div>
      </div>
      </div>
</div>
      <div class="reliable-solutions-wrapper w-100 position-relative">
        <div class="container h-100 d-flex flex-column justify-content-center reliable-content-container">
          <div class="reliable-content">
            <div class="reliable-subtitle">More Than Ingredients.</div>
            <div class="reliable-title">RELIABLE<br>POTATO SOLUTIONS.</div>
            <div class="reliable-desc">
              Our Frozen Potato Slices, Cubes &amp; Shreds are<br class="d-none d-md-block">
              not just products, they are dependable<br class="d-none d-md-block">
              building blocks for brands creating<br class="d-none d-md-block">
              high-quality potato applications at scale.
            </div>
          </div>
        </div>
      </div>
       <div class="reliable-solutions-overlap">
         <div class="container">
         <div class="tailored-banner-wrapper">
        <div class="yellow-banner-overlap">
         CONSISTENT. EFFICIENT. VERSATILE.
        </div>
      </div>
      </div>
       </div>
    <div class="container text-center evolving-text-container">
      <div class="evolving-text">
        MADE FOR <span class="lined-italic">THE</span> EVOLVING WORLD<br>
        <span class="lined-italic">OF</span> FROZEN FOOD INNOVATION.
      </div>
    </div>
  </section>

</div>

  @push('scripts')
  <script>
    function changeSlide(sliderId, direction) {
      const slider = document.getElementById(sliderId);
      if (!slider) return;

      const images = Array.from(slider.querySelectorAll('.slide-img'));
      if (!images.length) return;

      const activeIndex = images.findIndex(image => image.style.display !== 'none');
      const nextIndex = (activeIndex + direction + images.length) % images.length;

      images.forEach((image, index) => {
        image.style.display = index === nextIndex ? 'inline-block' : 'none';
        image.classList.toggle('active', index === nextIndex);
      });
    }
  </script>
  @endpush

@endsection
