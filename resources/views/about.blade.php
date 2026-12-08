{{-- About / Our Story page. --}}
@extends('layouts.app')

@section('title', 'Our Story | GoodRich Cereals')
@section('meta_description', 'Learn about GoodRich Cereals — our mission, vision, and 35+ years of excellence in potato processing.')

@push('styles')
<link href="{{ asset('css/new.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
@endpush

@section('content')
<div style="overflow-x:hidden">
   <section class="inner_banner_Frozen about_banner">
    <div class="text-center">
       <img src="{{ asset('images/manufacturing-field.png') }}" class="img-fluid width-100" />
    </div>
    <div class="inner_banner_content m-0">
      <h1 class="banner-heading-title-2"> Our Story, values <br> mission and vision</h1>
    </div>
  </section>
<!-- 
  <section class="about_sect">
    <div class="container">
      <div class="about_wrapp">
        <div class="bx_lft">
          <h3>Redefining Potato Possibilities</h3>
          <p>As a strategic addition to the Goodrich Group's diversified ventures, Goodrich Cereals was born out
            of a visionary move to enter the Food Industry.</p>
        </div>
        <div class="bx_rgt">
          <p>The establishment of our ultra-modern plant, meeting European standards and equipped with imported
            machinery in Karnal, marks a significant step towards leadership in the processing of potatoes.</p>
          <p>In its inaugural year, Goodrich Cereals made a resounding impact by introducing world-class potato
            flakes to the Indian market. This move not only positioned us as a key player in the industry but
            also facilitated a seamless process for farmers to sell their produce and reap the benefits.</p>
        </div>
      </div>
      <div class="video_bx">
        <img src="{{ asset('images/video.png') }}" />
      </div>
    </div>
  </section> -->

  <section class="tractor_sect">
    <div class="container">
      <div class="tractor_wrapp">
        <div class="left_bx_tractor">
          <img src="{{ asset('images/tractor-n.jpeg') }}" />
          <div class="year_icon">
            <img src="{{ asset('images/35.jpeg') }}" />
          </div>
        </div>
        <div class="rgt_bx_tractor">
          <h3>Years of EXCELLENCE, <br> Endless Possibilities.</h3>
          <p>For over 35 years, we’ve made potatoes better, easier, and  consistent every time</p>
          <p><b>Goodrich has combined deep expertise in potato processing and dehydration with the strength of a diversified food and ingredient portfolio.</b> From perfectly 
textured flakes, consistent granules, smooth powders, and  ready-to-serve fries to a wide range of solutions including starches, malt products, nutraceuticals, and food ingredients. We have continuously evolved to meet 
the needs of multiple industries. Manufacturing based on advanced technology and a commitment to quality, Goodrich transforms simple ingredients into high-performance solutions that deliver consistency, scalability, and trusted results across every application.</p>
        </div>
      </div>
    </div>
  </section>
  <section class="pref_sect">
    <div class="container">
      <div class="pref_wrap">
        <div class="pref_item">
          <div><img src="{{ asset('images/ic-01.png') }}"/></div>
          <p>Home made taste</p>
        </div>
        <div class="pref_item">
          <div><img src="{{ asset('images/ic-02.png') }}"/></div>
          <p>100% Real Potatoes</p>
        </div>
        <div class="pref_item">
          <div><img src="{{ asset('images/ic-03.png') }}"/></div>
          <p>No Artificial Flavors</p>
        </div>
        <div class="pref_item">
          <div><img src="{{ asset('images/ic-04.png') }}"/></div>
          <p>Ready In Minutes</p>
        </div>
      </div>
    </div>
  </section>


  <section class="journey_sect">
    <div class="container">
      <h3 class="journey-section-title">OUR JOURNEY</h3>
    </div>
    <div class="time-line-box">
      <div class="container">
        <div class="swiper journey-swiper">
          <div class="swiper-wrapper text-center">
            <div class="swiper-slide">
              <div class="timestamp">
                <div class="journey-top-label">Starches for<br>Paper and Textile</div>
                <div class="journey-product-visual">
                  <img src="{{ asset('images/journ-1.png') }}" />
                </div>
                <div class="journey-year">1993</div>
              </div>
              <div class="status">
                <span></span>
                <div class="journey-company">
                  <img src="{{ asset('images/journ-4.png') }}" />
                </div>
                <p class="journey-copy">Goodrich Group of Companies has built strong expertise across diverse
                  industries, offering natural and modified starches for paper &amp; paper, coating, and textile
                  applications.</p>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="timestamp">
                <div class="journey-top-label">Baking, Dairy,<br>Food, HoReCa</div>
                <div class="journey-product-visual">
                  <img src="{{ asset('images/journ-2.png') }}" />
                </div>
                <div class="journey-year">2002</div>
              </div>
              <div class="status">
                <span></span>
                <div class="journey-company">
                  <img src="{{ asset('images/journ-10.png') }}" />
                </div>
                <p class="journey-copy">A diverse range of bakery &amp; HoReCa products, including cooking
                  creams, table spreads, mayonnaise, ketchup, baking and dehydrated potatoes &amp; vegetables.</p>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="timestamp">
                <div class="journey-top-label">Barley malt for Brewers<br>&amp; Food Industry,<br>malt extract powder.</div>
                <div class="journey-product-visual">
                  <img src="{{ asset('images/journ-3.png') }}" />
                </div>
                <div class="journey-year">2010</div>
              </div>
              <div class="status">
                <span></span>
                <div class="journey-company">
                  <img src="{{ asset('images/journ-5.png') }}" />
                </div>
                <p class="journey-copy">A leader in barley malt production, Goodrich Foodtech delivers premium
                  malt and health drink solutions under the international market.</p>
              </div>
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </div>
  </section>

  <section class="ourmission_sect">
      <img src="{{ asset('images/about-mission.png') }}" class="ourmission_bg" />
    <div class="container">
      <div class="header_title">
        <h3>our mission &amp; vision</h3>
        <p>Guided by our purpose, we are committed to quality, innovation and shaping the future of food
          manufacturing.</p>
      </div>
      <div class="ourmission_list">
        <div class="card_bx">
          <div class="icon_bx">
            <img src="{{ asset('images/mission.png') }}" />
          </div>
          <h3>OUR VISION</h3>
          <p>Our vision is to become a globally recognized food 
company, admired for our products, services, and 
A leader in barley malt production, 
Goodrich Foodtech delivers premium 
malt and health drink solutions under 
the Maltorich brand, trusted across 
international markets.
Years 
OUR Mission
innovation, and trusted for our unwavering 
commitment to quality and integrity. We aspire to 
build Goodrich into a name synonymous with 
excellence in food manufacturing, driving growth 
through innovation, sustainability, and long-term 
partnerships across continents. We aim to create a 
world where Goodrich products stand for 
consistency, creativity, and care everywhere 
they’re served</p>
        </div>
        <div class="card_bx">
          <div class="icon_bx">
            <img src="{{ asset('images/vision.png') }}" />
          </div>
          <h3>OUR MISSION</h3>
          <p>Our mission is to give our customers a competitive 
edge by elevating everyday food products through 
innovation, quality, and technology-driven 
excellence. We are committed to redefining 
convenience and value for our global partners by 
continuously improving existing products, 
developing new food solutions, and maintaining 
world-class standards in safety, sustainability, and 
customer service. Through collaboration, agility, 
and deep industry expertise, we strive to be the 
preferred partner for brands and businesses 
seeking trusted, high-performance, and 
future-ready food ingredients and products.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="Trusted_sect" style="background:#fcf6f2">
    <div class="container">
      <div class="list_trusted">
        <div class="card_bx">
          <div class="icon_bx"><img src="{{ asset('images/industry.png') }}" /></div>
          <h3>Trusted by Industry</h3>
          <p>Built on long-standing partnerships, we deliver reliable solutions trusted by leading food
            businesses across globally &amp; Pan India.</p>
        </div>
        <div class="card_bx">
          <div class="icon_bx"><img src="{{ asset('images/qualitys.png') }}" /></div>
          <h3>Driven by Quality</h3>
          <p>Every product is crafted with stringent quality controls, ensuring consistency, safety, and superior
            performance.</p>
        </div>
        <div class="card_bx">
          <div class="icon_bx"><img src="{{ asset('images/global.png') }}" /></div>
          <h3>Global standard Technology</h3>
          <p>Our manufacturing follows advanced systems aligned with European standards for precision, hygiene,
            and efficiency.</p>
        </div>
        <div class="card_bx">
          <div class="icon_bx"><img src="{{ asset('images/high-capacity.png') }}" /></div>
          <h3>High-Capacity Production</h3>
          <p>With a 15000MT dehydration capacity, we ensure scalable production while maintaining product
            integrity and quality.</p>
        </div>
        <div class="card_bx">
          <div class="icon_bx"><img src="{{ asset('images/innovation.png') }}" /></div>
          <h3>Innovation-Led Approach</h3>
          <p>Backed by continuous R&amp;D, we develop solutions that adapt to evolving industry needs and
            consumer preferences.</p>
        </div>
        <div class="card_bx">
          <div class="icon_bx"><img src="{{ asset('images/consistency.png') }}" /></div>
          <h3>Consistency at Scale</h3>
          <p>Standardized processes and automation ensure uniform taste, texture, and functionality across every
            batch.</p>
        </div>
        <div class="card_bx">
          <div class="icon_bx"><img src="{{ asset('images/food-safety.png') }}" /></div>
          <h3>Food Safety First</h3>
          <p>Operating under BRCGS, HACCP, ISO and FSSAI compliance, we maintain the highest standards of food
            safety and hygiene.</p>
        </div>
        <div class="card_bx">
          <div class="icon_bx"><img src="{{ asset('images/manufacturing.png') }}" /></div>
          <h3>Sustainable Manufacturing</h3>
          <p>Focused on efficiency and responsibility, we integrate practices that reduce waste and optimize
            resource usage.</p>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
  new Swiper('.journey-swiper', {
    slidesPerView: 1,
    spaceBetween: 0,
    pagination: { el: '.swiper-pagination', clickable: true },
    breakpoints: {
      768: { slidesPerView: 2 },
      1024: { slidesPerView: 3 }
    }
  });
</script>
@endpush
