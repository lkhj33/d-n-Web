@extends('welcome')

@section('content')
<div class="container mt-5 text-center">
    <h2>🎉 Cảm ơn bạn đã đặt hàng!</h2>
    <p>Đơn hàng của bạn đã được ghi nhận. Chúng tôi sẽ liên hệ sớm.</p>
    <a href="{{ URL::to('/') }}" class="btn btn-primary mt-3">Về trang chủ</a>
</div>
@endsection