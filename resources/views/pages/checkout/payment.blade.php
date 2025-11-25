@extends('welcome')
@section('content')
<section id="cart_items">
    <div class="container">
        <div class="breadcrumbs">
            <ol class="breadcrumb">
                <li><a href="{{ URL::to('/') }}">Trang chủ</a></li>
                <li class="active">Thanh toán giỏ hàng</li>
            </ol>
        </div> 

        <div class="review-payment">
            <div class="table-responsive cart_info">
                @php $total = 0; @endphp
                <table class="table table-condensed">
                    <thead>
                        <tr class="cart_menu">
                            <td>Hình ảnh</td>
                            <td>Tên sản phẩm</td>
                            <td>Giá</td>
                            <td>Số lượng</td>
                            <td>Tổng tiền</td>
                            <td>Xóa</td>
                        </tr>
                    </thead>
                    <tbody>
                        @if(session('cart') && count(session('cart')) > 0)
                            @foreach(session('cart') as $item)
                                @php
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                                @endphp
                                <tr id="row-{{ $item['id'] }}">
                                    <td><img src="{{ URL::to('upload/product/'.$item['image']) }}" width="100"></td>
                                    <td>
                                        <h4>{{ $item['name'] }}</h4>
                                        <p>ID: {{ $item['id'] }}</p>
                                    </td>
                                    <td>{{ number_format($item['price']) }} VNĐ</td>
                                    <td>
                                        <span>{{ $item['quantity'] }}</span>
                                    </td>
                                    <td><span>{{ number_format($subtotal) }} VNĐ</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-danger delete-cart" data-id="{{ $item['id'] }}">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="4" class="text-right"><strong>Tổng cộng:</strong></td>
                                <td><strong>{{ number_format($total) }} VNĐ</strong></td>
                                <td></td>
                            </tr>
                        @else
                            <tr><td colspan="6" class="text-center">Giỏ hàng trống</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <h4>Chọn hình thức thanh toán</h4>
        <br>

        <form method="POST" action="{{ URL::to('/order-place') }}">
            @csrf
            <div class="payment-options">
                <p>
                    <label><input name="payment_option" value="Chuyển khoản ngân hàng" type="radio" required> Chuyển khoản ngân hàng</label>
                </p>
                <p>
                    <label><input name="payment_option" value="Thanh toán khi nhận hàng" type="radio" required> Thanh toán khi nhận hàng</label>
                </p>
                <button type="submit" name="send_order_place" class="btn btn-primary btn-sm">Đặt hàng</button>
            </div>
        </form>
    </div>
</section>
@endsection
