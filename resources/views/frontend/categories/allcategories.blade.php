@extends('frontend.layouts.main')

@section('main')
<section class="inner-section category-part mt-5">
    <div class="container">
        <div class="row">
            @foreach ($categories as $category)
                    <div class="col-sm-6 col-md-6 col-lg-4 col-xl-3">
                        <div class="category-card">
                            <div class="category-head"><img
                                    src="{{ url('public/uploads') }}/{{ $category->banner_image }}"
                                    alt="category"><a href="{{ url('category') }}/{{ $category->url }}" class="category-content">
                                    <h4>{{$category->name}}</h4>
                                    <p>(3678)</p>
                                </a></div>
                                @foreach(DB::table('categories')->where('child_of' , $category->id)->limit(5)->orderby('created_at')->get() as $c)
                                <ul class="category-list">  
                                        <li><a href="{{ url('category') }}/{{ $c->url }}">
                                            <h6>{{ $c->name }}</h6>
                                            <p>(34)</p>
                                        </a></li>
                                </ul>
                                @endforeach
                        </div>
                    </div>
            @endforeach
        </div>
        @if($categories->count() > 12)
        <div class="row">
            <div class="col-lg-12">
                <div class="center-20"><a href="#" class="btn btn-inline"><i  class="fas fa-eye"></i><span>show more categories</span></a></div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection