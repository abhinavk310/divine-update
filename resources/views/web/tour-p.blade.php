@extends('web.template.master')
@section('content')
    <!-- ========== inner-banner-section start============= -->

    <div class="inner-banner-section">
        <img src="{{ asset('assets/images/bg/inner-banner-vctr.png') }}" class="inner-banner-vector" alt="image">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-md-10 col-sm-12">
                    <div class="breadcrumb-area">
                        <span>Explore Breathtaking Destinations</span>
                        <h2>Tour Packages</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============  inner-banner-section end=============== -->

    <div class="destination-section des-sec">
        <div class="container">
            <div class="row">

                {{-- 1. Meghalaya --}}
                <div class="col-lg-4">
                    <div class="destination-single1 des-p">
                        <a href="{{ route('web.tour.grid.by.category', ['category' => 'meghalaya']) }}">
                            <img src="{{ asset('assets/images/custom/dest/ml.png') }}" class="destination-img img-fluid"
                                alt="image">
                            <div class="content rel-p">
                                <div class="text-wrap">
                                    <h4>Meghalaya</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- 2. Assam & Meghalaya --}}
                <div class="col-lg-4">
                    <div class="destination-single1 des-p">
                        <a href="{{ route('web.tour.grid.by.category', ['category' => 'assam-meghalaya']) }}">
                            <img src="{{ asset('assets/images/custom/tgrid/assam1.png') }}"
                                class="destination-img img-fluid" alt="image">
                            <div class="content rel-p">
                                <div class="text-wrap">
                                    <h4>Assam &amp; Meghalaya</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- 3. Meghalaya & Arunachal Pradesh --}}
                <div class="col-lg-4">
                    <div class="destination-single1 des-p">
                        <a href="{{ route('web.tour.grid.by.category', ['category' => 'meghalaya-arunachal-pradesh']) }}">
                            <img src="{{ asset('assets/images/custom/tgrid/ap1.png') }}" class="destination-img img-fluid"
                                alt="image">
                            <div class="content rel-p">
                                <div class="text-wrap">
                                    <h4>Meghalaya &amp; Arunachal Pradesh</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- 4. Arunachal Pradesh --}}
                <div class="col-lg-4">
                    <div class="destination-single1 des-p">
                        <a href="{{ route('web.tour.grid.by.category', ['category' => 'arunachal-pradesh']) }}">
                            <img src="{{ asset('assets/images/custom/tgrid/ap2.png') }}" class="destination-img img-fluid"
                                alt="image">
                            <div class="content rel-p">
                                <div class="text-wrap">
                                    <h4>Arunachal Pradesh</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- 5. Assam & Arunachal Pradesh --}}
                <div class="col-lg-4">
                    <div class="destination-single1 des-p">
                        <a href="{{ route('web.tour.grid.by.category', ['category' => 'assam-arunachal-pradesh']) }}">
                            <img src="{{ asset('assets/images/custom/tgrid/assam3.png') }}"
                                class="destination-img img-fluid" alt="image">
                            <div class="content rel-p">
                                <div class="text-wrap">
                                    <h4>Assam &amp; Arunachal Pradesh</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- 6. Assam, Meghalaya & Arunachal Pradesh --}}
                <div class="col-lg-4">
                    <div class="destination-single1 des-p">
                        <a href="{{ route('web.tour.grid.by.category', ['category' => 'assam-meghalaya-arunachal']) }}">
                            <img src="{{ asset('assets/images/custom/tgrid/megh1.png') }}"
                                class="destination-img img-fluid" alt="image">
                            <div class="content rel-p">
                                <div class="text-wrap">
                                    <h4>Assam, Meghalaya &amp; Arunachal Pradesh</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- 7. Assam --}}
                <div class="col-lg-4">
                    <div class="destination-single1 des-p">
                        <a href="{{ route('web.tour.grid.by.category', ['category' => 'assam']) }}">
                            <img src="{{ asset('assets/images/custom/tgrid/assam2.png') }}"
                                class="destination-img img-fluid" alt="image">
                            <div class="content rel-p">
                                <div class="text-wrap">
                                    <h4>Assam</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- 8. Tripura --}}
                <div class="col-lg-4">
                    <div class="destination-single1 des-p">
                        <a href="{{ route('web.tour.grid.by.category', ['category' => 'tripura']) }}">
                            <img src="{{ asset('assets/images/custom/tgrid/tripura1.png') }}"
                                class="destination-img img-fluid" alt="image">
                            <div class="content rel-p">
                                <div class="text-wrap">
                                    <h4>Tripura</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- 9. Nagaland --}}
                <div class="col-lg-4">
                    <div class="destination-single1 des-p">
                        <a href="{{ route('web.tour.grid.by.category', ['category' => 'nagaland']) }}">
                            <img src="{{ asset('assets/images/custom/tgrid/nagaland1.png') }}"
                                class="destination-img img-fluid" alt="image">
                            <div class="content rel-p">
                                <div class="text-wrap">
                                    <h4>Nagaland</h4>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>


        <section class="enquire-sec">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-2">
                        <div class="enq-btn">
                            <a href="{{ route('web.taxi') }}" class="eg-btn btn--primary2 btn--lg d-flex new-l">Taxi
                                Booking</a>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div class="enq-btn">
                            <a href="{{ route('web.tempo') }}" class="eg-btn btn--primary2 btn--lg d-flex new-l">Traveller
                                Booking</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
