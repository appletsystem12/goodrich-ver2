{{-- About / Our Story page. --}}
@extends('layouts.app')

@section('title', 'Our Story | GoodRich Cereals')
@section('meta_description', 'Learn about GoodRich Cereals — our mission, vision, and 35+ years of excellence in potato processing.')

@push('styles')
<link href="{{ asset('css/new.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<style>
  .journey-swiper > .swiper-wrapper {
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
  }


  .journey-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .journey-heading .journey-section-title {
    margin-bottom: 0;
  }

  .journey-navigation {
    display: flex;
    gap: 10px;
    justify-content: space-between;
    width: 100%;
    height: 100%;
    position: absolute;
     left: 0;
     top:0;
     align-items: center
  }

  .journey-navigation button {
   position: relative;
    font-size: 0px;
    line-height: 1;
    cursor: pointer;
    background: transparent;
    border: none;
    opacity: 1;
    z-index: 9;
    width: 50px;
    height: 50px;
  }

  .journey-navigation button.journey-swiper-prev::before {
    content: "";
    background: url(../images/journ-7.png);
    width: 33px;
    height: 30px;
    position: absolute;
    left: 0;
    opacity: 1;
     cursor: pointer;
    z-index: 9;
    top: 100%;

  }

  .journey-navigation button.journey-swiper-next::after {
    z-index: 1;
    content: "";
    background: url(../images/journ-6.png);
    width: 33px;
    height: 30px;
    position: absolute;
    right: 0;
    opacity: 1;
    z-index: 9;
     cursor: pointer;
    top: 100%;
  }



  @media (max-width: 575px) {
    .journey-heading .journey-section-title {
      font-size: 24px;
    }

    .journey-navigation button {
      width: 36px;
      height: 36px;
    }
  }
</style>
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
          <p>For over 35 years, we've been a trusted partner to the food industry, delivering quality ingredients and innovative solutions.</p>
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
    <div class="container journey-heading">
      <h3 class="journey-section-title">OUR JOURNEY</h3>
     
    </div>
    <div class="time-line-box">
      <div class="container">
        <div class="swiper journey-swiper">
           <div class="journey-navigation" aria-label="Journey slider controls">
        <button type="button" class="journey-swiper-prev" aria-label="Previous journey item">&larr;</button>
        <button type="button" class="journey-swiper-next" aria-label="Next journey item">&rarr;</button>
      </div>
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
             <div class="swiper-slide">
              <div class="timestamp">
                <div class="journey-top-label">Nutrition & Functional <br> Ingredients </div>
                <div class="journey-product-visual">
                <img src="{{ asset('images/j-2011.jpeg') }}" style="width: 200px" />
                </div>
                <div class="journey-year">2011</div>
              </div>
              <div class="status">
                <span></span>
                <div class="journey-company">
                  <img src="{{ asset('images/goodrich-nutresters-logo.png') }}"  style="width:142px" />
                </div>
                <p class="journey-copy">Expanded into nutrition and functional ingredients, serving the evolving needs of food, beverage, and health-focused industries.</p>
              </div>
            </div>
             <div class="swiper-slide">
              <div class="timestamp">
                <div class="journey-top-label">A Complete Portfolio of <br> Potato Ingredients <br> for Global Food Brands </div>
                <div class="journey-product-visual">
                <img src="{{ asset('images/j-2016.jpeg') }}" style="width: 255px" />
                </div>
                <div class="journey-year">2016</div>
              </div>
              <div class="status">
                <span></span>
                <div class="journey-company">
                  <img src="{{ asset('images/logo.png') }}"  style="width: 85px" />
                </div>
                <p class="journey-copy">Goodrich Cereals strengthened its focus on potato processing, offering high-quality potato flakes, granules, and other value-added potato ingredients.</p>
              </div>
            </div>
             <div class="swiper-slide">
              <div class="timestamp">
                <div class="journey-top-label">Dehydrated & Frozen <br> Vegetables</div>
                <div class="journey-product-visual">
                  <img src="{{ asset('images/farm-bridge-products.png') }}"  style="width: 310px"/>
                </div>
                <div class="journey-year">2022</div>
              </div>
              <div class="status">
                <span></span>
                <div class="journey-company">
                  <img src="{{ asset('images/farm-bridge-logo.png') }}"  style="width: 110px" />
                </div>
                <p class="journey-copy">Integrated with Farm Bridge to enhance agri sourcing, farmer partnerships, and sustainable potato supply, creating a robust and future-ready value chain.</p>
              </div>
            </div>
              <div class="swiper-slide">
              <div class="timestamp">
                <div class="journey-top-label">A complete portfolio of <br> frozen potate  for </br> global brands</div>
                <div class="journey-product-visual">
                  <img src="{{ asset('images/kindom-prouct.jpeg') }}"  style="width: 190px"/>
                </div>
                <div class="journey-year">2025</div>
              </div>
              <div class="status">
                <span></span>
                <div class="journey-company">
                  <img src="{{ asset('images/footer-logo-n.png') }}"  style="width: 40px" />
                </div>
                <p class="journey-copy" style="margin-left: 0">Potato Kingdom specializes in premium-quality frozen potato products, offering a wide range of convenient and versatile potato solutions. </p>
              </div>
            </div>
          </div>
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
          <p>Our vision is to establish Goodrich Cereals as a globally recognized and trusted leader in potato processing, dehydrated food products and innovative food ingredient solutions.
          </p><p>
We aspire to redefine industry standards through technological advancement, product innovation, superior quality and sustainable manufacturing practices. By continuously expanding our product portfolio, strengthening our manufacturing capabilities and understanding emerging market trends, we aim to address the evolving needs of food manufacturers and consumers worldwide.
</p><p>
We envision a future where Goodrich Cereals becomes the preferred ingredient partner for global food brands, offering customized, functional and value-added solutions that support the development of convenient, nutritious and innovative food products.
</p><p>
Our ultimate vision is to shape the future of food ingredients through excellence, innovation, sustainability and enduring partnerships.</p>
        </div>
        <div class="card_bx">
          <div class="icon_bx">
            <img src="{{ asset('images/vision.png') }}" />
          </div>
          <h3>OUR MISSION</h3>
          <p>At Goodrich Cereals, our mission is to transform agricultural produce into premium-quality, value-added food ingredients through advanced technology, continuous innovation and responsible manufacturing practices. We are committed to delivering safe, nutritious, consistent and reliable food solutions that cater to the diverse requirements of the global food industry.
  </p><p>
We strive to bridge the gap between agriculture and modern food manufacturing by sourcing quality raw materials, optimizing processing techniques and developing customized ingredient solutions that enhance product performance, functionality and consumer satisfaction.
  </p><p>
Through our commitment to food safety, operational excellence, research and development, and customer-centric solutions, we aim to build long-term partnerships with food manufacturers, distributors, farmers and stakeholders worldwide.
  </p><p>
Our mission extends beyond manufacturing. </p>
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
    initialSlide: 0,
    navigation: {
      prevEl: '.journey-swiper-prev',
      nextEl: '.journey-swiper-next'
    },
    breakpoints: {
      768: { slidesPerView: 2 },
      1024: { slidesPerView: 3 }
    }
  });
</script>
@endpush
