{{-- Single blog post detail page. --}}
@extends('layouts.app')

@section('title', ($blog->seo?->meta_title ?: $blog->display_title) . ' | GoodRich Cereals')
@section('meta_description', $blog->seo?->meta_description ?: $blog->excerpt)

@push('head')
@if ($blog->seo?->meta_keyword)
  <meta name="keywords" content="{{ $blog->seo->meta_keyword }}">
@endif
  <meta property="og:title" content="{{ $blog->seo?->meta_title ?: $blog->display_title }}">
  <meta property="og:description" content="{{ $blog->seo?->meta_description ?: $blog->excerpt }}">
  <meta property="og:image" content="{{ $blog->image_url }}">
  <meta property="og:type" content="article">
@foreach ($blog->schemas as $schema)
  {!! $schema->description !!}
@endforeach
@endpush

@section('content')
<div style="overflow-x:hidden;">

  <!-- Blog Article Section -->
  <section class="blog-article-section">
    <div class="container">
      <div class="row align-items-end mb-4">
        <div class="col-md-9">
          <h1 class="bebas m-0 font-3" style="color: var(--green-dark);">{{ $blog->display_title }}</h1>
        </div>
        <div class="col-md-3 text-md-end mt-3 mt-md-0 pb-1">
          <span class="park-reg" style="color: #333; font-size: 1.05rem; letter-spacing: 0.5px; text-transform: uppercase;">{{ $blog->date_label }}</span>
        </div>
      </div>
      <div class="mb-5">
        <img src="{{ $blog->image_url }}" alt="{{ $blog->display_title }}"
          class="img-fluid w-100 object-fit-cover shadow-sm" style="border-radius: 20px; height: 500px;">
      </div>
      <div class="park-reg mx-auto font-16 blog-content" style="color: #333;">
        {!! $blog->description?->description !!}
      </div>
    </div>
  </section>

  @if ($related->isNotEmpty())
  <section class="related-blogs pb-5">
    <div class="container container-fluid">
      <div class="row g-4">
        @foreach ($related as $post)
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
        @endforeach
      </div>
    </div>
  </section>
  @endif

</div>
@endsection
