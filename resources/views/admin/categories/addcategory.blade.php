@extends('admin.layouts.main')

@section('main-content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class=" container-fluid ">
                <!--begin::Card-->
                @include('admin.alerts.alert')
                <form method="POST" action=" {{ url('admin/addcategory') }} " enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card card-custom mt-5">
                                <div class="card-header flex-wrap py-5">
                                    <div class="card-title">
                                        <h3 class="card-label">
                                            Add New Category
                                            <div class="text-muted pt-2 font-size-sm">General Information</div>
                                        </h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <input type="hidden" name="add_user_id" value="{{ Auth::user()->id }}">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ old('name') }}"
                                            class="form-control" id="cat_name" onkeyup="createurl(this.value)"
                                            placeholder="Enter category" />
                                        <span class="text-danger">
                                            @error('name')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="form-group">
                                        <label>Url</label>
                                        <input type="text" name="url" id="sluggenrated" value="{{ old('url') }}"
                                            class="form-control" placeholder="Enter url" />
                                        <span class="text-danger">
                                            @error('url')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Type </label>
                                        <select class="form-control" name="type" id="">
                                            <option value="">Select Type</option>
                                            <option value="1">1</option>
                                            <option value="2">2 </option>
                                            <option value="3">3</option>
                                        </select>
                                        <span class="text-danger">
                                            @error('type')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>


                                    <div class="form-group">
                                        <label>Sub Category</label>
                                        <select class="form-control" name="child_of" id="exampleSelect1">
                                            <option value="">Select Sub Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id}}">{{ $category->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>


                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea name="description" class="form-control" id="" placeholder="Enter description" cols="30"
                                            rows="3">{{ old('description') }}</textarea>
                                        <span class="text-danger">
                                            @error('description')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> Icon</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" accept="image/*" name="icon"
                                                id="inputGroupFile01">
                                            <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                        </div> <br>
                                        <span class="text-danger">
                                            @error('icon')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"> Image</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" accept="image/*" name="image"
                                                id="inputGroupFile01">
                                            <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                        </div>
                                        <span class="text-danger">
                                            @error('image')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Banner Image</span>
                                        </div>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" accept="image/*"
                                                name="banner_image" id="inputGroupFile01">
                                            <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                        </div>
                                        <span class="text-danger">
                                            @error('banner_image')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleSelect1">status </label>
                                        <select class="form-control" name="status" id="exampleSelect1">
                                            <option value="">Select Status</option>
                                            <option value="Published">Published</option>
                                            <option value="Deactivate">Deactivate </option>
                                            <option value="Trash">Trash</option>
                                        </select>
                                        <span class="text-danger">
                                            @error('status')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>



                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card card-custom mt-5">
                                <div class="card-header flex-wrap py-5">
                                    <div class="card-title">
                                        <h3 class="card-label">
                                            Add New Category
                                            <div class="text-muted pt-2 font-size-sm">Metta Tags</div>
                                        </h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Meta Title</label>
                                        <input type="text" name="meta_title" value="{{ old('meta_title') }}"
                                            class="form-control" placeholder="Enter meta title" />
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
                                            <input type="file" accept="image/*" name="meta_image"
                                                class="custom-file-input" id="inputGroupFile01">
                                            <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" name="submit" class="btn btn-primary mr-2">Save
                                        Category</button>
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
