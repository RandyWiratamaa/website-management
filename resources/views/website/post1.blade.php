@extends('website.template.master')

@section('content')

  <header class="masthead" style="background-image: url({{ asset('website/img/home-bg.jpg') }})">
      <div class="overlay"></div>
      <div class="container">
          <div class="row">
              <div class="col-lg-8 col-md-10 mx-auto">
                  <div class="site-heading">
                      <h1>RSIA Sayang Ibu</h1>
                      <span class="subheading">BERSAMA KITA BISA !</span>
                  </div>
              </div>
          </div>
      </div>
  </header>

  <div class="container">
    <div class="row">
      <div class="col-lg-7 col-md-7 mx-auto">
        {{-- <blockquote class="blockquote"> --}}
          <p class="mb-0">{{ $post->title }}</p>
          <footer class="blockquote-footer">{{ $post->sub_title }}</footer>
        {{-- </blockquote> --}}
        <figure class="figure">
          <img src="{{ $post->thumbnail }}" class="figure-img img-fluid rounded" alt="A generic square placeholder image with rounded corners in a figure.">
          <figcaption class="figure-caption" text-align="flex">{!! $post->details !!}</figcaption>
        </figure>
        <span class="badge badge-info">
          Posted by {{ $post->user->name }}
        </span>
        <span class="badge badge-success">
          {{ date('M d, Y', strtotime($post->created_at)) }}
        </span>
        @foreach($post->categories as $category)
        <span class="badge badge-light">
          Category :
          <i><a href="{{ url('category/' . $category->slug) }}">{{ $category->name }}</a></i>,
        </span>
        @endforeach

        {{-- <blockquote class="blockquote mt-5">
          Sharing Artikel
        </bloockquote> --}}
      </div>

      <div class="col-lg-3 col-md-3 ml-2">
        <div class="category">
            <h2 class="category-title">Categories</h2>
            <ul class="category-list">
                @foreach($categories as $category)
                    <li>
                      <span class="badge badge-pill badge-light">
                        <a href="{{ url('category/' . $category->slug) }}">{{ $category->name }}</a>
                      </span>
                    </li>
                @endforeach
            </ul>
        </div>
      </div>
    </div>
  </div>{{--End of Container --}}



    <!-- Page Header -->
    {{-- <header class="masthead" style="background-image: url({{ $post->thumbnail }})">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-10 mx-auto">
                    <div class="post-heading">
                        <h1>{{ $post->title }}</h1>
                        <h2 class="subheading">{{ $post->sub_title }}</h2>
                        <span class="meta">Posted by
              <a href="#">{{ $post->user->name }}</a>
              on {{ date('M d, Y', strtotime($post->created_at)) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Post Content -->
    <article>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 mx-auto">
                    {!! $post->details !!}
                </div>
            </div>
        </div>
    </article> --}}
@endsection()
