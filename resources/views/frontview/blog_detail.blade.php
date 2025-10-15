@extends('layouts.front')
@section('title', 'Blog Detail')
@section('content')

    <!-- Content -->
    <div id="titlebar" class="gradient">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav id="breadcrumbs">
                        <ul>
                            <li><a href="{{ route('front.index') }}">Home</a></li>
                            <li><a href="{{ route('front.blog') }}">Blog</a></li>
                            <li>{{ $blog->strBlogTitle }}</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Post Content -->
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-8">
                <div class="blog-post single-post">
                    <div class="utf-blog-post-thumbnail">
                        <div class="utf-blog-post-thumbnail-inner">
                            <img src="{{ asset('blogs') . '/' . $blog->strBlogImage }}" alt="">
                        </div>
                    </div>
                    <div class="utf-blog-post-content">
                        <h3 class="margin-bottom-10">{{ $blog->strBlogTitle }}</h3>
                        <div class="blog-post-info-list margin-bottom-20">
                            <a href="#" class="blog-post-info">By, John Williams</a>
                            {{--  <a href="#" class="blog-item-tag">Design</a>  --}}
                            <a href="#" class="blog-post-info">{{ date('d M, Y', strtoTime($blog->blog_date)) }}</a>
                            {{--  <a href="#" class="blog-post-info">15 Comments</a>  --}}
                        </div>
                        {!! $blog->strBlogDescription !!}

                        <div class="utf-detail-social-sharing margin-top-25"> </div>
                    </div>
                </div>

                
            </div>

            <div class="col-xl-4 col-lg-4">
                <div class="utf-sidebar-container-aera">

                    <div class="utf-sidebar-widget-item">
                        <div class="utf-quote-box">
                            <div class="utf-quote-info">
                                <h4>Find Your Dream Job Today!</h4>
                                <p>Explore thousands of opportunities and apply to top companies in minutes.</p>
                                <a href="{{ route('front.career') }}"
                                    class="button utf-ripple-effect-dark utf-button-sliding-icon margin-top-10">Find
                                    a Job <i class="icon-feather-chevron-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="utf-sidebar-widget-item">
                        <h3>Latest Blogs Post</h3>
                        <ul class="utf-featured-list">

                            @foreach ($latest_blogs as $latest_blog)
                                <li class="utf-sidebr-pro-widget">
                                    <div class="utf-blog-thumb-info">
                                        <div class="utf-blog-thumb-info-image">
                                            <img src="{{ asset('blogs') . '/' . $latest_blog->strBlogImage }}"
                                                alt="">
                                        </div>
                                        <div class="utf-blog-thumb-info-content">
                                            <h4>
                                                <a href="{{ route('front.blog_detail', $latest_blog->strSlug) }}">
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($latest_blog->strBlogTitle), 50, '...') }}
                                                </a>
                                            </h4>
                                            <p>{{ date('d M, Y', strtoTime($latest_blog->blog_date)) }}</p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach

                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="row">
                    <div class="col-xl-12">
                        <div class="utf-inner-blog-section-title">
                            <h3><i class="icon-brand-bimobject"></i> Related Blog Posts</h3>
                        </div>
                    </div>
                    <div class="utf-blog-carousel-block-related">

                        @foreach ($related_blogs as $related_blog)
                            <a href="{{ route('front.blog_detail', $related_blog->strSlug) }}"
                                class="utf-blog-item-container-part">
                                <div class="utf-blog-compact-item">
                                    <img src="{{ asset('blogs') . '/' . $related_blog->strBlogImage }}"
                                        alt="{{ $related_blog->strBlogTitle }}">
                                    <div class="utf-blog-compact-item-content">
                                        <h3>{{ $related_blog->strBlogTitle }}</h3>
                                        <ul class="utf-blog-post-tags">
                                            <!--<li>By, John Williams</li>-->
                                            <li>{{ date('d M, Y', strtoTime($related_blog->blog_date)) }}</li>
                                        </ul>
                                        <p>
                                            {{ \Illuminate\Support\Str::words(strip_tags($related_blog->strBlogDescription), 10, '...') }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @endforeach

                    </div>
                </div>
        </div>
    </div>
    <div class="padding-top-20"></div>

@endsection
