{{-- Product page: French Fries. --}}
@extends('layouts.app')

@section('title', 'French Fries | GoodRich Cereals')
@section('meta_description', 'Goodrich premium frozen French Fries — golden, crispy exterior and soft, fluffy centre. Consistent results for retail and foodservice applications.')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" rel="stylesheet">
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen">
    <div class="text-center">
      <img src="{{ asset('images/FrenchFries.jpeg') }}" class="img-fluid frenchfries_banner" style="width: 100%;" />
    </div>
    <div class="inner_banner_content" style="margin-left:100px">
     <h1 class="banner-heading-title mb-3 font-92">French Fries</h1>
     <h3 class="banner-heading-title-1">PREMIUM IRRESISTABLE <br> TASTE ALWAYS</h3>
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
    <div class="container">
      <div class="row justify-content-between">
        <div class="col-lg-8 col-md-12">
          <h3>Golden Crunch. <br> Perfect Potato Goodness.</h3>
          <p>Premium frozen French Fries made from carefully selected potatoes, delivering a golden, crispy exterior and soft, fluffy centre. Designed for quick preparation and consistent results, Goodrich French Fries are the perfect addition to menus across retail and foodservice.</p>
        </div>
        <div class="col-lg-3 col-md-12">
          <img src="{{ asset('images/golden-cri.png') }}" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>

  <section class="RESTAURANT_sect">
    <div class="container">
      <div class="RESTAURANT_wrap">
        <div class="row">
          <div class="col-lg-4 col-md-12">
            <img src="{{ asset('images/like-style.png') }}" class="likestyle_img img-fluid" />
          </div>
          <div class="col-lg-8 col-md-12">
            <h3>RESTAURANT LIKE STYLE</h3>
            <img src="{{ asset('images/in-min.png') }}" class="title_img img-fluid" />
            <p>Designed for convenience and consistent results, they go straight from freezer to fryer, making preparation quick and hassle-free. Perfect for restaurants, cafés, QSRs, hotels, catering and foodservice applications.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="Fries_sect">
    <div class="container">
      <h3>OTHER Fries Variants</h3>
      <div id="Friesslider" class="owl-carousel owl-theme Fries_slider">
        <div class="Fries_card">
          <div class="Fries_img"><img src="{{ asset('images/ficer.png') }}" class="img-fluid" /></div>
          <div class="Fries_cont"><h3>7mm <br> Shoestring fries</h3></div>
        </div>
        <div class="Fries_card">
          <div class="Fries_img"><img src="{{ asset('images/ficer.png') }}" class="img-fluid" /></div>
          <div class="Fries_cont"><h3>9mm <br> straight cut fries</h3></div>
        </div>
        <div class="Fries_card">
          <div class="Fries_img"><img src="{{ asset('images/ficer.png') }}" class="img-fluid" /></div>
          <div class="Fries_cont"><h3>PERI-PERI <br> FRIES</h3></div>
        </div>
        <div class="Fries_card">
          <div class="Fries_img"><img src="{{ asset('images/ficer.png') }}" class="img-fluid" /></div>
          <div class="Fries_cont"><h3>COATED <br> FRIES</h3></div>
        </div>
        <div class="Fries_card">
          <div class="Fries_img"><img src="{{ asset('images/ficer.png') }}" class="img-fluid" /></div>
          <div class="Fries_cont"><h3>7mm <br> Shoestring fries</h3></div>
        </div>
        <div class="Fries_card">
          <div class="Fries_img"><img src="{{ asset('images/ficer.png') }}" class="img-fluid" /></div>
          <div class="Fries_cont"><h3>7mm <br> Shoestring fries</h3></div>
        </div>
      </div>
    </div>
  </section>

  <section class="CRISPY_sect">
    <div class="container">
      <div class="heading_title">
        <h3>CRISPY HOT Fresh FRIES</h3>
        <img src="{{ asset('images/CRISPY0-title.png') }}" class="img-fluid" />
      </div>
      <div class="play_video_bx">
        {{-- <button class="btn_play">
          <img src="{{ asset('images/play-ic.png') }}" class="img-fluid" />
        </button> --}}
         <div class="video_bx">
            <video autoplay muted loop playsinline>
              <source src="{{ asset('images/videos/french-fries-video.mp4') }}" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>

      </div>
    </div>
    <div class="CRISPY_bg">
      <img src="{{ asset('images/CRISPY-bg.png') }}" class="img-fluid" />
    </div>
  </section>

  <section class="deepfry_sect">
    <div class="container position-relative">
      <div class="col-lg-9 col-md-12 m-auto position-relative">
      <img src="{{ asset('images/deepfry-bg.png') }}" class="img_bx img-fluid" />
      <div class="content_bx">
        <p>Below are the two main ways by which you can cook your favourite <span>Goodrich Fries!</span></p>
        <div class="inner_bx">
          <div class="ic_bx"><img src="{{ asset('images/shoping.png') }}" class="img-fluid" /></div>
          <div class="inner_bx_cont">
            <h4>DEEP FRY
              <div class="icon">
                <svg width="38" height="48" viewBox="0 0 38 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.91016 31.7703C11.4102 27.1303 16.9901 18.7705 26.2701 19.7005C25.3401 29.9205 12.3401 30.8503 5.84015 31.7703" fill="#FCD459" />
                  <path d="M0 23.4502C1.54 15.6102 -0.15001 5.71 7.23999 0C13.58 8.06 4.76999 17.6701 0.679993 22.8101" fill="#FCD459" />
                  <path d="M13.5801 39.1201C21.5201 39.9901 31.2501 37.4601 37.5601 44.3401C30.0601 51.3401 19.7401 43.3802 14.2701 39.7402" fill="#FCD459" />
                </svg>
              </div>
            </h4>
            <p>To deep fry your Goodrich Fries, just preheat your oil to a recommended temperature of 175°C. Follow this by deep frying your favourite Goodrich Fries for about 3 minutes till they turn light golden in color.</p>
          </div>
        </div>
      </div>
    </div>
    </div>
  </section>

  <section class="frozen_Specialities_sect mb-5">
    <div class="container">
      <div class="row justify-content-space">
        <div class="col-lg-12 col-md-12">
          <h3>Available pack SIZES</h3>
          <p>Made from carefully selected potatoes, Goodrich French Fries are crafted to deliver a delicious golden crunch with a soft, fluffy potato centre. Quick and convenient to prepare, they bring consistency, great taste and an irresistible texture to every serving.</p>
        </div>
        <div class="col-lg-12 col-md-12">
          <img src="{{ asset('images/Available-size.png') }}" style="width: 100%;" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="ing-explore-block">
        <h2 class="ing-explore-title sequel text-uppercase">Explore<br>More</h2>
        <div class="ing-explore-links">
          <a href="{{ route('frozen-vegetables') }}" class="ing-explore-link sequel text-uppercase">Frozen Vegetables</a>
          <a href="{{ route('products.show', 'potato-stix') }}" class="ing-explore-link sequel text-uppercase">Frozen Potatoes</a>
        </div>
      </div>
    </div>
  </section>

</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
  $(document).ready(function () {
    $('#Friesslider').owlCarousel({
      loop: false,
      margin: 20,
      nav: true,
      autoplay: true,
      dots: false,
      navText: [
        '<img src="{{ asset('images/arrow_left.png') }}" width="31" alt="Back">',
        '<img src="{{ asset('images/arrow_right.png') }}" width="31" alt="Next">'
      ],
      responsive: { 0: { items: 1 }, 600: { items: 2 }, 1000: { items: 4 } }
    });
  });
</script>
@endpush

@endsection
