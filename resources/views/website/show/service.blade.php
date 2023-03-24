<div class="col-md-3 mb-4">
    <div class="carousel__item listing">            
        <div class="listing__media">
            <a href="{{ url('service-detail') }}/{{ $r->url }}">
                <img alt="{{$r->service_name}}" loading="lazy" class="listing__image" src="{{asset('images/'.DB::table('service_images')->where('service_id' , $r->id)->first()->image)}}">
            </a>        
        </div>
        <div class="listing__body">
            <div class="listing__header">
                <a href="{{ url('service-detail') }}/{{ $r->url }}" class="listing__price">
                    {{ \Illuminate\Support\Str::limit($r->service_name, 50, $end='...') }}
                </a>
            </div>
            <div class="listing__details">
                <h3 class="listing__title">{{$r->contact_details}}</h3>
            </div>
            <div class="listing__footer">
                <p class="listing__datetime" datatime="{{ Cmf::create_time_ago($r->created_at) }}">{{ Cmf::create_time_ago($r->created_at) }}</p>
                <a href="{{ url('category') }}/{{ DB::table('categories')->where('id' , $r->cat_id)->first()->url }}" class="listing__datetime">{{ DB::table('categories')->where('id' , $r->cat_id)->first()->category_name }}</a>
            </div>
        </div>
    </div>
</div>