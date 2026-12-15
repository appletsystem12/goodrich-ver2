{{-- Product page: Frozen Specialities. --}}
@extends('layouts.app')

@section('title', 'Frozen Specialities | GoodRich Cereals')

@section('content')
<div style="overflow-x:hidden">

  <section class="inner_banner_Frozen">
    <div class="text-center">
      <img src="{{ asset('images/frozen-spec-bg.png') }}" class="img-fluid d-none d-lg-block" />
      <img src="{{ asset('images/frozen-spec-bg-mob.png') }}" class="img-fluid d-lg-none" />
    </div>
    <div class="inner_banner_content">
      <h1 class="banner-heading-title mb-3 font-92">Frozen Specialities</h1>
       <h3 class="banner-heading-title-1">Beyond Fries.<br> beyond expectations.</h3>
    </div>
  </section>

  <section>
    <div class="container">
      <div class="frozen_list_wrapp">
        <div class="frozen_list_tab">
          <a href="#">Dehydrated Potato</a>
          <a href="#">Dehydrated Vegetables</a>
          <a href="#">Frozen Potatoes</a>
          <a href="#">Frozen Vegetables</a>
        </div>
      </div>
    </div>
  </section>

  <section class="frozen_Specialities_sect">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 col-md-12">
          <h3>Welcome to the World of Goodrich Potato Specialities.</h3>
          <p>Today's consumers want more than just side portions. They want crunch, flavour, excitement,
            convenience, and products worth coming back for.</p>
          <p>Our Potato Specialities range is built exactly for that. From crispy appetisers and premium
            snackables to globally loved comfort foods, Goodrich brings together innovation, consistency,
            and indulgence across a versatile range of frozen potato specialities designed for modern
            retail, QSR, foodservice, and private label brands.</p>
        </div>
        <div class="col-lg-3 col-md-12">
          <img src="{{ asset('images/yummy-frozen.png') }}" class="img-fluid" />
        </div>
      </div>
    </div>
  </section>

  <section class="CraftedCravings_sect">
    <div class="container">
      <h3 class="cut-size-title p-0 m-0 mb-2">Crafted for Cravings</h3>
      <p class="text-center mb-5">Every product in our speciality range is developed to deliver:</p>
      <div class="CraftedCravings_wrap">
        <div class="CraftedCravings_list">
          <div class="CraftedCravings_item">
            <img src="{{ asset('images/exp-crisp.png') }}" class="img-fluid" />
            <h4>Exceptional<br>Crispiness</h4>
          </div>
          <div class="CraftedCravings_item">
            <img src="{{ asset('images/uniform-appear.png') }}" class="img-fluid" />
            <h4>Uniform <br>appearance</h4>
          </div>
          <div class="CraftedCravings_item">
            <img src="{{ asset('images/fast-preperation.png') }}" class="img-fluid" />
            <h4>Fast and convenient <br>preparation</h4>
          </div>
          <div class="CraftedCravings_item">
            <img src="{{ asset('images/exc-holding.png') }}" class="img-fluid" />
            <h4>Excellent holding <br>performance</h4>
          </div>
          <div class="CraftedCravings_item">
            <img src="{{ asset('images/strong-flavor.png') }}" class="img-fluid" />
            <h4>Strong <br>flavour delivery</h4>
          </div>
        </div>
      </div>
      <p>Whether served as a side, sharing snack, appetiser, or centre-plate item — our products are
        designed to stand out.</p>
    </div>
  </section>

  <section class="Specialities_rang_sect">
    <div class="container">
      <h4 class="cut-size-title">Our Potato Specialities Range</h4>
      <div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner shadow-sm rounded-4">
          <div class="carousel-item active">
            <div class="slide-card">
              <div class="slide-img-container">
                <img src="{{ asset('images/potato-noisettes.png') }}" alt="Potato Noisettes">
              </div>
              <div class="slide-content">
                <h2>Potato Noisettes</h2>
                <p>Golden, crispy potato balls with a soft and creamy centre. Elegant in appearance and
                  loved across global cuisines, Potato Noisettes bring a premium touch to menus and
                  snack platters.</p>
              </div>
              <div class="slide-img-rgt">
                <img src="{{ asset('images/Classic-French.png') }}" alt="French Fries">
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="slide-card">
              <div class="slide-img-container">
                <img src="{{ asset('images/Classic-French.png') }}" alt="French Fries">
              </div>
              <div class="slide-content">
                <h2>Classic French Fries</h2>
                <p>Perfectly golden and crispy on the outside, fluffy on the inside. Our classic french
                  fries are a timeless favorite, sprinkled with just the right amount of sea salt to
                  enhance their natural potato flavor.</p>
              </div>
               <div class="slide-img-rgt">
                <img src="{{ asset('images/s-01.png') }}" alt="French Fries">
              </div>
            </div>
          </div>

            <div class="carousel-item">
            <div class="slide-card">
              <div class="slide-img-container">
                <img src="{{ asset('images/s-01.png') }}" alt="Tater Tots">
              </div>
              <div class="slide-content">
                <h2>Tater Tots</h2>
                <p>Bite-sized potato delights with a crispy golden exterior and fluffy centre. Perfect for appetisers, side dishes and quick-service menus.</p>
              </div>
               <div class="slide-img-rgt">
                <img src="{{ asset('images/s-02.png') }}" alt="French Fries">
              </div>
            </div>
          </div>

            <div class="carousel-item">
            <div class="slide-card">
              <div class="slide-img-container">
                <img src="{{ asset('images/s-02.png') }}" alt="Oval Hash Brown">
              </div>
              <div class="slide-content">
                <h2>Oval Hash Brown</h2>
                <p>Shredded potato patties with a satisfying crunch and tender interior. Ideal for breakfast platters, sandwiches and snacks.</p>
              </div>
               <div class="slide-img-rgt">
                <img src="{{ asset('images/s-03.png') }}" alt="French Fries">
              </div>
            </div>
          </div>

            <div class="carousel-item">
            <div class="slide-card">
              <div class="slide-img-container">
                <img src="{{ asset('images/s-03.png') }}" alt="Rectangle Hash Brown">
              </div>
              <div class="slide-content">
                <h2>Rectangle Hash Brown</h2>
                <p>Uniformly shaped potato patties with a crispy golden finish. Perfect for breakfast combinations, burgers and foodservice applications.</p>
              </div>
               <div class="slide-img-rgt">
                <img src="{{ asset('images/s-04.png') }}" alt="French Fries">
              </div>
            </div>
          </div>

            <div class="carousel-item">
            <div class="slide-card">
              <div class="slide-img-container">
                <img src="{{ asset('images/s-04.png') }}" alt="Triangle Hash Brown">
              </div>
              <div class="slide-content">
                <h2>Triangle Hash Brown</h2>
                <p>Distinctively shaped hash browns with a crunchy exterior and soft potato centre, offering excellent presentation and versatile serving options.</p>
              </div>
               <div class="slide-img-rgt">
                <img src="{{ asset('images/s-05.png') }}" alt="Triangle Hash Brown">
              </div>
            </div>
          </div>

            <div class="carousel-item">
            <div class="slide-card">
              <div class="slide-img-container">
                <img src="{{ asset('images/s-05.png') }}" alt="Vegetable Stix">
              </div>
              <div class="slide-content">
                <h2>Vegetable Stix</h2>
                <p>A delicious blend of vegetables shaped into crispy, convenient sticks. Ideal for appetisers, party snacks and vegetarian menus.</p>
              </div>
               <div class="slide-img-rgt">
                <img src="{{ asset('images/s-06.png') }}" alt="French Fries">
              </div>
            </div>
          </div>
           <div class="carousel-item">
            <div class="slide-card">
              <div class="slide-img-container">
                <img src="{{ asset('images/s-06.png') }}" alt="Onion Rings">
              </div>
              <div class="slide-content">
                <h2>Onion Rings</h2>
                <p>Golden, crunchy onion rings with a naturally sweet onion flavour. An excellent accompaniment to burgers, snack platters and appetisers.</p>
              </div>
               <div class="slide-img-rgt">
                <img src="{{ asset('images/potato-noisettes.png') }}" alt="Potato Noisettes">
              </div>
            </div>
          </div>




        </div>
        <div class="custom-carousel-control carousel-control-prev">
          <img src="{{ asset('images/previous.png') }}" width="30" alt="Back">
        </div>
        <div class="custom-carousel-control carousel-control-next">
          <img src="{{ asset('images/next.png') }}" width="30" alt="Next">
        </div>
      </div>
    </div>
  </section>

  <section style="background: #F2F2F2;" class="pd-set">
    <div class="col-lg-11 mx-lg-auto mx-3">
      <div class="ing-block ing-shelf-block">
        <div>
          <h4 class="cut-size-title text-left">Designed for Modern Menus</h4>
          <div class="park-reg mb-5">Our speciality range is created for businesses looking to:</div>
        </div>
        <div class="ing-shelf-grid">
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-a.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Increase menu<br>excitement</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-b.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Improve consumer<br>engagement</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-c.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Launch differentiated<br>snack offerings</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-d.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Build stronger private<br>label portfolios</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-e.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Expand premium<br>frozen categories</p>
          </div>
          <div class="ing-shelf-card">
            <div class="ing-shelf-icon"><img src="{{ asset('images/key-f.png') }}" class="img-fluid" /></div>
            <p class="ing-shelf-desc park-reg">Suitable for<br>foodservice and retail<br>applications</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="position-relative mb-5 mb-lg-0">
    <div>
      <img src="{{ asset('images/innovation-banner.png') }}" class="img-fluid d-none d-lg-block" />
      <img src="{{ asset('images/innovation-banner-mob.png') }}" class="img-fluid d-lg-none" />
    </div>
    <div class="inv-abs">
      <h4 class="bill prt green lh-1">Innovation</h4>
      <h5 class="sequel font-20 text-uppercase mb-2">You Can Taste</h5>
      <p class="park-reg tt">At Goodrich, we combine potato expertise with evolving global flavour trends
        to create products consumers instantly connect with. From comfort classics to bold flavour
        innovations, our Potato Specialities range helps brands move beyond ordinary frozen foods and
        into memorable food experiences.</p>
    </div>
  </section>

  <section class="pd-set">
    <div class="container">
      <h3 class="cut-size-title">Explore more</h3>
      <div class="row">
        <div class="col-lg-6 col-md-12 mb-3">
          <div class="expoler_card">
              <img src="{{ asset('images/cheese-ball.png') }}" class="img-fluid" />
                <div class="expoler_content">
                   <h4>Frozen <br> Noisettes </h4>
                   <a href="/products/frozen-specialities" class="btn_exp">KNOW MORE</a>
</div>
           </div>
        </div>
        <div class="col-lg-6 col-md-12 mb-3">
           <div class="expoler_card">
          <img src="{{ asset('images/Potato-Slices-product.jpeg') }}" class="img-fluid" />
          <div class="expoler_content">
         <h4>FROZEN French Fries </h4>
            <a href="/products/frozen-specialities" class="btn_exp">KNOW MORE</a>
</div>
</div>
        </div>
      </div>
    </div>
  </section>

</div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const prevBtn = document.querySelector('#productCarousel .carousel-control-prev');
    const nextBtn = document.querySelector('#productCarousel .carousel-control-next');
    const carousel = new bootstrap.Carousel(document.getElementById('productCarousel'));
    if (prevBtn) prevBtn.addEventListener('click', () => carousel.prev());
    if (nextBtn) nextBtn.addEventListener('click', () => carousel.next());
  });
</script>
@endpush
