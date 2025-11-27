@extends('web.template.master')
@section('content')
    <!-- ========== inner-banner-section start============= -->

    <div class="inner-banner-section">
        <img src="{{ asset('assets/images/bg/inner-banner-vctr.png') }}" class="inner-banner-vector" alt="image">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-md-10 col-sm-12">
                    <div class="breadcrumb-area">
                        <span>Get in Touch</span>
                        <h2>Let’s have a talk together</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============  inner-banner-section end=============== -->


    <!-- =============== info-section start  =============== -->

    <div class="info-section c-p">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="info-single">
                        <div class="info-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div class="info-text">
                            <h3>Address</h3>
                            <p>Rynjah Main Rd, R. R. Colony, Rynjah, Shillong, Meghalaya - 793006</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="info-single">
                        <div class="info-icon">
                            <i class='bx bx-phone-call'></i>
                        </div>
                        <div class="info-text">
                            <h3>Call Us!</h3>
                            <a href="tel:8787488801">+918787488801</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="info-single">
                        <div class="info-icon">
                            <i class='bx bx-envelope'></i>
                        </div>
                        <div class="info-text">
                            <h3>Email Info</h3>
                            <a href="mailto:thedivinetravel01@gmail.com"><span
                                    class="__cf_email__">thedivinetravel01@gmail.com</span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =============== info-section end  =============== -->

    <!-- =============== contact-form-section start  =============== -->

    <div class="contact-section contact-sec">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 text-center">
                    <div class="section-title1">
                        <span>Reservation Form</span>
                        <h2>Let’s Get in Touch</h2>
                        <img src="{{ asset('assets/images/icons/section-title-vector.svg') }}" alt="image">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-12">
                    <div class="contact-from-wrapper">
                        {{-- <form action="{{ route('contact.submit') }}" method="post"> --}}
                            {{-- @csrf --}}
                        <form action="https://formspree.io/f/mkgloaal" method="post">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-inner">
                                        <input type="text" name="contact-dest" id="contact-dest"
                                            placeholder="Enter your Destination*:">
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-inner">
                                        <input type="text" placeholder="Your Name*:" name="name"
                                            value="{{ old('name') }}" required>
                                        @error('name')
                                            <span style="color: red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-inner">
                                        <input type="email" name="email" placeholder="Your Email:"
                                            value="{{ old('email') }}">
                                        @error('email')
                                            <span style="color: red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-inner">
                                        <input type="number" name="phone" placeholder="Your Phone Number*:"
                                            value="{{ old('phone') }}" required>
                                        @error('phone')
                                            <span style="color: red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-inner">
                                        <textarea name="message" rows="5" placeholder="Type Your Message...">{{ old('message') }}</textarea>
                                        @error('message')
                                            <span style="color: red">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" class="eg-btn btn--primary btn--lg submit-btn">Submit
                                        Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="map-cont">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3598.9459396430225!2d91.91403757539416!3d25.573465277470678!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x375079ebeb21d41f%3A0x1c6aa96505a14ae8!2sTHE%20DIVINE%20TRAVEL!5e0!3m2!1sen!2sin!4v1739968354778!5m2!1sen!2sin"
                            width="100%" height="520px" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =============== contact-form-section end  =============== -->
@endsection
