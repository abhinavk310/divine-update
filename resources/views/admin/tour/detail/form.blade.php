@extends('admin.template.admin_master')

@section('page-title', 'Details')

@section('content')
    <div class="right_col" role="main">
        {{-- ListArea --}}
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title">
                        @if (isset($data) && !empty($data))
                            <h2>Details</h2>
                        @else
                            <h2>Details</h2>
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
                        <form action="{{ route('admin.tour.detail.submit') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @if (isset($data) && !empty($data))
                            <input type="hidden" name="tourdetail_id" value="{{ $data->id }}">
                        @endif
                        <input type="hidden" name="tour_id" value="{{ $id }}">
                        <div class="well" style="overflow: auto">
                            <div class="form-row mb-10">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-3" style="padding-top: 10px">
                                    <label class="control-label">Overview</label>
                                    <textarea name="desc_one" rows="5" id="desc_one" class="form-control" rows="10">{{isset($data) ? $data->desc_one : old('desc_one')}}</textarea>
                                    @if ($errors->has('desc_one'))
                                        <span style="color: red">{{ $errors->first('desc_one') }}</span>
                                    @enderror
                                </div>  
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mb-3" style="padding-top: 10px">
                                    <label class="control-label">Package Highlights</label>
                                    <textarea name="desc_two" rows="5" id="desc_two" class="form-control" rows="10">{{isset($data) ? $data->desc_two : old('desc_two')}}</textarea>
                                    @if ($errors->has('desc_two'))
                                        <span style="color: red">{{ $errors->first('desc_two') }}</span>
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
<script src="{{ asset('ckeditor4/ckeditor.js')}}"></script>
<script>
    ['desc_one'].forEach(id => {
        CKEDITOR.replace(id, { height: 250 });
    });
    ['desc_two'].forEach(id => {
        CKEDITOR.replace(id, { height: 250 });
    });

</script>
@endsection