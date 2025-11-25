@extends('web.template.master')
@section('content')

<!-- ========== inner-banner-section start============= -->

<div class="inner-banner-section">
    <img src="{{asset('assets/images/bg/inner-banner-vctr.png')}}" class="inner-banner-vector" alt="image">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-md-10 col-sm-12">
                <div class="breadcrumb-area">
                    <span>Tailor-Made Travel Packages</span>
                    <h2>Destinations</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===============  inner-banner-section end=============== -->

<div class="destination-section des-sec">
    <div class="container">
        <div class="row justify-content-center">

             @foreach ($data as $item)
            <div class="col-lg-3 col-6">
                <div class="destination-single1 des-p">
                    <a href="{{route('web.desti-det',['id'=>$item->id])}}">
                        <img src="{{ asset('backend_images/' . $item->image) }}" class="destination-img img-fluid" alt="image">
                        <div class="content rel-p">
                            <div class="text-wrap">
                                <h4>{{$item->heading}}</h4>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
          @endforeach
        </div>
    </div>
    <section class="enquire-sec">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-2 col-4">
                    <div class="enq-btn">
                        <a href="#tour" class="eg-btn btn--primary2 btn--lg d-flex new-l">Tour Packages</a>
                    </div>
                </div>
                <div class="col-lg-2 col-4">
                    <div class="enq-btn">
                        <a href="{{ route('web.taxi') }}" class="eg-btn btn--primary2 btn--lg d-flex new-l">Taxi
                            Booking</a>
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
    </section>
</div>


@endsection