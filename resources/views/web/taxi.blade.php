@extends('web.template.master')
@section('content')
    <!-- ========== inner-banner-section start============= -->

    <div class="inner-banner-section">
        <img src="{{ asset('assets/images/bg/inner-banner-vctr.png') }}" class="inner-banner-vector" alt="image">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-md-10 col-sm-12">
                    <div class="breadcrumb-area">
                        <span>Hassle-Free Taxi Services</span>
                        <h2>List of Cab-Taxi Available With Us</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============  inner-banner-section end=============== -->

    <div class="tour-package-section2" id="tour">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-4 col-11">
                    <div class="taxi-card tax-mb">
                        <div class="swiper-slide">
                            <div class="tour-package-single2">
                                <div class="image">
                                    <img src="{{ asset('assets/images/custom/innova.png') }}" class="img-fluid"
                                        alt="image">
                                    {{-- <span class="blog-date"><i class="bi bi-calendar-check"></i>From
                                                ₹2250</span> --}}
                                </div>
                                <div class="content">
                                    <h4><a href="{{ route('web.transport') }}">Innova Crysta 6+1 Seater (New Model)</a>
                                    </h4>
                                    <p>Luxury and Comfort all Together a Premium Travel Experience, Ideal for 6 + 1 Pax
                                        Together
                                        or Extra Comfort Seekers
                                    </p>
                                    {{-- <a href="{{route('web.transportation-form')}}" class="read-more-btn sibling-2">Book Now<i
                                                    class="bi bi-arrow-right"></i></a> --}}
                                    <div class="tb-hd">
                                        <h4>For Booking</h4>
                                    </div>
                                    <div class="taxi-ord">
                                        <a href="{{ route('web.transportation-form') }}" class="taxi-q taxi-q-t">Send
                                            Query</a>
                                        <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                                src="{{ asset('assets/images/custom/viber.png') }}" alt="">
                                            Call
                                            Us</a>
                                        <a href="https://wa.me/918787488801?text=I%20am%20looking%20for%20booking%20a%20Innova%20Crysta%20on%20your%20website%2C%20Kindly%20share%20the%20details."
                                            target="_blank" class="wt"><img
                                                src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                            Whatsapp</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-11">
                    <div class="taxi-card tax-mb">
                        <div class="swiper-slide">
                            <div class="tour-package-single2">
                                <div class="image">
                                    <img src="{{ asset('assets/images/custom/fronx.png') }}" class="img-fluid"
                                        alt="image">
                                    {{-- <span class="blog-date"><i class="bi bi-calendar-check"></i>From
                                                ₹2250</span> --}}
                                </div>
                                <div class="content">
                                    <h4><a href="{{ route('web.transport') }}">Maruti Fronx 4+1 Seater (New Model)</a>
                                    </h4>
                                    <p>Luxury and Comfort all Together a Premium Travel Experience, Ideal for 4 + 1 Pax
                                        Together
                                        or Extra Comfort Seekers
                                    </p>
                                    {{-- <a href="{{route('web.transportation-form')}}" class="read-more-btn sibling-2">Book Now<i
                                                    class="bi bi-arrow-right"></i></a> --}}
                                    <div class="tb-hd">
                                        <h4>For Booking</h4>
                                    </div>
                                    <div class="taxi-ord">
                                        <a href="{{ route('web.transportation-form') }}" class="taxi-q taxi-q-t">Send
                                            Query</a>
                                        <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                                src="{{ asset('assets/images/custom/viber.png') }}" alt="">
                                            Call
                                            Us</a>
                                        <a href="https://wa.me/918787488801?text=I%20am%20looking%20for%20booking%20a%20Fronx%20on%20your%20website%2C%20Kindly%20share%20the%20details."
                                            target="_blank" class="wt"><img
                                                src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                            Whatsapp</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-11">
                    <div class="taxi-card tax-mb">
                        <div class="swiper-slide">
                            <div class="tour-package-single2">
                                <div class="image">
                                    <img src="{{ asset('assets/images/custom/dzire.png') }}" class="img-fluid"
                                        alt="image">
                                    {{-- <span class="blog-date"><i class="bi bi-calendar-check"></i>From
                                                ₹2250</span> --}}
                                </div>
                                <div class="content">
                                    <h4><a href="{{ route('web.transport') }}">Maruti Dzire 4+1 Seater (New Model)</a></h4>
                                    <p>Best For Couples or Small Family of 3-4 People. Comfortable Vehicle for Long Journey
                                        With
                                        Sufficient of Boot Space.
                                    </p>
                                    {{-- <a href="{{route('web.transportation-form')}}" class="read-more-btn sibling-2">Book Now<i
                                                    class="bi bi-arrow-right"></i></a> --}}
                                    <div class="tb-hd">
                                        <h4>For Booking</h4>
                                    </div>
                                    <div class="taxi-ord">
                                        <a href="{{ route('web.transportation-form') }}" class="taxi-q taxi-q-t">Send
                                            Query</a>
                                        <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                                src="{{ asset('assets/images/custom/viber.png') }}" alt="">
                                            Call
                                            Us</a>
                                        <a href="https://wa.me/918787488801?text=I%20am%20looking%20for%20booking%20a%20Dzire%20on%20your%20website%2C%20Kindly%20share%20the%20details."
                                            target="_blank" class="wt"><img
                                                src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                            Whatsapp</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-11">
                    <div class="taxi-card tax-mb">
                        <div class="swiper-slide">
                            <div class="tour-package-single2">
                                <div class="image">
                                    <img src="{{ asset('assets/images/custom/traveller.png') }}" class="img-fluid"
                                        alt="image">
                                </div>
                                <div class="content">
                                    <h4><a href="{{ route('web.taxi') }}">13, 17 & 26 Seater Tempo Traveller</a></h4>
                                    <p>Book Reliable 13, 17 and 26 Seater Tempo Traveller for Corporate Travel, Events,
                                        Group Tours and Family Trips now at Affordable Prices!
                                    </p>
                                    <div class="tb-hd">
                                        <h4>For Booking</h4>
                                    </div>
                                    <div class="taxi-ord">
                                        <a href="{{ route('web.transportation-form') }}" class="taxi-q taxi-q-t">Send
                                            Query</a>
                                        <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                                src="{{ asset('assets/images/custom/viber.png') }}" alt="">
                                            Call
                                            Us</a>
                                        <a href="https://wa.me/918787488801?text=I%20am%20looking%20for%20booking%20a%20Traveller%20on%20your%20website%2C%20Kindly%20share%20the%20details."
                                            target="_blank" class="wt"><img
                                                src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                            Whatsapp</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-11">
                    <div class="taxi-card tax-mb">
                        <div class="swiper-slide">
                            <div class="tour-package-single2">
                                <div class="image">
                                    <img src="{{ asset('assets/images/custom/ertiga.png') }}" class="img-fluid"
                                        alt="image">
                                    {{-- <span class="blog-date"><i class="bi bi-calendar-check"></i>From
                                                ₹2250</span> --}}
                                </div>
                                <div class="content">
                                    <h4><a href="{{ route('web.transport') }}">Maruti Ertiga 6+1 Seater (New Model)</a>
                                    </h4>
                                    <p>Luxury and Comfort all Together. 6 + 1 Seater Ertiga, Perfect for Family Vacations,
                                        City
                                        Rides, and Long-Distance Travel. Affordable Rates!
                                    </p>
                                    {{-- <a href="{{route('web.transportation-form')}}" class="read-more-btn sibling-2">Book Now<i
                                                    class="bi bi-arrow-right"></i></a> --}}
                                    <div class="tb-hd">
                                        <h4>For Booking</h4>
                                    </div>
                                    <div class="taxi-ord">
                                        <a href="{{ route('web.transportation-form') }}" class="taxi-q taxi-q-t">Send
                                            Query</a>
                                        <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                                src="{{ asset('assets/images/custom/viber.png') }}" alt="">
                                            Call
                                            Us</a>
                                        <a href="https://wa.me/918787488801?text=I%20am%20looking%20for%20booking%20a%20Ertiga%20on%20your%20website%2C%20Kindly%20share%20the%20details."
                                            target="_blank" class="wt"><img
                                                src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                            Whatsapp</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-4 col-11">
                    <div class="taxi-card tax-mb">
                        <div class="swiper-slide">
                            <div class="tour-package-single2">
                                <div class="image">
                                    <img src="{{ asset('assets/images/custom/sumo.png') }}" class="img-fluid"
                                        alt="image">
                                </div>
                                <div class="content">
                                    <h4><a href="{{ route('web.taxi') }}">Tata Sumo 10+1 Seater</a></h4>
                                    <p>Comfortable and a Budget Friendly Travel Experience, Tata Sumo Ideal for 10 + 1 Pax
                                        Together or Affordable Rates!
                                    </p>
                                    <div class="tb-hd">
                                        <h4>For Booking</h4>
                                    </div>
                                    <div class="taxi-ord">
                                        <a href="{{ route('web.transportation-form') }}" class="taxi-q taxi-q-t">Send
                                            Query</a>
                                        <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                                src="{{ asset('assets/images/custom/viber.png') }}" alt="">
                                            Call
                                            Us</a>
                                        <a href="https://api.whatsapp.com/send?phone=918787488801" class="wt"><img
                                                src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                            Whatsapp</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
                <div class="col-lg-4 col-11">
                    <div class="taxi-card tax-mb">
                        <div class="swiper-slide">
                            <div class="tour-package-single2">
                                <div class="image">
                                    <img src="{{ asset('assets/images/custom/brezza.png') }}" class="img-fluid"
                                        alt="image">
                                </div>
                                <div class="content">
                                    <h4><a href="{{ route('web.taxi') }}">Brezza or Venue 4+1 (New Model)</a></h4>
                                    <p>Ideal for Small Families or Groups of up to 4 People. A Compact SUV with a Stylish
                                        Design
                                        and Ample Luggage Space for a Comfortable Ride.
                                    </p>
                                    <div class="tb-hd">
                                        <h4>For Booking</h4>
                                    </div>
                                    <div class="taxi-ord">
                                        <a href="{{ route('web.transportation-form') }}" class="taxi-q taxi-q-t">Send
                                            Query</a>
                                        <a href="tel:8787488801" class="call-btn call-btn-t"><img
                                                src="{{ asset('assets/images/custom/viber.png') }}" alt="">
                                            Call
                                            Us</a>
                                        <a href="https://wa.me/918787488801?text=I%20am%20looking%20for%20booking%20a%20Venue%20on%20your%20website%2C%20Kindly%20share%20the%20details."
                                            target="_blank" class="wt"><img
                                                src="{{ asset('assets/images/custom/what.png') }}" alt="">
                                            Whatsapp</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
                        <a href="{{ route('web.tempo') }}" class="eg-btn btn--primary2 btn--lg d-flex new-l">Traveller
                            Booking</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
