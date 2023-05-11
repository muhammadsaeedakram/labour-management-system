@extends('admin.layouts.main')

@section('main-content')
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <div class="card card-custom">
                    <div class="card-header">
                        <h3 class="card-title">
                            Upadate Category
                        </h3>
                    </div>
                    <!--begin::Form-->
                    <form method="POST" action=" {{ url('admin/update') }}/{{ $category->id }} "
                        enctype="multipart/form-data">
                        @csrf

                        <div class="card-body">

                            <input type="hidden" name="add_user_id" value="{{ Auth::user()->id }}">

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" value="{{ $category->name }}" class="form-control"
                                    placeholder="Enter category" />
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="form-group">
                                <label>Url</label>
                                <input type="text" name="url"value="{{ $category->url }}" class="form-control"
                                    placeholder="Enter url" />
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

                                    <option
                                        @if ($category->type == '1') selected="selected"
                                    @else
                                        selected="" @endif
                                        value="1">1</option>
                                    <option
                                        @if ($category->type == '2') selected="selected"
                                    @else
                                        selected="" @endif
                                        value="2">2 </option>
                                    <option
                                        @if ($category->type == '3') selected="selected"
                                    @else
                                        selected="" @endif
                                        value="3">3</option>
                                </select>
                                <span class="text-danger">
                                    @error('type')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" id="" placeholder="Enter description" cols="30"
                                    rows="3">{{ $category->description }}</textarea>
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
                            <img width="80px" class="mb-2 border p-1" src="{{ url('public/uploads') }}/{{ $category->icon }}" alt="">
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
                            <img width="80px" class="mb-2 border p-1" src="{{ url('public/uploads') }}/{{ $category->image }}" alt="">

                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Banner Image</span>
                                </div>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" accept="image/*" name="banner_image"
                                        id="inputGroupFile01">
                                    <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                </div>
                                <span class="text-danger">
                                    @error('banner_image')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <img width="80px" class="mb-2 border p-1" src="{{ url('public/uploads') }}/{{ $category->banner_image }}" alt="">

                            <div class="form-group">
                                <label for="exampleSelect1">status </label>
                                <select class="form-control" name="status" id="exampleSelect1">
                                    <option value="">Select Status</option>
                                    <option
                                        @if ($category->status == 'Published') selected
                                 @endif
                                        value="Published">Published</option>
                                    <option
                                        @if ($category->status == 'Deactivate') selected
                                @endif
                                        value="Deactivate">Deactivate </option>
                                    <option
                                        @if ($category->status == 'Trash') selected
                                 @endif
                                        value="Trash">Trash</option>
                                </select>
                                <span class="text-danger">
                                    @error('status')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>



                        </div>
                        <div class="card-footer">
                            <button type="submit" name="submit" class="btn btn-primary mr-2">Update</button>
                        </div>


                </div>
            </div>
            <div class="col-md-5">
                <div class="card card-custom">
                    <div class="card-header">
                        <h3 class="card-title">
                            Meta Information
                        </h3>
                    </div>
                    <!--begin::Form-->

                    <div class="card-body">
                        <div class="form-group">
                            <label>Meta Title</label>
                            <input type="text"
                                name="meta_title"value="{{ $category->meta_title }}"class="form-control"
                                placeholder="Meta title" />
                            <span class="text-danger">
                                @error('meta_title')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                        <div class="form-group">
                            <label>Meta Keyword</label>
                            <input type="text" name="meta_keyword" class="form-control"
                                value="{{ $category->meta_keyword }}" placeholder="Meta Keyword" />
                            <span class="text-danger">
                                @error('meta_keyword')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                        <div class="form-group">
                            <label>Meta Description</label>
                            <input type="text" name="meta_description" value="{{ $category->meta_description }}"
                                class="form-control" placeholder="Meta Description" />
                            <span class="text-danger">
                                @error('meta_description')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Meta Image</span>
                            </div>
                            <div class="custom-file">
                                <input type="file" accept="image/*" name="meta_image" class="custom-file-input"
                                    id="inputGroupFile01">
                                <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                <span class="text-danger">
                                    @error('meta_image')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>
                        <img width="80px" class="mb-2 border p-1" src="{{ url('public/uploads') }}/{{ $category->meta_image }}" alt="">
                    </div>
                    </form>
                    <!--end::Form-->
                </div>
            </div>
        </div>

    </div>
@endsection
