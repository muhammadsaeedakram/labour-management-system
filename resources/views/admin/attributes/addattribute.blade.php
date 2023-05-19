@extends('admin.layouts.main')

@section('main-content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class=" container-fluid ">
                <!--begin::Card-->
                @include('admin.alerts.alert')
                <form method="POST" action=" {{ url('admin/attribute/addattribute') }} " enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-custom mt-5">
                                <div class="card-header flex-wrap py-5">
                                    <div class="card-title">
                                        <h3 class="card-label">
                                            Add New Attribute
                                            <div class="text-muted pt-2 font-size-sm">General Information</div>
                                        </h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="add_user_id" value="{{ Auth::user()->id }}">
                                    <div class="form-group">
                                        <label for="">Select Category </label>
                                        <select class="form-control" name="category_id" id="">
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                            <option value="{{$category->id}}">{{$category->name}}</option> 
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('category_id')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                    <div class="form-group">
                                        <label>Attribute Label</label>
                                        <input type="text" placeholder="Enter Label" name="attribute_label" class="form-control" id="">
                                        <span class="text-danger">
                                            @error('attribute_label')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                    <div class="form-group">
                                        <label for="">Select Attribute Type </label>
                                        <select class="form-control" name="attribute_type" id="">
                                            <option value="">Select Attribute Type</option>
                                            <option value="text">Text</option>
                                            <option value="checkbox">Checkbox</option>
                                            <option value="textarea">Textarea</option>
                                            <option value="radio">Radio</option>
                                            <option value="select">Select</option>

                                        </select>
                                        <span class="text-danger">
                                            @error('attribute_type')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    
                                </div>
                                <div class="card-footer">
                                    <button type="submit" name="submit" class="btn btn-primary mr-2">Save
                                        Attribute</button>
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
