@extends('web.template.master')
@section('content')
    <!-- ========== inner-banner-section start============= -->

    <div class="inner-banner-section">
        <img src="{{ asset('backend_images/' . $data->image_one) }}" class="inner-banner-vector" alt="image">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-md-10 col-sm-12">
                    <div class="breadcrumb-area">
                        <span>{{ $data->heading_one }}</span>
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
                    <div class="destination-details des-main">
                        @forelse ($site as $index => $item)
                            <div
                                class="row {{ $index % 2 != 0 ? 'flex-row-reverse' : '' }} align-items-center justify-content-center gp-50">
                                <div class="col-lg-7">
                                    <h3>{{ $item->heading }}</h3>
                                    <p>{!! $item->desc_one !!}</p>
                                </div>
                                <div class="col-lg-5">
                                    <div class="des-det-img">
                                        <img src="{{ asset('backend_images/' . $item->image_one) }}" alt="">
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <h4 style="font-size:20px;">No content available.</h4>
                            </div>
                        @endforelse


                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="desti-sidebar-widget eq-form t-bg">
                        <div class="side-f-hd">
                            <div class="side-top">
                                {{-- <img src="{{ asset('assets/images/custom/des-img.png') }}" alt=""> --}}
                                <div class="price-hd">
                                    <h2>For Enquiry, Contact Us !</h2>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('desform.submit') }}" class="page-form" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="dest-menu">
                                        <select name="tdest" id="tdest">
                                            <option selected disabled value="0">- Select Travel Destination -</option>
                                            <option value="Meghalaya">Meghalaya</option>
                                            <option value="Assam & Meghalaya">Assam & Meghalaya</option>
                                            <option value="Meghalaya & Arunachal Pradesh">Meghalaya & Arunachal Pradesh
                                            </option>
                                            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                            <option value="Assam & Arunachal Pradesh">Assam & Arunachal Pradesh</option>
                                            <option value="Assam, Meghalaya & Arunachal Pradesh">Assam, Meghalaya &
                                                Arunachal
                                                Pradesh</option>
                                            <option value="Assam">Assam</option>
                                            <option value="Tripura">Tripura</option>
                                            <option value="Nagaland">Nagaland</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="dest-menu">
                                        <select name="dayplan" id="dayplan">
                                            <option selected disabled value="0">- How Many Days Tour Plan -</option>
                                            <option value="4 Day 3 Night">4 Day 3 Night</option>
                                            <option value="5 Day 4 Night">5 Day 4 Night</option>
                                            <option value="6 Day 5 Night">6 Day 5 Night</option>
                                            <option value="7 Day 6 Night">7 Day 6 Night</option>
                                            <option value="8 Day 7 Night">8 Day 7 Night</option>
                                            <option value="9 Day 8 Night">9 Day 8 Night</option>
                                            <option value="10 Day 9 Night">10 Day 9 Night</option>
                                            <option value="11 Day 10 Night">11 Day 10 Night</option>
                                            <option value="12 Day 11 Night">12 Day 11 Night</option>
                                            <option value="13 Day 12 Night">13 Day 12 Night</option>
                                            <option value="14 Day 13 Night">14 Day 13 Night</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-12">
                                    <input type="text" name="date" id="dateField" placeholder="Enter Travelling Date"
                                        value="{{ old('date') }}" onfocus="(this.type='date')"
                                        onblur="if(!this.value) this.type='text'">
                                    @error('date')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-lg-12">
                                    <input type="number" class="dest-num" name="member" min="1" max="99"
                                        placeholder="Enter Number of Persons" value="{{ old('member') }}">
                                    @error('member')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-lg-12">
                                    <input type="text" name="name" placeholder="Enter your Name*"
                                        value="{{ old('name') }}" required>
                                    @error('name')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-lg-12">
                                    <input type="number" name="mobile" placeholder="Enter your Contact Number*"
                                        value="{{ old('mobile') }}" required>
                                    @error('mobile')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-lg-12">
                                    <input type="email" name="email" placeholder="Enter your Email"
                                        value="{{ old('email') }}">
                                    @error('email')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-lg-12">
                                    <button type="submit" class="btn--primary btn--lg">Submit Now</button>
                                </div>
                            </div>
                        </form>

                    </div>
                    <div class="desti-sidebar-widget tour-package mrg-bt">
                        <ul class="bk-list">
                            <li class="tour-inbtn">
                                <div class="iter-btn">
                                    <a href="{{ route('web.tour-p') }}">Tour Packages</a>
                                </div>
                            </li>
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
                    <div class="destination-sidebar des-side">
                        <div class="desti-sidebar-widget tour-package">
                            <h4 class="widget-title">Other Destinations</h4>
                            <ul class="tour-package-list">

                                @foreach ($latest_tour as $item)
                                    <li>
                                        <a href="{{ route('web.desti-det', ['id' => $item->id]) }}">
                                            <div class="sidebar-package-single">
                                                <div class="package-image d-side">
                                                    <img src="{{ asset('backend_images/' . $item->image) }}"
                                                        alt="image">
                                                </div>
                                                <div class="package-content">
                                                    <h5><a
                                                            href="{{ route('web.desti-det', ['id' => $item->id]) }}">{{ $item->heading }}</a>
                                                    </h5>
                                                </div>
                                            </div>
                                        </a>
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
