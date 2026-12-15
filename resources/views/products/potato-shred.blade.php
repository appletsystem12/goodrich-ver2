{{-- Product page: Potato Shreds / Slices / Cubes. --}}
@extends('layouts.app')

@section('title', 'Potato Shreds / Slices / Cubes | GoodRich Cereals')
@section('meta_description', 'Goodrich dehydrated potato slices, dices and shreds — ready-to-cook potato solutions with controlled air-drying for consistent quality and rehydration performance.')

@push('styles')
<link href="https://cdn.jsdelivr.net/foundation/5.5.0/css/foundationn.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css" rel="stylesheet">
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen mobile_banner">
    <div class="text-center">
      <img src="{{ asset('images/Shreds-bg.jpeg') }}" style="width: 100%" class="img-fluid" />
      
    </div>
    <div class="inner_banner_content">
       <h1 class="banner-heading-title font-92 mb-3">Potato Shreds/Slices/Cubes</h1>
       <h3 class="banner-heading-title-1">Ready-to-Cook <br> potato solutions <br> for every recipe</h3>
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
      <div class="row">
        <div class="col-lg-9 col-md-12">
          <h3>Freshness AND Convenience in Every Cut with QUALITY TO BACK ON</h3>
        </div>
        <div class="col-lg-11 col-md-12">
          <p>Goodrich dehydrated potato slices, dices, and shreds are produced through a controlled air-drying process, designed to retain structure, appearance, and functionality after rehydration. To achieve consistent quality, only carefully selected potatoes are used, ensuring uniformity in size, color, and performance across applications.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="kmow_sect">
    <h3 class="cut-size-title m-0 p-0">KNOW ME BETTER</h3>
    <div class="know_wrap">
      <div class="container">
        <div class="step_wrap">
          <div class="step_bx">
            <div class="img_bx"><img src="{{ asset('images/step01.png') }}" /></div>
            <div class="cont_bx">
              <div class="step_no">01</div>
              <h3>HARVESTING <span>&amp; WASHING</span></h3>
            </div>
          </div>
          <div class="step_bx">
            <div class="img_bx"><img src="{{ asset('images/step02.png') }}" /></div>
            <div class="cont_bx">
              <div class="step_no">02</div>
              <h3>PEELING <br>&amp; CUTTING</h3>
            </div>
          </div>
          <div class="step_bx">
            <div class="img_bx"><img src="{{ asset('images/step03.png') }}" /></div>
            <div class="cont_bx">
              <div class="step_no">03</div>
              <h3>DRYING &amp; <br> QUALITY CHECK</h3>
            </div>
          </div>
          <div class="step_bx">
            <div class="img_bx"><img src="{{ asset('images/step04.jpg') }}" /></div>
            <div class="cont_bx">
              <div class="step_no">04</div>
              <h3>READY TO <br>DISPATCH</h3>
            </div>
          </div>
        </div>
      </div>
      <div class="step_know_text">
        <div class="container">
          <div class="row">
            <div class="col-lg-9 col-md-12 m-auto">
                 <p>The process begins with selection of suitable potatoes, followed by washing, peeling, 
and precision cutting into required shapes and sizes. The product is then cooked, 
gently dried, and packed under controlled conditions to ensure long shelf life, easy 
handling, and reliable rehydration performance.</p>
            </div>
      
        </div>
      </div>
    </div>
  </section>

  <section class="mt-5 shred_functionality_sect">
    <div class="container">
      <div class="position-relative mb-5" style="background-color: #F9F5F2; padding: 12px 18px;">
        <div class="col-lg-5 col-md-6">
          <div class="green sequel text-uppercase mb-4 font-22">FUNCTIONALITY</div>
          <div class="park-reg mb-5">These products are widely used across foodservice, retail, and industrial applications due to their shelf stability, reduced logistics cost, and ease of preparation. Goodrich offers flexible packaging solutions across retail, foodservice, and bulk formats.</div>
        </div>
        <div class="poha-abs">
          <img src="{{ asset('images/bulk-chips.png') }}" width="600" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>

  <section class="versatility_sect">
    <div class="container">
      <div class="row mb-3">
        <div class="col-lg-6 col-md-12">
          <h3 class="versatility_title">Different Cuts</h3>
          <h4 class="ing-section-title sequel text-uppercase green mt-2">Slices</h4>
          <p class="park-reg lg:mb-5">They are typically cut to around 3 mm thickness and are commonly used in applications such as au gratin, scalloped potatoes, casseroles, soups, and pizza toppings. They retain their structure after rehydration and perform well in baking applications with consistent browning.</p>
        </div>
        <div class="col-lg-6 col-md-12">
          <div class="img_bx">
            <img src="{{ asset('images/potato-group.png') }}" class="img-fluid" />
          </div>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col-lg-6 col-md-12">
          <img src="{{ asset('images/dices-bg.png') }}" class="img-fluid" />
        </div>
        <div class="col-lg-6 col-md-12">
          <h4 class="ing-section-title sequel text-uppercase green">DICES</h4>
          <p class="park-med mb-3">They are produced in standard sizes such as approximately 3 mm x 9.5 mm x 9.5 mm and are widely used in hash browns, soups, ready meals, and casseroles. They provide texture and visual appeal while maintaining shape during cooking.</p>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-6 col-md-12">
          <h4 class="ing-section-title sequel text-uppercase green">Shreds</h4>
          <p class="park-reg">Shreds also known as hash browns, are dehydrated shredded potatoes primarily used in foodservice and QSR applications. They rehydrate easily and deliver consistent browning and texture during frying or baking. Shreds can be supplied in both seasoned and unseasoned formats and are also used in casseroles and texture-enhancing applications.</p>
          <p class="park-reg">We offer a range of specifications and can support customized cuts and formats based on specific product and processing requirements.</p>
        </div>
        <div class="col-lg-6 col-md-12">
          <div class="img_bx">
            <img src="{{ asset('images/Shreds-g.png') }}" class="img-fluid" />
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="ingredient">
    <div class="container">
      <div class="ing-section-wrap">
        <div class="ing-block" id="pack_sizes">
          <h2 class="ing-section-title sequel text-uppercase">Pack Sizes / Palletization</h2>
          <div class="ing-table-wrap">
            <table class="ing-table park-reg" id="ingPackTable">
              <thead>
                <tr>
                  <th class="ing-th-label" data-col="0"></th>
                  <th class="ing-th" data-col="1">Flakes</th>
                  {{-- <th class="ing-th" data-col="2">Flour</th> --}}
                  <th class="ing-th" data-col="2">Granules</th>
                  <th class="ing-th col-active" data-col="3">Slice</th>
                  <th class="ing-th col-active" data-col="4">Dice</th>
                  <th class="ing-th col-active" data-col="5">Shred</th>
                </tr>
              </thead>
              <tbody>
                <tr class="ing-tr">
                  <td class="ing-td-row-label park-semibold" data-col="0">Retail</td>
                  <td class="ing-td" data-col="1">Pouch /<br>Carton</td>
                  {{-- <td class="ing-td" data-col="2">Pouch /<br>Carton</td> --}}
                  <td class="ing-td" data-col="2">Pouch /<br>Carton</td>
                  <td class="ing-td col-active" data-col="3">Pouch /<br>Carton</td>
                  <td class="ing-td col-active" data-col="4">Pouch /<br>Carton</td>
                  <td class="ing-td col-active" data-col="5">Pouch /<br>Carton</td>
                </tr>
                <tr class="ing-tr">
                  <td class="ing-td-row-label park-semibold" data-col="0">Foodservice</td>
                  <td class="ing-td" data-col="1">Pouch /<br>#10 Carton</td>
                  {{-- <td class="ing-td" data-col="2">Pouch,<br>Carton</td> --}}
                  <td class="ing-td" data-col="2">Pouch / #10 Can<br>/ FS Carton</td>
                  <td class="ing-td col-active" data-col="3">Pouch</td>
                  <td class="ing-td col-active" data-col="4">Pouch</td>
                  <td class="ing-td col-active" data-col="5">Pouch</td>
                </tr>
                <tr class="ing-tr ">
                  <td class="ing-td-row-label park-semibold" data-col="0">Bulk</td>
                  <td class="ing-td" data-col="1">Kraft Bag /<br>Jumbo Bag /<br>Tote / Railcar</td>
                  {{-- <td class="ing-td" data-col="2">Kraft Bag /<br>Jumbo Bag /<br>Tote / Railcar</td> --}}
                  <td class="ing-td" data-col="2">Kraft Bag /<br>Jumbo Bag /<br>Tote / Railcar</td>
                  <td class="ing-td col-active" data-col="3">Kraft Bag /<br>Jumbo Bag /<br>Tote</td>
                  <td class="ing-td col-active" data-col="4">Kraft Bag /<br>Jumbo Bag /<br>Tote</td>
                  <td class="ing-td col-active" data-col="5">Kraft Bag /<br>Jumbo Bag /<br>Tote</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="ing-bag-row">
            <img src="{{ asset('images/bag-h.png') }}" class="img-fluid" style="width: 460px">
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mb-5">
    <div class="container">
      <div class="sequel text-uppercase mb-4" style="font-size: clamp(1.3rem,3vw,2rem); color: #1a1a1a; letter-spacing:.04em;">Product Applications</div>
      <div class="accordion applications-accordion" id="applicationsAccordion">
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button app-btn" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
              <span class="app-title">Soups / Stews</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Rehydrates effectively in liquid systems, absorbing surrounding flavors while providing structure, texture, and visual appeal to the final dish.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
              <span class="app-title">Pet food</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Potato granules provide the ideal base for extruded and sheeted snack dough systems, delivering uniform texture, superior binding, and consistent expansion in fried and baked pellets, sticks, and chips.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingThree">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
              <span class="app-title">Food Storage / Back Packing</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Functions as an effective binder in meat products, veggie patties, and formed foods, improving cohesion without altering flavor or adding excessive starch.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingFour">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
              <span class="app-title">Frying/baking</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Blended into breading and coating mixes for poultry, seafood, and vegetables — adds crispiness, golden colour, and improved adhesion during frying or baking.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section style="background-color: #D8EFDF;">
    <div class="container">
      <div class="ing-section-wrap">
        <div class="ing-block ing-shelf-block">
          <h2 class="ing-section-title sequel text-uppercase">Shelf Life</h2>
          <div class="ing-shelf-grid">
            <div class="ing-shelf-card">
              <div class="ing-shelf-icon"><img src="{{ asset('images/calendar.png') }}" class="img-fluid" /></div>
              <p class="ing-shelf-desc park-reg">Average life of 18 months from the date of manufacture when stored in cool, dry conditions (&lt;30°C and &lt;65% humidity) in the original packaging.</p>
            </div>
            <div class="ing-shelf-card">
              <div class="ing-shelf-icon"><img src="{{ asset('images/month-extend.png') }}" class="img-fluid" /></div>
              <p class="ing-shelf-desc park-reg">Shelf life can be extended up to 24 months upon request, depending on product formulation and packaging configuration.</p>
            </div>
            <div class="ing-shelf-card">
              <div class="ing-shelf-icon"><img src="{{ asset('images/note.png') }}" class="img-fluid" /></div>
              <p class="ing-shelf-desc park-reg">Please refer to the specific product specification sheet, as ingredients and packaging formats may influence the final shelf life.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="ingredient" class="mt-5">
    <div class="container">
      <div class="ing-section-wrap">
        <div class="ing-block">
          <div class="ing-heading-row">
            <h2 class="ing-main-title sequel text-uppercase">Additives/Ingredients:</h2>
          </div>
          <div class="ing-cards-grid">
            <div class="ing-card">
              <div class="ing-card-icon"><img src="{{ asset('images/mono.png') }}" class="img-fluid" /></div>
              <div class="ing-card-title park-semibold">Mono &amp; Diglycerides</div>
              <p class="ing-card-desc park-reg">Used as an emulsifier, these help control stickiness by interacting with free starch during processing. They also improve drum-drying efficiency and contribute to a smoother, more consistent texture in the rehydrated product.</p>
            </div>
            <div class="ing-card">
              <div class="ing-card-icon"><img src="{{ asset('images/sodium-bisulfite.png') }}" class="img-fluid" /></div>
              <div class="ing-card-title park-semibold">Sodium Bisulfite</div>
              <p class="ing-card-desc park-reg">Used to protect against non-enzymatic browning, helping preserve the natural appearance by minimizing reactions between amino acids and reducing sugars during processing.</p>
            </div>
            <div class="ing-card">
              <div class="ing-card-icon"><img src="{{ asset('images/citric-acid.png') }}" class="img-fluid" /></div>
              <div class="ing-card-title park-semibold">Citric Acid</div>
              <p class="ing-card-desc park-reg">Supports color stability by binding metallic ions, further reducing the risk of discoloration and maintaining product consistency.</p>
            </div>
            <div class="ing-card">
              <div class="ing-card-icon"><img src="{{ asset('images/ascorbic-acid.png') }}" class="img-fluid" /></div>
              <div class="ing-card-title park-semibold">Ascorbic Acid &amp; Antioxidants</div>
              <p class="ing-card-desc park-reg">Act as natural antioxidant systems, helping to protect color, freshness, and overall product stability during processing and storage.</p>
            </div>
            <div class="ing-card">
              <div class="ing-card-icon"><img src="{{ asset('images/sodium-flavors.png') }}" class="img-fluid" /></div>
              <div class="ing-card-title park-semibold">Colors, Spices &amp; Flavors</div>
              <p class="ing-card-desc park-reg">Selected product variants may include added flavors (e.g., butter, garlic, cheese) and natural colors (e.g., turmeric-based) to meet specific foodservice and retail requirements.</p>
            </div>
            <div class="ing-card">
              <div class="ing-card-icon"><img src="{{ asset('images/sodium-acid.png') }}" class="img-fluid" /></div>
              <div class="ing-card-title park-semibold">Sodium Acid Pyrophosphate (SAPP)</div>
              <p class="ing-card-desc park-reg">Functions as a chelating agent, binding naturally occurring metallic ions to prevent oxidation. This helps maintain a stable and consistent product color.</p>
            </div>
          </div>
        </div>
        <div class="ing-explore-block">
          <h2 class="ing-explore-title sequel text-uppercase">Explore<br>More</h2>
          <div class="ing-explore-links">
            <a href="{{ route('products.show', 'potato-granules') }}" class="ing-explore-link sequel text-uppercase">Potato Granules</a>
            <a href="{{ route('products.show', 'potato-flour') }}" class="ing-explore-link sequel text-uppercase">Potato Flour</a>
            <a href="{{ route('products.show', 'frozen-cube-slices') }}" class="ing-explore-link sequel text-uppercase">Frozen Slices / Cubes</a>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

@push('scripts')
<script>
  document.querySelectorAll('.accordion-button').forEach(btn => {
    const updateIcon = () => {
      const icon = btn.querySelector('.acc-icon');
      if (icon) icon.textContent = btn.classList.contains('collapsed') ? '+' : '−';
    };
    btn.addEventListener('click', () => setTimeout(updateIcon, 10));
    updateIcon();
  });
</script>
@endpush

@endsection
