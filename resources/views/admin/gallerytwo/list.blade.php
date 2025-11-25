@extends('admin.template.admin_master')

@section('page-title', 'Gallery')

@section('content')
<style>
    .x_panel{
        padding: 10px 9px !important;
    }
</style>
  <div class="right_col" role="main">    
    {{-- ListArea --}}
    <div class="row">
      <div class="col-md-12">
        <div class="x_panel">
            @if (Session::has('message'))
                <div class="alert alert-success">{{ Session::get('message') }}</div>
            @endif @if (Session::has('error'))
                <div class="alert alert-danger">{{ Session::get('error') }}</div>
            @endif
          <div class="x_title">
              <h2>Images</h2>
              <a href="{{route('admin.gallerytwo.form')}}" class="btn btn-primary btn-xs btn-spl pull-right"><i class="fa fa-plus"></i> Add Image</a>
              <div class="clearfix"></div>
          </div>
          <div>
            <div class="x_content text-center">
                <div class="row">
                    @foreach ($images as $item)
                        <div class="col-md-3 image-class">
                            <img src="{{asset('backend_images/'.$item->name)}}" alt="" height="200px" width="200px"><br>
                            <a href="{{route('admin.gallerytwo.delete',['id'=>$item->id])}}" class="btn btn-danger btn-xs btn-spl"><i class="fa fa-trash"></i></a>
                        </div>
                    @endforeach
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
