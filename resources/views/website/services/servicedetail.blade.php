@extends('website.layouts.master')
@section('content')
<link rel="stylesheet" href="https://mironmahmud.com/classicads/assets/ltr/fonts/flaticon/flaticon.css">
<link rel="stylesheet" href="https://mironmahmud.com/classicads/assets/ltr/fonts/font-awesome/fontawesome.css">
<link rel="stylesheet" href="https://mironmahmud.com/classicads/assets/ltr/css/vendor/slick.min.css">
<link rel="stylesheet" href="https://mironmahmud.com/classicads/assets/ltr/css/vendor/bootstrap.min.css">
<link rel="stylesheet" href="https://mironmahmud.com/classicads/assets/ltr/css/custom/main.css">
<link rel="stylesheet" href="https://mironmahmud.com/classicads/assets/ltr/css/custom/ad-details.css">
<section class="inner-section ad-details-part">
 <div class="container">
    <div class="row content-reverse">
       <div class="col-lg-4">
          <button type="button" class="common-card number" data-toggle="modal" data-target="#number">
             <h3>{{ $service->contact_details }}</h3>
             <i class="fas fa-phone"></i>
          </button>
          <div class="common-card">
             <div class="card-header">
                <h5 class="card-title">Supplier Info</h5>
             </div>
             <div class="ad-details-author">
                @if($vendor->shop_logo)
                <a href="#" class="author-img active"><img src="{{ url('images') }}/{{ $vendor->shop_logo }}" alt="avatar"></a>
                @endif
                <div class="author-meta">
                   <h4><a href="javascript:void(0)">{{ $vendor->company_name }}</a></h4>
                   <h5>Joined: {{ Cmf::Create_time_ago($vendor->created_at) }}</h5>
                </div>
             </div>
          </div>
          
         
          
       </div>
       <div class="col-lg-8">
          <div class="common-card">
             <ol class="breadcrumb ad-details-breadcrumb">
                <!-- <li><span class="flat-badge sale">for sale</span></li> -->
                <li class="breadcrumb-item"><a href="{{ url('category') }}/{{ DB::table('categories')->where('id' , $service->cat_id)->first()->url }}">{{ DB::table('categories')->where('id' , $service->cat_id)->first()->category_name }}</a></li>
                <!-- <li class="breadcrumb-item active" aria-current="page">house</li> -->
             </ol>
             <h3 class="ad-details-title">{{ $service->service_name }}</h3>
             <div class="ad-details-slider-group">
                <div class="ad-details-slider slider-arrow">
                    @foreach(DB::table('service_images')->where('service_id' , $service->id)->get() as $r)
                   <div>
                        <img style="height:400px;" src="{{ url('images') }}/{{ $r->image }}" alt="details">
                    </div>
                    @endforeach
                </div>
                <div class="cross-vertical-badge ad-details-badge"><i class="fas fa-clipboard-check"></i><span>recommend</span></div>
             </div>
             <div class="ad-thumb-slider">
                @foreach(DB::table('service_images')->where('service_id' , $service->id)->get() as $r)
                <div><img src="{{ url('images') }}/{{ $r->image }}" alt="details"></div>
                @endforeach
             </div>
          </div>
          <!-- <div class="common-card">
             <div class="card-header">
                <h5 class="card-title">Specification</h5>
             </div>
             <ul class="ad-details-specific">
                <li>
                   <h6>price:</h6>
                   <p>$2,347</p>
                </li>
                <li>
                   <h6>seller type:</h6>
                   <p>personal</p>
                </li>
                <li>
                   <h6>published:</h6>
                   <p>february 02, 2021</p>
                </li>
                <li>
                   <h6>location:</h6>
                   <p>jalkuri, narayanganj</p>
                </li>
                <li>
                   <h6>category:</h6>
                   <p>property</p>
                </li>
                <li>
                   <h6>condition:</h6>
                   <p>used</p>
                </li>
                <li>
                   <h6>price type:</h6>
                   <p>negotiable</p>
                </li>
                <li>
                   <h6>ad type:</h6>
                   <p>sales</p>
                </li>
             </ul>
          </div> -->
          <div class="common-card">
             <div class="card-header">
                <h5 class="card-title">description</h5>
             </div>
             <p class="ad-details-desc">{!! $service->description !!}</p>
          </div>
       </div>
    </div>
 </div>
</section>
<script src="https://mironmahmud.com/classicads/assets/ltr/js/vendor/jquery-1.12.4.min.js"></script>
<script src="https://mironmahmud.com/classicads/assets/ltr/js/vendor/popper.min.js"></script><script src="js/vendor/bootstrap.min.js"></script>
<script src="https://mironmahmud.com/classicads/assets/ltr/js/vendor/slick.min.js"></script>
<script src="https://mironmahmud.com/classicads/assets/ltr/js/custom/slick.js"></script>
<script src="https://mironmahmud.com/classicads/assets/ltr/js/custom/main.js"></script>
@endsection