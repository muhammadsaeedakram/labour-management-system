@extends('admin.layouts.main')

@section('main-content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Entry-->
        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class=" container-fluid ">
                <!--begin::Card-->
                @include('admin.alerts.alert')
                <form method="POST" action=" {{ url('admin/attribute/addchildattribute') }} " enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" id="attributeid" name="id" value="{{ $id }}">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-custom mt-5">
                                <div class="card-header flex-wrap py-5">
                                    <div class="card-title">
                                        <h3 class="card-label">
                                            Manage Child Attribute
                                            <div class="text-muted pt-2 font-size-sm">General Information</div>
                                        </h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="kt_repeater_1">
                                        <table class="table" id="dynamicAddRemove">

                                            @if(DB::table('child_attributes')->where('attribute_id' , $id)->count()  > 0)

                                                @foreach(DB::table('child_attributes')->where('attribute_id' , $id)->get() as $r)
                                                <tr>
                                                    <td>Name :</td>
                                                    <input id="childattributeid{{ $r->id }}" type="hidden" value="{{ $r->id }}" placeholder="Enter name" class="form-control" />
                                                    <td><input id="childattributevalue{{ $r->id }}" type="text" value="{{ $r->name }}" placeholder="Enter name" class="form-control" />
                                                    </td>
                                                    <td>
                                                    <button id="updatechildattributebutton{{ $r->id }}" type="button" class="btn btn-sm btn-outline-primary" onclick="updatechildattribute({{ $r->id }})">Update</button>

                                                    <button type="button" id="deletechildattributebutton{{$r->id}}" onclick="deletechildattribute({{ $r->id }})" class="btn btn-outline-danger btn-sm remove-input-field">Delete</button>
                                                    </td>                                               
                                                </tr>
                                                @endforeach
                                                <tr>
                                                    <td>Name :</td>
                                                    <td><input required type="text" name="child[]" placeholder="Enter name" class="form-control" />
                                                    </td>
                                                    <td><button type="button" name="add" id="dynamic-ar" class="btn btn-sm btn-outline-primary">Add </button></td>
                                                </tr>
                                            @else
                                            <tr>
                                                <td>Name :</td>
                                                <td><input type="text" required name="child[]" placeholder="Enter name" class="form-control" />
                                                </td>
                                                <td><button type="button" name="add" id="dynamic-ar" class="btn btn-outline-primary">Add </button></td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>                                    
                                </div>
                                <div class="card-footer">
                                    <button type="submit" name="submit" class="btn btn-primary mr-2">Save
                                        Child Attribute</button>
                                    <a href="{{url('admin/attribute/allattribute')}}" class="btn btn-danger">Back</a>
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
<script>

    function deletechildattribute(id){
        var childattributeid = $('#childattributeid'+id).val();
        
        $.ajax({
            type:'GET',
            url:'{{ url("admin/attribute/deletechildattribute/") }}/'+ childattributeid,
           
            success: function( msg ) {
               
            }
        });

    }

    function updatechildattribute(id)
    {
        var childattributevalue = $('#childattributevalue'+id).val();
        var childattributeid = $('#childattributeid'+id).val();

        $('#updatechildattributebutton'+id).html('<i class="fa fa-spin fa-spinner"></i>')

        $.ajax({
            type:'GET',
            url:'{{ url("admin/attribute/updatechildattributestore/") }}/'+ childattributevalue +'/'+childattributeid,
           
            success: function( msg ) {
                $('#updatechildattributebutton'+id).html('Update')
            }
        });
    }
</script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript">
        var i = 0;
        $("#dynamic-ar").click(function () {
            ++i;
            $("#dynamicAddRemove").append('<tr><td></td><td><input type="text" name="child[]" placeholder="Enter name" class="form-control" /></td><td><button type="button" class="btn btn-outline-danger btn-sm remove-input-field">Delete</button></td></tr>'
                );
        });
        $(document).on('click', '.remove-input-field', function () {
            $(this).parents('tr').remove();
        });
    </script>
@endsection
