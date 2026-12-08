{{-- Blog listing page. --}}
@extends('layouts.app')

@section('title', 'Blog | GoodRich Cereals')
@section('meta_description', 'Read the latest insights and news from GoodRich Cereals.')

@section('content')
<div style="overflow-x:hidden;">
  <section class="position-relative">
    <div class="text-center">
      <img src="{{ asset('images/meeting-market-banner.png') }}" class="img-fluid">
    </div>
    <div class="pg-centered">
      <h1 class="text-uppercase sequel text-white font-1">The Goodrich <br> Journal</h1>
    </div>
  </section>

  @if ($featured)
  <section class="pd-set">
    <div class="container">
      <div class="blog-details-ban">
        <img src="{{ $featured->image_url }}" class="img-fluid" alt="{{ $featured->display_title }}" />
        <div class="blog-details-ban-text">
          <div class="park-reg font-16" style="color: #333; text-transform: uppercase;">{{ $featured->date_label }}</div>
          <h1 class="bebas m-0 font-3" style="color: var(--green-dark);">{{ $featured->display_title }}</h1>
          <div class="park-reg mx-auto font-16" style="color: #333;">{{ $featured->excerpt }}</div>
          <div class="mt-3">
            <a href="{{ $featured->url }}" @if ($featured->isExternal()) target="_blank" rel="noopener" @endif class="btn-green">Know More <img src="{{ asset('images/white-arrow.png') }}" class="ms-3"></a>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  @if ($highlight)
  <section class="pd-set">
    <div class="container container-fluid">
      <div class="d-lg-flex justify-content-between gap-5">
        <div class="col">
          <img src="{{ $highlight->image_url }}" class="img-fluid" alt="{{ $highlight->display_title }}" />
        </div>
        <div class="col">
          <div class="park-reg font-16" style="color: #333; text-transform: uppercase;">{{ $highlight->date_label }}</div>
          <h1 class="bebas m-0 font-3" style="color: var(--green-dark);">{{ $highlight->display_title }}</h1>
          <div class="park-reg mx-auto font-16" style="color: #333;">{{ $highlight->excerpt }}</div>
          <div class="mt-3">
            <a href="{{ $highlight->url }}" @if ($highlight->isExternal()) target="_blank" rel="noopener" @endif class="btn-green">Know More <img src="{{ asset('images/white-arrow.png') }}" class="ms-3"></a>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  <section class="related-blogs pb-5">
    <div class="container container-fluid">
      <div class="row g-4">
        @forelse ($blogs as $post)
        <div class="col-lg-4 col-md-6 col-sm-12 d-flex flex-column">
          <img src="{{ $post->image_url }}" class="img-fluid mb-3 w-100 object-fit-cover shadow-sm"
            alt="{{ $post->display_title }}" style="border-radius: 20px; height: 300px;" loading="lazy">
          <div class="park-reg mt-1 mb-2 font-16" style="color: #333; text-transform: uppercase;">{{ $post->date_label }}</div>
          <h2 class="bebas m-0 mb-3 font-30" style="color: var(--green-dark);">{{ $post->display_title }}</h2>
          <p class="park-reg flex-grow-1 font-16" style="color: #333;">{{ \Illuminate\Support\Str::limit($post->excerpt, 90) }}</p>
          <div class="mt-2">
            <a href="{{ $post->url }}" @if ($post->isExternal()) target="_blank" rel="noopener" @endif class="btn-green"
              style="padding: 8px 15px; font-size: 0.85rem;">Know More
              <img src="{{ asset('images/white-arrow.png') }}" class="ms-2" width="16"></a>
          </div>
        </div>
        @empty
          @unless ($featured)
          <p class="park-reg text-center font-16">No blogs published yet.</p>
          @endunless
        @endforelse
      </div>

      @if ($blogs->hasPages())
      <div class="d-flex justify-content-center mt-5">
        {{ $blogs->links('pagination::bootstrap-5') }}
      </div>
      @endif
    </div>
  </section>
</div>
@endsection
