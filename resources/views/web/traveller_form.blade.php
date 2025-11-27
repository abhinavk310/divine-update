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
                        <h2>Book Your Wheels Now</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="tf-sec">
        <container>
            <div class="row justify-content-center">
                <div class="col-lg-6 col-11">
                    {{-- <form class="trans-form" method="POST" action="{{ route('traveller_form.submit') }}">
                        @csrf --}}
                    <form class="trans-form" method="POST" action="https://formspree.io/f/mvgjzjon">
                        
                        <div class="row justify-content-center">
                            <div class="col-lg-12">
                                <div class="form-cont">
                                    <label for="vehicle">Vehicle</label>
                                    <select name="vehicle" id="vehicle">
                                        <option value="" selected disabled>Select Vehicle</option>
                                        <option value="12 Seater Tempo Traveller">12 Seater Tempo Traveller</option>
                                        <option value="13 Seater Tempo Traveller">13 Seater Tempo Traveller</option>
                                        <option value="15 Seater Tempo Traveller">15 Seater Tempo Traveller</option>
                                        <option value="17 Seater Tempo Traveller">17 Seater Tempo Traveller</option>
                                        <option value="26 Seater Tempo Traveller">26 Seater Tempo Traveller</option>

                                    </select>
                                    @error('vehicle')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- <div class="col-lg-12">
                                <div class="form-cont">
                                    <label for="location">Pickup Location</label>
                                    <input type="text" name="location" id="location" value="{{ old('location') }}">
                                    @error('location')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div> --}}

                            <div class="col-lg-6 col-6">
                                <div class="form-cont">
                                    <label for="date">Travel Date</label>
                                    <input type="date" name="date" id="date" value="{{ old('date') }}">
                                    @error('date')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="form-cont">
                                    <label for="noptravs" class="time-label">Number of Person</label>
                                    <input type="number" name="nop-travs" id="noptravs" value="">
                                </div>
                            </div>

                            <div class="col-lg-6 col-6">
                                <div class="form-cont">
                                    <label for="placestraveller">Tour Details - Places to Visit</label>
                                    <textarea name="placetraveller" id="placetraveller" rows="5"></textarea>
                                </div>
                            </div>

                            {{-- <div class="col-lg-12">
                                <div class="form-cont">
                                    <label for="drop_location">Drop Location</label>
                                    <input type="text" name="drop_location" id="drop_location"
                                        value="{{ old('drop_location') }}">
                                    @error('drop_location')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6 col-6">
                                <div class="form-cont">
                                    <label for="drop_date">Drop Date</label>
                                    <input type="date" name="drop_date" id="drop_date" value="{{ old('drop_date') }}">
                                    @error('drop_date')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6 col-6">
                                <div class="form-cont">
                                    <label for="drop_time" class="time-label">Drop Time</label>
                                    <input type="time" name="drop_time" id="drop_time" value="{{ old('drop_time') }}">
                                    @error('drop_time')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-cont">
                                    <label>Number of Person</label>
                                    <div class="nop">
                                        <div class="nop-item">
                                            <label for="total">Total</label>
                                            <input type="number" name="total" id="total" min="0"
                                                max="99" value="{{ old('total') }}">
                                            @error('total')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="nop-item">
                                            <label for="adult">Adult</label>
                                            <input type="number" name="adult" id="adult" min="0"
                                                max="99" value="{{ old('adult') }}">
                                            @error('adult')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="nop-item">
                                            <label for="children">Children</label>
                                            <input type="number" name="children" id="children" min="0"
                                                max="99" value="{{ old('children') }}">
                                            @error('children')
                                                <span style="color: red">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                            <div class="col-lg-12">
                                <div class="form-cont">
                                    <label for="name">Name*</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                                        required>
                                    @error('name')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6 col-6">
                                <div class="form-cont">
                                    <label for="phone">Contact Number*</label>
                                    <input type="number" name="phone" id="phone" value="{{ old('phone') }}"
                                        required>
                                    @error('phone')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-6 col-6">
                                <div class="form-cont">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}">
                                    @error('email')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            {{-- <div class="col-lg-12">
                                <div class="form-cont">
                                    <label for="place">Places to travel</label>
                                    <textarea name="place" id="place">{{ old('place') }}</textarea>
                                    @error('place')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="form-cont">
                                    <label for="message">Message</label>
                                    <textarea name="message" id="message">{{ old('message') }}</textarea>
                                    @error('message')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div> --}}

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
