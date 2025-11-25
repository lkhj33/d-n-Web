@extends('welcome')
@section('content')
@foreach($product_details as $key => $value)
<div class="product-details"><!--product-details-->
    <div class="col-sm-5">
        <div class="view-product">
            <img src="{{ URL::to('upload/product/' . $value->product_image) }}" alt="{{ $value->product_name }}"
                 style="width: 100%; max-width: 400px; height: 400px; object-fit: contain; display: block; margin: 0 auto;" />
            
        </div>

        <div id="similar-product" class="carousel slide" data-ride="carousel">
            <a class="left item-control" href="#similar-product" data-slide="prev">
                <i class="fa fa-angle-left"></i>
            </a>
            <a class="right item-control" href="#similar-product" data-slide="next">
                <i class="fa fa-angle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-sm-7">
        <div class="product-information"><!--/product-information-->
            <img src="{{ asset('images/product-details/new.jpg') }}" class="newarrival" alt="" />
            <h2>{{ $value->product_name }}</h2>
            <p>ID: {{ $value->product_id }}</p>
            <img src="{{ asset('images/product-details/rating.png') }}" alt="" />

            <form action="{{ url::to('/save-cart') }}" method="POST">
                {{ csrf_field() }}
                <span>
                    <span>{{ number_format($value->product_price) . ' VNĐ' }}</span>
                    <label>Quantity:</label>
                    <input name="qty" type="number" min="1" value="1" />
                    <input name="productid_hidden" type="hidden" value="{{ $value->product_id }}" />
                    <button type="submit" class="btn btn-fefault cart">
                        <i class="fa fa-shopping-cart"></i>
                        Thêm giỏ hàng
                    </button>
                </span>
            </form>

            <p><b>Tình trạng:</b> Còn hàng</p>
            <p><b>Điều kiện:</b> Mới</p>
            <p><b>Thương hiệu:</b> {{ $value->brand_product_name }}</p>
            <p><b>Danh mục:</b> {{ $value->category_name }}</p>
            <a href="#"><img src="{{ asset('images/product-details/share.png') }}" class="share img-responsive" alt="" /></a>
        </div><!--/product-information-->
    </div>
</div><!--/product-details-->

<div class="category-tab shop-details-tab"><!--category-tab-->
    <div class="col-sm-12">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#details" data-toggle="tab">Mô tả sản phẩm</a></li>
            <li><a href="#companyprofile" data-toggle="tab">Chi tiết sản phẩm</a></li>
            <li><a href="#reviews" data-toggle="tab">Đánh giá</a></li>
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade active in" id="details">
            <p>{{ $value->product_desc }}</p>
        </div>

        <div class="tab-pane fade" id="companyprofile">
            <p>{{ $value->product_content }}</p>
        </div>

        <div class="tab-pane fade" id="reviews">
            <div class="col-sm-12">
                <ul>
                    <li><a href="#"><i class="fa fa-user"></i>EUGEN</a></li>
                    <li><a href="#"><i class="fa fa-clock-o"></i>12:41 PM</a></li>
                    <li><a href="#"><i class="fa fa-calendar-o"></i>31 DEC 2014</a></li>
                </ul>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
                <p><b>Viết đánh giá của bạn</b></p>
                <form action="#">
                    <span>
                        <input type="text" placeholder="Your Name" />
                        <input type="email" placeholder="Email Address" />
                    </span>
                    <textarea></textarea>
                    <b>Đánh giá: </b> <img src="{{ asset('images/product-details/rating.png') }}" alt="" />
                    <button type="button" class="btn btn-default pull-right">
                        Gửi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div><!--/category-tab-->
@endforeach

<div class="recommended_items"><!--recommended_items-->
    <h2 class="title text-center">Sản phẩm liên quan</h2>
    <div id="recommended-item-carousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="item active">
                @foreach($relate as $key => $lienquan)
                <div class="col-sm-4">
                    <div class="product-image-wrapper">
                        <div class="single-products">
                            <div class="productinfo text-center">
                                <img src="{{ URL::to('upload/product/' . $lienquan->product_image) }}" 
                                     alt="{{ $lienquan->product_name }}"
                                     style="width: 100%; height: 250px; object-fit: contain;" />
                                <h2>{{ number_format($lienquan->product_price) . ' VNĐ' }}</h2>
                                <p>{{ $lienquan->product_name }}</p>
                                <a href="{{ URL::to('/chi-tiet-san-pham/'.$lienquan->product_id) }}" 
                                   class="btn btn-default add-to-cart">
                                   <i class="fa fa-shopping-cart"></i> Thêm vào giỏ hàng
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <a class="left recommended-item-control" href="#recommended-item-carousel" data-slide="prev">
            <i class="fa fa-angle-left"></i>
        </a>
        <a class="right recommended-item-control" href="#recommended-item-carousel" data-slide="next">
            <i class="fa fa-angle-right"></i>
        </a>
    </div>
</div><!--/recommended_items-->
@endsection
