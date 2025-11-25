@extends('admin.template.admin_master')

@section('page-title', 'Destination')

@section('content')
    <div class="right_col" role="main">
        {{-- ListArea --}}
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title">
                        @if (isset($data) && !empty($data))
                            <h2>Update Destination</h2>
                        @else
                            <h2>Add New Destination</h2>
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
                        <form action="{{ route('admin.destination.submit') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @if (isset($data) && !empty($data))
                                <input type="hidden" name="destination_id" value="{{ $data->id }}">
                            @endif
                            <div class="well" style="overflow: auto">
                                <div class="form-row mb-10">

                                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3" style="padding-bottom: 20px">
                                        <label class="control-label">Heading</label>
                                        <input type="text" class="form-control"
                                            value="{{ isset($data) ? $data->heading : old('heading') }}"
                                            placeholder="Enter Heading" name="heading" id="">
                                        @if ($errors->has('heading'))
                                            <span style="color: red">{{ $errors->first('heading') }}</span>
                                        @enderror
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3" style="padding-bottom: 20px">
                                    <label class="control-label">Image
                                        {{-- <small style="color:red">(size: 580 * 600)</small> --}}
                                    </label>
                                    <input type="file" name="image" class="form-control">
                                    @if ($errors->has('image'))
                                        <span style="color: red">{{ $errors->first('image') }}</span>
                                    @enderror
                                    <span class="help-block"></span>

                                    @if (!empty($data->image))
                                        <div style="margin-top: 10px;">
                                            <img src="{{ asset('backend_images/' . $data->image) }}"
                                                alt="Uploaded Image" style="max-width: 100%; height: 100px;">
                                        </div>
                                    @endif
                            </div>

                              <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3" style="padding-bottom: 20px">
                                        <label class="control-label">Heading</label>
                                        <input type="text" class="form-control"
                                            value="{{ isset($data) ? $data->heading_one : old('heading_one') }}"
                                            placeholder="Enter Heading" name="heading_one" id="">
                                        @if ($errors->has('heading_one'))
                                            <span style="color: red">{{ $errors->first('heading_one') }}</span>
                                        @enderror
                                </div>

                                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3" style="padding-bottom: 20px">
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
                                                alt="Uploaded Image" style="max-width: 100%; height: 100px;">
                                        </div>
                                    @endif
                            </div>
                        </div>
                    </div>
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
