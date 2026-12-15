{{-- Product page: Instant Mashed Potatoes. --}}
@extends('layouts.app')

@section('title', 'Instant Mashed Potatoes | GoodRich Cereals')
@section('meta_description', 'Goodrich Instant Mashed Potatoes — premium convenience, consistency and consumer appeal for global retail & foodservice. Custom formulations and private label.')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" rel="stylesheet">
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen">
    <div class="text-center">
      <img src="{{ asset('images/Instant-mashed-Potato-bg.png') }}" class="img-fluid frenchfries_banner" style="width: 100%;" />
    </div>
    <div class="inner_banner_content mt-0">
      <h1 class="banner-heading-title  mb-3 font-92">Instant Mashed Potatoes</h1>
     <h3 class="banner-heading-title-1">Premium Instant Mashed <br> Potatoes for Global Retail <br> &amp; Foodservice</h3>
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
      <div class="row justify-content-space">
        <div class="col-lg-6 col-md-12">
          <h3>Convenience, consistency and consumer appeal - all in one product.</h3>
          <p>Goodrich Instant Mashed Potatoes are manufactured from carefully selected premium potato flakes to deliver a smooth texture, authentic potato taste and reliable performance with every preparation. Designed for modern retail shelves, foodservice operations and private label programs, our products combine quick preparation with long shelf life and consistent quality.</p>
        </div>
        <div class="col-lg-6 col-md-12">
          {{-- <img src="{{ asset('images/Instant-mashed-Potato-2.png') }}" class="img-fluid" /> --}}
           <div class="video_bx">
            <video autoplay muted loop playsinline>
              <source src="{{ asset('images/videos/instant-mashed-potato.mp4') }}" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="Discover_sect">
    <div class="Discover_heading">
      <h3>Discover our world of flavours</h3>
      <p>Naturally coloured and flavoured using vegetable ingredients for differentiated retail offerings.</p>
    </div>
    <div id="Discoverslider" class="owl-carousel owl-theme">
      <div class="item"><p>• Discover</p></div>
      <div class="item"><p>• Garlic</p></div>
      <div class="item"><p>• Parsley</p></div>
      <div class="item"><p>• Mixed Herbs</p></div>
      <div class="item"><p>• Cheese</p></div>
      <div class="item"><p>• Four Cheese</p></div>
    </div>
  </section>

  <section class="product_potato_sect">
    <div class="img_bx">
      <img src="{{ asset('images/product_bg.png') }}" class="img-fluid" />
    </div>
    <div class="container">
      <div class="list_product_wrap">
        <div class="product_item">
          <h3>BEETROOT</h3>
          <img src="{{ asset('images/p01.png') }}" class="img-fluid" />
        </div>
        <div class="product_item yellow_bx">
          <h3>SPINACH</h3>
          <img src="{{ asset('images/p02.png') }}" class="img-fluid" />
        </div>
        <div class="product_item orang_bx">
          <h3>BUTTER</h3>
          <img src="{{ asset('images/p03.png') }}" class="img-fluid" />
        </div>
        <div class="product_item orang_bx">
          <h3>CHEESE</h3>
          <img src="{{ asset('images/p04.png') }}" class="img-fluid" />
        </div>
        <div class="product_item green_bx">
          <h3>HERBS</h3>
          <img src="{{ asset('images/p05.png') }}" class="img-fluid" />
        </div>
        <div class="product_item">
          <h3>GARLIC</h3>
          <img src="{{ asset('images/p06.png') }}" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>

  <section class="brands_sect">
    <div class="container">
      <div class="brands_wrap">
        <div class="brands_left">
          <img src="{{ asset('images/global01.png') }}" class="img-fluid" />
          <h3>Ready in minutes. <br> Built for global brands.</h3>
          <p>Whether you're developing your own retail brand or sourcing finished products for distribution, we offer flexible formulations, flavour options and packaging solutions tailored to your market.</p>
        </div>
        <div class="brands_right">
          <img src="{{ asset('images/global02.png') }}" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>

  <section class="channel_sect">
    <div class="container">
      <div class="header_title">
        <img src="{{ asset('images/channel_header.png') }}" class="img-fluid" />
        <h3>Designed for Every Channel</h3>
      </div>
      <div class="channel_list">
        <div class="item_channel">
          <img src="{{ asset('images/channel01.png') }}" class="img-fluid" />
          <h3>Retail</h3>
          <p>Consumer-ready packaging for supermarkets, convenience stores and online retail.</p>
        </div>
        <div class="item_channel">
          <img src="{{ asset('images/channel02.png') }}" class="img-fluid" />
          <h3>Foodservice</h3>
          <p>Cost-effective formats for hotels, restaurants, cafés, caterers and institutional kitchens.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- <section class="GoodrichStep_sect">
    <div class="GoodrichStep_wrapp">
      <h3>Step Inside the World <br> of Goodrich Cereals</h3>
      <p>Explore the journey, expertise, and innovation shaping what comes to your table.</p>
      <button class="play_btn">
        <img src="{{ asset('images/play-ic.png') }}" class="img-fluid" />
      </button>
    </div>
  </section> --}}

  <section class="CAPABILITIES_sect">
    <div class="container">
      <div class="heading_title">
        <h3>Our CAPABILITIES</h3>
        <p>Choose Goodrich with Assurance</p>
      </div>
      <div class="CAPABILITIES_list">
        <div class="CAPABILITIES_card green-bx">
          <img src="{{ asset('images/cap01.png') }}" class="img-fluid" />
          <h3>Custom formulations</h3>
          <p>Tailored formulations, developed around your product, performance, and market needs.</p>
        </div>
        <div class="CAPABILITIES_card cream-bg">
          <img src="{{ asset('images/cap02.png') }}" class="img-fluid" />
          <h3>Flavour Development</h3>
          <p>Distinctive flavour profiles crafted to match your product, market, and consumer preferences.</p>
        </div>
        <div class="CAPABILITIES_card gray-bg">
          <img src="{{ asset('images/cap03.png') }}" class="img-fluid" />
        </div>
        <div class="CAPABILITIES_card dgreen-bg">
          <img src="{{ asset('images/cap04.png') }}" class="img-fluid" />
          <h3>Private BRAnding</h3>
          <p>Custom cereal solutions developed and packed under your brand.</p>
        </div>
        <div class="CAPABILITIES_card green-bx">
          <img src="{{ asset('images/cap05.png') }}" class="img-fluid" />
          <h3>Multilingual Packaging</h3>
          <p>Packaging tailored for diverse markets with multilingual labeling.</p>
        </div>
        <div class="CAPABILITIES_card cream-bg">
          <img src="{{ asset('images/cap06.png') }}" class="img-fluid" />
          <h3>regulatory &amp; Barcode compliance</h3>
          <p>Accurate barcoding and compliant labeling for diverse market.</p>
        </div>
        <div class="CAPABILITIES_card cream-bg">
          <img src="{{ asset('images/cap07.png') }}" class="img-fluid" />
          <h3>FLEXIBLE PACK SIZES</h3>
          <p>Flexible pack sizes designed for diverse retail needs.</p>
        </div>
        <div class="CAPABILITIES_card dgreen-bg">
          <img src="{{ asset('images/cap08.png') }}" class="img-fluid" />
          <h3>EXPORT DOCUMENTATION</h3>
          <p>Export documentation support for smooth and compliant international shipments.</p>
        </div>
        <div class="CAPABILITIES_card green-bx">
          <img src="{{ asset('images/cap09.png') }}" class="img-fluid" />
          <h3>Retail Packaging</h3>
          <p>Retail-ready cereal packaging with strong shelf appeal.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="packs_sect">
    <div class="container">
      <h3>WE ASSIST IN <br> CUSTOM PACKAGING OPTIONS</h3>
      <div class="packs_wrapp">
        <div class="row">
          <div class="col-lg-2 col-md-6 col-sm-12">
            <h3>Retail Packs</h3>
            <ul>
              <li>125 g Box</li>
              <li>125 g Pouch</li>
              <li>250 g Box</li>
              <li>250 g Pouch</li>
              <li>500 g Box</li>
              <li>500 g Pouch</li>
            </ul>
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <h3>Foodservice Packs</h3>
            <ul>
              <li>1 kg</li>
              <li>2 kg</li>
              <li>5 kg</li>
              <li>10 kg</li>
            </ul>
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <h3>Industrial Supply</h3>
            <ul>
              <li>20 kg Bags</li>
              <li>25 kg Bags</li>
            </ul>
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <h3>Bulk packaging</h3>
            <ul>
              <li>up to 500 kg</li>
            </ul>
          </div>
          <div class="col-lg-2 col-md-6 col-sm-12">
            <img src="{{ asset('images/pack-men.png') }}" class="img-fluid" />
          </div>
        </div>
      </div>
      <div class="pack_Launch">
        <h3>Launch your own instant mashed potato brand with confidence.</h3>
      </div>
    </div>
  </section>

</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
  $(document).ready(function () {
    $('#Discoverslider').owlCarousel({
      loop: false,
      margin: 0,
      nav: true,
      autoplay: true,
      dots: false,
      responsive: { 0: { items: 1 }, 600: { items: 2 }, 1000: { items: 5 } }
    });
  });
</script>
@endpush

@endsection
