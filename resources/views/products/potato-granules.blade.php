{{-- Product page: Potato Granules. --}}
@extends('layouts.app')

@section('title', 'Potato Granules | GoodRich Cereals')
@section('meta_description', 'Goodrich Potato Granules — versatile solutions for food innovation with lower free starch and superior handling characteristics.')

@push('styles')
<link href="https://cdn.jsdelivr.net/foundation/5.5.0/css/foundationn.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.css" rel="stylesheet">
@endpush

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen">
    <div class="text-center">
      <img src="{{ asset('images/granules-bg-n.jpg') }}"   style="width: 100%" class="img-fluid" />
    </div>
    <div class="inner_banner_content">
       <h1 class="banner-heading-title mb-3 font-92">Potato Granules</h1>
      <h3 class="banner-heading-title-1">Versatile Solutions for <br> Food Innovation</h3>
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
        <div class="col-lg-7 col-md-12">
          <h3>THE RIGHT TEXTURE FOR SNACKS.  <br>
             THE RIGHT CONSISTENCY FOR INSTANT MASH.</h3>
          <p>Goodrich Potato Granules are produced through a specialized granulation process followed by controlled air drying, designed to preserve the integrity of whole potato cells. This differentiates them from drum-dried flakes and flour, resulting in a product with lower free starch, reduced stickiness, and superior handling characteristics.</p>
        </div>
        <div class="col-lg-5 col-md-12">
        <div class="video_bx">
            <video autoplay muted loop playsinline>
              <source src="{{ asset('images/videos/potato-granules-video.mp4') }}" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mt-5">
    <div class="container">
      <div class="d-lg-flex gap-5 justify-content-between">
        <div class="col">
          <h3 class="sequel text-uppercase text-left green m-0 p-0 mb-3 font-1">functionality</h3>
          <p class="park-med mb-3">Potato flour is available in different specifications, primarily categorized into two main types based on particle size.</p>
          <div class="mb-3"><img src="{{ asset('images/granular-flour.png') }}" class="img-fluid" /></div>
          <h3 class="park-light text-left black m-0 p-0 font-22">GRANULAR FLOUR</h3>
          <p class="park-reg font-20 mb-3">40 mesh (approximately 420 micron)</p>
          <p class="park-reg tt">The selection depends on the intended application and processing requirements. Granular flour typically passes through a 40 mesh (approximately 420 micron) screen. Due to its relatively larger particle size, it retains more intact potato cells and exhibits moderate free starch with controlled functionality.</p>
        </div>
        <div class="col mt-5 mt-lg-0">
          <div class="d-flex gap-2 mb-3">
            <div><img src="{{ asset('images/digit.png') }}" class="img-fluid" /></div>
            <div>
              <h3 class="sequel green text-left m-0 p-0 font-22">MAIN TYPES BASED ON</h3>
              <p class="sequel mb-3 font-1">PARTICLE SIZE</p>
            </div>
          </div>
          <div class="mb-3"><img src="{{ asset('images/fine-flour.png') }}" class="img-fluid" /></div>
          <h3 class="park-light text-left black m-0 p-0 font-22">FINE FLOUR</h3>
          <p class="park-reg font-20 mb-3">80 mesh (approximately 177 micron)</p>
          <p class="park-reg tt">Fine flour typically passes through an 80 mesh (approximately 177 micron) screen. This finer grade offers better dispersion and uniform mixing, making it suitable for dry premixes and applications requiring consistency.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="mt-5 ing-section-wrap">
    <div class="container">
      <div class="ing-block" id="pack_sizes">
        <h2 class="cut-size-title mb-0">Pack Sizes / Palletization</h2>
        <div class="ing-table-wrap">
          <table class="ing-table park-reg" id="ingPackTable">
            <thead>
              <tr>
                <th class="ing-th-label" data-col="0"></th>
                <th class="ing-th" data-col="1">Flakes</th>
                {{-- <th class="ing-th" data-col="2">Flour</th> --}}
                <th class="ing-th col-active" data-col="2">Granules</th>
                <th class="ing-th" data-col="3">Slice</th>
                <th class="ing-th" data-col="4">Dice</th>
                <th class="ing-th" data-col="5">Shred</th>
              </tr>
            </thead>
            <tbody>
              <tr class="ing-tr">
                <td class="ing-td-row-label park-semibold" data-col="0">Retail</td>
                <td class="ing-td" data-col="1">Pouch /<br>Carton</td>
                {{-- <td class="ing-td" data-col="2">Pouch /<br>Carton</td> --}}
                <td class="ing-td col-active" data-col="2">Pouch /<br>Carton</td>
                <td class="ing-td" data-col="3">Pouch /<br>Carton</td>
                <td class="ing-td" data-col="4">Pouch /<br>Carton</td>
                <td class="ing-td" data-col="5">Pouch /<br>Carton</td>
              </tr>
              <tr class="ing-tr">
                <td class="ing-td-row-label park-semibold" data-col="0">Foodservice</td>
                <td class="ing-td" data-col="1">Pouch /<br>#10 Carton</td>
                {{-- <td class="ing-td" data-col="2">Pouch,<br>Carton</td> --}}
                <td class="ing-td col-active" data-col="2">Pouch / #10 Can<br>/ FS Carton</td>
                <td class="ing-td" data-col="3">Pouch</td>
                <td class="ing-td" data-col="4">Pouch</td>
                <td class="ing-td" data-col="5">Pouch</td>
              </tr>
              <tr class="ing-tr">
                <td class="ing-td-row-label park-semibold" data-col="0">Bulk</td>
                <td class="ing-td" data-col="1">Kraft Bag /<br>Jumbo Bag /<br>Tote / Railcar</td>
                {{-- <td class="ing-td" data-col="2">Kraft Bag /<br>Jumbo Bag /<br>Tote / Railcar</td> --}}
                <td class="ing-td col-active" data-col="2">Kraft Bag /<br>Jumbo Bag /<br>Tote / Railcar</td>
                <td class="ing-td" data-col="3">Kraft Bag /<br>Jumbo Bag /<br>Tote</td>
                <td class="ing-td" data-col="4">Kraft Bag /<br>Jumbo Bag /<br>Tote</td>
                <td class="ing-td" data-col="5">Kraft Bag /<br>Jumbo Bag /<br>Tote</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="ing-bag-row">
          <img src="{{ asset('images/bag-h.png') }}"  style="width: 460px" class="img-fluid">
        </div>
      </div>
    </div>
  </section>

  <section id="applications" class="pd-set" style="background: #EEE8E5;">
    <div class="container">
      <div class="sequel text-uppercase mb-4" style="font-size: clamp(1.3rem,3vw,2rem); color: #1a1a1a; letter-spacing:.04em;">Product Applications</div>
      <div class="accordion applications-accordion" id="applicationsAccordion">
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button app-btn" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
              <span class="app-title">Instant Mashed Potato</span><span class="app-icon"></span>
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#applicationsAccordion">
            <div class="accordion-body app-body">Superior consistency; fluffy texture; increases yield compared to flakes (1 lbs. granules = 5 lbs. fresh); easier to mix &amp; work with (low viscosity and less gelling)</div>
          </div>
        </div>
        <div class="accordion-item app-item">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button app-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
              <span class="app-title">Snack &amp; Pellet Manufacturing</span><span class="app-icon"></span>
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
            <a href="{{ route('products.show', 'potato-flakes') }}" class="ing-explore-link sequel text-uppercase">Potato Flakes</a>
            <a href="{{ route('products.show', 'potato-shred') }}" class="ing-explore-link sequel text-uppercase">Slice / Dice/Shreds</a>
          <a href="{{ route('products.show', 'instant-mashed-potato') }}" class="ing-explore-link sequel text-uppercase">Instant Mashed Potato</a>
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
