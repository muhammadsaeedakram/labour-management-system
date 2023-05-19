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
                                All Countries
                                <div class="text-muted pt-2 font-size-sm">Manage All Countries</div>
                            </h3>
                        </div>
                        <div class="card-toolbar">
                            <!--begin::Button-->
                            <a data-toggle="modal" data-target="#exampleModalSizeXl"
                                class="btn btn-primary font-weight-bolder">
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
                                </span> Add New Country
                            </a>
                            <!--end::Button-->
                        </div>
                    </div>
                    <div class="card-body">

                        <form method="POST" action=" {{ url('admin/location/addcountry') }} "
                        enctype="multipart/form-data">
                        @csrf


                        <div class="modal fade" id="exampleModalSizeXl" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalSizeXl" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Add new Country
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">

                                        
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="card card-custom mt-5">
                                                        <div class="card-header flex-wrap py-5">
                                                            <div class="card-title">
                                                                <h3 class="card-label">
                                                                    Add New Country
                                                                    <div class="text-muted pt-2 font-size-sm">General
                                                                        Information</div>
                                                                </h3>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <input type="hidden" name="add_user_id"
                                                                value="{{ Auth::user()->id }}">
                                                            <div class="form-group">
                                                                <label>Country</label>
                                                                <input type="text" required name="country"
                                                                    value="{{ old('country') }}" class="form-control"
                                                                    placeholder="Enter country" />
                                                                <span class="text-danger">
                                                                    @error('country')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>

                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"> Flag</span>
                                                                </div>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input"
                                                                        accept="image/*" name="flag"
                                                                        id="inputGroupFile01">
                                                                    <label class="custom-file-label"
                                                                        for="inputGroupFile01">Choose file</label>
                                                                </div> <br>
                                                                <span class="text-danger">
                                                                    @error('flag')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"> Banner Image</span>
                                                                </div>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input"
                                                                        accept="image/*" name="country_banner"
                                                                        id="inputGroupFile01">
                                                                    <label class="custom-file-label"
                                                                        for="inputGroupFile01">Choose file</label>
                                                                </div>
                                                                <span class="text-danger">
                                                                    @error('country_banner')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-light-primary font-weight-bold"
                                                                data-dismiss="modal">Close</button>
                                                            <button type="submit" name="submit"
                                                             class="btn btn-primary font-weight-bold">Save
                                                            </button>
                                                        </div>
                                                    </div>
                                                   
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="card card-custom mt-5">
                                                        <div class="card-header flex-wrap py-5">
                                                            <div class="card-title">
                                                                <h3 class="card-label">
                                                                    Add New Country
                                                                    <div class="text-muted pt-2 font-size-sm">Metta Tags
                                                                    </div>
                                                                </h3>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="form-group">
                                                                <label>Meta Title</label>
                                                                <input type="text" name="meta_title"
                                                                    value="{{ old('meta_title') }}" class="form-control"
                                                                    placeholder="Enter meta title" />
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Meta Keyword</label>
                                                                <textarea name="meta_keyword" class="form-control" id="" placeholder="Enter meta keyword" cols="30"
                                                                    rows="3">{{ old('meta_keyword') }}</textarea>

                                                            </div>
                                                            <div class="form-group">
                                                                <label>Meta Description</label>
                                                                <textarea name="meta_description" class="form-control" id="" placeholder="Enter meta description"
                                                                    cols="30" rows="3">{{ old('meta_description') }}</textarea>
                                                            </div>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">Meta Image</span>
                                                                </div>
                                                                <div class="custom-file">
                                                                    <input type="file" accept="image/*"
                                                                        name="meta_image" class="custom-file-input"
                                                                        id="inputGroupFile01">
                                                                    <label class="custom-file-label"
                                                                        for="inputGroupFile01">Choose file</label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                      
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </form>


                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">Flag</th>
                                    <th scope="col">Country</th>
                                    <th scope="col">State</th>
                                    <th scope="col">City</th>
                                    <th scope="col">Area</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($country as $c)
                                <tr>
                                    <td>
                                        <img class="img-thumbnail" width="50px" src="{{ url('public/uploads') }}/{{ $c->flag }}" alt="">
                                    </td>
                                    <td>{{$c->name}}</td>                                    
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td width="20%">
                                        <a  href="{{ url('/admin/location/country/edit') }}/{{ $c->id }}"
                                            class="btn btn-sm btn-primary">Update</a>
                                        <a href="{{ url('/admin/location/country/delete') }}/{{ $c->id }}"
                                            class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>



                        <form method="POST" action=" {{ url('admin/location/addcountry') }} "
                        enctype="multipart/form-data">
                        @csrf


                        <div class="modal fade" id="exampleModalSizeXl" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalSizeXl" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Add new Country
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <i aria-hidden="true" class="ki ki-close"></i>
                                        </button>
                                    </div>
                                    <div class="modal-body">

                                        
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="card card-custom mt-5">
                                                        <div class="card-header flex-wrap py-5">
                                                            <div class="card-title">
                                                                <h3 class="card-label">
                                                                    Add New Country
                                                                    <div class="text-muted pt-2 font-size-sm">General
                                                                        Information</div>
                                                                </h3>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <input type="hidden" name="add_user_id"
                                                                value="{{ Auth::user()->id }}">
                                                            <div class="form-group">
                                                                <label>Country</label>
                                                                <input type="text" required name="country"
                                                                    value="{{ old('country') }}" class="form-control"
                                                                    placeholder="Enter country" />
                                                                <span class="text-danger">
                                                                    @error('country')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>

                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"> Flag</span>
                                                                </div>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input"
                                                                        accept="image/*" name="flag"
                                                                        id="inputGroupFile01">
                                                                    <label class="custom-file-label"
                                                                        for="inputGroupFile01">Choose file</label>
                                                                </div> <br>
                                                                <span class="text-danger">
                                                                    @error('flag')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"> Banner Image</span>
                                                                </div>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input"
                                                                        accept="image/*" name="country_banner"
                                                                        id="inputGroupFile01">
                                                                    <label class="custom-file-label"
                                                                        for="inputGroupFile01">Choose file</label>
                                                                </div>
                                                                <span class="text-danger">
                                                                    @error('country_banner')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-light-primary font-weight-bold"
                                                                data-dismiss="modal">Close</button>
                                                            <button type="submit" name="submit"
                                                             class="btn btn-primary font-weight-bold">Save
                                                            </button>
                                                        </div>
                                                    </div>
                                                   
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="card card-custom mt-5">
                                                        <div class="card-header flex-wrap py-5">
                                                            <div class="card-title">
                                                                <h3 class="card-label">
                                                                    Add New Country
                                                                    <div class="text-muted pt-2 font-size-sm">Metta Tags
                                                                    </div>
                                                                </h3>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="form-group">
                                                                <label>Meta Title</label>
                                                                <input type="text" name="meta_title"
                                                                    value="{{ old('meta_title') }}" class="form-control"
                                                                    placeholder="Enter meta title" />
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Meta Keyword</label>
                                                                <textarea name="meta_keyword" class="form-control" id="" placeholder="Enter meta keyword" cols="30"
                                                                    rows="3">{{ old('meta_keyword') }}</textarea>

                                                            </div>
                                                            <div class="form-group">
                                                                <label>Meta Description</label>
                                                                <textarea name="meta_description" class="form-control" id="" placeholder="Enter meta description"
                                                                    cols="30" rows="3">{{ old('meta_description') }}</textarea>
                                                            </div>
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">Meta Image</span>
                                                                </div>
                                                                <div class="custom-file">
                                                                    <input type="file" accept="image/*"
                                                                        name="meta_image" class="custom-file-input"
                                                                        id="inputGroupFile01">
                                                                    <label class="custom-file-label"
                                                                        for="inputGroupFile01">Choose file</label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                      
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </form>



                        <div class="d-flex justify-content-left">
                            {{-- {{ $c->links('pagination::bootstrap-4') }} --}}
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
