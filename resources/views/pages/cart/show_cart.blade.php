<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
@extends('welcome')

@section('content')
<section id="cart_items">
    <div class="container">
        <div class="row">
            
            <div class="col-md-9">
                <div class="breadcrumbs">
                    <ol class="breadcrumb">
                        <li><a href="{{ URL::to('/') }}">Trang chủ</a></li>
                        <li class="active">Giỏ hàng của bạn</li>
                    </ol>
                </div>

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
                                            <button class="btn btn-sm btn-warning update-cart" data-id="{{ $item['id'] }}" data-action="decrease">-</button>
                                            <span id="qty-{{ $item['id'] }}" style="margin: 0 10px;">{{ $item['quantity'] }}</span>
                                            <button class="btn btn-sm btn-success update-cart" data-id="{{ $item['id'] }}" data-action="increase">+</button>
                                        </td>
                                        <td><span id="total-{{ $item['id'] }}">{{ number_format($subtotal) }} VNĐ</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-danger delete-cart" data-id="{{ $item['id'] }}">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Tổng cộng:</strong></td>
                                    <td><strong id="cart-total">{{ number_format($total) }} VNĐ</strong></td>
                                    <td></td>
                                </tr>
                            @else
                                <tr><td colspan="6" class="text-center">Giỏ hàng trống</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                {{-- Tổng kết --}}
                @php
                    $tax = $total * 0.1;
                    $final_total = $total + $tax;
                @endphp
                <div class="total_area mt-4">
                    <ul>
                        <li>Tổng <span id="summary-subtotal">{{ number_format($total) }} VNĐ</span></li>
                        <li>Thuế (10%) <span id="summary-tax">{{ number_format($tax) }} VNĐ</span></li>
                        <li>Phí vận chuyển <span>Miễn phí</span></li>
                        <li>Tổng thanh toán <span id="summary-total">{{ number_format($final_total) }} VNĐ</span></li>
                    </ul>
                     <?php
                                    $customer_id =Session::get('customer_id');
                                    if($customer_id!=NULL){                                        
                                    
                                    ?>     
                            <a class="btn btn-default check_out" href="{{ URL::to('/checkout') }}">Thanh toán</a>
                            <?php
                            }else{
                            ?>
                            <a class="btn btn-default check_out" href="{{ URL::to('/login-checkout') }}">Thanh toán</a>
                            <?php
                            }
                            ?>

                    
                    
                </div>

            </div>
        </div>
    </div>
</section>

{{-- AJAX Script --}}
<script>
    $(document).ready(function () {
        $('.update-cart').click(function (e) {
            e.preventDefault();
            let productId = $(this).data('id');
            let action = $(this).data('action');

            $.ajax({
                url: "{{ url('/update-cart') }}",
                method: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId,
                    action: action
                },
                success: function (res) {
                    $('#qty-' + productId).text(res.quantity);
                    $('#total-' + productId).text(res.item_total + ' VNĐ');
                    $('#cart-total').text(res.cart_total + ' VNĐ');

                    let cartTotal = parseFloat(res.cart_total.replace(/\D/g, '')) || 0;
                    let tax = cartTotal * 0.1;
                    let finalTotal = cartTotal + tax;

                    $('#summary-subtotal').text(cartTotal.toLocaleString('vi-VN') + ' VNĐ');
                    $('#summary-tax').text(tax.toLocaleString('vi-VN') + ' VNĐ');
                    $('#summary-total').text(finalTotal.toLocaleString('vi-VN') + ' VNĐ');
                },
                error: function () {
                    alert('Cập nhật thất bại!');
                }
            });
        });

        $('.delete-cart').click(function (e) {
            e.preventDefault();
            let productId = $(this).data('id');

            if (confirm('Bạn có chắc chắn muốn xóa sản phẩm này?')) {
                $.ajax({
                    url: "{{ url('/delete-cart') }}",
                    method: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        product_id: productId
                    },
                    success: function (res) {
                        $('#row-' + productId).remove();
                        $('#cart-total').text(res.cart_total + ' VNĐ');

                        let cartTotal = parseFloat(res.cart_total.replace(/\D/g, '')) || 0;
                        let tax = cartTotal * 0.1;
                        let finalTotal = cartTotal + tax;

                        $('#summary-subtotal').text(cartTotal.toLocaleString('vi-VN') + ' VNĐ');
                        $('#summary-tax').text(tax.toLocaleString('vi-VN') + ' VNĐ');
                        $('#summary-total').text(finalTotal.toLocaleString('vi-VN') + ' VNĐ');

                        if (res.cart_empty) {
                            $('tbody').html('<tr><td colspan="6" class="text-center">Giỏ hàng trống</td></tr>');
                        }
                    },
                    error: function () {
                        alert('Xóa thất bại!');
                    }
                });
            }
        });
    });
</script>

{{-- Custom CSS --}}
<style>
    .text-orange {
        color: orange;
        font-weight: bold;
    }
</style>
@endsection
