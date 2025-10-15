@extends('layouts.front')
@section('title', 'Blog')
@section('content')

    @include('common.alert')

    <!-- Content -->
    <div id="titlebar" class="gradient">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- <h2>Blog Right Sidebar</h2> -->
                    <nav id="breadcrumbs">
                        <ul>
                            <li><a href="{{ route('front.index') }}">Home</a></li>
                            <li>Blog </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Section -->
    <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-8">
                    <div class="margin-top-0 margin-bottom-0">

                        @foreach ($blogs as $blog)
                            <a href="{{ route('front.blog_detail', $blog->strSlug) }}" class="blog-post">
                                <div class="utf-blog-post-thumbnail">
                                    <div class="utf-blog-post-thumbnail-inner">
                                        <img src="{{ asset('blogs') . '/' . $blog->strBlogImage }}"
                                            alt="{{ $blog->strBlogTitle }}">
                                    </div>
                                </div>
                                <div class="utf-blog-post-content">
                                    <h3>{{ $blog->strBlogTitle }}</h3>
                                    {{--  <span class="blog-post-info">By, John Williams</span>  --}}
                                    <span class="blog-post-date">
                                        {{ date('d M, Y', strtoTime($blog->blog_date)) }}
                                    </span>
                                    <p>
                                        {{ \Illuminate\Support\Str::words(strip_tags($blog->strBlogDescription), 10, '...') }}
                                    </p>
                                </div>
                                <div class="entry-icon"></div>
                            </a>
                        @endforeach

                    </div>
                    <div class="clearfix"></div>

                    <div class="row">
                        <div class="col-md-12">
                            {{ $blogs->links() }}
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
                                        a Job
                                        <i class="icon-feather-chevron-right"></i></a>
                                </div>
                            </div>
                        </div>

                        <div class="utf-sidebar-widget-item">
                            <h3>Latest Blogs Post</h3>
                            <ul class="utf-featured-list">

                                @foreach ($latest_blogs as $blog)
                                    <li class="utf-sidebr-pro-widget">
                                        <div class="utf-blog-thumb-info">
                                            <div class="utf-blog-thumb-info-image">
                                                <img src="{{ asset('blogs') . '/' . $blog->strBlogImage }}" alt="">
                                            </div>
                                            <div class="utf-blog-thumb-info-content">
                                                <h4>
                                                    <a href="{{ route('front.blog_detail', $blog->strSlug) }}">
                                                        {{ \Illuminate\Support\Str::limit(strip_tags($blog->strBlogTitle), 50, '...') }}
                                                    </a>

                                                </h4>
                                                <p>
                                                    {{ date('d M, Y', strtoTime($blog->blog_date)) }}
                                                </p>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach

                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
