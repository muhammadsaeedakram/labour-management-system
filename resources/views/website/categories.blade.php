@extends('website.layouts.master')
@section('content')
<div class="popular-categories-area pt-md-5 pb-md-5" >
    <div class="container" > 
        <div class="row">
            <div class="col-md-12">
                <div class="section-title text-center">
                    <h2 class="section-heading">All Categories</h2>
                </div>
            </div>
        </div>
        <div class="row" style="background-color: #aaaaaa14;padding: 20px;border-radius: 10px;">
            @foreach($categories as $getcat)
                <div class="col-md-2 mb-3">
                    <div class="categorycard">
                        <a href="{{ url('category') }}/{{ $getcat->url }}" class="category-list text-center">
                            <div class="card category-card">
                                <div class="card-body text-center">
                                    <div class="category-img">
                                    @if($getcat->icon==null)
                                        <img src="{{asset('website/assets/images/icons/speakers.svg')}}" alt="{{$getcat->category_name}}" />
                                        @else
                                        <img src="{{asset('products/'.$getcat->icon)}}" alt="{{$getcat->category_name}}" />
                                    @endif
                                    </div>
                                </div>
                            </div>
                            <div class="category-discript"><span>{{$getcat->category_name}}</span></div>
                        </a>    
                    </div>
                </div>
            @endforeach
        </div>           
    </div>
</div>


@stop