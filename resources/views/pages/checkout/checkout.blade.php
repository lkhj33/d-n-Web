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

        <div class="register-req">
            <p>Hãy đăng ký hoặc đăng nhập để đăng ký, xem lại giỏ hàng</p>
        </div>

        {{-- HIỂN THỊ LỖI --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Vui lòng kiểm tra lại thông tin:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="shopper-informations">
            <div class="row">
                <div class="col-sm-9 clearfix">
                    <div class="bill-to">
                        <p>Thông tin giao hàng</p>
                        <div class="form-one">
                            <form action="{{ URL::to('/save_checkout_customer') }}" method="POST">
                                {{ csrf_field() }}
                                <input type="text" name="shipping_email" placeholder="Email *"
                                    value="{{ old('shipping_email') }}">
                                <input type="text" name="shipping_name" placeholder="Họ và tên *"
                                    value="{{ old('shipping_name') }}">
                                <input type="text" name="shipping_address" placeholder="Địa chỉ *"
                                    value="{{ old('shipping_address') }}">
                                <input type="text" name="shipping_phone" placeholder="Số điện thoại *"
                                    value="{{ old('shipping_phone') }}">
                                <textarea name="shipping_notes" placeholder="Ghi chú (nếu có)" rows="5">{{ old('shipping_notes') }}</textarea>
                                <button type="submit" name="send_order" class="btn btn-primary btn-sm">Gửi</button>
                            </form>
                        </div>
                    </div>
                </div>			
            </div>
        </div>

        

        {{-- Nếu muốn hiển thị giỏ hàng ở đây, bạn có thể include view giỏ hàng tại đây --}}
        {{-- @include('pages.cart.cart_summary') --}}

       
    </div>
</section>
@endsection
