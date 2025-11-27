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
                        <h2>Book Your Package Now</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="tf-sec">
        <container>
            <div class="row justify-content-center">
                <div class="col-lg-6 col-11">
                    {{-- <form class="trans-form" method="POST" action="{{ route('web.form_query.submit') }}">
                        @csrf --}}
                    <form class="trans-form" method="POST" action="https://formspree.io/f/mkgloaal">
                        
                        <div class="row justify-content-center">

                            <!-- Package Heading -->
                            <div class="col-lg-12 col-7">
                                <div class="form-cont">
                                    <label for="package_select">Package Heading</label>
                                    <input type="text" id="package_select" name="package_select"
                                        value="{{ old('package_select', $package->heading ?? '') }}" readonly>

                                    <input type="hidden" name="daytour_id"
                                        value="{{ old('daytour_id', $package->id ?? '') }}">

                                    @error('package_select')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>


                            <!-- Travel Date -->
                            <div class="col-lg-4 col-5">
                                <div class="form-cont">
                                    <label for="date">Travelling Date</label>
                                    <input type="date" id="date" name="date" value="{{ old('date') }}">
                                    @error('date')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Number of Persons -->
                            <div class="col-lg-8">
                                <div class="form-cont">
                                    <label class="nump">Number of Persons</label>
                                    <div class="nop nop2">
                                        <div class="nop-item">
                                            <label for="adult">Adult</label>
                                            <input type="number" id="adult" name="adult" min="0"
                                                max="99" value="{{ old('adult') }}">
                                            @error('adult')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="nop-item">
                                            <label for="children">Children <span>(Below 5 Years)</span></label>
                                            <input type="number" id="children" name="children" min="0"
                                                max="99" value="{{ old('children') }}">
                                            @error('children')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Package Type -->
                            <div class="col-lg-12">
                                <div class="form-cont">
                                    <label class="time-label">Select Package</label>
                                    <div class="radio-select">
                                        <div class="rad-inp">
                                            <input type="radio" name="package_type" value="Full Package Booking"
                                                id="fpack"
                                                {{ old('package_type') == 'Full Package Booking' ? 'checked' : '' }}>
                                            <label for="fpack">Full Package Booking</label>
                                        </div>
                                        <div class="rad-inp">
                                            <input type="radio" name="package_type" value="Only Cab Booking"
                                                id="cpack"
                                                {{ old('package_type') == 'Only Cab Booking' ? 'checked' : '' }}>
                                            <label for="cpack">Only Cab Booking</label>
                                        </div>
                                    </div>
                                    @error('package_type')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Name -->
                            <div class="col-lg-12">
                                <div class="form-cont">
                                    <label for="name">Name*</label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                                        required>
                                    @error('name')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Contact Number -->
                            <div class="col-lg-6 col-6">
                                <div class="form-cont">
                                    <label for="phone">Contact Number*</label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                        required>
                                    @error('phone')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-lg-6 col-6">
                                <div class="form-cont">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}">
                                    @error('email')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Message -->
                            <div class="col-lg-12">
                                <div class="form-cont">
                                    <label for="message">Message</label>
                                    <textarea id="message" name="message">{{ old('message') }}</textarea>
                                    @error('message')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-lg-3">
                                <button type="submit" class="form-btn">Submit</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </container>
    </section>
@endsection
