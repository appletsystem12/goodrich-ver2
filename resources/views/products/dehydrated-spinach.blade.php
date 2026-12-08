{{-- Product page: Dehydrated Spinach. --}}
@extends('layouts.app')

@section('title', 'Dehydrated Spinach | GoodRich Cereals')

@push('styles')
<link href="https://cdn.jsdelivr.net/foundation/5.5.0/css/foundationn.css" rel="stylesheet">
<style>
  /* banner and field photos are light, so their headings use dark green instead of white */
  .spinach_banner .banner-sub-title { font-family: 'Sequel_Demo'; font-size: 22px; color: #0e4721; margin: 0 0 12px; }
  .spinach_banner .banner-heading-title-1 { color: #0e4721; }
  .spinach_calender_sect h3 { color: #fff; } /* the spinach field photo is dark, so this heading stays white */
  .spinach_calender_sect .carrot_calender_bg { object-fit: cover; }
  .spinach_calender_sect .carrot_calender_list { max-width: 500px; } /* six months per row, as in the design */
  .spinach_cut_custom { line-height: 1.2; }
  @media (min-width: 992px) {
    .spinach_banner .inner_banner_content { top: 40%; } /* keep the heading on the plain wall, clear of the bowls */
  }
</style>
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen cabbage_banner">
    <div class="text-center">
      <img src="{{ asset('images/Spinach-banner.png') }}" class="img-fluid" style="width: 100%" alt="Dehydrated Vegetables" />
    </div>
    <div class="inner_banner_content m-0">
      <h1 class="banner-heading-title mb-2 font-92">Spinach</h1>
      <p class="banner-sub-title" style="color: #fff;">Spinacia Oleracea || Vegetables</p>
      <h3 class="banner-heading-title-1" style="color: #fff;">Ingredient Solutions <br> for Consistent Food <br> Processing</h3>
    </div>
  </section>

  <section class="mt-5 mb-5">
    <div class="container">
      <div class="row align-center">
        <div class="col-lg-4 col-md-12">
          <div class="text-center">
            <img src="{{ asset('images/dehydrated-spinach-n.jpg') }}" class="img-fluid" alt="Dehydrated Spinach" />
          </div>
        </div>
        <div class="col-lg-8 col-md-12">
          <div class="park-reg mb-3 subtitle-cont">Field-fresh spinach leaves are carefully sourced and processed
through a controlled system involving sorting, washing, trimming,
and air drying. Multiple stages of cleaning, grading, and food safety
checks are carried out to ensure consistent quality before being
processed into the desired cut size or format.</div>
          <div class="park-reg subtitle-cont">Goodrich Cereals operates world-class manufacturing facilities in
India, certified to <strong>BRCGS, HACCP, Halal, Kosher, and USFDA
standards</strong>, ensuring compliance with global food safety and quality
requirements. Raw materials are sourced from selected farming
regions across India, supported by strong procurement and quality
control systems.</div>
        </div>
      </div>
    </div>
  </section>

  <section class="cut-size-section">
    <div class="container container-fluid">
      <h2 class="cut-size-title">Cut Size</h2>
      <div class="cut-size-grid">
        <button class="cut-size-btn active">Flakes</button>
        <button class="cut-size-btn">-60 Powder</button>
        <button class="cut-size-btn spinach_cut_custom">Custom sizes available <br> as per application requirements</button>
      </div>
    </div>
  </section>

  <section class="carrot_calender_sect spinach_calender_sect">
    <img src="{{ asset('images/spinach-field-bg.jpg') }}" class="carrot_calender_bg no-animate" alt="" />
    <div class="container">
      <h3>Dehydrated <br> Spinach</h3>
      <div class="carrot_calender_list">
        <div class="calender_name active">Jan</div>
        <div class="calender_name active">Feb</div>
        <div class="calender_name active">Mar</div>
        <div class="calender_name ">Apr</div>
        <div class="calender_name ">May</div>
        <div class="calender_name ">Jun</div>
        <div class="calender_name ">Jul</div>
        <div class="calender_name ">Aug</div>
        <div class="calender_name ">Sep</div>
        <div class="calender_name ">Oct</div>
        <div class="calender_name active">Nov</div>
        <div class="calender_name active">Dec</div>
      </div>
    </div>
  </section>

  <section class="treatment-section">
    <div class="container container-fluid">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-5">
          <h4 class="treatment-title sequel">Treatment and Ingredient Options</h4>
          <p class="treatment-text">Controlled heat treatment options such as infrared processing
and steam sterilization can be applied for microbiological
reduction or to incorporate a validated kill step, depending on
application requirements. Products are available in all-natural
and clean-label formats, with options to support non-GMO
compliant formulations.</p>
          <p class="treatment-text">Organic options can be explored based on customer
requirements, along with the ﬂexibility to develop custom
speciﬁcations tailored to speciﬁc applications and processing
conditions.</p>
          <p class="treatment-text">Select grades are also available for cost-optimized applications,
depending on end-use requirements.</p>
        </div>
        <div class="col-lg-6 d-flex flex-column gap-3">
          <div><img src="{{ asset('images/spinach-treatment.jpg') }}" alt="Spinach Treatment Options" width="600" class="img-fluid rounded-4" /></div>
        </div>
      </div>
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-5">
          <h4 class="treatment-title sequel">Spinach Applications</h4>
          <p class="treatment-text">Goodrich dehydrated spinach is used across a wide range of
food applications including seasoning blends, sauces, soups,
ready meals, pasta and rice products, snacks, and bakery
applications. It is also widely used in dairy formulations, meat
systems, and pet food applications, where it contributes to color,
texture, and nutritional value.</p>
          <p class="treatment-text mb-0">Spinach is also commonly used as a natural green colorant in
various formulations.</p>
        </div>
        <div class="col-lg-6 d-flex flex-column gap-3 mt-3">
          <div><img src="{{ asset('images/spinach-applications.jpg') }}" alt="Spinach Applications" width="600" class="img-fluid rounded-4" /></div>
        </div>
      </div>
    </div>
  </section>

  <section class="container pt-5">
    <div class="ing-block">
      <div class="ing-heading-row">
        <h2 class="ing-main-title sequel text-uppercase">Additional Product Details</h2>
      </div>
      <div class="ing-cards-grid">
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/icon-01.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Application Status</div>
          <p class="ing-card-desc park-reg">Ready to cook (Ready-to-eat options available upon request)</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/icon-02.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Sterilization Available</div>
          <p class="ing-card-desc park-reg">Steam sterilization and infrared treatment available
            (Irradiation can be supported through approved third-party facilities, if required)</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/icon-03.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Raw Material Origins</div>
          <p class="ing-card-desc park-reg">Sourced from selected farming regions across India</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/icon-04.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Rehydration Guidance</div>
          <p class="ing-card-desc park-reg">Approximately 1:6 to 1:8 (depending on cut and application)</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/icon-05.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Finished Manufacturing Site</div>
          <p class="ing-card-desc park-reg">India (BRCGS, HACCP, Halal, Kosher, USFDA compliant facilities)</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/icon-06.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Packaging</div>
          <p class="ing-card-desc park-reg">Standard packaging includes poly-lined corrugated boxes. Additional
            options available including kraft bags, jumbo bags, and customized bulk formats</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/icon-07.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Shelf Life / Storage</div>
          <p class="ing-card-desc park-reg">Up to 18 months under recommended storage conditions. (Can be
            extended up to 24 months based on product and packaging) Store in a cool, dry place in
            original sealed packaging, away from heat, light, and humidity</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/icon-08.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Versions Available</div>
          <p class="ing-card-desc park-reg">All-natural, clean-label formats available. Options for
            non-GMO compliant, roasted variants, and certified Kosher / Halal products. Organic options
            can be developed based on customer requirements</p>
        </div>
      </div>
    </div>
  </section>

  <section class="pb-5 pt-5">
    <div class="container">
      <h3 class="cut-size-title p-0 m-0 mb-5">Related products</h3>
      <div class="row g-4 g-lg-5 text-center">
        <div class="col-6 col-md-4 col-lg-3">
          <a href="{{ route('products.show', 'carrot') }}" class="text-decoration-none">
            <img src="{{ asset('images/dehydrated-carrot.png') }}" class="img-fluid mb-3" alt="Dehydrated Carrot">
            <p class="daucus-title">Dehydrated Carrot</p>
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
      </div>
      <div class="text-center mt-5">
        <a href="{{ route('products.show', 'daucus-carota') }}" class="btn-contact-nav" style="color: #124723;">View All Products</a>
      </div>
    </div>
  </section>

</div>
@endsection
