@extends('web.template.master')
@section('content')
    <!-- ========== inner-banner-section start============= -->

    <div class="inner-banner-section">
        <img src="{{ asset('assets/images/bg/inner-banner-vctr.png') }}" class="inner-banner-vector" alt="image">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8 col-md-10 col-sm-12">
                    <div class="breadcrumb-area">
                        <span>Memories Captured</span>
                        <h2>Get A Glimpse of the Journeys</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===============  inner-banner-section end=============== -->

    <section class="gal-sec">
        <div class="container">
            <div class="row justify-content-center">
                @foreach ($images as $item)
                    <div class="col-lg-4 col-md-4 col-sm-4 col-6">
                        <div class="image-gallery-single position-relative">
                            <div class="image-view">
                                <a href="{{ asset('backend_images/' . $item->name) }}" class="video-icon image-open"><i
                                        class="bi bi-binoculars"></i></a>
                            </div>
                            <img src="{{ asset('backend_images/' . $item->name) }}" class="img-fluid" alt="image">
                        </div>
                    </div>
                @endforeach
              
            </div>
        </div>
    </section>
@endsection
