{{-- Main site layout (head, header, footer) used by all pages. --}}
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="@yield('meta_description', 'GoodRich Cereals - Global leaders in dehydrated potato flakes, granules and premium potato solutions.')">
  <title>@yield('title', 'GoodRich Cereals | Premium Potato Solutions')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  @stack('styles')
  @stack('head')
</head>

<body>
  <header @class(['inner-page-header' => $innerPageHeader ?? false])>
    <!-- Top bar -->
    <!-- <div class="top-bar">
      <div class="container container-fluid">
        <div class="d-flex flex-column flex-md-row justify-content-lg-start justify-content-center align-items-center park-med gap-2 gap-md-5 py-2">
          <div class="yellow">Email : <a href="mailto:info@goodrichworld.com" class="yellow">info@goodrichworld.com</a></div>
          <div>Call us : <a href="tel:+918059800945">+91-8059800945</a></div>
        </div>
      </div>
    </div> -->

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg main-nav animate-section" data-animate="fade-left">
      <div class="container container-fluid nv">
        <a class="navbar-brand p-0" href="{{ route('home') }}">
          <img src="{{ asset('images/logo.png') }}" alt="GoodRich Cereals" class="logo-img">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
          aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav ms-auto align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Our Story</a></li>
            <li class="nav-item products-nav-item">
              <a class="nav-link" href="{{ route('home') }}#products">Our Products</a>
              <div class="products-dropdown" aria-label="Our Products">
                <div class="product-dropdown-group">
                  <button class="product-dropdown-title" type="button">Dehydrated Potato</button>
                  <div class="product-dropdown-subgroup">
                    <a href="{{ route('products.show', 'potato-flakes') }}">Flakes</a>
                    <a href="{{ route('products.show', 'potato-granules') }}">Granules</a>
                    <a href="{{ route('products.show', 'potato-shred') }}">Diced / Cut / Cubes</a>
                    <a href="{{ route('products.show', 'instant-mashed-potato') }}">Instant Mashed Potato</a>
                  </div>
                </div>
                <div class="product-dropdown-group">
                  <button class="product-dropdown-title" type="button">Dehydrated Vegetables</button>
                  <div class="product-dropdown-subgroup">
                     <a href="{{ route('products.show', 'dehydrated-vegetables') }}">Dehydrated Vegetables</a>
                    <a href="{{ route('products.show', 'carrot') }}">Carrot</a>
                    <a href="{{ route('products.show', 'dehydrated-cabbage') }}">Cabbage</a>
                    <a href="{{ route('products.show', 'dehydrated-beans') }}">Beans</a>
                    <a href="{{ route('products.show', 'dehydrated-ginger') }}">Ginger</a>
                    <a href="{{ route('products.show', 'dehydrated-spinach') }}">Spinach</a>
                    <a href="{{ route('products.show', 'dehydrated-tomato') }}">Tomato</a>
                    <a href="{{ route('products.show', 'dehydrated-onion') }}">Onion</a>
                    <a href="{{ route('products.show', 'dehydrated-garlic') }}">Garlic</a>
                    <a href="{{ route('products.show', 'dehydrated-beetroot') }}">Beetroot</a>
                    <a href="{{ route('products.show', 'dehydrated-banana') }}">Banana</a>
                  </div>
                </div>
                <div class="product-dropdown-group">
                  <button class="product-dropdown-title" type="button">Frozen Potatoes Gourmet Series</button>
                  <div class="product-dropdown-subgroup">
                    <a href="{{ route('products.show', 'potato-stix') }}">Potato Bytes and Stix</a>
                    <a href="{{ route('products.show', 'frozen-specialities') }}">Specialities</a>
                    {{-- <a href="{{ route('products.show', 'frozen-cube-slices') }}">Diced / Cube</a>
                    <a href="{{ route('products.show', 'french-fries') }}">French Fries</a> --}}
                  </div>
                </div>
                 <div class="product-dropdown-group">
                  <button class="product-dropdown-title" type="button">Frozen Potatoes </button>
                  <div class="product-dropdown-subgroup">
                   <a href="{{ route('products.show', 'frozen-cube-slices') }}">Dice shreds slices</a>
                   <a href="{{ route('products.show', 'french-fries') }}">French Fries</a> 
                  </div>
                </div>
                <div class="product-dropdown-group">
                  <button class="product-dropdown-title" type="button">Frozen Vegetables</button>
                  <div class="product-dropdown-subgroup">
                    <a href="{{ route('products.show', 'frozen-vegetables') }}">View Frozen Vegetables</a>
                  </div>
                </div>
                <div class="product-dropdown-group">
                  <button class="product-dropdown-title" type="button">Pet Foods</button>
                  <div class="product-dropdown-subgroup">
                    <a href="{{ route('products.show', 'pet-food-ingredients') }}">Pet Food Ingredients</a>
                    <a href="{{ route('contact') }}">Talk to our team</a>
                  </div>
                </div>
              </div>
            </li>
            <li class="nav-item"><a class="nav-link" href="{{ route('manufacturing') }}">Manufacturing Excellence</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('exhibitions') }}">Exhibitions</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('blog') }}">Blogs</a></li>
            <li class="nav-item"><a class="nav-link btn-contact-nav ms-lg-2" href="{{ route('contact') }}">Contact</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  @yield('content')

  <!-- Footer -->
  <footer class="site-footer">
    <div class=" container-fluid text-center text-lg-start">
      <div class="col-lg-11 mx-lg-auto">
      <div class="row g-4 justify-content-start" >
        <div class="col-lg-3 col-md-12">
          <img src="{{ asset('images/logo-f.gif') }}" width="300" alt="GoodRich Cereals" class="footer-logo"> 
          {{-- <div class="video_bx">
            <video autoplay muted loop playsinline>
              <source src="{{ asset('images/videos/footer-logo.mp4') }}" type="video/mp4">
              Your browser does not support the video tag.
            </video>
          </div> --}}
        </div>
        <div class="col-lg-3 col-md-6 park-reg">
          <h5 class="park-semibold">Useful Links</h5>
          <ul>
            <li><a href="{{ route('home') }}#products">Our Products</a></li>
            <li><a href="{{ route('products.show', 'potato-flakes') }}">Potato Flakes</a></li>
            <li><a href="{{ route('products.show', 'potato-flour') }}">Potato Flours</a></li>
            <li><a href="{{ route('products.show', 'potato-granules') }}">Potato Granules</a></li>
            <li><a href="{{ route('products.show', 'frozen-cube-slices') }}">Air-Dried Potato Pieces</a></li>
            <li><a href="{{ route('exhibitions') }}">Exhibitions</a></li>
            <li><a href="{{ route('blog') }}">Blogs</a></li>
            <li><a href="#">Careers</a></li>
            <li><a href="#">Privacy Policy</a></li>
            <li><a href="{{ route('contact') }}">Contact Sales</a></li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 park-reg">
          <h5 class="park-semibold">Contact Details</h5>
          <ul>
            <li>GOODRICH CEREALS</li>
            <li><strong>PLANT ADDRESS</strong></li>
            <li>01, Meerut Road, Nagla, Karnal, Haryana, 132001</li>
            <li><a href="mailto:info@goodrichworld.com">info@goodrichworld.com</a></li>
            <li><a href="tel:+918059800945">+91-8059800945</a></li>
            <li><a href="tel:+919991466627">+91-9991466627</a></li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-6 park-reg">
          <h5 class="park-semibold">Our Offices</h5>
          <ul>
            <li>LONDON</li>
            <li>VIETNAM</li>
            <li>LATAM</li>
            <li>MELBOURNE</li>
            <li>AHMEDABAD</li>
          </ul>
        </div>
      </div>
      </div>
    </div>
    <div class="footer-bottom">
      <div class="container container-fluid park-reg">
        <div class="d-flex flex-wrap justify-content-between gap-2 col-lg-9 mx-lg-auto">
          <span>Rights Reserved By GoodRich Cereals</span>
          <span>Made by Devolv Studio</span>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>window.assetBase = '{{ asset('') }}';</script>
  <script src="{{ asset('js/script.js') }}"></script>
  @stack('scripts')
</body>

</html>
