@extends('website.layouts.master')
@section('content')
<div class="shop-category-area mt-30px">
    <div class="container">
        <section class="category_list">
            <div class="row"> 
                @foreach($getcatlist as $r)
                <div class="col-md-2 mb-3">
                    <a href="{{ url('service') }}/{{ $r->url }}" class="carousel__item category-count" title="{{ $r->category_name }}">
                        <h3 class="category-count__label">{{ $r->category_name }}</h3>
                        <strong class="category-count__value">{{ DB::table('services')->where('cat_id' , $r->id)->where('status' , 2)->count() }}</strong>
                    </a>
                </div>
                @endforeach
            </div>
        </section>
        <section class="feature_listing mt-4">
            <div class="row">
                @foreach($services as $r)
                    @include('website.show.service')
                @endforeach
            </div>
        </section>
    </div>
</div>
@stop