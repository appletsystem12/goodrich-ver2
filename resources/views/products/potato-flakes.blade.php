{{-- Product page: Potato Flakes. --}}
@extends('layouts.app')

@section('title', 'Potato Flakes | GoodRich Cereals')
@section('meta_description', 'Goodrich Potato Flakes — premium dehydrated potato flakes for industrial food applications. Versatile, consistent, and application-specific grades.')

@push('styles')
<link href="https://cdn.jsdelivr.net/foundation/5.5.0/css/foundationn.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css" rel="stylesheet">
{{-- <link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" rel="stylesheet"> --}}
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen">
    <div class="text-center">
      <img src="{{ asset('images/potato-flakes-bg-n.png') }}" class="img-fluid d-none d-lg-block" />
      <img src="{{ asset('images/potato-flakes-bg-mob.png') }}" class="img-fluid d-lg-none" />
    </div>
    <div class="inner_banner_content">
      <h1 class="banner-heading-title font-92">Potato Flakes</h1>
      <h3 class="banner-heading-title-1  mt-3">Your inspiration to <br> Experiment with potato recipes</h3>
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
        <div class="col-lg-6 col-md-9 col-sm-12">
          <h3>INGREDIENT SOLUTIONS <br>DESIGNED TO DELIVER</h3>
          <h4>Goodrich Potato Flakes are designed to deliver consistent quality, and scalable performance across industrial food applications. Potato flakes are produced by cleaning, cooking, mashing, and drum-drying fresh potatoes into thin sheets, which are then processed into flakes. This enables extended shelf life, ease of handling, and wide application versatility.</h4>
          <p><b>At Goodrich, we go beyond standard flakes by offering application-specific grades tailored for texture, binding, hydration, and processing efficiency.</b></p>
        </div>
        <div class="col-lg-6 col-md-12">
          <div class="video_bx">
            <video autoplay muted loop playsinline>
              <source src="{{ asset('images/videos/potato-flakes-video.mp4') }}" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- <section class="mt-5 factorySLider_sect">
     <div id="carouselExamplefactory" class="factorySLider_wrapp owl-carousel owl-theme">
      <div class="item">
        <img src="{{ asset('images/factory-line-01.jpeg') }}" class="img-fluid" />
      </div>
       <div class="item">
        <img src="{{ asset('images/factory-line-02.jpeg') }}" class="img-fluid" />
      </div>
     </div>

  </section> --}}

  <section class="versatility_sect">
    <div class="container">
      <div class="row mb-5">
        <div class="col-lg-12  col-md-12">
          <h4 class="head-title">Performance</h4>
          <p class="subtitle-text lg:mb-5">Reducing sugar levels play a critical role in end-product performance, especially in high-temperature processes like frying and baking. Higher reducing sugars can lead to increased browning. At Goodrich, we manage this through selection of suitable potato varieties and controlled storage conditions, ensuring consistent color and performance across applications.</p>
        </div>
       
      </div>
      <div class="row">
        <div class="col-lg-7 col-md-12">
           <div class="img_bx">
          <img src="{{ asset('images/potato-burger.jpeg') }}" class="img-fluid" />
</div>
        </div>
        <div class="col-lg-5 col-md-12">
         <h4 class="head-title">Functionality</h4>
          <p class="subtitle-text mb-3" style="color:#332e2e;"><b>Potato flakes are widely used both as a finished product (instant mash) and as a functional ingredient across multiple food categories.</b></p>
          <p class="subtitle-text">Their versatility allows application across snack manufacturing, bakery, convenience foods, and industrial formulations, delivering consistency and efficiency in large-scale production.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="chips-abs-sect">
    <div class="row">
      <div class="col-lg-6 col-md-12">
        <h3 class="head-title">precision</h3>
        <p class="subtitle-text mb-4">For certain applications, particularly snack and extruded 
products, higher free starch and stronger potato flavor 
are desirable. This is achieved by carefully controlling 
the cooking process to partially gelatinize starch, 
resulting in flakes with enhanced binding properties and 
richer potato taste.</p>
        <div class="d-flex flex-column">
          <p style="color: #C19F2E;" class="sequel text-uppercase font-22">Gelatinize Starch</p>
          <p class="text-uppercase sequel font-16 m-0">More Binding properties</p>
          <div  class="mb-3"><img src="{{ asset('images/yellowish-line.png') }}" class="img-fluid" /></div>
          <p class="sequel font-16 m-0 ">RICHER POTATO TASTE</p>
          <div><img src="{{ asset('images/yellowish-line.png') }}" class="img-fluid" /></div>
        </div>
      </div>
      <div class="col-lg-6 col-md-12 p-0">
        <div class="chips-abs-img">
          <img src="{{ asset('images/combo-chips.png') }}" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>

  <section class="versatility_sect mb-0">
    <div class="container">
      <div class="Versatility_inner">
        <div class="Versatility_lft">
          <h4 class="head-title">Versatility</h4>
          <p class="subtitle-text mb-3">Depending on the end application, Goodrich potato flakes can be produced with specific functional characteristics using controlled processing parameters and permitted food grade additives such as emulsifiers, SAPP, citric acid, and sodium bisulfite. These help achieve desired attributes like color stability, texture, and processing performance. We also offer additive-free (clean label) flakes, aligned with evolving market preferences.</p>
        </div>
        <div class="Versatility_rgt">
          <img src="{{ asset('images/Versatility.jpeg') }}" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>

  <section class="position-relative rd_team_sect">
    <img src="{{ asset('images/grp-people.png') }}" class="img-fluid d-none d-lg-block" />
    <img src="{{ asset('images/grp-people-mob.png') }}" class="img-fluid d-lg-none" />
    <div class="rd_team_inner">
      <div class="park-reg ">Goodrich Cereals is backed by a strong technical R&D team with expertise in developing and customizing flavors such as Four Cheese, Butter, Garlic, Chives, and many more to meet diverse global requirements.</div>
    </div>
  </section>

  <section class="mt-5">
    <div class="container">
      <div class="ing-block" id="pack_sizes">
        <h2 class="ing-section-title sequel text-uppercase">Pack Sizes / Palletization</h2>
        <div class="ing-table-wrap">
          <table class="ing-table park-reg" id="ingPackTable">
            <thead>
              <tr>
                <th class="ing-th-label" data-col="0"></th>
                <th class="ing-th col-active" data-col="1">Flakes</th>
                {{-- <th class="ing-th" data-col="2">Flour</th> --}}
                <th class="ing-th" data-col="2">Granules</th>
                <th class="ing-th" data-col="3">Slice</th>
                <th class="ing-th" data-col="4">Dice</th>
                <th class="ing-th" data-col="5">Shred</th>
              </tr>
            </thead>
            <tbody>
              <tr class="ing-tr">
                <td class="ing-td-row-label park-semibold" data-col="0">Retail</td>
                <td class="ing-td col-active" data-col="1">Pouch /<br>Carton</td>
                <td class="ing-td" data-col="2">Pouch /<br>Carton</td>
                {{-- <td class="ing-td" data-col="3">Pouch /<br>Carton</td> --}}
                <td class="ing-td" data-col="3">Pouch /<br>Carton</td>
                <td class="ing-td" data-col="4">Pouch /<br>Carton</td>  
                <td class="ing-td" data-col="5">Pouch /<br>Carton</td>
             
              </tr>
              <tr class="ing-tr">
                <td class="ing-td-row-label park-semibold" data-col="0">Foodservice</td>
                <td class="ing-td col-active" data-col="1">Pouch /<br>#10 Carton</td>
                <td class="ing-td" data-col="2">Pouch,<br>Carton</td>
                {{-- <td class="ing-td" data-col="3">Pouch / #10 Can<br>/ FS Carton</td> --}}
                <td class="ing-td" data-col="3">Pouch</td>
                <td class="ing-td" data-col="4">Pouch</td>
                <td class="ing-td" data-col="5">Pouch</td>
               
              </tr>
              <tr class="ing-tr">
                <td class="ing-td-row-label park-semibold" data-col="0">Bulk</td>
                <td class="ing-td col-active" data-col="1">Kraft Bag /<br>Jumbo Bag /<br>Tote / Railcar</td>
                <td class="ing-td" data-col="2">Kraft Bag /<br>Jumbo Bag /<br>Tote / Railcar</td>
                {{-- <td class="ing-td" data-col="3">Kraft Bag /<br>Jumbo Bag /<br>Tote / Railcar</td> --}}
                <td class="ing-td" data-col="3">Kraft Bag /<br>Jumbo Bag /<br>Tote</td>
                <td class="ing-td" data-col="4">Kraft Bag /<br>Jumbo Bag /<br>Tote</td>
                <td class="ing-td" data-col="5">Kraft Bag /<br>Jumbo Bag /<br>Tote</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="ing-bag-row">
          <img src="{{ asset('images/potato-bags-n.png') }}" style="width: 460px" class="img-fluid">
        </div>
      </div>
    </div>
  </section>

  <section id="applications" class="pt-5 pb-5" style="background: #EEE8E5;">
    <div class="container">
      <div class="sequel text-uppercase mb-4" style="font-size: clamp(1.3rem,3vw,2rem); color: #1a1a1a; letter-spacing:.04em;">Product Applications</div>
      <div class="accordion applications-accordion" id="applicationsAccordion">
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button app-btn" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
              <span class="app-title">Potato Replacement</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Potato Flakes act as a reliable substitute for fresh or frozen potatoes, offering advantages in consistency, shelf stability, ease of handling, and reduced storage and logistics costs.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
              <span class="app-title">Snack Production</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Potato granules provide the ideal base for extruded and sheeted snack dough systems, delivering uniform texture, superior binding, and consistent expansion in fried and baked pellets, sticks, and chips.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingThree">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
              <span class="app-title">Binder</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Functions as an effective binder in meat products, veggie patties, and formed foods, improving cohesion without altering flavor or adding excessive starch.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingFour">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
              <span class="app-title">Breading</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Blended into breading and coating mixes for poultry, seafood, and vegetables — adds crispiness, golden colour, and improved adhesion during frying or baking.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingFive">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
              <span class="app-title">Enhancer [Color, Flavor and Texture]</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Naturally enhances colour, flavour and mouthfeel in soups, sauces, gravies, and ready meals — acting as a clean-label ingredient with no artificial additives.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingSix">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
              <span class="app-title">Extender</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Used to extend meat, vegetable, and bakery formulations, increasing yield and volume while maintaining product quality and reducing raw material costs.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingSeven">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
              <span class="app-title">Gluten-Free Formulation</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Naturally gluten-free, making them an ideal wheat-flour replacement in gluten-free breads, pastas, noodles, and snack formulations without compromising texture.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingEight">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
              <span class="app-title">Shelf Life Extender</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">The low moisture content of granules helps extend shelf life in blended or processed food products by reducing water activity and inhibiting microbial growth.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingNine">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
              <span class="app-title">Thickening Agent</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Provides controlled viscosity and body in soups, stews, sauces, and gravies — delivering a clean potato flavour while improving product consistency.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingTen">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
              <span class="app-title">Uniformity</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Consistent granule size and composition ensure batch-to-batch repeatability in industrial food manufacturing, reducing variability and improving process control.</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingEleven">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
              <span class="app-title">Yield Increase</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseEleven" class="accordion-collapse collapse" aria-labelledby="headingEleven" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">High water absorption (1:5 ratio) significantly increases yield when rehydrated, reducing the quantity of raw material required and lowering overall production costs.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section style="background: #D8EFDF;">
    <div class="container">
      <div class="ing-block ing-shelf-block">
        <h2 class="ing-section-title sequel text-uppercase mb-3">Shelf Life</h2>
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
  </section>

  <section class="mt-5">
    <div class="container">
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
    </div>
  </section>

  <section>
    <div class="container">
      <div class="ing-explore-block">
        <h2 class="ing-explore-title sequel text-uppercase">Explore<br>More</h2>
        <div class="ing-explore-links">
          <a href="{{ route('products.show', 'potato-granules') }}" class="ing-explore-link sequel text-uppercase">Potato Granules</a>
          <a href="{{ route('products.show', 'potato-shred') }}" class="ing-explore-link sequel text-uppercase">Diced / Cut / Cubes</a>
          <a href="{{ route('products.show', 'instant-mashed-potato') }}" class="ing-explore-link sequel text-uppercase">Instant Mashed Potato</a>
        </div>
      </div>
    </div>
  </section>

</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
  document.querySelectorAll('.accordion-button').forEach(btn => {
    const updateIcon = () => {
      const icon = btn.querySelector('.acc-icon');
      if (icon) icon.textContent = btn.classList.contains('collapsed') ? '+' : '−';
    };
    btn.addEventListener('click', () => setTimeout(updateIcon, 10));
    updateIcon();
  });
// $('#carouselExamplefactory').owlCarousel({
//     loop: true,
//     margin: 0,
//     items: 1,
//     nav: true,
//     dots: false,

//     autoplay: true,
//     autoplayTimeout: 5000,  // 5 seconds between slides
//     autoplaySpeed: 2500,    // Slow transition
//     smartSpeed: 2500,       // Smooth slide speed

//     autoplayHoverPause: true,
//     autoWidth: false,
//     slideTransition: 'linear'
// });
</script>
@endpush

@endsection
