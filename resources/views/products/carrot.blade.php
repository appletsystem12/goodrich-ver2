{{-- Product page: Dehydrated Carrot. --}}
@extends('layouts.app')

@section('title', 'Dehydrated Carrot | GoodRich Cereals')

@push('styles')
<link href="https://cdn.jsdelivr.net/foundation/5.5.0/css/foundationn.css" rel="stylesheet">
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen">
    <div class="text-center">
      <img src="{{ asset('images/carrot-banner-bg.jpeg') }}" class="img-fluid" style="width: 100%" />
    </div>
    <div class="inner_banner_content">
      <h1 class="banner-heading-title mb-3 font-92">Carrot</h1>
      <h4 class="text-uppercase sequel brown font-16">Daucus Carota || Vegetables</h4>
       <h3 class="banner-heading-title-1">ingredient solutions<br> for consistent food <br>processing</h3>
    </div>
  </section>

  <section class="mt-5 mb-5">
    <div class="container">
      <div class="row align-center">
        <div class="col-lg-4 col-md-12">
          <div class="text-center">
            <img src="{{ asset('images/dehydrated-carrot.png') }}" class="img-fluid" />
          </div>
        </div>
        <div class="col-lg-8 col-md-12">
          <div class="park-reg mb-3">Field-fresh produce is carefully sourced and undergoes a rigorous
            process including sorting, washing, peeling, trimming, blanching, and controlled air
            drying. Multiple stages of cleaning, grading, and food safety checks are carried out to
            ensure consistent quality before the material is processed into the desired cut size or
            format.</div>
          <div class="park-reg">Goodrich Cereals operates world-class manufacturing facilities in
            India, certified to BRCGS, HACCP, Halal, Kosher, and USFDA standards, ensuring
            compliance with global food safety and quality requirements. Raw materials are sourced
            from selected farming regions across India, supported by strong procurement and quality
            control systems to maintain consistency across batches.</div>
        </div>
      </div>
    </div>
  </section>

  <section class="cut-size-section">
    <div class="container container-fluid">
      <h2 class="cut-size-title">Cut Size</h2>
      <div class="cut-size-grid">
        <button class="cut-size-btn active">Cross Cut</button>
        <button class="cut-size-btn">Shoestring</button>
        <button class="cut-size-btn">Strips</button>
        <button class="cut-size-btn">Flakes</button>
        <button class="cut-size-btn">3/4"</button>
        <button class="cut-size-btn">3/8 "</button>
        <button class="cut-size-btn">1/4 "</button>
        <button class="cut-size-btn">-8+40</button>
        <button class="cut-size-btn">10+40</button>
        <button class="cut-size-btn">-16+40</button>
        <button class="cut-size-btn">-20+40</button>
        <button class="cut-size-btn">-20+60</button>
        <button class="cut-size-btn">-60 Powder</button>
        <button class="cut-size-btn">Custom Size</button>
      </div>
    </div>
  </section>

  <section class="carrot_calender_sect">
    <img src="{{ asset('images/carrot-bg.png') }}" class="carrot_calender_bg" />
    <div class="container">
      <h3>carrot</h3>
      <div class="carrot_calender_list">
        <div class="calender_name">Jan</div>
        <div class="calender_name">Feb</div>
        <div class="calender_name">Mar</div>
        <div class="calender_name active">Apr</div>
        <div class="calender_name active">May</div>
        <div class="calender_name active">Jun</div>
        <div class="calender_name active">Jul</div>
        <div class="calender_name active">Aug</div>
        <div class="calender_name active">Sep</div>
        <div class="calender_name active">Oct</div>
        <div class="calender_name">Nov</div>
        <div class="calender_name">Dec</div>
      </div>
    </div>
  </section>



      <section class="treatment-section">
    <div class="container container-fluid">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-5">
             <h4 class="treatment-title sequel">Treatment and Ingredient Options</h4>
         <p class="treatment-text">Controlled heat treatment options such as infrared processing and
            steam sterilization can be applied to achieve microbiological reduction or incorporate a
            validated kill step, depending on application requirements. The product range is available
            in all-natural formats, with options to support non-GMO and clean-label formulations.</p>
          <p class="treatment-text">Specialty variants, including roasted profiles, are also available to
            deliver enhanced color and flavor characteristics. Organic options can be explored based on
            customer requirements, along with the flexibility to develop custom specifications tailored
            to specific applications and processing conditions.</p>
          <p class="treatment-text mb-5">Select grades are also available for cost-optimized applications,
            depending on end-use requirements.</p>
           </div>
             <div class="col-lg-6 d-flex flex-column gap-3">
          <div><img src="{{ asset('images/option-a.png') }}" alt="Carrot Applications" width="600" class="img-fluid" /></div>
</div>
</div>
<div class="row align-items-center">
        <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-5">
          <h2 class="treatment-title sequel">Carrot Applications</h2>
          <p class="treatment-text mb-0">Goodrich dehydrated carrots are used across a wide range of food
            applications including seasoning blends, dressings, soups, sauces, ready meals, and snack
            products. They are also widely incorporated into pasta, rice-based products, dairy
            formulations, meat systems, and plant-based applications, as well as pet food formulations,
            where they contribute to color, texture, and nutritional value.</p>
        </div>
        <div class="col-lg-6 d-flex flex-column gap-3 mt-3">
          <div><img src="{{ asset('images/image_18.jpeg') }}" alt="Carrot Applications" width="600" class="img-fluid" /></div>
        </div>
      </div>
    </div>
  </section>

  <section class="pd-set">
    <div class="ing-block">
      <div class="ing-heading-row">
        <h2 class="ing-main-title sequel text-uppercase">Additional Product Details</h2>
      </div>
      <div class="ing-cards-grid">
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/mono.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Application Status</div>
          <p class="ing-card-desc park-reg">Ready to cook (Ready-to-eat options available upon request)</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/sodium-bisulfite.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Sterilization Available</div>
          <p class="ing-card-desc park-reg">Steam sterilization and infrared treatment available
            (Irradiation can be supported through approved third-party facilities, if required)</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/citric-acid.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Raw Material Origins</div>
          <p class="ing-card-desc park-reg">Sourced from selected farming regions across India</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/ascorbic-acid.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Rehydration Guidance</div>
          <p class="ing-card-desc park-reg">Approximately 1:4 to 1:5 (can be customized based on cut and application)</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/sodium-flavors.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Finished Manufacturing Site</div>
          <p class="ing-card-desc park-reg">India (BRCGS, HACCP, Halal, Kosher, USFDA compliant facilities)</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/sodium-acid.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Packaging</div>
          <p class="ing-card-desc park-reg">Standard packaging includes poly-lined corrugated boxes. Other
            options include kraft paper bags, jumbo bags, and customized bulk formats</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/ascorbic-acid.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Shelf Life / Storage</div>
          <p class="ing-card-desc park-reg">Up to 18 months under recommended storage conditions. (Can be
            extended up to 24 months based on product and packaging) Store in a cool, dry place in
            original sealed packaging, away from heat, light, and humidity</p>
        </div>
        <div class="ing-card">
          <div class="ing-card-icon"><img src="{{ asset('images/sodium-flavors.png') }}" class="img-fluid" /></div>
          <div class="ing-card-title park-semibold">Versions Available</div>
          <p class="ing-card-desc park-reg">All-natural, clean-label formats available. Options for
            non-GMO compliant, roasted variants, and certified Kosher / Halal products Organic options
            can be developed based on customer requirements</p>
        </div>
      </div>
    </div>
  </section>

  <section class="pd-set">
    <div class="container container-fluid">
      <h3 class="cut-size-title p-0 m-0 mb-5">Related products</h3>
      <div class="row g-4 g-lg-5 text-center">
        <div class="col-6 col-md-4 col-lg-3">
          <img src="{{ asset('images/dehydrated-spinach_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Spinach">
          <p class="daucus-title">Dehydrated Spinach</p>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <img src="{{ asset('images/dehydrated-tomato_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Tomato">
          <p class="daucus-title">Dehydrated Tomato</p>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <img src="{{ asset('images/dehydrated-onion_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Onion">
          <p class="daucus-title">Dehydrated Onion</p>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
          <img src="{{ asset('images/dehydrated-garlic_252x252.png') }}" class="img-fluid mb-3" alt="Dehydrated Garlic">
          <p class="daucus-title">Dehydrated Garlic</p>
        </div>
      </div>
      <div class="text-center mt-5">
        <a href="{{ route('products.show', 'daucus-carota') }}" class="btn-contact-nav" style="color: #124723;">View All Products</a>
      </div>
    </div>
  </section>

</div>
@endsection
