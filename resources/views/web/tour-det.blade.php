@extends('web.template.master')
@section('content')
    <!-- ========== inner-banner-section start============= -->

    <div class="des-bg">
        <div class="inner-banner-section">
            <img src="{{ asset('assets/images/bg/inner-banner-vctr.png') }}" class="inner-banner-vector" alt="image">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-md-10 col-sm-12">
                        <div class="breadcrumb-area">
                            <span>Explore Breathtaking Destinations</span>
                            <h2>From Scenic Hills to Serene Beaches</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===============  inner-banner-section end=============== -->

        <div class="destination-details-section dest-sec">
            <div class="container">
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-8 col-8">
                        <div class="t-img">
                            <img src="{{ asset('backend_images/' . $data->image_one) }}" alt="" class="des-img">
                        </div>
                    </div>
                    <div class="col-lg-4 col-4">
                        <div class="t-img2">
                            <img src="{{ asset('backend_images/' . $data->image_two) }}" alt="" class="des-img">
                        </div>
                        <div class="t-img2">
                            <img src="{{ asset('backend_images/' . $data->image_three) }}" alt="" class="des-img">
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="destination-details">
                            <div class="des-top t-bg">
                                <p>{{ $data->stay }}</p>
                                <h2>{{ $data->heading }}</h2>
                                <div class="des-md">
                                    <p class="iter-pr">Package starting price: <span>₹ {{ $data->price }}/-</span> per
                                        person</p>
                                    {{-- <a href="#" class="down-it">Download Itinerary</a> --}}
                                    {{-- <a href="https://api.whatsapp.com/send?phone=918787488801" target='_blank'
                                        class="wt"><img src="{{ asset('assets/images/custom/what.png') }}"
                                            alt="">
                                        Whatsapp</a> --}}
                                </div>
                            </div>
                            <div class="des-ic t-bg">
                                <div class="row">
                                    <div class="col-lg-2 col-3">
                                        <div class="icon-div">
                                            <img src="{{ asset('assets/images/custom/hotel.png') }}" alt="">
                                            <p>Accomodations included</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-3">
                                        <div class="icon-div">
                                            <img src="{{ asset('assets/images/custom/car.png') }}" alt="">
                                            <p>Transportation included</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-3">
                                        <div class="icon-div">
                                            <img src="{{ asset('assets/images/custom/binocular.png') }}" alt="">
                                            <p>Sightseeings included</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-2 col-3">
                                        <div class="icon-div">
                                            <img src="{{ asset('assets/images/custom/breakfast.png') }}" alt="">
                                            <p>Breakfast included</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="package-hl t-bg">
                                <h2>Overview</h2>
                                <p>{!! $details ? $details->desc_one : '' !!}</p>
                            </div>
                            <div class="package-hl t-bg">
                                <h2>Package Highlights</h2>
                                <p>{!! $details ? $details->desc_two : '' !!}</p>
                            </div>
                            <div class="linkers t-bg pd-10">
                                <ul class="link-ul">
                                    <li><a href="#itin">Itinerary</a></li>
                                    <li><a href="#trip-sum">Trip Summary</a></li>
                                    {{-- <li><a href="">Packages</a></li> --}}
                                    <li><a href="#inclusion">Inclusions</a></li>
                                    <li><a href="#bpolicy">Booking Policy</a></li>
                                    <li><a href="#things">Things to carry</a></li>
                                    <li><a href="#testimonials-p">Reviews</a></li>
                                </ul>
                            </div>
                            <div class="itinerary t-bg" id="itin">
                                <h2>Itinerary</h2>
                                @foreach ($itinerary as $item)
                                    <div class="iti-card">
                                        <h3><span>Day {{ $item->day }} </span> {{ $item->heading }}</h3>
                                        <p>{!! $item->desc !!}</p>
                                    </div>
                                @endforeach
                            </div>
                            <div class="t-sum t-bg" id="trip-sum">
                                <h2>Trip Summary</h2>
                                @foreach ($trip as $item)
                                    <div class="t-card">
                                        <h3><span>Day {{ $item->day }} - </span> {{ $item->heading }}</h3>
                                        <ul>
                                            <li><img src="{{ asset('assets/images/custom/taxi.png') }}" alt="">
                                                <strong>Transfer:
                                                </strong>{!! $item->desc !!}
                                            </li>
                                            <li><img src="{{ asset('assets/images/custom/sights.png') }}"
                                                    alt=""><strong>Sightseeing:
                                                </strong>{!! $item->desc_two !!}</li>
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 ord-22">
                        <div class="destination-sidebar pl-8">
                            <div class="desti-sidebar-widget eq-form t-bg" id="pform">
                                <div class="side-f-hd">
                                    <div class="side-top">
                                        {{-- <img src="{{ asset('assets/images/custom/des-img.png') }}" alt=""> --}}
                                        <div class="price-hd">
                                            <h2>For Enquiry , Contact Us !</h2>
                                        </div>
                                    </div>
                                </div>
                                {{-- <form action="{{ route('tourform.submit') }}" class="page-form" method="post">
                                    @csrf --}}
                                <form action="https://formspree.io/f/mwpdvdkd" class="page-form" method="post">
                                   
                                    <div class="row">

                                        {{-- Package Name --}}
                                        <div class="col-lg-12">
                                            <input type="text" name="pname" value="{{ old('pname') }}"
                                                placeholder="Enter Package Name">
                                            @error('pname')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Travelling Date --}}
                                        <div class="col-lg-12">
                                            <input type="text" name="date" id="dateField"
                                                placeholder="Enter Travelling Date" onfocus="(this.type='date')"
                                                onblur="if(!this.value) this.type='text'" value="{{ old('date') }}">
                                            @error('date')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Number of Persons --}}
                                        <div class="col-lg-12">
                                            {{-- <label for="" class="nump">Number of Person</label>
                                            <div class="nop nop2">
                                                <div class="nop-item">
                                                    <label for="adult">Adult</label>
                                                    <input type="number" name="adult" id="adult" min="0"
                                                        max="20" value="{{ old('adult') }}">
                                                    @error('adult')
                                                        <span style="color: red">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="nop-item">
                                                    <label for="children">Children <span>(Below 5 Years)</span></label>
                                                    <input type="number" name="children" id="children" min="0"
                                                        max="20" value="{{ old('children') }}">
                                                    @error('children')
                                                        <span style="color: red">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div> --}}
                                            <input type="number" name="nop" placeholder="Number of Person">
                                        </div>

                                        {{-- Booking Type --}}
                                        {{-- <div class="col-lg-12">
                                            <label for="" class="time-label">Select Package</label>
                                            <div class="radio-select">
                                                <div class="rad-inp">
                                                    <input type="radio" name="book" id="fpack"
                                                        value="Full Package Booking"
                                                        {{ old('book') == 'Full Package Booking' ? 'checked' : '' }}>
                                                    <label for="fpack">Full Package Booking</label>
                                                </div>
                                                <div class="rad-inp">
                                                    <input type="radio" name="book" id="cpack"
                                                        value="Only Cab Booking"
                                                        {{ old('book') == 'Only Cab Booking' ? 'checked' : '' }}>
                                                    <label for="cpack">Only Cab Booking</label>
                                                </div>
                                            </div>
                                            @error('book')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                                        {{-- Name --}}
                                        <div class="col-lg-12">
                                            <input type="text" name="name" value="{{ old('name') }}"
                                                placeholder="Enter your Name*" required>
                                            @error('name')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Mobile --}}
                                        <div class="col-lg-12">
                                            <input type="number" name="mobile" value="{{ old('mobile') }}"
                                                placeholder="Enter your Contact Number*" required>
                                            @error('mobile')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Email --}}
                                        <div class="col-lg-12">
                                            <input type="email" name="email" value="{{ old('email') }}"
                                                placeholder="Enter your Email">
                                            @error('email')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        {{-- Message --}}
                                        {{-- <div class="col-lg-12">
                                            <textarea name="message" placeholder="Your Message">{{ old('message') }}</textarea>
                                            @error('message')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div> --}}

                                        {{-- Submit --}}
                                        <div class="col-lg-12">
                                            <button type="submit" class="btn--primary btn--lg">Submit Now</button>
                                        </div>

                                    </div>
                                </form>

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
                            <div class="desti-sidebar-widget tour-package">
                                <h4 class="widget-title">Related Packages</h4>
                                <ul class="tour-package-list">
                                    @foreach ($similar_treks as $item)
                                        <li>
                                            <div class="sidebar-package-single">
                                                <div class="package-image d-side">
                                                    <img src="{{ asset('backend_images/' . $item->image_one) }}"
                                                        alt="image">
                                                </div>
                                                <div class="package-content">
                                                    <h5><a href="#">{{ $item->heading }}</a></h5>
                                                    <!-- <span><i class="bi bi-clock"></i> 02 Days 01 Night</span>
                                                                                                                                                                                        <p class="package-price">From $200</p> -->
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="inclusion t-bg" id="inclusion">
                            <h2>Inclusions And Exclusions in the Package</h2>
                            <div class="inc-card">
                                <div class="inc-div">
                                    <h3><span>Inclusions</h3>
                                    <ul class="inc-ul">
                                        @foreach ($inclusion as $item)
                                            <li>{!! $item->desc !!}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="inc-div">
                                    <h3><span>Exclusions</h3>
                                    <ul class="exc-ul">
                                        @foreach ($exclusion as $item)
                                            <li>{!! $item->desc !!}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="inclusion t-bg" id="bpolicy">
                            <h2>Booking Policy</h2>
                            <div class="inc-card">
                                <div class="inc-div">
                                    <h3><span>Confirmation Policy</h3>
                                    <ul class="inc-ul">
                                        @foreach ($confirmation as $item)
                                            <li>{!! $item->desc !!}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="inc-div">
                                    <h3><span>Cancellation Policy</h3>
                                    <ul class="exc-ul">
                                        @foreach ($cancellation as $item)
                                            <li>{!! $item->desc !!}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="inclusion t-bg" id="things">
                            <h2>Things to carry</h2>
                            <div class="inc-card">
                                <ul class="inc-ul colm-2">
                                    @foreach ($thing as $item)
                                        <li>{{ $item->heading }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="testimonials-p t-bg" id="testimonials-p">

                            <h2>Testimonials</h2>
                            <div class="swiper testimonial2-slider iti-tes">
                                <div class="swiper-wrapper">

                                    @foreach ($test as $item)
                                        <div class="swiper-slide">
                                            <div class="testimonial-single1 siblling-2">
                                                <svg width="238" height="238" viewBox="0 0 238 238"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g opacity="0.05">
                                                        <path
                                                            d="M65.45 15.6653C64.7992 16.409 52.5273 31.7954 38.1637 49.8778C17.4781 76.002 12.0859 83.1141 12.0859 84.1368C12.0859 85.2524 12.7832 86.0426 16.1301 88.8317C18.4078 90.6446 23.1492 95.1536 26.7285 98.7329C41.2316 113.375 49.7383 127.693 52.7133 142.335C53.6895 146.984 53.6895 156.141 52.7133 161.812C49.8313 178.825 38.5355 199.232 22.6844 216.152C20.0348 218.941 19.0586 220.336 19.0586 221.219C19.0586 224.241 21.1969 224.287 28.0766 221.405C47.6 213.177 67.2164 200.115 81.5801 185.705C100.174 167.111 111.051 146.751 115.56 122.254C116.862 115.328 116.769 102.173 115.374 95.386C110.029 68.9829 95.2 41.836 73.9102 19.384C68.6109 13.8059 67.5883 13.3876 65.45 15.6653ZM74.7004 28.1231C90.6445 46.5774 102.452 67.4024 108.076 87.1118C113.004 104.497 112.632 118.07 106.635 136.432C96.827 166.414 72.3297 193.003 38.1172 210.76C32.9574 213.456 32.0277 213.782 32.7715 212.806C41.557 201.324 44.8574 196.304 48.9945 188.262C53.55 179.29 56.7109 169.761 58.152 160.743C59.0352 154.932 58.4773 143.451 57.0363 137.966C53.1316 123.137 44.532 109.145 30.7262 95.293C26.9609 91.5278 22.6379 87.3442 21.0574 85.9497L18.1754 83.4395L43.091 52.1555L67.9602 20.8715L69.1223 21.9407C69.773 22.545 72.2832 25.2876 74.7004 28.1231Z" />
                                                        <path
                                                            d="M174.688 15.6652C174.037 16.4089 161.766 31.7953 147.402 49.8777C126.716 76.0019 121.324 83.114 121.324 84.1367C121.324 85.2523 122.021 86.0425 125.415 88.8316C127.646 90.6445 132.387 95.1535 135.967 98.7327C150.47 113.375 158.977 127.693 161.952 142.335C162.928 146.984 162.928 156.141 161.952 161.812C161.068 166.879 158.698 174.688 156.188 180.452C151.307 191.701 141.452 206.112 131.318 216.803C129.18 219.081 128.297 220.382 128.297 221.266C128.297 224.241 130.435 224.287 137.315 221.405C161.44 211.271 185.705 193.514 200.441 175.246C211.132 161.998 219.267 145.868 223.079 130.389C225.17 121.928 225.635 118.07 225.635 109.006C225.635 101.15 225.542 99.523 224.38 94.3167C218.755 68.0066 204.206 41.557 183.148 19.3839C177.849 13.8058 176.827 13.3875 174.688 15.6652ZM186.356 30.9121C206.67 55.2699 219.732 84.0902 220.661 106.449C221.312 121.975 216.106 140.615 206.623 156.838C193.84 178.779 171.992 198.442 145.868 211.55C141.824 213.596 141.312 213.735 142.056 212.759C151.353 200.673 154.607 195.653 158.977 186.635C162.416 179.616 164.834 172.968 166.507 165.949C167.39 162.091 167.53 160.278 167.53 152.004C167.53 143.172 167.437 142.149 166.321 137.966C162.23 122.905 153.724 109.145 139.964 95.2929C136.199 91.5277 131.876 87.3441 130.296 85.9495L127.414 83.4394L152.376 52.1089L177.291 20.732L180.266 23.9859C181.94 25.7523 184.682 28.8667 186.356 30.9121Z" />
                                                    </g>
                                                </svg>
                                                <!-- <ul class="star-list">
                                                                                                                                                                                                                    <li><i class="bi bi-star-fill"></i></li>
                                                                                                                                                                                                                    <li><i class="bi bi-star-fill"></i></li>
                                                                                                                                                                                                                    <li><i class="bi bi-star-fill"></i></li>
                                                                                                                                                                                                                    <li><i class="bi bi-star-fill"></i></li>
                                                                                                                                                                                                                    <li><i class="bi bi-star-half"></i></li>
                                                                                                                                                                                                                </ul> -->
                                                <div class="testi-author">
                                                    <div class="image">
                                                        <img src="{{ asset('backend_images/' . $item->image_one) }}"
                                                            alt="image">
                                                    </div>
                                                    <div class="author-text">
                                                        <h5>{{ $item->name }}</h5>
                                                        <div class="star-rating">
                                                            <span>&#9733;</span> <!-- Full -->
                                                            <span>&#9733;</span> <!-- Full -->
                                                            <span>&#9733;</span> <!-- Full -->
                                                            <span>&#9733;</span> <!-- Full -->
                                                            <span>&#9733;</span> <!-- Full -->
                                                            <span class="r-month">2 months</span>
                                                        </div>
                                                        <img src="{{ asset('assets/images/custom/g-reviews.png') }}"
                                                            alt="" class="g-reviews">
                                                    </div>
                                                </div>
                                                <p>{!! $item->desc !!}</p>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                        <div class="testimonials-p t-bg">
                            <h2>Related Packages</h2>
                            <div class="swiper testimonial-new-slider2">
                                <div class="swiper-wrapper">

                                    @foreach ($similar_treks as $item)
                                        <div class="swiper-slide">
                                            <div class="deal-single1">
                                                <div class="deal-image">
                                                    <img src="{{ asset('backend_images/' . $item->image_one) }}"
                                                        class="img-fluid" alt="image">
                                                </div>
                                                <div class="deal-content">
                                                    <h4><a
                                                            href="{{ route('web.package.details', ['id' => $item->id]) }}">{{ $item->heading }}</a>
                                                    </h4>
                                                    {{-- <div class="price">
                                                    <span>From ₹ 2500</span><del>&nbsp; ₹ 4800</del>
                                                </div> --}}
                                                    <a href="{{ route('web.package.details', ['id' => $item->id]) }}"
                                                        class="eg-btn btn--primary-outline btn--md">Explore
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                            </div>
                        </div>
                        <div class="instagram-feed-section t-bg mb-0" id="gall">
                            <h2>Traveller's Gallery</h2>
                            <div class="container-fluid px-0">
                                <div class="swiper insta-feed-slider">
                                    <div class="swiper-wrapper">

                                        @foreach ($gallery as $item)
                                            <div class="swiper-slide">
                                                <div class="image-gallery-single position-relative">
                                                    <div class="image-view">
                                                        <a href="{{ asset('backend_images/' . $item->image_one) }}"
                                                            class="video-icon image-open"><i
                                                                class="bi bi-binoculars"></i></a>
                                                    </div>
                                                    <img src="{{ asset('backend_images/' . $item->image_one) }}"
                                                        class="img-fluid" alt="image">
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="call-wt">
            <a class="hm-call" href="#pform"><img src="{{ asset('assets/images/custom/message.png') }}"
                    alt=""></a>
            <a class="hm-wt" href="https://api.whatsapp.com/send?phone=918787488801" target="_blank"><img
                    src="{{ asset('assets/images/custom/hm-wt.png') }}" alt=""></a>
        </div>

        <div class="mob-call-wt dis-desk">
            <a href="#pform" class="mob-call"><img src="{{ asset('assets/images/custom/message.png') }}"
                    alt=""><span>Call Us</span></a>
            <a href="https://api.whatsapp.com/send?phone=918787488801" target="_blank" class="mob-wt"><img
                    src="{{ asset('assets/images/custom/hm-wt.png') }}" alt=""><span>Whatsapp Us</span></a>
        </div>

    </div>
@endsection
