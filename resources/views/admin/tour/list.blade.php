@extends('admin.template.admin_master')

@section('page-title', 'Packages')

@section('content')
    <div class="right_col" role="main">
        {{-- ListArea --}}
        <div class="row">
            <div class="col-md-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Packages List</h2>
                        <a href="{{ route('admin.tour.form') }}" class="btn btn-primary btn-xs btn-spl pull-right"><i class="fa fa-plus"></i> Add Package</a>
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
                                            <th>Packages / Banner Name</th>
                                            <th>Heading</th>
                                            {{-- <th>Stay</th>
                                            <th>Price</th> --}}
                                            {{-- <th>Image</th> --}}
                                            {{-- <th>Is Featured</th> --}}
                                            <th>Action</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="form-text-element">
                                        @foreach ($data as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                @switch($item->is_banner)
                                                    @case(1)
                                                        <td>{{ $item->package->name ?? null }} </td>
                                                        
                                                        @break
                                                    @case(2)
                                                        <td>{{ $item->banner->name ?? null }} </td>
                                                        
                                                        @break
                                                    @default
                                                        
                                                @endswitch
                                                <td>{{ $item->heading }} </td>
                                                {{-- <td>{{ $item->stay }} </td>
                                                <td>{{ $item->price }} </td> --}}
                                                {{-- <td><img src="{{ asset('backend_images/' . $item->image_one) }}"
                                                        style="height:80px;"></td> --}}
                                                {{-- <td>
                                                    @if ($item->is_featured == 1)
                                                        <label class="label label-success">Best Selling</label>
                                                    @else
                                                        <label class="label label-danger">Not Best Selling</label>
                                                    @endif <br>
                                                    @if ($item->is_featured == 1)
                                                        <a href="{{route('admin.tour.feature',['id'=>$item->id])}}" class="btn btn-xs btn-danger"  style="margin-top: 5px;">Remove from Best Selling</a>
                                                    @else
                                                        <a href="{{route('admin.tour.feature',['id'=>$item->id])}}" class="btn btn-xs btn-success" style="margin-top: 5px;">Make Best Selling in Home Page</a>
                                                    @endif
                                                </td> --}}
                                                  <td>
                                                      <a href="{{ route('admin.tour.form', ['id' => $item->id]) }}"
                                                        class="btn btn-xs btn-success"><i class="fa fa-edit"></i> Edit</a>
                                                    <a href="{{ route('admin.tour.delete', ['id' => $item->id]) }}"
                                                        class="btn btn-xs btn-danger">Delete</a>
                                                </td>
                                                {{-- <td>
                                                    @if ($item->status == 1)
                                                        <label class="label label-success">Enabled</label>
                                                    @else
                                                        <label class="label label-danger">Disabled</label>
                                                    @endif <br><hr>
                                                    @if ($item->status == 1)
                                                        <a href="{{route('admin.tour.status',['id'=>$item->id])}}" class="btn btn-xs btn-danger">Disable</a>
                                                    @else
                                                        <a href="{{route('admin.tour.status',['id'=>$item->id])}}" class="btn btn-xs btn-success">Enable</a>
                                                    @endif
                                                </td> --}}
                                                <td>
                                                  
                                                        <a href="{{ route('admin.tour.detail.form', ['id' => $item->id]) }}"
                                                            class="btn btn-xs btn-warning"><i class="fa fa-book"></i> Details</a>
                                                            <a href="{{ route('admin.tour.itinerary.list', ['id' => $item->id]) }}"
                                                                class="btn btn-xs btn-primary"><i class="fa fa-road"></i> Itinerary</a>
                                                            <a href="{{ route('admin.tour.trip.list', ['id' => $item->id]) }}"
                                                                class="btn btn-xs btn-success"><i class="fa fa-cog"></i> Trip Summary</a>
                                                            <a href="{{ route('admin.tour.inclusion.list', ['id' => $item->id]) }}"
                                                                class="btn btn-xs btn-primary"><i class="fa fa-cog"></i> Inclusion</a>
                                                            <a href="{{ route('admin.tour.exclusion.list', ['id' => $item->id]) }}"
                                                                class="btn btn-xs btn-success"><i class="fa fa-cog"></i> Exclusion</a>
                                                            <a href="{{ route('admin.tour.confirmation.list', ['id' => $item->id]) }}"
                                                                class="btn btn-xs btn-warning"><i class="fa fa-cog"></i> Confirmation Policy</a>
                                                            <a href="{{ route('admin.tour.cancellation.list', ['id' => $item->id]) }}"
                                                                class="btn btn-xs btn-warning"><i class="fa fa-cog"></i> Cancellation  Policy</a>
                                                                 <a href="{{ route('admin.tour.thing.list', ['id' => $item->id]) }}"
                                                                class="btn btn-xs btn-primary"><i class="fa fa-cog"></i> Things to Carry</a>
                                                                 <a href="{{ route('admin.tour.testimonial.list', ['id' => $item->id]) }}"
                                                                class="btn btn-xs btn-success"><i class="fa fa-cog"></i> Testimonials</a>
                                                                  <a href="{{ route('admin.tour.gallery.list', ['id' => $item->id]) }}"
                                                                class="btn btn-xs btn-warning"><i class="fa fa-image"></i> Gallery</a>
                                                            
                                                    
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
            $('#myTable').DataTable();
        } );
    </script>
@endsection
