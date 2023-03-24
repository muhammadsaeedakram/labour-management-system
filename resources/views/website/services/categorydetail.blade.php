@extends('website.layouts.master')
@section('content')
<div class="shop-category-area mt-30px">
    <div class="container">
    	<!-- <div class="row">
    		<div class="col-md-12">
    			<div class="card">
    				<div class="card-body categorydetailsbody">
    					<div class="row">
	    					<div class="col-md-3">
	    						<select class="form-control">
	    							<option>Select City</option>
	    						</select>
	    					</div>
	    					<div class="col-md-3">
	    						<select class="form-control">
	    							<option>Category</option>
	    						</select>
	    					</div>
	    					<div class="col-md-3">
	    						<select class="form-control">
	    							<option>Price Range</option>
	    						</select>
	    					</div>
	    					<div class="col-md-3">
	    						<input type="text" class="form-control">
	    					</div>
	    				</div>
    				</div>
    				
    			</div>
    		</div>
    	</div> -->
    	<div class="row mt-5">
    		<div class="col-md-12 d-flex">
    			 <h3>Buy & sell {{ $category->category_name }}  </h3><small class="categorydetail-small">{{ DB::table('services')->where('cat_id' , $category->id)->where('status' , 2)->count() }} Ads</small>
    		</div>
    	</div>
    	<section class="feature_listing mt-4">
            <div class="row">
                @foreach($services as $r)
                    @include('website.show.service')
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection