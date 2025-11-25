@extends('admin.template.admin_master')

@section('page-title', 'Trip Summary')

@section('content')
    <div class="right_col" role="main">
        {{-- ListArea --}}
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Trip Summary List</h2>
                        <a href="{{ route('admin.tour.trip.form', ['tour_id' => $tour_id]) }}" type="button"
                            class="btn btn-primary btn-xs btn-spl pull-right">
                            <i class="fa fa-plus"></i> Add New
                        </a>
                        <div class="clearfix"></div>
                        @if (Session::has('message'))
                            <div class="alert alert-success">{{ Session::get('message') }}</div>
                        @endif
                        @if (Session::has('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif
                    </div>

                    <div class="x_content">
                        <div class="table-responsive">
                            <table class="table table-striped jambo_table bulk_action" id="myTable">
                                <thead>
                                    <tr>
                                        <th>SI</th>
                                        <th>Day</th>
                                        <th>Heading</th>
                                        <th>Transfer</th>
                                        <th>Sightseeing</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="form-text-element">
                                    @foreach ($data as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->day }} </td>
                                            <td>{{ $item->heading }} </td>
                                            <td>{{ Str::limit(strip_tags($item->desc), 50, '...') }}</td>
                                            <td>{{ Str::limit(strip_tags($item->desc_two), 50, '...') }}</td>
                                            <td>
                                                {{-- <button type="button" 
                                                        onclick="updateModel({{ json_encode($item) }})" 
                                                        class="btn btn-xs btn-success">
                                                    <i class="fa fa-edit"></i> Edit
                                                </button> --}}
                                                <a href="{{ route('admin.tour.trip.form', ['tour_id' => $tour_id, 'id' => $item->id]) }}"
                                                    class="btn btn-xs btn-success">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <a href="{{ route('admin.tour.trip.delete', ['id' => $item->id]) }}"
                                                    class="btn btn-xs btn-danger">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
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

   
@endsection


