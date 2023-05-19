@extends('admin.layouts.main')

@section('main-content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class=" container-fluid ">
                <!--begin::Card-->
                @include('admin.alerts.alert')
                <div class="card card-custom mt-5">
                    <div class="card-header flex-wrap py-5">
                        <div class="card-title">
                            <h3 class="card-label">
                                All Attributes
                                <div class="text-muted pt-2 font-size-sm">Manage All Attributes</div>
                            </h3>
                        </div>
                        <div class="card-toolbar">
                            <!--begin::Button-->
                            <a href="{{ url('admin/attribute/addattribute') }}" class="btn btn-primary font-weight-bolder">
                                <span class="svg-icon svg-icon-md">
                                    <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg--><svg
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                        width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24" />
                                            <circle fill="#000000" cx="9" cy="15" r="6" />
                                            <path
                                                d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                                fill="#000000" opacity="0.3" />
                                        </g>
                                    </svg>
                                    <!--end::Svg Icon-->
                                </span> Add New Attribute
                            </a>
                            <!--end::Button-->
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">Attribute Label</th>
                                    <th scope="col">Attribute Type</th>
                                    <th scope="col">Categroy</th>
                                    <th scope="col">Add Child</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($attribute as $a)
                                    <tr>
                                        <td>{{ $a->attribute_label }}</td>
                                        <td>{{ $a->attribute_type }}</td>
                                        <td>{{ DB::table('categories')->where('id',$a->category_id)->first()->name }}</td>
                                        <td> 
                                            @if ($a->attribute_type == "text" || $a->attribute_type == "textarea" )
                                            @else
                                                @if(DB::table('child_attributes')->where('attribute_id' , $a->id)->count()  > 0)
                                                <a class="btn btn-sm btn-success" href="{{url('/admin/attribute/updatechildattribute')}}/{{$a->id}}">Update Child Attribute</a>
                                                @else
                                                <a class="btn btn-sm btn-success" href="{{url('/admin/attribute/addchildattribute')}}/{{$a->id}}">Add Child Attribute</a>
                                                @endif
                                            @endif                                
                                        </td>
                                        <td width="20%">
                                            <a href="{{ url('/admin/attribute/edit/') }}/{{ $a->id }}"
                                                class="btn btn-sm btn-primary">Update</a>
                                            <a href="{{ url('/admin/attribute/delete/') }}/{{ $a->id }}"
                                                class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-left">
                            {{ $attribute->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>
@endsection
