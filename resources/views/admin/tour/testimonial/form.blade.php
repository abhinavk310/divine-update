@extends('admin.template.admin_master')

@section('page-title', 'Testimonials')

@section('content')
    <div class="right_col" role="main">
        {{-- ListArea --}}
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title">
                        @if (isset($data) && !empty($data))
                            <h2>Update Testimonials</h2>
                        @else
                            <h2>Add New Testimonials</h2>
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
                        <form action="{{ route('admin.tour.testimonial.submit') }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @if (isset($data) && !empty($data))
                                <input type="hidden" name="id" value="{{ $data->id }}">
                            @endif
                            <div class="well" style="overflow: auto">
                                <input type="hidden" name="tour_id" value="{{ $tour_id }}">
                                <div class="form-row mb-10">
                                    <div class="modal-body">
                                        <label for="name">Name:</label>
                                        <input type="text" class="form-control"
                                            value="{{ isset($data) ? $data->name : old('new_name') }}" name="new_name"
                                            id="">

                                        @if ($errors->has('name'))
                                            <span style="color: red">{{ $errors->first('name') }}</span>
                                        @enderror
                                </div>
                                <div class="modal-body">
                                    <label for="desc">Description:</label>
                                    <textarea name="new_desc" id="desc" class="form-control">{{ old('new_desc', $data->desc ?? '') }}</textarea>
                                    @if ($errors->has('new_desc'))
                                        <span style="color: red">{{ $errors->first('new_desc') }}</span>
                                    @enderror
                            </div>
                            <div class="modal-body">
                                <label >Image </label>
                                <input type="file" name="new_image_one" class="form-control">
                                @if ($errors->has('new_image_one'))
                                    <span style="color: red">{{ $errors->first('new_image_one') }}</span>
                                @enderror
                                <span class="help-block"></span>
                        </div>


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
@endsection
@section('script')
<script src="{{ asset('ckeditor4/ckeditor.js') }}"></script>
<script>
    CKEDITOR.replace('desc', {
        height: 250,
    });
</script>
@endsection
