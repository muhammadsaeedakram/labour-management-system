<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8">
  <title>@yield('title')</title>
  <!-- Stylesheets -->
  <meta name="description" content="Updates and statistics" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
  <!-- Dashboard -->
  <link href="{{ asset('public/admin/css/my-custom-style.css') }}" rel="stylesheet" />
  <link href="{{ asset('public/admin/plugins/global/plugins.bundle.css?v=7.0.6') }}" rel="stylesheet" />
  <link href="{{ asset('public/admin/plugins/custom/prismjs/prismjs.bundle.css?v=7.0.6') }}" rel="stylesheet" />
  <link href="{{ asset('public/admin/css/style.bundle.css?v=7.0.6') }}" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.theme.default.min.css">
  <link href="{{ asset('public/admin/css/themes/layout/header/base/light.css?v=7.0.6') }}" rel="stylesheet" />
  <link href="{{ asset('public/admin/css/themes/layout/header/menu/light.css?v=7.0.6') }}" rel="stylesheet" />
  <link href="{{ asset('public/admin/css/themes/layout/brand/dark.css?v=7.0.6') }}" rel="stylesheet" />
  <link href="{{ asset('public/admin/css/themes/layout/aside/dark.css?v=7.0.6') }}" rel="stylesheet" />
  <link href="{{ asset('public/admin/css/my-custom-style.css') }}" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
  <link href="{{ asset('public/admin/plugins/custom/datatables/datatables.bundle.css?v=7.0.6') }}" rel="stylesheet" />
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">  
  <input type="hidden" value="{{ url('') }}" id="app_url">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="{{ url('public/images') }}" rel="shortcut icon" />
  <script type="text/javascript" src=""></script>
  
</head>
  <body id="kt_body" class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">    
        @include('admin.layouts.navbar')
        
        <!--end::Header Mobile-->
	    <div class="d-flex flex-column flex-root">
	        <!--begin::Page-->
	        <div class="d-flex flex-row flex-column-fluid page">
	        	@include('admin.layouts.sidebar')

	        	<!--begin::Wrapper-->
	            <div class="d-flex flex-column flex-row-fluid wrapper" id="kt_wrapper">
	                <!--begin::Header-->
	                @include('admin.layouts.header')
	                @yield('main-content')
	            </div>
	        </div>
	    </div>        
    </body>

    <!-- Modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Are you Sure?</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                Do you want to delete that record ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger font-weight-bold">Yes, Delete it</button>
            </div>
        </div>
    </div>
</div>

<!--end::Global Config-->

<!--begin::Global Theme Bundle(used by all pages)-->
<script src="{{asset('public/admin/plugins/global/plugins.bundle.js?v=7.0.6')}}"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
<script src="{{asset('public/admin/plugins/custom/prismjs/prismjs.bundle.js?v=7.0.6')}}"></script>
<script src="{{asset('public/admin/js/scripts.bundle.js?v=7.0.6')}}"></script>
<!--end::Global Theme Bundle-->

<!--begin::Page Vendors(used by this page)-->
<script src="{{asset('public/admin/plugins/custom/fullcalendar/fullcalendar.bundle.js?v=7.0.6')}}"></script>
<!--end::Page Vendors-->
<script src="{{asset('public/admin/js/pages/crud/forms/editors/summernote.js?v=7.0.6')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<!--begin::Page Scripts(used by this page)-->
<script src="{{asset('public/admin/js/pages/widgets.js?v=7.0.6')}}"></script>
<script src="{{ asset('public/carrier/js/pages/crud/forms/widgets/select2.js?v=7.0.6') }}" type="text/javascript"></script>
<script src="{{asset('public/admin/js/pages/crud/ktdatatable/base/data-local.js?v=7.0.6')}}"></script>
<script src="{{ asset('public/admin/js/custom.js') }}"></script>
<script src="{{asset('public/admin/js/pages/crud/forms/widgets/form-repeater.js?v=7.0.6')}} "></script>
<!--end::Page Scripts-->

<script type="text/javascript">
$(document).ready(function () {
    $('#example').DataTable({
        order: [[1, 'DESC']],
    });
});
</script>
@yield('script')
</html>