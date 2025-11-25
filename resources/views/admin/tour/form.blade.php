@extends('admin.template.admin_master')

@section('page-title', 'Package')

@section('content')
    <div class="right_col" role="main">
        {{-- ListArea --}}
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title">
                        @if (isset($data) && !empty($data))
                            <h2>Update Package</h2>
                        @else
                            <h2>Add New Package</h2>
                        @endif
                        <div class="clearfix"></div>
                        @if (Session::has('message'))
                            <div class="alert alert-success">{{ Session::get('message') }}</div>
                        @endif
                        @if (Session::has('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif
                    </div>
                    <div class="x_content">
                        <form action="{{ route('admin.tour.submit') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @if (isset($data) && !empty($data))
                                <input type="hidden" name="tour_id" value="{{ $data->id }}">
                            @endif
                            <div class="well" style="overflow: auto">
                                <div class="form-row mb-10">
                                    <div class="col-lg-12 col-md-6 col-sm-12 col-xs-12 mb-1">
                                        <label class="control-label">Is State Or Banner</label>
                                        <select name="is_banner" class="form-control" id="is_banner"
                                            onchange="toggleMaster()">
                                            <option value="0" {{ isset($data) ? '' : 'selected' }}>Select Option
                                            </option>
                                            <option value="1"
                                                {{ isset($data) && $data->is_banner == 1 ? ' selected' : (old('is_banner') == 1 ? ' selected' : '') }}>
                                                For State</option>
                                            <option value="2"
                                                {{ isset($data) && $data->is_banner == 2 ? ' selected' : (old('is_banner') == 2 ? ' selected' : '') }}>
                                                For Banner</option>
                                        </select>
                                        @if ($errors->has('is_banner'))
                                            <span class="help-block">{{ $errors->first('is_banner') }}</span>
                                        @enderror
                                </div>
                                <div class="form-row mb-10">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-1" id="state_div"
                                        style="display: none">
                                        <label class="control-label">Select State</label>
                                        <select name="package_id" class="form-control" id="trek_id">
                                            <option value="" selected>Select State</option>
                                            @if (isset($package) && !empty($package))
                                                @foreach ($package as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ isset($data) && $data->package_id == $item->id ? ' selected' : (old('package_id') == $item->id ? ' selected' : '') }}>
                                                        {{ $item->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @if ($errors->has('package_id'))
                                            <span class="help-block">{{ $errors->first('package_id') }}</span>
                                        @enderror
                                </div>
                                <div class="form-row mb-10">
                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-1" id="banner_div"
                                        style="display: none">
                                        <label class="control-label">Select Banner</label>
                                        <select name="banner_id" class="form-control" id="banner_id">
                                            <option value="" selected>Select Banner</option>
                                            @if (isset($banner) && !empty($banner))
                                                @foreach ($banner as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ isset($data) && $data->banner_id == $item->id ? ' selected' : (old('banner_id') == $item->id ? ' selected' : '') }}>
                                                        {{ $item->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        @if ($errors->has('banner_id'))
                                            <span class="help-block">{{ $errors->first('banner_id') }}</span>
                                        @enderror
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3"
                                    style="padding-bottom: 20px">
                                    <label class="control-label">Heading</label>
                                    <input type="text" class="form-control"
                                        value="{{ isset($data) ? $data->heading : old('heading') }}"
                                        placeholder="Enter Heading" name="heading" id="">
                                    @if ($errors->has('heading'))
                                        <span style="color: red">{{ $errors->first('heading') }}</span>
                                    @enderror
                            </div>

                            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3"
                                style="padding-bottom: 20px">
                                <label class="control-label">Price</label>
                                <input type="text" class="form-control"
                                    value="{{ isset($data) ? $data->price : old('price') }}"
                                    placeholder="Enter price" name="price" id="">
                                @if ($errors->has('price'))
                                    <span style="color: red">{{ $errors->first('price') }}</span>
                                @enderror
                        </div>


                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3"
                            style="padding-bottom: 20px">
                            <label class="control-label">Stay</label>
                            <input type="text" class="form-control"
                                value="{{ isset($data) ? $data->stay : old('stay') }}"
                                placeholder="Enter stay" name="stay" id="">
                            @if ($errors->has('stay'))
                                <span style="color: red">{{ $errors->first('stay') }}</span>
                            @enderror
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3"
                        style="padding-bottom: 20px" id="banner_image_div" style="display: none">
                        <label class="control-label">Banner Image
                            {{-- <small style="color:red">(size: 580 * 600)</small> --}}
                        </label>
                        <input type="file" name="banner_image" class="form-control">
                        @if ($errors->has('banner_image'))
                            <span style="color: red">{{ $errors->first('banner_image') }}</span>
                        @enderror
                        <span class="help-block"></span>
                        @if (!empty($data->banner_image))
                            <div style="margin-top: 10px;">
                                <img src="{{ asset('backend_images/' . $data->banner_image) }}"
                                    alt="Uploaded Image"
                                    style="max-width: 100%; height: 100px;">
                            </div>
                        @endif
                </div>


                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3"
                    style="padding-bottom: 20px">
                    <label class="control-label">Image
                        {{-- <small style="color:red">(size: 580 * 600)</small> --}}
                    </label>
                    <input type="file" name="image_one" class="form-control">
                    @if ($errors->has('image_one'))
                        <span style="color: red">{{ $errors->first('image_one') }}</span>
                    @enderror
                    <span class="help-block"></span>
                    @if (!empty($data->image_one))
                        <div style="margin-top: 10px;">
                            <img src="{{ asset('backend_images/' . $data->image_one) }}"
                                alt="Uploaded Image"
                                style="max-width: 100%; height: 100px;">
                        </div>
                    @endif
            </div>



            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3"
                style="padding-bottom: 20px">
                <label class="control-label">Image
                    {{-- <small style="color:red">(size: 580 * 600)</small> --}}
                </label>
                <input type="file" name="image_two" class="form-control">
                @if ($errors->has('image_two'))
                    <span style="color: red">{{ $errors->first('image_two') }}</span>
                @enderror
                <span class="help-block"></span>
                @if (!empty($data->image_two))
                    <div style="margin-top: 10px;">
                        <img src="{{ asset('backend_images/' . $data->image_two) }}"
                            alt="Uploaded Image"
                            style="max-width: 100%; height: 100px;">
                    </div>
                @endif
        </div>


        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3"
            style="padding-bottom: 20px">
            <label class="control-label">Image
                {{-- <small style="color:red">(size: 580 * 600)</small> --}}
            </label>
            <input type="file" name="image_three" class="form-control">
            @if ($errors->has('image_three'))
                <span style="color: red">{{ $errors->first('image_three') }}</span>
            @enderror
            <span class="help-block"></span>
            @if (!empty($data->image_three))
                <div style="margin-top: 10px;">
                    <img src="{{ asset('backend_images/' . $data->image_three) }}"
                        alt="Uploaded Image"
                        style="max-width: 100%; height: 100px;">
                </div>
            @endif
    </div>






</div>
</div>
<div class="col-lg-12 col-md-6 col-sm-12 col-xs-12 mb-3"
style="padding-bottom: 20px;text-align:center;">
<div class="form-group">
    <input class="btn btn-success" type="submit" value="Save & Exit">
</div>
</form>
</div>
</div>
</div>
</div>
</div>
@endsection
@section('script')
<script src="{{ asset('ckeditor4/ckeditor.js') }}"></script>
<script>
    CKEDITOR.replace('description', {
        height: 250,
    });
</script>
<script>
    $(document).ready(function() {
        // Call toggleMaster on page load or bind to an event
        toggleMaster();

        // Optionally bind it to a click event
        $('#toggleBtn').on('click', function() {
            toggleMaster();
        });
    });

    function toggleMaster() {
        var value = $('#is_banner').val();
        if (value == 1) {
            $('#state_div').show();
            $('#banner_div').hide();
            $('#banner_image_div').hide();
        } else if (value == 2) {
            $('#state_div').hide();
            $('#banner_div').show();
            $('#banner_image_div').show();
        } else {
            $('#banner_div').hide();
            $('#banner_image_div').hide();
            $('#state_div').hide();

        }
    }
</script>
@endsection
