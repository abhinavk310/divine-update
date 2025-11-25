 @extends('admin.template.admin_master')

 @section('page-title', 'Details')

 @section('content')
     <div class="right_col" role="main">
         {{-- ListArea --}}
         <div class="row">
             <div class="col-md-12">
                 <div class="x_panel">
                     <div class="x_title">
                         <h2>Details List</h2>
                         <button type="button" onclick="openAddModal()" class="btn btn-primary btn-xs btn-spl pull-right"><i
                                 class="fa fa-plus"></i> Add Details</button>
                         <div class="clearfix"></div>
                         @if (Session::has('message'))
                             <div class="alert alert-success">{{ Session::get('message') }}</div>
                         @endif
                         @if (Session::has('error'))
                             <div class="alert alert-danger">{{ Session::get('error') }}</div>
                         @endif
                     </div>
                     <div>
                         <div class="x_content">
                             <div class="table-responsive">
                                 <table class="table table-striped jambo_table bulk_action" id="myTable">
                                     <thead>
                                         <tr>
                                             <th>SI</th>
                                             <th>Heading</th>
                                             <th>Description</th>
                                             <th>Image</th>
                                             <th>Action</th>
                                         </tr>
                                     </thead>
                                     <tbody class="form-text-element">
                                         @foreach ($data as $item)
                                             <tr>
                                                 <td>{{ $loop->iteration }}</td>
                                                 <td>{{ $item->heading }} </td>
                                                 <td>{!! $item->desc_one !!} </td>
                                                 <td><img src="{{ asset('backend_images/' . $item->image_one) }}"
                                                         style="width:160px;height:100px;">
                                                 <td>
                                                     <button type="button" onclick="updateModel({{ $item }})"
                                                         class="btn btn-xs btn-success"><i class="fa fa-edit"></i>
                                                         Edit</button>
                                                     <a href="{{ route('admin.destination.detail.delete', ['id' => $item->id]) }}"
                                                         class="btn btn-xs btn-danger"><i class="fa fa-trash"></i>
                                                         Delete</a>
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

     {{-- add modal --}}
     <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" id="addModel">
         <div class="modal-dialog modal-lg">
             @csrf
             <div class="modal-content">
                 <div class="modal-header">
                     Add Details<br>
                 </div>
                 <div>
                     <input type="hidden" name="destination_id" id="destination_id" value="{{ $id }}">
                     <div class="modal-body">
                         <label for="heading">Heading:</label>
                         <input type="text" name="heading" id="heading" class="form-control">
                         <span id="heading_error"></span>
                     </div>
                     <div class="modal-body">
                         <label for="image_one">Image: </label>
                         <input type="file" name="image_one" id="image_one" class="form-control">
                         <span id="image_one_error"></span>
                     </div>
                     <div class="modal-body">
                         <label for="desc_one">Description:</label>
                         <textarea name="desc_one" id="desc_one" cols="5" class="form-control"></textarea>
                         <span id="desc_one_error"></span>
                     </div>
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                     <button type="button" id="submit_button" class="btn btn-primary"
                         onclick="submitData() ">Submit</button>
                 </div>
             </div>
         </div>
     </div>

     {{-- update modal --}}
     <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" id="updateModel">
         <div class="modal-dialog modal-lg">
             @csrf
             <div class="modal-content">
                 <div class="modal-header">
                     Update Information<br>
                 </div>
                 <input type="hidden" name="id" id="id">
                 <div class="modal-body">
                     <label for="old_heading">Heading:</label>
                     <input type="text" name="old_heading" id="old_heading" class="form-control">
                     <span id="old_heading_error"></span>
                 </div>
                 <div class="modal-body">
                     <label for="old_image_one">Image: </label>
                     <input type="file" name="old_image_one" id="old_image_one" class="form-control">
                     <span id="old_image_one_error"></span>
                 </div>
                 <div class="modal-body">
                     <label for="old_desc_one">Description:</label>
                     <textarea name="old_desc_one" id="old_desc_one" cols="5" class="form-control"></textarea>
                     <span id="old_desc_one_error"></span>
                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                     <button type="button" id="update_button" class="btn btn-primary"
                         onclick="updateData()">Submit</button>
                 </div>
             </div>
         </div>
     </div>
 @endsection
 @section('script')
     <script src="{{ asset('ckeditor4/ckeditor.js') }}"></script>
     <script type="text/javascript">
         $(document).ready(function() {
             $('#myTable').DataTable();
         });
         // Initialize CKEditor for description fields
         CKEDITOR.replace('desc_one', {
             height: 250,
         });
         CKEDITOR.replace('old_desc_one', {
             height: 250,
         });

         // Function to open the Add Modal
         function openAddModal() {
             $('#addModel').modal({
                 keyboard: false,
                 backdrop: 'static'
             });
         }

         function submitData() {
             var destination_id = $("#destination_id").val();
             var heading = $("#heading").val();
             var desc_one = CKEDITOR.instances['desc_one'].getData();
             var image_one = $("#image_one")[0].files[0];

             var formData = new FormData();
             formData.append('destination_id', destination_id);
             formData.append('heading', heading);
             formData.append('desc_one', desc_one);

             if (image_one) {
                 formData.append('image_one', image_one);
             }

             formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

             $.ajax({
                 type: "POST",
                 url: "{{ route('admin.destination.detail.submit') }}",
                 data: formData,
                 contentType: false,
                 processData: false,
                 beforeSend: function() {
                     $("#submit_button").html("<i class='fa fa-spinner fa-spin' style='font-size:16px'></i>");
                 },
                 error: function(xhr) {
                     $("[id$='_error']").html('');
                     $.each(xhr.responseJSON.errors, function(key, value) {
                         $('#' + key + '_error').html('<span style="color:red">' + value + '</span>');
                     });
                     $('#submit_button').html("Submit");
                 },
                 success: function(response) {
                     if (response.status) {
                         $('#addModel').modal('hide');
                         window.location.href = "{{ route('admin.destination.detail.list', ':id') }}"
                             .replace(':id', destination_id);
                     } else {
                         $("#submit_button").html("Submit");
                     }
                 }
             });
         }



         // Fill the Update Modal with existing data
         function updateModel(data) {
             $('#updateModel').modal('show');
             $("#id").val(data.id);
             $("#old_heading").val(data.heading);
             CKEDITOR.instances['old_desc_one'].setData(data.desc_one); // Set CKEditor data for description
             // Image handling can be done separately on the server side if needed
         }

       function updateData() {
    var id = $("#id").val();
    var heading = $("#old_heading").val();
    var desc_one = CKEDITOR.instances['old_desc_one'].getData(); // Get updated data from CKEditor
    var image_one = $("#old_image_one")[0].files[0]; // Get the new image file (if updated)

    var formData = new FormData(); // Create FormData object
    formData.append('id', id);
    formData.append('heading', heading);
    formData.append('desc_one', desc_one);
    
    // Check if image_one exists before appending
    if (image_one) {
        formData.append('image_one', image_one); // Append image only if updated
    }
    
    formData.append('_token', $('meta[name="csrf-token"]').attr('content')); // CSRF token

    $.ajax({
        type: "POST",
        url: "{{ route('admin.destination.detail.update') }}",
        data: formData,
        contentType: false,
        processData: false, // To handle file uploads
        beforeSend: function() {
            $("#update_button").html("<i class='fa fa-spinner fa-spin' style='font-size:16px'></i>"); // Show spinner
        },
        error: function(xhr) {
            // Clear previous error messages
            $("[id$='_error']").html('');
            // Display validation errors
            $.each(xhr.responseJSON.errors, function(key, value) {
                $('#old_' + key + '_error').html('<span style="color:red">' + value + '</span>');
            });
            $('#update_button').html("Submit");
        },
        success: function(response) {
            if (response.status) {
                $('#updateModel').modal('hide'); // Close the modal
                window.location.href = "{{ route('admin.destination.detail.list', ':id') }}".replace(':id', response.destination_id); // Reload page
            } else {
                $("#update_button").html("Submit");
            }
        }
    });
}
     </script>

 @endsection
