@extends('admin.template.admin_master')

@section('page-title', 'Safari Enquiries')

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
                        {{-- <div class="x_title">
                            <h2>Safari Enquiries</h2>
                        </div> --}}
                        <div>
                            <div class="x_content">
                                <div class="table-responsive">
                                    <table class="table table-striped jambo_table bulk_action" id="bookList">
                                        <thead>
                                            <tr>
                                                <th>SI</th>
                                                <th>Safari Name</th>
                                                <th>Safari Zone</th>
                                                <th>Time</th>
                                                <th>Date</th>
                                                <th>Number od Adults</th>
                                                <th>Name</th>
                                                <td>Mobile</td>
                                                <td>Email</td>
                                                <td>Action</td>
                                            </tr>
                                        </thead>
                                        <tbody class="form-text-element">
                                            @foreach ($contacts as $data)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $data->safari_name }}</td>
                                                    <td>{{ $data->zone }}</td>
                                                    <td>{{ $data->time }}</td>
                                                    <td>{{ $data->date }}</td>
                                                    <td>{{ $data->member }}</td>
                                                    <td>{{ $data->name }}</td>
                                                    <td>{{ $data->mobile }}</td>
                                                    <td>{{ $data->email }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.safari.delete', ['id' => $data->id]) }}"
                                                            class="label label-danger">Delete</a>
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
        $(document).ready(function() {
            $('#bookList').DataTable();
        });
    </script>
@endsection
