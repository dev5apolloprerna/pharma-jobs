@extends('layouts.front')
@section('title', 'About Us')
@section('content')

    <section>
        <div class="container">
            <div class="row ">
                <div class="col-md-5 mx-auto mt-3 mb-3  ">
                    <img src="{{ asset('assets/Front/images/thank-you.png') }}" alt="">
                </div>

                <p class="text-center">Your submission has been received. We appreciate you reaching out to us. We will get
                    back to you shortly.</p>
                <a href="{{ route('front.index') }}" class="text-center mb-3">
                    <button class="btn btn-primary">Go to Home</button>
                </a>
            </div>
        </div>
    </section>

@endsection
