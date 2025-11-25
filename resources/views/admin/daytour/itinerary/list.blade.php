@extends('admin.template.admin_master')

@section('page-title', 'Itinerary')

@section('content')
    <div class="right_col" role="main">
        {{-- ListArea --}}
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Itinerary List</h2>
                        <a href="{{ route('admin.daytour.itinerary.form', ['daytour_id' => $daytour_id]) }}" type="button"
                            class="btn btn-primary btn-xs btn-spl pull-right">
                            <i class="fa fa-plus"></i> Add Itinerary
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
                                        <th>Description</th>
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
                                            <td>
                                                {{-- <button type="button" 
                                                        onclick="updateModel({{ json_encode($item) }})" 
                                                        class="btn btn-xs btn-success">
                                                    <i class="fa fa-edit"></i> Edit
                                                </button> --}}
                                                <a href="{{ route('admin.daytour.itinerary.form', ['daytour_id' => $daytour_id, 'id' => $item->id]) }}"
                                                    class="btn btn-xs btn-success">
                                                    <i class="fa fa-edit"></i> Edit
                                                </a>
                                                <a href="{{ route('admin.daytour.itinerary.delete', ['id' => $item->id]) }}"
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

    <!-- Update Modal -->
    {{-- <div class="modal fade" id="updateModel" tabindex="-1" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="updateForm">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Update Itinerary</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="id" name="id">
                        <div class="form-group">
                            <label for="old_day">Day</label>
                            <input type="text" id="old_day" name="day" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="old_heading">Heading</label>
                            <input type="text" id="old_heading" name="heading" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="old_desc">Description</label>
                            <textarea id="old_desc" name="desc" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="update_button" onclick="updateData()" class="btn btn-primary">Submit</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div> --}}
@endsection

{{-- @section('script')
<script type="text/javascript">
    $(document).ready(function() {
        $('#myTable').DataTable();
    });

    // Open Modal and Fill Data
    function updateModel(data) {
        $('#updateModel').modal('show');
        $("#id").val(data.id);
        $("#old_day").val(data.day);
        $("#old_heading").val(data.heading);
        $("#old_desc").val(data.desc);
    }

    // Update Data via AJAX
    function updateData() {
    var id = $("#id").val();
    var old_day = $("#old_day").val();
    var old_heading = $("#old_heading").val();
    var old_desc = CKEDITOR.instances['old_desc'].getData();  // Get content from CKEditor

    $.ajax({
        type: "POST",
        url: "{{ route('admin.daytour.itinerary.update') }}",
        data: {
            "_token": "{{ csrf_token() }}",
            id: id,
            day: old_day,
            heading: old_heading,
            desc: old_desc
        },
        beforeSend: function() {
            $("#update_button").html("<i class='fa fa-spinner fa-spin'></i> Updating...");
        },
        error: function(xhr) {
            $("[id$='_error']").html('');
            $.each(xhr.responseJSON.errors, function(key, value) {
                $('#' + key + '_error').html('<span style="color:red">' + value + '</span>');
            });
            $('#update_button').html("Submit");
        },
        success: function(response) {
            if (response.status) {
                $('#updateModel').modal('hide');
                window.location.reload();
            } else {
                $("#update_button").html("Submit");
            }
        }
    });
}

</script>
@endsection --}}
