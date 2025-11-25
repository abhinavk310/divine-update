@extends('admin.template.admin_master')

@section('page-title', 'Day Tour')

@section('content')
<div class="right_col" role="main">
    <div class="row">
        <div class="col-md-12">
            <div class="x_panel">
                <div class="x_title">
                    @if (isset($daytour) && !empty($daytour->id))
                        <h2>Update Day Tour</h2>
                    @else
                        <h2>Add New Day Tour</h2>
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
                    <form action="{{ route('admin.daytour.submit') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @if (isset($daytour) && !empty($daytour->id))
                            <input type="hidden" name="daytour_id" value="{{ $daytour->id }}">
                        @endif

                        <div class="well" style="overflow: auto">
                            <div class="form-row mb-10">

                                {{-- Heading --}}
                                <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                                    <label class="control-label">Heading</label>
                                    <input type="text" class="form-control"
                                        name="heading"
                                        placeholder="Enter Heading"
                                        value="{{ old('heading', $daytour->heading ?? '') }}">
                                    @error('heading')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- Image Upload --}}
                                <div class="col-lg-6 col-md-6 col-sm-12 mb-3">
                                    <label class="control-label">Image</label>
                                    <input type="file" name="image" class="form-control">
                                    @error('image')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror

                                   
                                </div>

                                {{-- Description --}}
                                <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
                                    <label class="control-label">Description</label>
                                    <textarea name="desc_one" id="desc_one" class="form-control">{{ old('desc_one', $daytour->desc_one ?? '') }}</textarea>
                                    @error('desc_one')
                                        <span style="color: red">{{ $message }}</span>
                                    @enderror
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

@section('script')
<script src="{{ asset('ckeditor4/ckeditor.js') }}"></script>
<script>
    CKEDITOR.replace('desc_one', {
        height: 250,
    });
</script>
@endsection
