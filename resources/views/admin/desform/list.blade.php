@extends('admin.template.admin_master')

@section('page-title', 'Enquries')

@section('content')
<style>
    .x_title h2 {
        margin: 14px 0 6px;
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
              <h2>Enquries</h2>
            </div>
            <div>
            <div class="x_content">
              <div class="table-responsive">
                <table class="table table-striped jambo_table bulk_action" id="bookList">
                  <thead>
                    <tr>
                        <th>SI</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Member</th>
                        <th>Place</th>
                        <th>Action</th>
                    </tr>
                  </thead>
                  <tbody class="form-text-element">
                    @foreach($contacts as $data)
                      <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{$data->name}}</td>
                        <td>{{$data->mobile}}</td>
                        <td>{{$data->email}}</td>
                        <td>{{$data->date}}</td>
                        <td>{{$data->member}}</td>
                        <td>{{$data->place}}</td>
                        <td>
                            <a href="{{route('admin.desform.delete',['id'=> $data->id])}}" class="label label-danger">Delete</a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
@section('script')
  <script>
    $(document).ready( function () {
        $('#bookList').DataTable();
    } );
  </script>
@endsection

