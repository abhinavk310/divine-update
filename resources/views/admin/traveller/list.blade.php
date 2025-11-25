@extends('admin.template.admin_master')

@section('page-title', 'Traveller Booking')

@section('content')
    <style>
        .x_title h2 {
            margin: 14px 0 6px;
        }

        .dataTables_wrapper>.row:nth-child(2) {
            overflow-x: scroll !important;
            scrollbar-color: #c1c1c1 #f9f9f9;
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
                            <h2>Traveller Booking</h2>
                        </div>
                        <div>
                            <div class="x_content">
                                <div class="table-responsive">
                                    <table class="table table-striped jambo_table bulk_action" id="bookList">
                                        <thead>
                                            <tr>
                                                <th>SI</th>
                                                <th>Vehicle</th>
                                                <th>Location</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Drop Location</th>
                                                <th>Drop Date</th>
                                                <th>Drop Time</th>
                                                <th>Total</th>
                                                <th>Adult</th>
                                                <th>Children</th>
                                                <th>Name</th>
                                                <th>Phone</th>
                                                <th>Email</th>
                                                <th>Place</th>
                                                <th>Message</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="form-text-element">
                                            @foreach ($contacts as $data)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $data->vehicle }}</td>
                                                    <td>{{ $data->location }}</td>
                                                    <td>{{ $data->date }}</td>
                                                    <td>{{ $data->time }}</td>
                                                    <td>{{ $data->drop_location }}</td>
                                                    <td>{{ $data->drop_date }}</td>
                                                    <td>{{ $data->drop_time }}</td>
                                                    <td>{{ $data->total }}</td>
                                                    <td>{{ $data->adult }}</td>
                                                    <td>{{ $data->children }}</td>
                                                    <td>{{ $data->name }}</td>
                                                    <td>{{ $data->phone }}</td>
                                                    <td>{{ $data->email }}</td>
                                                    <td>{{ $data->place }}</td>
                                                    <td>{{ $data->message }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.traveller.delete', ['id' => $data->id]) }}"
                                                            class="label label-danger"
                                                            onclick="return confirm('Are you sure?')">Delete</a>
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
