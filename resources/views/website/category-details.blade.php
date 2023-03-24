@extends('website.layouts.master')
@section('content')
<div class="shop-category-area mt-30px">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <h4>Buy & Sell {{ $category->category_name }} Online in Dubai</h4>
                    </div>
                </div>
                <div class="row mt-4">
                    @if($services->count() > 0)
                    @foreach($services as $r)
                       @include('website.show.service')
                    @endforeach
                    @else

                        <div class="noservicealert">
                            <p class="text-center">There is No Service in This Category</p>
                        </div>
                        
                    @endif
                </div>
            </div>    
        </div>
    </div>
</div>
@stop