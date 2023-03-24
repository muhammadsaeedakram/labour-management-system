@extends('website.layouts.master')
@section('content')
<div class="offcanvas-overlay"></div>

<div class="shop-category-area mt-30px">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 order-lg-last col-md-12 order-md-first">
                    <div class="shop-top-bar d-flex">
                    </div>
                    <div class="shop-bottom-area mt-35">
                      
                       <div class="shop-banner>">
                            <img src="{{asset('website/assets/images/banner-image/shop-banner.png')}}" alt=" " class="w-100 mb-4">
                        </div>
                        <div id="new-arrivals" class="deal-area pt-60px pb-30px">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="section-title">
                                            <h2 class="section-heading">Explore All Services</h2>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                <div class="col-xs-12 col-sm-12">
                                    @if(count($services)!=0)
                                    <div class="arrival-products d-flex">
                                        @foreach($services as $product)
                                            <div class="pro-content">
                                                <article class="list-product">
                                                    <div class="img-block">
                                                        <a href="javascript:void(0)" class="thumbnail">
                                                            <img class="first-img" src="{{asset('uploads/'.$product->image)}}" alt="" />
                                                        </a>
                                                    </div>
                                                    <div class="product-decs text-center">
                                                        <a class="inner-link" href="javascript:void(0)"><span>{{$product->service_name}}</span></a>
                                                        <div class="pricing-meta">
                                                            <ul>
                                                                <li><strong>Contacts Details - </strong>{{$product->contact_details}}</li>
                                                                
                                                            </ul>
                                                        </div>
                                                      
                                                      
                                                    </div>

                                                </article>
                                            </div>
                                            @endforeach
                                    </div>
                                    <div class="view-more text-center">
                                        <a href="#" class="btn">View More</a>
                                    </div>
                                    @else

                                    <div class="col-md-12">
                                        <p style="padding-top: 60px;border: 1px solid #009fbd; text-align: center; padding-bottom: 60px; background: #009fbd;color: #fff;">No Services are found !!</p>
                                    </div>
                                    @endif
                                 </div>
                            </div>
                             </div>
                        </div>
                    </div>
                </div>
               
            </div>
            <section class="category_list">
                <div class="carousel__items">
                    <a href="javascript:(void)" class="carousel__item category-count" title="Furniture, Home &amp; Garden">
                        <h3 class="category-count__label">Furniture, Home &amp; Garden</h3>
                        <strong class="category-count__value">26,433</strong>
                    </a>
                    <a href="javascript:(void)" class="carousel__item category-count" title="Mobile Phones &amp; Tablets">
                        <h3 class="category-count__label">Mobile Phones &amp; Tablets</h3>
                        <strong class="category-count__value">7,329</strong>
                    </a>
                    <a href="javascript:(void)" class="carousel__item category-count" title="Home Appliances">
                        <h3 class="category-count__label">Home Appliances</h3>
                        <strong class="category-count__value">7,287</strong>
                    </a>
                    <a href="javascript:(void)" class="carousel__item category-count" title="Sports Equipment">
                        <h3 class="category-count__label">Sports Equipment</h3>
                        <strong class="category-count__value">6,162</strong>
                    </a>
                    <a href="javascript:(void)" class="carousel__item category-count" title="Computers &amp; Networking">
                        <h3 class="category-count__label">Computers &amp; Networking</h3>
                        <strong class="category-count__value">6,101</strong>
                    </a>
                    <a href="javascript:(void)" class="carousel__item category-count" title="Electronics">
                        <h3 class="category-count__label">Electronics</h3>
                        <strong class="category-count__value">4,901</strong>
                    </a>
                </div>
            </section>
            <section class="feature_listing mt-4">
                <div class="row">
                    <div class="col-md-3">
                        <a class="carousel__item listing" href="/classified/furniture-home-garden/furniture/dining-sets/2023/2/1/homecentre-dining-set-delivered-by-dubizzl-2-022---3ebf2447a4c84b8d8abfaa6beda3228f/">            
                            <div class="listing__media">
                                <img alt="Homecentre Ville 6 Seater Dining Set - Delivered by dubizzle! - FD151" loading="lazy" class="listing__image" src="https://dbz-images.dubizzle.com/images/2023/02/01/5fdd588b3e6e498c9a81c53746c1dc61-.jpeg?impolicy=legacy&amp;imwidth=480">                                
                            </div>
                            <div class="listing__body">
                                <div class="listing__header">
                                    <strong class="listing__price">
                                        AED 1,549
                                    </strong>
                                </div>
                                <div class="listing__details">
                                    <h3 class="listing__title">Homecentre Ville 6 Seater Dining Set - Delivered by dubizzle! - FD151</h3>
                                </div>
                                <div class="listing__footer">
                                    <div class="listing__address">Al Quoz Industrial Area 1</div>
                                    <p class="listing__datetime" datatime="Feb. 15, 2023, 11:04 a.m.">11 mins</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a class="carousel__item listing" href="/classified/furniture-home-garden/furniture/dining-sets/2023/2/1/homecentre-dining-set-delivered-by-dubizzl-2-022---3ebf2447a4c84b8d8abfaa6beda3228f/">            
                            <div class="listing__media">
                                <img alt="Homecentre Ville 6 Seater Dining Set - Delivered by dubizzle! - FD151" loading="lazy" class="listing__image" src="https://dbz-images.dubizzle.com/images/2023/02/01/5fdd588b3e6e498c9a81c53746c1dc61-.jpeg?impolicy=legacy&amp;imwidth=480">                                
                            </div>
                            <div class="listing__body">
                                <div class="listing__header">
                                    <strong class="listing__price">
                                        AED 1,549
                                    </strong>
                                </div>
                                <div class="listing__details">
                                    <h3 class="listing__title">Homecentre Ville 6 Seater Dining Set - Delivered by dubizzle! - FD151</h3>
                                </div>
                                <div class="listing__footer">
                                    <div class="listing__address">Al Quoz Industrial Area 1</div>
                                    <p class="listing__datetime" datatime="Feb. 15, 2023, 11:04 a.m.">11 mins</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a class="carousel__item listing" href="/classified/furniture-home-garden/furniture/dining-sets/2023/2/1/homecentre-dining-set-delivered-by-dubizzl-2-022---3ebf2447a4c84b8d8abfaa6beda3228f/">            
                            <div class="listing__media">
                                <img alt="Homecentre Ville 6 Seater Dining Set - Delivered by dubizzle! - FD151" loading="lazy" class="listing__image" src="https://dbz-images.dubizzle.com/images/2023/02/01/5fdd588b3e6e498c9a81c53746c1dc61-.jpeg?impolicy=legacy&amp;imwidth=480">                                
                            </div>
                            <div class="listing__body">
                                <div class="listing__header">
                                    <strong class="listing__price">
                                        AED 1,549
                                    </strong>
                                </div>
                                <div class="listing__details">
                                    <h3 class="listing__title">Homecentre Ville 6 Seater Dining Set - Delivered by dubizzle! - FD151</h3>
                                </div>
                                <div class="listing__footer">
                                    <div class="listing__address">Al Quoz Industrial Area 1</div>
                                    <p class="listing__datetime" datatime="Feb. 15, 2023, 11:04 a.m.">11 mins</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a class="carousel__item listing" href="/classified/furniture-home-garden/furniture/dining-sets/2023/2/1/homecentre-dining-set-delivered-by-dubizzl-2-022---3ebf2447a4c84b8d8abfaa6beda3228f/">            
                            <div class="listing__media">
                                <img alt="Homecentre Ville 6 Seater Dining Set - Delivered by dubizzle! - FD151" loading="lazy" class="listing__image" src="https://dbz-images.dubizzle.com/images/2023/02/01/5fdd588b3e6e498c9a81c53746c1dc61-.jpeg?impolicy=legacy&amp;imwidth=480">                                
                            </div>
                            <div class="listing__body">
                                <div class="listing__header">
                                    <strong class="listing__price">
                                        AED 1,549
                                    </strong>
                                </div>
                                <div class="listing__details">
                                    <h3 class="listing__title">Homecentre Ville 6 Seater Dining Set - Delivered by dubizzle! - FD151</h3>
                                </div>
                                <div class="listing__footer">
                                    <div class="listing__address">Al Quoz Industrial Area 1</div>
                                    <p class="listing__datetime" datatime="Feb. 15, 2023, 11:04 a.m.">11 mins</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </section>
            <section class="apps-banner mt-4">
                <div class="apps-banner__copy">
                    <h3 class="apps-banner__heading">Find amazing deals on the go.</h3>
                    <p class="apps-banner__text">Download the app now!</p>
                </div>
                <div class="apps-banner__buttons">
                    <a class="apps-banner__ios apps-banner__link" href="https://apps.apple.com/ae/app/dubizzle/id892172848?utm_source=web_banner"></a>
                    <a class="apps-banner__android apps-banner__link" href="https://play.google.com/store/apps/details?id=com.dubizzle.horizontal&amp;utm_source=web_banner"></a>
                </div>
            </section>
        </div>
    </div>
@stop