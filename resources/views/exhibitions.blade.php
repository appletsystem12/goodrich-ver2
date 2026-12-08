{{-- Exhibitions page. --}}
@extends('layouts.app')

@section('title', 'Exhibitions | GoodRich Cereals')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" rel="stylesheet">
<style>
  /* Exhibition photos come in mixed sizes/orientations; show them all in the same frame. */
  .gallery-slider .flavour-slide img {
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: cover;
  }
</style>
@endpush

@section('content')
<div style="overflow-x:hidden">
  <section class="position-relative">
    <div class="text-center">
      <img src="{{ asset('images/meeting-market-banner.png') }}" class="img-fluid" />
    </div>
    <div class="pg-centered font-1">
      <h1 class="text-uppercase sequel text-white">Meeting Markets<br>Worldwide</h1>
    </div>
    <div class="move-strings">
      <div class="marquee-container">
        <svg width="100%" height="25rem" viewBox="0 0 1000 200">
          <defs>
            <path id="text-path" d="M -50 150 Q 200 30, 600 100 Q 800 150, 1200 10" fill="transparent" />
          </defs>
          <path d="M -50 150 Q 200 30, 600 100 Q 800 150, 1200 10" fill="none" stroke="#ECCB34" stroke-width="3" />
          <text font-size="2rem" fill="#109A16" font-family="Rubik, sans-serif" class="text-uppercase"
            text-anchor="middle" dominant-baseline="middle">
            <textPath id="marquee-text" href="#text-path"></textPath>
          </text>
        </svg>
      </div>
    </div>
  </section>

  <section class="cut-size-sections upcoming_event_sect">
    <div class="container container-fluid">
      <h2 class="cut-size-title">UPCOMING EVENTS & PROGRAMES</h2>
      <div style="background: #F3EBE5;border-radius: 15px;">
        <div class="upcoming_event_Card">
          <h4 class="bebas font-1" style="color:#149A49">October,<br>2026</h4>
          <div class="">
            <h3 class="sequel green">EXIHIBITION FOR FROZEN VEGETABLES</h3>
            <p class="park-reg">WORLD TRADE CENTRE at DUBAI, ABU DUBAI</p>
          </div>
          <div class="col d-flex justify-content-end align-items-start">
            <button type="button" class="btn-green">Contact Us <img src="{{ asset('images/white-arrow.png') }}" class="ms-3" /></button>
          </div>
        </div>
        <div class="upcoming_event_Card">
          <h4 class="bebas font-1" style="color:#149A49">October,<br>2026</h4>
          <div class="">
            <h3 class="sequel green">EXIHIBITION FOR FROZEN VEGETABLES</h3>
            <p class="park-reg">WORLD TRADE CENTRE at DUBAI, ABU DUBAI</p>
          </div>
          <div class="col d-flex justify-content-end align-items-start">
            <button type="button" class="btn-green">Contact Us <img src="{{ asset('images/white-arrow.png') }}" class="ms-3" /></button>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if ($exhibitions->isNotEmpty())
  <section class="event_prog_sect">
    <div class="container">
      <h2 class="cut-size-title">EVENTS & PROGRAMES</h2>
      <ul class="nav nav-tabs" id="myTab" role="tablist">
        @foreach ($exhibitions as $exhibition)
        <li class="nav-item" role="presentation">
          <button class="nav-link @if ($loop->first) active @endif" id="media-{{ $exhibition->id }}-tab" data-bs-toggle="tab"
            data-bs-target="#media-{{ $exhibition->id }}" type="button" role="tab" aria-controls="media-{{ $exhibition->id }}"
            aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $exhibition->type_name }}</button>
        </li>
        @endforeach
      </ul>
      <div class="tab-content" id="myTabContent">
        @foreach ($exhibitions as $exhibition)
        <div class="tab-pane fade @if ($loop->first) show active @endif" id="media-{{ $exhibition->id }}" role="tabpanel" aria-labelledby="media-{{ $exhibition->id }}-tab">
          <div class="owl-carousel owl-theme stix-flavours-slider gallery-slider">
            @foreach ($exhibition->galleries as $photo)
            <div class="flavour-slide item">
              <div><img src="{{ $photo->image_url }}" class="img-fluid" alt="{{ $photo->photo_title }}" loading="lazy" /></div>
            </div>
            @endforeach
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if ($videos->isNotEmpty())
  <div class="youtube_videos_sect mt-3">
    <div class="container">
      <h2 class="cut-size-title">videos</h2>
      <div id="youtube-list" class="owl-carousel owl-theme stix-flavours-slider">
        @foreach ($videos as $video)
        <div class="video-card">
          <iframe width="100%" height="315" src="{{ $video->video_url }}" title="{{ $video->video_title }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" loading="lazy" allowfullscreen></iframe>
        </div>
        @endforeach
      </div>
    </div>
  </div>
  @endif

  <div class="container mt-3 mb-5">
    <h2 class="cut-size-title">MEDIA PRESENCE</h2>
    <div class="container container-fluid">
      <div id="media" class="owl-carousel owl-theme stix-flavours-slider">
        <div class="flavour-slide item"><div><img src="{{ asset('images/media-presence.png') }}" class="img-fluid" /></div></div>
        <div class="flavour-slide item"><div><img src="{{ asset('images/media-presence.png') }}" class="img-fluid" /></div></div>
        <div class="flavour-slide item"><div><img src="{{ asset('images/media-presence.png') }}" class="img-fluid" /></div></div>
        <div class="flavour-slide item"><div><img src="{{ asset('images/media-presence.png') }}" class="img-fluid" /></div></div>
        <div class="flavour-slide item"><div><img src="{{ asset('images/media-presence.png') }}" class="img-fluid" /></div></div>
        <div class="flavour-slide item"><div><img src="{{ asset('images/media-presence.png') }}" class="img-fluid" /></div></div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
  function startMarquee(id, pathId, content, speed) {
    const textPath = document.getElementById(id);
    const path = document.getElementById(pathId);
    const pathLength = path.getTotalLength();
    textPath.innerHTML = content;
    let offset = 0;
    function animateText() {
      offset -= speed;
      if (offset < 0) { offset = pathLength; }
      else if (offset > pathLength) { offset = 0; }
      textPath.setAttribute('startOffset', `${offset}px`);
      requestAnimationFrame(animateText);
    }
    animateText();
  }
  document.addEventListener('DOMContentLoaded', () => {
    const textContent1 = '<a href="#" target="_blank" style="text-decoration: none;font-family: Sequel_Demo;">&nbsp;&nbsp;&nbsp;&nbsp;Premium Potato Processing • Global Quality • Consistent Excellence • &nbsp;&nbsp;&nbsp;&nbsp;</a>'.repeat(20);
    startMarquee('marquee-text', 'text-path', textContent1, -2);

    $('#media').owlCarousel({
      loop: false, margin: 20, nav: true, autoplay: true, dots: false,
      navText: ['<img src="{{ asset('images/previous.png') }}" width="24" alt="Back">', '<img src="{{ asset('images/next.png') }}" width="24" alt="Next">'],
      responsive: { 0: { items: 1 }, 600: { items: 1 }, 1000: { items: 3 } }
    });

    $('.gallery-slider').owlCarousel({
      loop: false, margin: 20, nav: true, autoplay: true, dots: false,
      navText: ['<img src="{{ asset('images/previous.png') }}" width="24" alt="Back">', '<img src="{{ asset('images/next.png') }}" width="24" alt="Next">'],
      responsive: { 0: { items: 1 }, 600: { items: 1 }, 1000: { items: 3 } }
    });

    // Carousels inside hidden tabs are measured at zero width; re-measure when a tab is shown.
    document.querySelectorAll('#myTab button[data-bs-toggle="tab"]').forEach(tab => {
      tab.addEventListener('shown.bs.tab', e => {
        $(e.target.dataset.bsTarget).find('.gallery-slider').trigger('refresh.owl.carousel');
      });
    });

    $('#youtube-list').owlCarousel({
      loop: false, margin: 20, nav: true, autoplay: true, dots: false,
      navText: ['<img src="{{ asset('images/previous.png') }}" width="24" alt="Back">', '<img src="{{ asset('images/next.png') }}" width="24" alt="Next">'],
      responsive: { 0: { items: 1 }, 600: { items: 1 }, 1000: { items: 2 } }
    });
  });
</script>
@endpush
