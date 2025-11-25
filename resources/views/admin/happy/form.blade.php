@extends('admin.template.admin_master')

@section('page-title', 'Happy Memories')

@section('content')
  <div class="right_col" role="main">    
    {{-- ListArea --}}
    <div class="row">
      <div class="col-md-12">
        <div class="x_panel">
          <div class="x_title">
            <div class="clearfix"></div>
            @if (Session::has('message'))
                <div class="alert alert-success">{{ Session::get('message') }}</div>
            @endif @if (Session::has('error'))
                <div class="alert alert-danger">{{ Session::get('error') }}</div>
            @endif
          </div>
          <div class="x_content">                            
                <form action="{{route('admin.happy.add')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="well" style="overflow: auto">
                      <div class="form-row mb-10">
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 mb-3"></div>
                        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 mb-3">
                            <label class="control-label">Add Image</label>
                            <input type="file" name="image[]" id="image" class="form-control" multiple>
                            @if($errors->has('name'))
                            <span class="help-block">{{ $errors->first('name') }}</span>
                            @enderror
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-12 col-xs-12 mb-3"></div>
                      </div>
                    </div>
                    <div class="form-group text-center">    	            	
                      <input class="btn btn-success" type="submit" value="Save & Exit">  
                    </div>
                </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
