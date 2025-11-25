@extends('admin.template.admin_master')

@section('page-title', 'Things to Carry')

@section('content')
    <div class="right_col" role="main">
        {{-- ListArea --}}
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title">
                        @if (isset($data) && !empty($data))
                            <h2>Update Things to Carry</h2>
                        @else
                            <h2>Add New Things to Carry</h2>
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
                        <form action="{{ route('admin.tour.thing.submit') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @if (isset($data) && !empty($data))
                                <input type="hidden" name="id" value="{{ $data->id }}">
                            @endif
                            <div class="well" style="overflow: auto">
                                <input type="hidden" name="tour_id" value="{{ $tour_id }}">
                                <div class="form-row mb-10">
                                    <div class="modal-body">
                                        <label for="heading">Things to carry:</label>
                                        <input type="text" class="form-control"
                                            value="{{ isset($data) ? $data->heading : old('new_heading') }}"
                                            name="new_heading" id="">

                                        @if ($errors->has('heading'))
                                            <span style="color: red">{{ $errors->first('heading') }}</span>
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
@endsection
@section('script')
<script src="{{ asset('ckeditor4/ckeditor.js') }}"></script>
<script>
    CKEDITOR.replace('desc', {
        height: 250,
    });
</script>
@endsection
