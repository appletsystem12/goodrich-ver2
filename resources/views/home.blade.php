{{-- Website home page. --}}
@extends('layouts.app')

@section('title', 'GoodRich Cereals | Premium Potato Solutions')
@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" rel="stylesheet">
@endpush
@section('content')
<div style="overflow-x:hidden">
  <section class="banner-bg">
    <div class="banner-inner-home">
        <img src="{{ asset('images/home-banner-n.jpeg') }}" class="home-img" />
    
      <div  class="banner-content">
        <div class="container">
          <div  class="banner-content-bx">
          <h1 class="heading-title">Powering Global Food
            Brands with <span class="bill text-lowercase light-green">premium</span> Potato Solutions.
          </h1>
          <p class="sub-title">At Goodrich Cereals Ltd., we specialize in premium
            dehydrated potato products including flakes, granules and strips, manufactured using advanced Global
            standards.
          </p>
          <div class="d-flex flex-column flex-md-row gap-3 mt-4 mt-lg-0">
            <a href="{{ route('home') }}#story" class="btn-white">About Us<img src="{{ asset('images/green-arrow.png') }}" class="ms-2" width="16"></a>
            <a href="{{ route('home') }}#products" class="btn-yellow">Explore Our Products</a>
        </div>
      </div>
    </div>
    </div>
</div>
     <div class="move-strings">
      <div class="marquee-container">
        <svg width="100%" height="25rem" viewBox="0 0 1000 200">
          <defs>
            <path id="text-path" d="M -50 150
                Q 200 30, 600 100
                Q 800 150, 1200 10" fill="transparent" />
          </defs>

          <path d="M -50 150
                Q 200 30, 600 100
                Q 800 150, 1200 10" fill="none" stroke="#187537" stroke-width="3" />
          <text font-size="2rem" fill="#ECCB34" font-family="Rubik, sans-serif" class="text-uppercase"
            text-anchor="middle" dominant-baseline="middle">
            <textPath id="marquee-text" href="#text-path">
            </textPath>
          </text>
        </svg>
      </div>
    </div>
  </section>

  <section id="story" class="story-section">
    <div class="container ">
      <div class="heading-title col-lg-7 col-md-9">
        <h3>Global Leaders in Dehydrated Potato Flakes & Granules</h3>
        <div class="text-center text-lg-start">
          <div class="experience-badge-wrap" data-years-counter>
            <img src="{{ asset('images/exp-img.png') }}" width="125" class="img-fluid experience-badge" alt="Experience badge" />
            <div class="experience-counter" aria-label="35 plus years of experience">
              <span class="experience-years-number" data-count="35" data-suffix="+">1+</span>
              <span class="experience-years-label">Years</span>
            </div>
          </div>
        </div>
      </div>
      <div class="d-lg-flex col-lg-9 mx-lg-auto pb-3 mb-lg-5">
        <div class="col text-lg-start text-center mb-5 mb-lg-0">
          <div class="park-reg font-20 green-primary">
            <h4>
              Trusted by partners in <span>40+ countries 
                <img src="{{ asset('images/water-mark.png') }}" class="water-mark" /></span>
                 since 1991, we bring quality and taste to every product.
              </h4>
          </div>
        </div>
        <div class="col d-flex flex-column gap-4">
          <div class="park-med green">Goodrich Cereals Ltd., a proud member of the Goodrich Group of Companies, is a
            rapidly growing global manufacturer of dehydrated potato products, flavoured potato stix & specialities,
            and frozen vegetables.</div>
          <div class="park-reg green-primary">Our ultra modern manufacturing facility, built to Global standards,
            integrates advanced technology, stringent hygiene practices, and rigorous quality control to ensure that
            every product meets international benchmarks.</div>
          <div class="park-reg green-primary">With a commitment to innovation, consistency, and quality, we supply
            premium potato solutions to food manufacturers, QSR chains, distributors, and global partners across 40+
            countries and expanding.</div>
        </div>
      </div>

      <div class="chips-container d-lg-flex justify-content-end position-relative mb-3">
        <div class="chips-set d-lg-none">
            <h4 class="chips-set-text">Fresh!</h4>
          <img src="{{ asset('images/potato-chips-nn.png') }}" class="img-fluid" />
        </div>
        <div class="rounded-4 p-3 mb-lg-5 chips-container-inner" style="background: #187537;">
          <div class="d-flex justify-content-lg-evenly justify-content-between align-items-center sequel text-white font-12 ps-lg-5 ps-md--5 ps-sm-5">
            <div class="d-flex flex-column align-items-center">
              <div><img src="{{ asset('images/quick-preparations.png') }}" width="90" class="img-fluid"></div>
              <div>QUICK</div>
              <div>PREPARATION</div>
            </div>
            <div class="d-flex flex-column align-items-center">
              <div><img src="{{ asset('images/trusted-globally.png') }}" width="90" class="img-fluid"></div>
              <div>Trusted</div>
              <div>Globally</div>
            </div>
            <div class="d-flex flex-column align-items-center">
              <div><img src="{{ asset('images/authentic-potato-taste.png') }}" width="95" class="img-fluid"></div>
              <div>Authentic</div>
              <div>Potato Taste</div>
            </div>
          </div>
        </div>
        <div class="chips-set d-none d-lg-block">
          <h4 class="chips-set-text">Fresh!</h4>
          <img src="{{ asset('images/potato-chips-nn.png') }}" width="100" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>
  <section class="real-potato-section">
      <img src="{{ asset('images/green-leaves-n.png') }}" class="img-fluid" />
      <div class="real-potato-wrapp">
          <div class="container">
            <div class="real-potato-contaniner">
            <div class="real-potato-inner">
              <div class="real-potato-lft">
                 <img src="{{ asset('images/y-rainbow.png') }}" class="img-fluid rainbow-img blink"/>
                     <div class="real-potato-cont">
                       <h4>THINK POTATO. <span>THINK GOODRICH.</span>
                       </h4>
                      </div>
              </div>
               <div class="real-potato-rgt">
                <img src="{{ asset('images/bowls-hand.png') }}" class="bowls-img">
              </div>
          </div>
</div>
      </div>
  </section>

  <section id="products" class="product_sect" style="background: #EEE8E5;padding-top: 10rem;">
    <div class="container mb-3">
      <div class="col-lg-9 col-md-12 col-sm-12 mx-lg-auto">
      <div class="d-lg-flex text-lg-start text-center justify-content-between pt-3 pb-5 align-items-center">
        <h3 class="heading-title">Welcome to potato kingdom</h3>
        <div class="mt-5 mt-lg-0"><a href="{{ route('home') }}#products" class="btn-yellow">View Full Range</a></div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="product_card">
            <div class="product_card_content">
                <h3>Dehydrated Potatoes</h3>
                 <p>Versatile potato ingredients engineered for consistency, convenience and a wide range of snack manufacturers and food applications..</p>
           
                 <a href="{{ route('products.show', 'potato-flakes') }}" class="btn-green">Explore Dehydrated Range
                       <img src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="16">
                  </a>
            </div>
              <div class="product_card_img">
                   {{-- <img src="{{ asset('images/p-01.png') }}" class="img-fluid w-100"> --}}
                    <div class="video_bx">
            <video autoplay muted loop playsinline>
              <source src="{{ asset('images/videos/Dehydrated-onion.mp4') }}" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>
              </div>
          </div>
        </div>
      </div>
        <div class="row product-list-item">
         <div class="col-lg-6 col-md-12 col-sm-12">
          <div class="product_card">
              <div class="product_card_img">
                   <img src="{{ asset('images/p-02-n.jpeg') }}" class="img-fluid w-100">
              </div>
                <div class="product_card_content">
                 <h3>FROZEN GOURMET POTATO SERIES</h3>
               <p>Elevate your menu with our innovative gourmet potato creations, exciting flavours and ready-to-cook specialities.</p>
                
                 <a href="{{ route('products.show', 'potato-flakes') }}" class="btn-green">Explore Gourmet Range
                       <img src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="16">
                  </a>
            </div>
          </div>
        </div>
         <div class="col-lg-6 col-md-12 col-sm-12">
          <div class="product_card">
              <div class="product_card_img">
                   <img src="{{ asset('images/p-03-n.jpeg') }}" class="img-fluid w-100">
              </div>
               <div class="product_card_content">
                <h3>frozen Potatoes</h3>
            <p>Precision-cut frozen potatoes offering convenience, consistent quality and versatility for commercial kitchens.</p>
              
                 <a href="{{ route('products.show', 'potato-flakes') }}" class="btn-green">Explore frozen Range
                       <img src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="16">
                  </a>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
  </section>

  <section>
    <div class="ingredient_wrapp">
      <img src="{{ asset('images/yellow_bg.png') }}" class="ingredient_img_bx"/>
       <div class="ingredient_cont">
        <h4>made from Real Potatoes. <h4>
          <h4>made for <span class="lined-italic font-3"> the </span> world.</h4>
      </div>
    </div>
    <div class="ingredient-inner">
    <div class="container">
      <div class="ingredient-section position-relative">
        <div class="ing-img">
          <img src="{{ asset('images/flakes-packet-new.png') }}" class="img-fluid w-100" />
        </div>
        <div class="ing-abs">
          <h4>ONE INGREDIENT.</br>
              ENDLESS POSSIBILITIES.</h4>
          <p>From creamy mashed potatoes to snacks, bakery fillings, and ready
            meals our dehydrated potato range delivers versatility at scale.</p>
          <div><a href="{{ route('home') }}#products" class="btn-green">Explore Products<img src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="16"></a></div>
        </div>
      </div>
    </div>
</div>
  </section>

  <section class="position-relative ormission_section"  data-stats-section>
    <img src="{{ asset('images/green-blue-field-n.png') }}" class="img-fluid ormission_section-img d-none d-lg-block" />
    <img src="{{ asset('images/green-blue-field-mob.png') }}" class="img-fluid ormission_section-img-mob d-lg-none" />
    <div class="container">
      <div class="ormission-wrapp">
          <div class="ormission_inner">
    <div class="ormission_slider">
     <div id="carouselExampleIndicators" class="owl-carousel owl-theme">
       <div class="cont-box active">
         <h4>OUR MISSION</h4>
         <p>At Goodrich Cereals, our mission is to transform agricultural produce into premium-quality...</p>
       </div>
       <div class="cont-box">
         <h4>OUR VISION</h4>
         <p>Our vision is to establish Goodrich Cereals as a globally recognized  and trusted leader in potato...</p>
       </div>
       <div class="cont-box">
         <h4>OUR PRODUCTS</h4>
         <p>Our innovative food ingredients cater to diverse food industry applications, providing convenience, ... </p>
       </div>
     </div>
   </div>
          <div class="flip-card abs-green-a-box mb-3 mb-lg-0">
            <div class="flip-card-inner">
              <div class="flip-card-front padding-box">
                <div class="text-center"><img src="{{ asset('images/graph.png') }}" class="img-fluid" alt="Revenue Icon"></div>
                <div class="park-med text-white text-center">
                  <div class=" stat-number" data-count="100" data-suffix=" +">0 M+</div>
                  <div class="counter-subtitle">Group Revenue</div>
                </div>
              </div>
              <div class="flip-card-back padding-box text-center">
                <div class="park-semibold text-white font-22 text-uppercase">Revenue</div>
                <div class="park-reg text-white-50" style="font-size: 0.9rem; line-height: 1.4;">
                  Global sales and steady growth across multiple operations.
                </div>
              </div>
            </div>
          </div>
          <div class="flip-card abs-green-b-box mb-3 mb-lg-0">
            <div class="flip-card-inner">
              <div class="flip-card-front padding-box">
                <div class="text-center"><img src="{{ asset('images/people.png') }}" class="img-fluid" alt="Employees Icon"></div>
                <div class="park-med text-white text-center">
                  <div class="stat-number" data-count="2" data-decimals="1" data-suffix=" K+">0.0 K+</div>
                  <div class="counter-subtitle">Employees</div>
                </div>
              </div>
              <div class="flip-card-back padding-box text-center">
                <div class="park-semibold text-white font-22 text-uppercase">People</div>
                <div class="park-reg text-white-50" style="font-size: 0.9rem; line-height: 1.4;">
                  Skilled workers dedicated to manufacturing excellence.
                </div>
              </div>
            </div>
          </div>
          <div class="flip-card abs-green-c-box">
            <div class="flip-card-inner">
              <div class="flip-card-front padding-box">
                <div class="text-center"><img src="{{ asset('images/star-hand.png') }}" class="img-fluid" alt="Clients Icon"></div>
                <div class="park-med text-white text-center">
                  <div class="stat-number" data-count="5" data-suffix=" K+">0 K+</div>
                  <div  class="counter-subtitle">Clients</div>
                </div>
              </div>
              <div class="flip-card-back padding-box text-center">
                <div class="park-semibold text-white font-22 text-uppercase">Partners</div>
                <div class="park-reg text-white-50" style="font-size: 0.9rem; line-height: 1.4;">
                  Serving leading food brands and snack manufacturers globally.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="ourmission-bg-cont">
        <h3>Built for Scale.</h3>
        <h3>Designed for Quality.</h3>
      </div>
    </div>
  </section>

  <section class="certification-section text-center">
      <div class="sequel font-3 text-uppercase">CERTIFICATIONS</div>
       <div class="certification_list">
        <div class="container">
           <div id="carouselExampleCERTIFICATIONS" class="certification_wrapp owl-carousel owl-theme">
                   <div class="certification-item" style="width: 175px;">
                       <img src="{{ asset('images/brcgs.png') }}">
                  </div>
                  <div class="certification-item">
                       <img src="{{ asset('images/certificates/haccp-certified.webp') }}">
                  </div>
                  <div class="certification-item">
                          <img src="{{ asset('images/certificates/fieo.webp') }}">
                  </div>
                  <div class="certification-item">
                            <img src="{{ asset('images/certificates/fssai.webp') }}">
                   </div>
                    <div class="certification-item" style="width: 175px;">
                       <img src="{{ asset('images/c-logo.png') }}" >
                  </div>
                  <div class="certification-item">
                       <img src="{{ asset('images/certificates/halal.webp') }}">
                  </div>
                    <div class="certification-item" style="width: 175px;">
                       <img src="{{ asset('images/halal-indonesia.png') }}">
                  </div>
                   
                  <div class="certification-item">
                     <img src="{{ asset('images/certificates/fda-us.webp') }}">
                  </div>

                    <div class="certification-item">
                       <img src="{{ asset('images/certificates/iso-22000-2015.webp') }}">
                  </div>
                   <div class="certification-item" style="width: 175px;">
                       <img src="{{ asset('images/zed-gold.png') }}">
                  </div>

                  <div class="certification-item">
                       <img src="{{ asset('images/certificates/star-export.webp') }}">
                  </div>
                  <div class="certification-item">
                       <img src="{{ asset('images/certificates/paa.webp') }}">
                  </div>
           </div>
   </div>
    </div>
  </section>

  <!-- <section class="clients-section">
    <div class="container container-fluid">
      <div class="sequel font-3 text-uppercase">our clients</div>
      <div class="park-reg subtitle">Our clients are partners in our journey, and their success is a testament to</div>
      <div class="park-reg subtitle">the quality and value we bring to the table</div>
      <div class="row g-0 clients-grid">
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/al-kabeer.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/alnutri.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/balaji.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/bikaji.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/dfm.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/diamond.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/engel.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/haldiram.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/indian-army.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/itc.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/parle.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/ttk.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/bikanervala.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/cl5.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/cl7.webp') }}" class="img-fluid" /></div>
        <div class="col-6 col-md-3 client-cell reveal"><img src="{{ asset('images/clients/cl6.webp') }}" class="img-fluid" /></div>
      </div>
    </div>
  </section> -->
   <section id="products" class="product_sect" style="background: #EEE8E5;padding-top: 3rem;">
    <div class="container mb-3">
      <div class="col-lg-9 col-md-12 col-sm-12 mx-lg-auto">
      <div class="d-lg-flex text-lg-start text-center justify-content-between py-5 align-items-center">
        <h3 class="heading-title">Welcome to VEGGIE kingdom</h3>
        <div class="mt-5 mt-lg-0"><a href="{{ route('home') }}#products" class="btn-yellow">View Full Range</a></div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="product_card">
            <div class="product_card_content">
                <h3>Dehydrated Onion</h3>
                 <p>Delivering rich onion flavour, natural aroma and consistent quality, our dehydrated onion range offers a convenient, shelf-stable ingredient solution for food manufacturers, seasoning blends, snacks and a wide variety of culinary applications.</p>
              
                 <a href="{{ route('products.show', 'potato-flakes') }}" class="btn-green">Explore Dehydrated Range
                       <img src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="16">
                  </a>
            </div>
              <div class="product_card_img">
                <div class="video_bx">
             <div class="video_bx">
            <video autoplay muted loop playsinline>
              <source src="{{ asset('images/videos/Dehydrated-Potato.mp4') }}" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>
                   {{-- <img src="{{ asset('images/p-04.png') }}" class="img-fluid w-100"> --}}
              </div>
          </div>
        </div>
      </div>
        <div class="row product-list-item">
         <div class="col-lg-6 col-md-12 col-sm-12">
          <div class="product_card">
              <div class="product_card_img">
                   <img src="{{ asset('images/p-05.png') }}" class="img-fluid w-100">
              </div>
                <div class="product_card_content">
                 <h3>dehydrated vegetables</h3>
               <p>Bringing together natural flavour, vibrant colour and the convenience of extended shelf life, our dehydrated vegetables are carefully processed to deliver consistent quality and versatility across soups, seasonings, ready meals and other food applications.</p>
          
               <a href="{{ route('products.show', 'potato-flakes') }}" class="btn-green">Explore Dehydrated Range
                       <img src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="16">
                  </a>
            </div>
          </div>
           </div>
         <div class="col-lg-6 col-md-12 col-sm-12">
          <div class="product_card">
              <div class="product_card_img">
                   <img src="{{ asset('images/p-06-n.jpeg') }}" class="img-fluid w-100">
              </div>
               <div class="product_card_content">
                <h3>frozen vegetables</h3>
            <p>Preserving the natural freshness, colour and flavour of vegetables through controlled freezing, our frozen vegetable range offers reliable quality, convenience and year-round availability for foodservice, retail and industrial food preparation.</p>
           
            <a href="{{ route('products.show', 'potato-flakes') }}" class="btn-green">Explore Frozen Range
                       <img src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="16">
                  </a>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
  </section>

  <section id="contact" class="contact-expert-section">
    <div class="position-relative">
      <img src="{{ asset('images/expert-bg.png') }}" class="img-fluid d-none d-lg-block w-100" />
      <div class="box-abs contact-box-abs">
        <div class="d-lg-flex gap-4 justify-content-center align-items-center">
          <div class="col-lg-4 yellow-box font-16 mb-4 mb-lg-0">
            <div class="green park-semibold mb-4">If you have any questions or you'd like to find out more about our
              services, please get in touch!</div>
            <div class="green-box">
              <div class="d-flex gap-4 text-white border-bottom pb-3 mb-3">
                <div><img src="{{ asset('images/g-mail.png') }}"></div>
                <div>
                  <div class="park-semibold">Email</div>
                  <div class="park-reg font-12">info@goodrichworld.com</div>
                </div>
              </div>
              <div class="d-flex gap-4 text-white border-bottom pb-3 mb-3">
                <div style="width: 23px; height:23px;over-flow:hiden;"><img src="{{ asset('images/g-loc.png') }}"></div>
                <div>
                  <div class="park-semibold">Our Location</div>
                  <div class="park-reg font-12">PLANT ADDRESS 01, Meerut Road, Nagla, Karnal, Haryana, 132001</div>
                </div>
              </div>
              <div class="d-flex gap-4 text-white pb-3 mb-5">
                <div><img src="{{ asset('images/g-phone.png') }}"></div>
                <div>
                  <div class="park-semibold">Contact</div>
                  <div class="park-reg font-12">+91-8059800945 , <br> +91-9991466627</div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-7 white-box">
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
                <div class="col-12 col-md-6 mb-3">
                  <input class="form-control form-control-lg" type="text" name="name" placeholder="Your Name" value="{{ old('name') }}">
                </div>
                <div class="col-12 col-md-6 mb-3">
                  <input class="form-control form-control-lg" type="email" name="email" placeholder="Email Address" value="{{ old('email') }}">
                </div>
              </div>
              <div class="row">
                <div class="col-12 col-md-6 mb-3">
                  <input class="form-control form-control-lg" type="text" name="company" placeholder="Company Name" value="{{ old('company') }}">
                </div>
                <div class="col-12 col-md-6 mb-3">
                  <input class="form-control form-control-lg" type="text" name="phone" placeholder="Phone Number" value="{{ old('phone') }}">
                </div>
              </div>
              <div class="mb-3">
                <textarea class="form-control" style="resize: none;" name="message" rows="8"
                  placeholder="Kindly provide enough information about your farm business...">{{ old('message') }}</textarea>
              </div>
              <div>
                <button type="submit" class="btn-green w-100 btn-submit">Submit Request<img
                    src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="20"></button>
              </div>
            </form>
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
  // Scroll-linked ribbon (like idahoan.com): text only moves while the page scrolls,
  // and reverses when scrolling back up. direction: 1 = left-to-right, -1 = right-to-left.
  function startScrollMarquee(id, content, speed, direction) {
    const textPath = document.getElementById(id);
    if (!textPath) return;
    const container = textPath.closest('.marquee-container');
    textPath.innerHTML = content;
    textPath.parentNode.setAttribute('text-anchor', 'start');
    const travel = 1600 * speed;   // total distance (svg units) over the banner's pass through the viewport
    const base = -2000;            // start well left of the path so the text always fills it
    function update() {
      const rect = container.getBoundingClientRect();
      const start = window.innerHeight + 100;
      const end = -rect.height - 100;
      const progress = Math.max(0, Math.min(1, (start - rect.top) / (start - end)));
      textPath.setAttribute('startOffset', base + progress * travel * direction);
    }
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => { update(); ticking = false; });
    }, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    update();
  }
  document.addEventListener('DOMContentLoaded', () => {
    const textContent1 = '<a href="#" target="_blank" style="text-decoration: none;font-family: Sequel_Demo;">&nbsp;&nbsp;&nbsp;&nbsp;Premium Potato Processing • Global Quality • Consistent Excellence • &nbsp;&nbsp;&nbsp;&nbsp;</a>'.repeat(20);
    startScrollMarquee('marquee-text', textContent1, 1, -1);
  });
  document.querySelectorAll('.accordion-button').forEach(btn => {
    const updateIcon = () => {
      const icon = btn.querySelector('.acc-icon');
      if (icon) icon.textContent = btn.classList.contains('collapsed') ? '+' : '−';
    };
    btn.addEventListener('click', () => setTimeout(updateIcon, 10));
    updateIcon();
  });


 $('#carouselExampleIndicators').owlCarousel({
      loop: true,
      margin: 0,
      nav: true,
      autoplay: true,
      dots: false,
       navText: [
        '<img src="{{ asset('images/arrow-right.png') }}" width="47" alt="Back">',
        '<img src="{{ asset('images/arrow-left.png') }}" width="47" alt="Next">'
      ],
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 1
        },
        1000: {
          items: 1
        }
      }
    })
 $('#carouselExampleCERTIFICATIONS').owlCarousel({
      loop: true,
      margin: 20,
      nav: true,
      autoplay: false,
      dots: false,
       autoWidth: true,
        navText: [
        '<img src="{{ asset('images/arrow-right.png') }}" width="24" alt="Back">',
        '<img src="{{ asset('images/arrow-left.png') }}" width="24" alt="Next">'
      ],
      responsive: {
        0: {
          items: 1
        },
        600: {
          items: 2
        },
        1000: {
          items: 6
        }
      }
    })
</script>
@endpush
