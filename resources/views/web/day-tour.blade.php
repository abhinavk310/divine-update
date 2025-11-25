@extends('web.template.master')
@section('content')
    <!-- ========== inner-banner-section start============= -->

    <div class="inner-banner-section">
        <img src="{{ asset('assets/images/bg/inner-banner-vctr.png') }}" class="inner-banner-vector" alt="image">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-md-10 col-sm-12">
                    <div class="breadcrumb-area">
                        <span>Tailor-Made Day Tour</span>
                        <h2>Meghalaya Day Tour</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============  inner-banner-section end=============== -->

    <div class="offer-section sibling-2" id="destin">
        <div class="container">
            <div class="row justify-content-center">

                @foreach ($data as $item)
                    <div class="col-lg-3 col-8">
                        <div class="swiper-slide">
                            <div class="tour-package-single2">
                                <div class="image">
                                    <img src="{{ asset('backend_images/' . $item->image) }}" class="img-fluid" alt="image">

                                </div>
                                <div class="content">
                                    <h4><a href="{{route('web.day-det',['id'=>$item->id])}}">{{$item->heading}}</a>
                                    </h4>

                                    <a href="{{route('web.day-det',['id'=>$item->id])}}" class="view-dets">View Details</a>
                                    <div class="taxi-ord">
                                        <a href="{{ route('web.form_query.form', ['id' => $item->id]) }}" class="taxi-q tp-w">Send
                                            Query</a>
                                        <a href="https://api.whatsapp.com/send?phone=918787488801" class="wt tp-w" target="_blank"><img
                                                src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                            Whatsapp</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach


            </div>
        </div>
    </div>
@endsection
