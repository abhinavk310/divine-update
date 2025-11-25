@extends('admin.template.admin_master')

@section('page-title', 'Itinerary')

@section('content')
    <div class="right_col" role="main">
        {{-- ListArea --}}
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title">
                        @if (isset($data) && !empty($data))
                            <h2>Update Itinerary</h2>
                        @else
                            <h2>Add New Itinerary</h2>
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
                        <form action="{{ route('admin.daytour.itinerary.submit') }}" method="post"
                            enctype="multipart/form-data">
                            @csrf
                            @if (isset($data) && !empty($data))
                                <input type="hidden" name="id" value="{{ $data->id }}">
                            @endif
                            <div class="well" style="overflow: auto">
                                <input type="hidden" name="daytour_id" value="{{ $daytour_id }}">
                                <div class="form-row mb-10">
                                    <div>
                                        <div class="modal-body">
                                            <label for="day">Day:</label>
                                            <textarea name="new_day" id="day" class="form-control">{{ old('new_day', $data->day ?? '') }}</textarea>
                                            @if ($errors->has('new_day'))
                                                <span style="color: red">{{ $errors->first('new_day') }}</span>
                                            @enderror
                                    </div>

                                    <div class="modal-body">
                                        <label for="heading">Heading:</label>
                                        <textarea name="new_heading" id="heading" class="form-control">{{ old('new_heading', $data->heading ?? '') }}</textarea>
                                        @if ($errors->has('new_heading'))
                                            <span style="color: red">{{ $errors->first('new_heading') }}</span>
                                        @enderror
                                </div>

                                <div class="modal-body">
                                    <label for="desc">Description:</label>
                                    <textarea name="new_desc" id="desc" class="form-control">{{ old('new_desc', $data->desc ?? '') }}</textarea>
                                    @if ($errors->has('new_desc'))
                                        <span style="color: red">{{ $errors->first('new_desc') }}</span>
                                    @enderror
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
