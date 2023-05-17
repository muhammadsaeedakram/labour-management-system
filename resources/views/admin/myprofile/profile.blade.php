@extends('admin.layouts.main')

@section('main-content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class=" container-fluid ">
                <!--begin::Card-->
                @include('admin.alerts.alert')
                <form method="POST" action=" {{ url('admin/information') }} " enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-custom mt-5">
                                <div class="card-header flex-wrap py-5">
                                    <div class="card-title">
                                        <h3 class="card-label">
                                            Admin Information
                                            <div class="text-muted pt-2 font-size-sm">My Profile  </div>
                                        </h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="auth_id" value="{{ Auth::user()->id }}">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{Auth::user()->name}}"
                                            class="form-control" id=""
                                            placeholder="" />
                                        <span class="text-danger">
                                            @error('name')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="email" name="email" value="{{Auth::user()->email}}"
                                            class="form-control" id=""
                                            placeholder="" readonly />
                                        <span class="text-danger">
                                            @error('email')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="form-group">
                                        <label>About me</label>
                                        <textarea name="aboutme" class="form-control" id="" cols="30" rows="3"> {{Auth::user()->aboutme}}</textarea>
                                        <span class="text-danger">
                                            @error('aboutme')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                          <span class="input-group-text" id="inputGroupFileAddon01">Upload</span>
                                        </div>
                                        <div class="custom-file">
                                          <input type="file" class="custom-file-input" accept="image/*" id="inputGroupFile01" name="image"  aria-describedby="inputGroupFileAddon01">
                                          <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                        </div>
                                      </div>
                                    
                                </div>
                                <div class="card-footer">
                                    <button type="submit" name="submit" class="btn btn-primary mr-2">
                                        Update </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!--end::Card-->


                <form method="POST" action=" {{ url('admin/profile') }} " enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-custom mt-5">
                                <div class="card-header flex-wrap py-5">
                                    <div class="card-title">
                                        <h3 class="card-label">
                                            Website Security
                                            <div class="text-muted pt-2 font-size-sm">Change Password </div>
                                        </h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    {{-- <input type="hidden" name="add_user_id" value="{{ Auth::user()->id }}"> --}}
                                    <div class="form-group">
                                        <label>Old Password</label>
                                        <input type="password" name="old_password" value=""
                                            class="form-control" id=""
                                            placeholder="old password" />
                                        <span class="text-danger">
                                            @error('old_password')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="form-group">
                                        <label>New Password</label>
                                        <input type="password" name="new_password" id="" value=""
                                            class="form-control" placeholder="new password" />
                                        <span class="text-danger">
                                            @error('new_password')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="form-group">
                                        <label>Confirm Password</label>
                                        <input type="password" name="confirm_password" id="" value=""
                                            class="form-control" placeholder="confirm password" />
                                        <span class="text-danger">
                                            @error('confirm_password')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" name="submit" class="btn btn-primary mr-2">
                                        Update Password</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Entry-->
    </div>


    
@endsection
