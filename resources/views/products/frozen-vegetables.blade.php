{{-- Product page: Frozen Vegetables. --}}
@extends('layouts.app')

@section('title', 'Frozen Vegetables | GoodRich Cereals')
@section('meta_description', 'Premium IQF frozen vegetables from GoodRich Cereals — spinach, peppers, broccoli, peas, sweet corn, carrot, mix vegetables, green beans, and cauliflower.')


@section('content')
<div style="overflow-x:hidden">
   <section class="inner_banner_Frozen">
    <div class="text-center">
       <img src="{{ asset('images/frozen-banner-bg.png') }}" class="img-fluid d-none d-lg-block" />
      <img src="{{ asset('images/frozen-banner-bg-mob.png') }}" class="img-fluid d-lg-none" />
    </div>
    <div class="inner_banner_content">
      <h1 class="banner-heading-title mb-3 font-92">Frozen Vegetables  </h1>
       <h3 class="banner-heading-title-1">EXCEPTIONAL FROZEN <br>VEGETABLES FOR<br>EVERY MEAL</h3>
    </div>
  </section>

  <section class="frozen-prem-sect">
    <div class="frozen-prem-inner position-relative" style="margin-top: -4%;">
      <img src="{{ asset('images/frz-green-bg.png') }}" class="img-fluid"   style="width: 100%;"/>
      <div class="prem-abs">
        <h3 class="sequel text-uppercase font-1">Premium Frozen Vegetables.<br>Trusted Quality.</h3>
        <div class="mt-2 container">
          <div class="col-lg-10 col-md-12 mx-auto">
          <p class="park-reg mb-3">At Goodrich Cereals, we deliver premium IQF Frozen Vegetables that retain their natural freshness, taste, 
texture, and nutritional value. Processed using advanced freezing technology and packed under strict quality 
standards, our products are trusted by food manufacturers, foodservice operators, and retail partners alike.</p>
          <p class="park-reg">From farm selection to final packaging, we ensure consistency, convenience, and
            dependable quality in every pack helping our customers serve better products while reducing
            preparation time and wastage.</p>
        </div>
        </div>
      </div>
    </div>
  </section>

  <section class="container mt-5 mb-5">
    <div class="row">

      @php
      $veggies = [
        ['img' => 'spinach-round.png', 'title' => 'SPINACH', 'color' => 'orange',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Spinach is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Spinach', 'activeMonths' => ['Feb', 'Sep', 'Oct', 'Nov']],
        ['img' => 'capsicum-round.png', 'title' => 'RED, YELLOW &amp; GREEN PEPPER', 'color' => 'orange',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Red, Yellow &amp; Green Pepper is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Red, Yellow &amp; Green Pepper', 'activeMonths' => ['Jan', 'Feb', 'Mar','Sep', 'Oct', 'Nov']],
        ['img' => 'brocoli-round.png', 'title' => 'BROCCOLI', 'color' => 'orange',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Broccoli is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Broccoli', 'activeMonths' => ['Aug', 'Sep']],
        ['img' => 'peas-round.png', 'title' => 'GREEN PEAS', 'color' => 'lightGreen',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Green Peas are sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Green peas', 'activeMonths' => ['Oct', 'Nov']],
        ['img' => 'corn-round.png', 'title' => 'SWEET CORN', 'color' => 'lightGreen',
          'pkgA' => ['1 kg','500 gm'], 'pkgB' => ['30 kg','30 kg'],
          'desc' => 'Goodrich Sweet Corn is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Sweet Corn', 'activeMonths' => ['Jun', 'Jul', 'Oct', 'Nov']],
        ['img' => 'carrot-round.png', 'title' => 'CARROT', 'color' => 'lightGreen',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Carrot is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Carrot', 'activeMonths' => ['Aug', 'Sep', 'Oct', 'Nov']],
           ['img' => 'mix-veg-round.png', 'title' => 'MIX VEGETABLES', 'color' => 'darkGreen',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Mix Vegetables is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Mix Vegetables', 'activeMonths' => ['Jan', 'Feb', 'Mar','Sep', 'Oct', 'Nov']],
        ['img' => 'beans-round.png', 'title' => 'GREEN BEANS', 'color' => 'darkGreen',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Green Beans is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Green Beans', 'activeMonths' => ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep']],
        ['img' => 'cauli-round.png', 'title' => 'CAULIFLOWER', 'color' => 'darkGreen',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Cauliflower is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Cauliflower', 'activeMonths' => ['Jun', 'Oct']],
      
      ];
      $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      @endphp

      @foreach($veggies as $veg)
      <div class="col-lg-4 col-md-6 mt-3">
        <div class="veg-card">
          <div class="veg-card-top {{ $veg['color'] }}">
            <img src="{{ asset('images/' . $veg['img']) }}" class="veg-img" alt="{{ $veg['title'] }}">
          </div>
          <div class="veg-card-bottom">
            <h3 class="bebas text-center veg-title">{!! $veg['title'] !!}</h3>
            {{-- <table class="veg-table">
              <tbody>
                <tr>
                  <td>Primary Pkg</td>
                  @foreach($veg['pkgA'] as $p)<td>{{ $p }}</td>@endforeach
                </tr>
                <tr>
                  <td>Secondary Pkg</td>
                  @foreach($veg['pkgB'] as $p)<td>{{ $p }}</td>@endforeach
                </tr>
              </tbody>
            </table> --}}
            <div class="carrot_calender_list" aria-label="Availability months for {{ strip_tags($veg['title']) }}">
              @foreach($months as $month)
              <button type="button" class="calender_name {{ in_array($month, $veg['activeMonths'], true) ? 'active' : '' }}"
                aria-pressed="{{ in_array($month, $veg['activeMonths'], true) ? 'true' : 'false' }}"
                aria-label="Toggle {{ $month }} availability for {{ strip_tags($veg['title']) }}">
                {{ $month }}
              </button>
              @endforeach
            </div>
            <div class="text-center">
              <button type="button" class="btn btn-green veg-details-toggle" aria-expanded="false">
                Know More &rarr;
              </button>
            </div>
            <div class="veg-extra-text d-none mt-4">
              <p>{!! $veg['desc'] !!} Each piece is frozen separately to lock in freshness, flavor, and
                nutritional value.</p>
              <p>Processed under stringent quality standards, our products deliver a farm-fresh taste with the
                convenience of year-round availability. Rich in fiber, vitamins, and plant protein, they are
                ideal for retail, foodservice, and food manufacturing applications.</p>
              <p><strong>Ingredient :</strong> {!! $veg['ingredient'] !!}</p>
              <p><strong>Shelf Life :</strong> 2 months from the date of mfg.<br>
                <span class="ps-5">(If kept at -18°C or below).</span>
              </p>
              <p><strong>Packing :</strong> As per customer's requirement, in food grade packing material.</p>
              <p><strong>Shelf Life :</strong> 24 months from the date of mfg.</p>
              <p><strong>Storage :</strong> At -18°C or below.</p>
              <p><strong>Delivery :</strong> In a refrigerated container. The delivery vehicle must be in a
                clean &amp; well-maintained condition.</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach

    </div>
     <!-- <div class="row mt-3">
      @php
      $veggies = [
        ['img' => 'mix-veg-round.png', 'title' => 'MIX VEGETABLES', 'color' => 'darkGreen',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Mix Vegetables is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Mix Vegetables'],
        ['img' => 'beans-round.png', 'title' => 'GREEN BEANS', 'color' => 'darkGreen',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Green Beans is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Green Beans'],
        ['img' => 'cauli-round.png', 'title' => 'CAULIFLOWER', 'color' => 'darkGreen',
          'pkgA' => ['5 kg','1 kg','500 gm'], 'pkgB' => ['30 kg','10 kg','10 kg'],
          'desc' => 'Goodrich Cauliflower is sourced from premium farms and harvested at the perfect stage of maturity to preserve their natural sweetness, vibrant color, and tender texture.',
          'ingredient' => 'Cauliflower'],
      ];
      @endphp
     
      @foreach($veggies as $veg)
      <div class="col-lg-4 col-md-6">
        <div class="veg-card">
          <div class="veg-card-top {{ $veg['color'] }}">
            <img src="{{ asset('images/' . $veg['img']) }}" class="veg-img" alt="{{ $veg['title'] }}">
          </div>
          <div class="veg-card-bottom">
            <h3 class="bebas text-center veg-title">{!! $veg['title'] !!}</h3>
            <table class="veg-table">
              <tbody>
                <tr>
                  <td>Primary Pkg</td>
                  @foreach($veg['pkgA'] as $p)<td>{{ $p }}</td>@endforeach
                </tr>
                <tr>
                  <td>Secondary Pkg</td>
                  @foreach($veg['pkgB'] as $p)<td>{{ $p }}</td>@endforeach
                </tr>
              </tbody>
            </table> 
       
            <div class="text-center">
              <button class="btn btn-green">Know More &rarr;</button>
            </div>
            <div class="veg-extra-text d-none mt-4">
              <p>{!! $veg['desc'] !!} Each piece is frozen separately to lock in freshness, flavor, and
                nutritional value.</p>
              <p>Processed under stringent quality standards, our products deliver a farm-fresh taste with the
                convenience of year-round availability. Rich in fiber, vitamins, and plant protein, they are
                ideal for retail, foodservice, and food manufacturing applications.</p>
              <p><strong>Ingredient :</strong> {!! $veg['ingredient'] !!}</p>
              <p><strong>Shelf Life :</strong> 2 months from the date of mfg.<br>
                <span class="ps-5">(If kept at -18°C or below).</span>
              </p>
              <p><strong>Packing :</strong> As per customer's requirement, in food grade packing material.</p>
              <p><strong>Shelf Life :</strong> 24 months from the date of mfg.</p>
              <p><strong>Storage :</strong> At -18°C or below.</p>
              <p><strong>Delivery :</strong> In a refrigerated container. The delivery vehicle must be in a
                clean &amp; well-maintained condition.</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach

    </div> -->
  </section>
</div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.veg-card').forEach((card) => {
    card.querySelectorAll('.calender_name').forEach((monthButton) => {
      monthButton.addEventListener('click', () => {
        const isActive = monthButton.classList.toggle('active');
        monthButton.setAttribute('aria-pressed', String(isActive));
      });
    });

    const detailsButton = card.querySelector('.veg-details-toggle');
    const details = card.querySelector('.veg-extra-text');

    if (detailsButton && details) {
      detailsButton.addEventListener('click', () => {
        const isExpanded = detailsButton.getAttribute('aria-expanded') !== 'true';
        detailsButton.setAttribute('aria-expanded', String(isExpanded));
        details.classList.toggle('d-none', !isExpanded);
        detailsButton.innerHTML = isExpanded ? 'Know Less &larr;' : 'Know More &rarr;';
      });
    }
  });
</script>
@endpush

