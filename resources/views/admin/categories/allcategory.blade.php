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
                            All Categories
                            <div class="text-muted pt-2 font-size-sm">Manage All Categories</div>
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->
                        <a href="{{ url('admin/addcategory') }}" class="btn btn-primary font-weight-bolder">
                            <span class="svg-icon svg-icon-md">
                                <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24" />
                                        <circle fill="#000000" cx="9" cy="15" r="6" />
                                        <path d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z" fill="#000000" opacity="0.3" />
                                    </g>
                                </svg>
                                <!--end::Svg Icon--></span> Add New Category
                        </a>
                        <!--end::Button-->
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th scope="col">Icon</th>
                                <th scope="col">Name</th>
                                <th scope="col">Type</th>
                                <th scope="col">Child of</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                             @foreach ($categories as $category)
                                <tr>
                                    <td>
                                        <img class="img-thumbnail" width="50px" src="{{ url('public/uploads') }}/{{ $category->icon }}" alt="">
                                    </td>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->type }}</td>
                                    <td>
                                        @if ($category->child_of)
                                           {{DB::table('categories')->where('id' , $category->child_of)->first()->name }} 
                                        @else
                                            Null
                                        @endif

                                    </td>
                                    <td>
                                        @if ($category->status == 'Published')
                                            <span class="label label-inline label-light-success            font-weight-bold">{{ $category->status }}
                                            </span>
                                        @endif
                                        @if ($category->status == 'Deactivate')
                                            <span class="label label-inline label-light-primary            font-weight-bold">{{ $category->status }}
                                            </span>
                                        @endif
                                        @if ($category->status == 'Trash')
                                            <span class="label label-inline label-light-danger            font-weight-bold">{{ $category->status }}
                                            </span>
                                        @endif
                                       
                                    </td>
                                    <td width="20%">
                                        <a href="{{ url('/admin/edit') }}/{{ $category->id }}"
                                            class="btn btn-sm btn-primary">Update</a>
                                        <a href="{{ url('/admin/delete') }}/{{ $category->id }}"
                                            class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                </tr>
                            @endforeach



                        </tbody>
                    </table>
                    <div class="d-flex justify-content-left">
                        {{ $categories->links('pagination::bootstrap-4') }}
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