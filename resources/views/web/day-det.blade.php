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
                        <h2>{{ $data->heading }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============  inner-banner-section end=============== -->

    <div class="destination-details-section dest-sec">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-8">
                    <div class="destination-details">
                        <div class="des-md">
                            <h2>{{ $data->heading }}</h2>
                            {{-- <span><a href="https://api.whatsapp.com/send?phone=918787488801" target="_blank" class="wt"><img
                                        src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                    Whatsapp</a></span> --}}
                        </div>
                        <div class="des-content">
                            <img src="{{ asset('backend_images/' . $data->image) }}" alt="" class="des-img">
                            <div class="itinerary t-bg" id="itin">
                                <h2>Itinerary</h2>
                                @foreach ($itinerary as $item)
                                    <div class="iti-card">
                                        <h3><span>Day {{ $item->day }} </span> {{ $item->heading }} </h3>
                                        <p>{!! $item->desc !!}</p>
                                    </div>
                                @endforeach


                            </div>
                            <div class="text-des">
                                <p>{!! $data->desc_one !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="destination-sidebar pl-8">
                        <div class="desti-sidebar-widget tour-package dt-p">
                            <h4 class="widget-title">Top Packages</h4>
                            <ul class="tour-package-list">
                                @foreach ($latest_tour as $item)
                                    <li>
                                        <div class="sidebar-package-single">
                                            <div class="package-image d-side">
                                                <img src="{{ asset('backend_images/' . $item->image) }}" alt="image">
                                            </div>
                                            <div class="package-content">
                                                <h5><a
                                                        href="{{ route('web.day-det', ['id' => $item->id]) }}">{{ $item->heading }}</a>
                                                </h5>

                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="desti-sidebar-widget tour-package mrg-bt">
                            <ul class="bk-list">
                                <li>
                                    <div class="iter-btn">
                                        <a href="{{ route('web.taxi') }}">Taxi Booking</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="iter-btn">
                                        <a href="{{ route('web.tempo') }}">Tempo Traveller Booking</a>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="call-wt">
        <a class="hm-call" href="tel:8787488801"><img src="{{ asset('assets/images/custom/hm-call.png') }}"
                alt=""></a>
        <a class="hm-wt" href="https://api.whatsapp.com/send?phone=918787488801" target="_blank"><img
                src="{{ asset('assets/images/custom/hm-wt.png') }}" alt=""></a>
    </div>

    <div class="mob-call-wt dis-desk">
        <a href="tel:8787488801" class="mob-call"><img src="{{ asset('assets/images/custom/hm-call.png') }}"
                alt=""><span>Call Us</span></a>
        <a href="https://api.whatsapp.com/send?phone=918787488801" target="_blank" class="mob-wt"><img
                src="{{ asset('assets/images/custom/hm-wt.png') }}" alt=""><span>Whatsapp Us</span></a>
    </div>
@endsection
