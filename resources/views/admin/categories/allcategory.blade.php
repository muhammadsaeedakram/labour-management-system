@extends('admin.layouts.main')

@section('main-content')
    <div class="container">
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-block mt-1">
                <button type="button" class="close" data-dismiss="alert">×</button>
                <strong>{{ $message }}</strong>
            </div>
        @endif
        <div class="row">
            <div class="col-md-12">
                <div class="card card-custom">
                    <div class="card-header">
                        <h3 class="card-title">
                            All Categories
                        </h3>
                    </div>



                    <div class="card-body">
                        <table class="table table-striped mb-6">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Icon</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Banner</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($categories as $category)
                                    <tr>
                                        <th scope="row">{{ $i }}</th>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->type }}</td>
                                        <td>{{ $category->description }}</td>
                                        <td><img width="50px" src="{{ url('public/uploads') }}/{{ $category->icon }}"
                                                alt=""></td>
                                        <td><img width="50px" src="{{ url('public/uploads') }}/{{ $category->image }}"
                                                alt=""></td>
                                        <td><img width="50px"
                                                src="{{ url('public/uploads') }}/{{ $category->banner_image }}"
                                                alt=""></td>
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
                                    @php
                                        $i++;
                                    @endphp
                                @endforeach



                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $categories->links('pagination::bootstrap-4') }}

                            {{-- {{ $categories->links('pagination::simple-bootstrap-5') }} --}}
                            {{-- {!! $categories->links() !!} --}}
                        </div>


                    </div>
                </div>


            </div>

        </div>
    @endsection
