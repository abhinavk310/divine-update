@extends('web.template.master')
@section('content')
    <!-- ========== inner-banner-section start============= -->

    <!--<div class="inner-banner-section">-->
    <!--    <img src="{{ asset('assets/images/bg/inner-banner-vctr.png') }}" class="inner-banner-vector" alt="image">-->
    <!--    <div class="container">-->
    <!--        <div class="row justify-content-center">-->
    <!--            <div class="col-xl-8 col-md-10 col-sm-12">-->
    <!--                <div class="breadcrumb-area">-->
    <!--                    <span>Explore Breathtaking Destinations</span>-->
    <!--                    <h2>Tour Package </h2>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    
    <div class="inner-banner-section">
        <img src="{{ asset('assets/images/bg/inner-banner-vctr.png') }}" class="inner-banner-vector" alt="image">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-md-10 col-sm-12">
                    <div class="breadcrumb-area">
                        <span>Explore Breathtaking Destinations</span>
                        @php
                            $categorySlug = request()->route('category');
                        @endphp
                        <h2>{{ $categorySlug ? \Illuminate\Support\Str::of($categorySlug)->replace('-', ' ')->title() : 'Tour Packages' }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============  inner-banner-section end=============== -->

    <div class="offer-section sibling-2 new-mes" id="destin">
        <div class="container">
            <div class="row justify-content-center">

                @foreach ($data as $item)
                    <div class="col-lg-3 col-8">
                        <a href="{{route('web.package.details',['id'=>$item->id])}}">
                            <div class="swiper-slide">
                                <div class="tour-package-single2">
                                    <div class="image">
                                        <img src="{{ asset('backend_images/' . $item->image_one) }}" class="img-fluid"
                                            alt="image">
                                    </div>
                                    <div class="content t-grid">
                                        <p class="t-p">{{$item->stay}}</p>
                                        <h4><a href="{{route('web.package.details',['id'=>$item->id])}}">{{$item->heading}}</a></h4>
                                        <a href="{{route('web.package.details',['id'=>$item->id])}}" class="view-dets">View Details</a>
                                        <div class="taxi-ord tour-ord">
                                            {{-- <a href="{{ route('web.itinerary-form') }}" class="taxi-q tp-w">Send
                                                Query</a> --}}
                                              <a href="{{ route('web.itinerary.form', ['id' => $item->id]) }}" class="taxi-q tp-w">Send Query</a>


                                            <a href="https://api.whatsapp.com/send?phone=918787488801" target="_blank" class="wt tp-w"><img
                                                    src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                                Whatsapp</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach



            </div>
        </div>
    </div>
@endsection
