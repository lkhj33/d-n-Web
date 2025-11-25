@extends('welcome')
@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<div class="features_items">
    <h2 class="title text-center">Sản phẩm mới nhất</h2>
    @foreach($all_product as $key =>$product)
    <div class="col-sm-4">
        <div class="product-image-wrapper">
            <div class="single-products">
                <div class="productinfo text-center">
                    <img src="{{ URL::to('upload/product/'.$product->product_image) }}" alt="" />
                    <h2>{{ number_format($product->product_price).' VNĐ' }}</h2>
                    <p>{{ $product->product_name }}</p>

                    <!-- Nút thêm vào giỏ hàng -->
                    <button class="btn btn-default add-to-cart" 
                        data-id="{{ $product->product_id }}">
                        <i class="fa fa-shopping-cart"></i> Thêm vào giỏ hàng
                    </button>
                </div>
            </div>
            <div class="choose">
                <ul class="nav nav-pills nav-justified">
                    <li><a href="#"><i class="fa fa-plus-square"></i>Yêu thích</a></li>
                    <li><a href="#"><i class="fa fa-plus-square"></i>So sánh</a></li>
                </ul>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Script xử lý AJAX -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons = document.querySelectorAll('.add-to-cart');

        buttons.forEach(btn => {
            btn.addEventListener('click', function () {
                const productId = this.dataset.id;

                fetch("{{ url('/add-to-cart-ajax') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": '{{ csrf_token() }}',
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: 1
                    })
                })
                .then(res => res.json())
                .then(data => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thành công!',
                        text: data.message || 'Đã thêm vào giỏ hàng!',
                        showConfirmButton: false,
                        timer: 1500
                    });
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Không thể thêm sản phẩm. Vui lòng thử lại.',
                        showConfirmButton: true
                    });
                });
            });
        });
    });
</script>

@endsection
