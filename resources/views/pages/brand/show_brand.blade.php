@extends('welcome')
@section('content')
<div class="features_items"><!--features_items-->
	@if (!empty($brand_name))
		<h2 class="title text-center">{{ $brand_name->brand_product_name }}</h2>
	@else
		<h2 class="title text-center text-danger">Không tìm thấy thương hiệu</h2>
	@endif

	@foreach($brand_by_id as $key => $product)
		<div class="col-sm-4">
			<div class="product-image-wrapper">
				<div class="single-products">
					<div class="productinfo text-center">
						<a href="{{ URL::to('/chi-tiet-san-pham/'.$product->product_id) }}">
							<img src="{{ URL::to('upload/product/'.$product->product_image) }}" alt="" />
							<h2>{{ number_format($product->product_price).' VNĐ' }}</h2>
							<p>{{ $product->product_name }}</p>
						</a>
						
						<button type="button" class="btn btn-default add-to-cart" data-id="{{ $product->product_id }}">
							<i class="fa fa-shopping-cart"></i> Thêm vào giỏ hàng
						</button>
					</div>
				</div>
				<div class="choose">
					<ul class="nav nav-pills nav-justified">
						<li><a href="#"><i class="fa fa-plus-square"></i> Yêu thích</a></li>
						<li><a href="#"><i class="fa fa-plus-square"></i> So sánh</a></li>
					</ul>
				</div>
			</div>
		</div>
	@endforeach
</div>

<!-- JS xử lý AJAX thêm vào giỏ hàng -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
	const buttons = document.querySelectorAll('.add-to-cart');
	buttons.forEach(button => {
		button.addEventListener('click', function () {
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
			.then(response => response.json())
			.then(data => {
				Swal.fire({
					icon: 'success',
					title: 'Đã thêm vào giỏ hàng',
					timer: 1500,
					showConfirmButton: false
				});
			})
			.catch(error => {
				console.error(error);
				Swal.fire({
					icon: 'error',
					title: 'Lỗi!',
					text: 'Không thể thêm sản phẩm vào giỏ hàng.',
				});
			});
		});
	});
});
</script>
@endsection
