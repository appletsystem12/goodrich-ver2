{{-- Product page: Frozen Potato Stix. --}}
@extends('layouts.app')

@section('title', 'Frozen Potato Stix | GoodRich Cereals')

@push('styles')
<link href="https://cdn.jsdelivr.net/foundation/5.5.0/css/foundationn.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" rel="stylesheet">
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen">
    <div class="text-center">
      <img src="{{ asset('images/potatoStix.jpeg') }}" class="img-fluid" style="width: 100%;"  />
     
    </div>
    <div class="inner_banner_content">
       <h1 class="banner-heading-title mb-3 font-92">Frozen Potato Stix</h1>
      <h3 class="banner-heading-title-1" style="color:#fff">Not Your Regular Fries.<br> Not Your Regular <br>Potato Product.</h3>
    </div>
  </section>

  <section class="frozen_Specialities_sect mt-5">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-12">
          <h3>Meet the next generation of frozen potato snacking</h3>
          <p>Crafted with real potato goodness and infused with irresistible flavours in every bite, our Formed Potato Stix bring a fresh perspective to the frozen potato snacking category. Designed for food brands, QSR chains, foodservice operators, and retail businesses looking to move beyond conventional French fries, these innovative potato snacks combine distinctive shapes, exciting flavours, and a satisfyingly crispy texture.</p>
          <p>With their uniform shape, appealing appearance, and flavourful profile, Formed Potato Stix offer a premium snacking experience that meets the evolving expectations of modern consumers</p>
        </div>
        <div class="col-lg-4 col-md-12">
          <img src="{{ asset('images/potato-stix.png') }}" class="img-fluid" style="width: 245px;" />
        </div>
        <div class="col-lg-12">
          <h3>Flavour That Lives Inside the Product</h3>
          <p>Most fries are seasoned only on the surface. Our Potato Stix are different. Every stix is crafted
            with flavour blended into the product itself - creating a richer, more consistent taste experience
            from the first bite to the last.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="stix-flavours-section mt-5">
    <div class="container container-fluid text-center position-relative">
      <div class="owl-carousel owl-theme stix-flavours-slider" id="stix-flavours">
        <div class="flavour-slide item">
          <div><img src="{{ asset('images/stix-oregano_206x218.png') }}" class="img-fluid" /></div>
          <p class="flavour-title">OREGANO & HERBS</p>
        </div>
        <div class="flavour-slide item">
          <div class="flavour-slide-img"><img src="{{ asset('images/stix-cream.png') }}" class="img-fluid" /></div>
          <p class="flavour-title">SOUR CREAM &<br>ONION POTATO STIX</p>
        </div>
        <div class="flavour-slide item">
          <div class="flavour-slide-img"><img src="{{ asset('images/stix-peri-peri_206x218.png') }}" class="img-fluid" /></div>
          <p class="flavour-title">PERI PERI<br>POTATO STIX</p>
        </div>
        <div class="flavour-slide item">
          <div class="flavour-slide-img"><img src="{{ asset('images/stix-bbq_206x218.png') }}" class="img-fluid" /></div>
          <p class="flavour-title">BBQ</p>
        </div>
        <div class="flavour-slide item">
          <div class="flavour-slide-img"><img src="{{ asset('images/stix-oregano_206x218.png') }}" class="img-fluid" /></div>
          <p class="flavour-title">OREGANO & HERBS</p>
        </div>
        <div class="flavour-slide item">
          <div class="flavour-slide-img"><img src="{{ asset('images/stix-cream.png') }}" class="img-fluid" /></div>
          <p class="flavour-title">SOUR CREAM &<br>ONION POTATO STIX</p>
        </div>
        <div class="flavour-slide item">
          <div class="flavour-slide-img"><img src="{{ asset('images/stix-peri-peri_206x218.png') }}" class="img-fluid" /></div>
          <p class="flavour-title">PERI PERI<br>POTATO STIX</p>
        </div>
        <div class="flavour-slide item">
          <div class="flavour-slide-img"><img src="{{ asset('images/stix-bbq_206x218.png') }}" class="img-fluid" /></div>
          <p class="flavour-title">BBQ</p>
        </div>
      </div>
    </div>
  </section>

  <section class="cracks-bg">
    <div class="container container-fluid px-lg-5 px-3">
      <div style="background-color: #169B48;border-radius: 12px;padding: 2rem;">
        <div class="d-lg-flex justify-content-between text-white font-2">
          <div class="col text-center">
            <img src="{{ asset('images/green-a.png') }}" class="img-fluid" />
            <p class="sequel mt-3">No uneven<br>seasoning.</p>
          </div>
          <div class="col my-3 my-lg-0 text-center">
            <img src="{{ asset('images/green-b.png') }}" class="img-fluid" />
            <p class="sequel mt-3">No flavour<br>loss.</p>
          </div>
          <div class="col text-center">
            <img src="{{ asset('images/green-c.png') }}" class="img-fluid" />
            <p class="sequel mt-3">Just full-bodied<br>taste throughout</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section style="background: #F2F2F2;" class="pd-set">
    <div class="col-lg-11 mx-lg-auto mx-3">
      <div class="ing-block ing-shelf-block">
        <div class="sequel font-1 green text-uppercase">key features</div>
        <div class="ing-shelf-grid">
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-a.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Made from premium potatoes and natural vegetable ingredients</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-b.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Consistent shape and texture</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-c.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Extra crispy coating for enhanced crunch</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-d.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Quick and convenient preparation</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-e.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Ideal for snacking, sharing platters, and side servings</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-f.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Excellent holding time after frying</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="position-relative">
    <div>
      <img src="{{ asset('images/perfect-partner.png') }}" class="img-fluid d-none d-lg-block" />
      <img src="{{ asset('images/perfect-partner-mob.png') }}" class="img-fluid d-lg-none" />
    </div>
    <div class="per-abs">
      <div class="bill prt lh-1">Perfect Partner</div>
      <div class="park-semibold">for restaurants, cafés, QSRs, food</div>
      <div class="park-semibold">courts, catering services, and retail</div>
      <div class="park-semibold">packs</div>
    </div>
  </section>

  <section class="pd-set">
    <div class="container">
      <h3 class="cut-size-title">Explore more</h3>
      <div class="row">
        <div class="col-lg-6 col-md-12 mb-3">
          <div class="expoler_card">
              <img src="{{ asset('images/cheese-ball.png') }}" class="img-fluid" />
                <div class="expoler_content">
                   <h4>Frozen <br> STiX </h4>
                   <button class="btn_exp">KNOW MORE</button>
</div>
           </div>
        </div>
        <div class="col-lg-6 col-md-12 mb-3">
           <div class="expoler_card">
          <img src="{{ asset('images/cheese-ball.png') }}" class="img-fluid" />
          <div class="expoler_content">
            <h4>FROZEN
Potato Slices, 
Dices & Cubes </h4>
            <button class="btn_exp">KNOW MORE</button>
</div>
</div>
        </div>
      </div>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
  $(document).ready(function () {
    $('#stix-flavours').owlCarousel({
      loop: true,
      margin: 20,
      nav: true,
      autoplay: true,
      dots: false,
      navText: [
        '<img src="{{ asset('images/previous.png') }}" width="24" alt="Back">',
        '<img src="{{ asset('images/next.png') }}" width="24" alt="Next">'
      ],
      responsive: { 0: { items: 1 }, 600: { items: 2 }, 1000: { items: 4 } }
    });
  });
</script>
@endpush
