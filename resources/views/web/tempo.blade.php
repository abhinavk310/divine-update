@extends('web.template.master')
@section('content')
    <!-- ========== inner-banner-section start============= -->

    <div class="inner-banner-section">
        <img src="{{ asset('assets/images/bg/inner-banner-vctr.png') }}" class="inner-banner-vector" alt="image">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-md-10 col-sm-12">
                    <div class="breadcrumb-area">
                        <span>Hassle-Free Traveller Services</span>
                        <h2>List of Tempo Travellers Available With Us</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============  inner-banner-section end=============== -->

    <div class="tour-package-section2" id="tour">
        <div class="container">
            <div class="row justify-content-center">
                <!-- <div class="col-12"> -->
                <!-- <div class="swiper package-slider2">
                                                    <div class="swiper-wrapper"> -->
                <div class="col-lg-4 col-11">
                    <div class="tempo-card">
                        <div class="swiper offer-slider-tempo">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="offer-single tempo-sl">
                                        <img src="{{ asset('assets/images/custom/trav/13st.png') }}" class="offer-bg"
                                            alt="image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="offer-single tempo-sl">
                                        <img src="{{ asset('assets/images/custom/trav/13sw.png') }}" class="offer-bg"
                                            alt="image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content temp-cont">
                            <h4><a href="{{ route('web.tempo') }}">13 Seater Tempo Traveller</a></h4>
                            <div class="t-list">
                                <ol>
                                    <li><img src="{{ asset('assets/images/custom/seats.png') }}" alt="">13 Seater
                                    </li>
                                    <li><img src="{{ asset('assets/images/custom/recliner.png') }}"
                                            alt="">Reclined
                                        Seat</li>
                                    <li><img src="{{ asset('assets/images/custom/smartphone.png') }}"
                                            alt="">Mobile
                                        Charger</li>
                                </ol>
                                <ol>
                                    <li><img src="{{ asset('assets/images/custom/ac.png') }}" alt="">Air
                                        Conditioned
                                    </li>
                                    <li><img src="{{ asset('assets/images/custom/sound-system.png') }}"
                                            alt="">Music
                                        System</li>
                                    <li><img src="{{ asset('assets/images/custom/mobile-gps.png') }}" alt="">GPS
                                        Monitoring</li>
                                </ol>
                            </div>
                            {{-- <a href="{{route('web.transportation-form')}}" class="read-more-btn sibling-2">Book Now<i
                                    class="bi bi-arrow-right"></i></a> --}}
                            <div class="tb-hd">
                                <h4>For Booking</h4>
                            </div>
                            <div class="taxi-ord">
                                <a href="{{ route('web.traveller_form') }}" class="taxi-q taxi-q-t">Send Query</a>
                                <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                        src="{{ asset('assets/images/custom/viber.png') }}" alt=""> Call
                                    Us</a>
                                <a href="https://wa.me/918787488801?text=I%20am%20looking%20for%20booking%20a%2013-seater%20Traveller%20on%20your%20website%2C%20Kindly%20share%20the%20details."
                                    target="_blank" class="wt wt-t"><img
                                        src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                    Whatsapp</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-11">
                    <div class="tempo-card">
                        <div class="swiper offer-slider-tempo">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="offer-single tempo-sl">
                                        <img src="{{ asset('assets/images/custom/trav/17st.png') }}" class="offer-bg"
                                            alt="image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="offer-single tempo-sl">
                                        <img src="{{ asset('assets/images/custom/trav/17sw.png') }}" class="offer-bg"
                                            alt="image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content temp-cont">
                            <h4><a href="{{ route('web.tempo') }}">17 Seater Tempo Traveller</a></h4>
                            <div class="t-list">
                                <ol>
                                    <li><img src="{{ asset('assets/images/custom/seats.png') }}" alt="">17
                                        Seater
                                    </li>
                                    <li><img src="{{ asset('assets/images/custom/recliner.png') }}"
                                            alt="">Reclined
                                        Seat</li>
                                    <li><img src="{{ asset('assets/images/custom/smartphone.png') }}"
                                            alt="">Mobile
                                        Charger</li>
                                </ol>
                                <ol>
                                    <li><img src="{{ asset('assets/images/custom/ac.png') }}" alt="">Air
                                        Conditioned
                                    </li>
                                    <li><img src="{{ asset('assets/images/custom/sound-system.png') }}"
                                            alt="">Music
                                        System</li>
                                    <li><img src="{{ asset('assets/images/custom/mobile-gps.png') }}" alt="">GPS
                                        Monitoring</li>
                                </ol>
                            </div>
                            {{-- <a href="{{route('web.transportation-form')}}" class="read-more-btn sibling-2">Book Now<i
                                    class="bi bi-arrow-right"></i></a> --}}
                            <div class="tb-hd">
                                <h4>For Booking</h4>
                            </div>
                            <div class="taxi-ord">
                                <a href="{{ route('web.traveller_form') }}" class="taxi-q taxi-q-t">Send Query</a>
                                <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                        src="{{ asset('assets/images/custom/viber.png') }}" alt=""> Call
                                    Us</a>
                                <a href="https://wa.me/918787488801?text=I%20am%20looking%20for%20booking%20a%2017-seater%20Traveller%20on%20your%20website%2C%20Kindly%20share%20the%20details."
                                    target="_blank" class="wt wt-t"><img
                                        src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                    Whatsapp</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-11">
                    <div class="tempo-card">
                        <div class="swiper offer-slider-tempo">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="offer-single tempo-sl">
                                        <img src="{{ asset('assets/images/custom/trav/26st.png') }}" class="offer-bg"
                                            alt="image">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="offer-single tempo-sl">
                                        <img src="{{ asset('assets/images/custom/trav/26sw.png') }}" class="offer-bg"
                                            alt="image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="content temp-cont">
                            <h4><a href="{{ route('web.tempo') }}">26 Seater Tempo Traveller</a></h4>
                            <div class="t-list">
                                <ol>
                                    <li><img src="{{ asset('assets/images/custom/seats.png') }}" alt="">26
                                        Seater
                                    </li>
                                    <li><img src="{{ asset('assets/images/custom/recliner.png') }}"
                                            alt="">Reclined
                                        Seat</li>
                                    <li><img src="{{ asset('assets/images/custom/smartphone.png') }}"
                                            alt="">Mobile
                                        Charger</li>
                                </ol>
                                <ol>
                                    <li><img src="{{ asset('assets/images/custom/ac.png') }}" alt="">Air
                                        Conditioned
                                    </li>
                                    <li><img src="{{ asset('assets/images/custom/sound-system.png') }}"
                                            alt="">Music
                                        System</li>
                                    <li><img src="{{ asset('assets/images/custom/mobile-gps.png') }}" alt="">GPS
                                        Monitoring</li>
                                </ol>
                            </div>
                            {{-- <a href="{{ route('web.transportation-form') }}" class="read-more-btn sibling-2">Book Now<i
                                    class="bi bi-arrow-right"></i></a> --}}
                            <div class="tb-hd">
                                <h4>For Booking</h4>
                            </div>
                            <div class="taxi-ord">
                                <a href="{{ route('web.traveller_form') }}" class="taxi-q taxi-q-t">Send Query</a>
                                <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                        src="{{ asset('assets/images/custom/viber.png') }}" alt=""> Call
                                    Us</a>
                                <a href="https://wa.me/918787488801?text=I%20am%20looking%20for%20booking%20a%2026-seater%20Traveller%20on%20your%20website%2C%20Kindly%20share%20the%20details."
                                    target="_blank" class="wt wt-t"><img
                                        src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                    Whatsapp</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- </div>
                                                </div> -->
                <!-- </div> -->
            </div>
            <div class="row justify-content-center mrg-tp">
                <div class="col-lg-2 col-6">
                    <div class="enq-btn">
                        <a href="{{ route('web.tour-p') }}" class="eg-btn btn--primary2 btn--lg d-flex new-l">Tour
                            Packages</a>
                    </div>
                </div>
                <div class="col-lg-2 col-6">
                    <div class="enq-btn">
                        <a href="{{ route('web.taxi') }}" class="eg-btn btn--primary2 btn--lg d-flex new-l">Taxi
                            Booking</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
