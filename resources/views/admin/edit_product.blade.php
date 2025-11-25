@extends('admin_layout')
@section('admin_content')
<div class="row">
  <div class="col-lg-12">
    <section class="panel">
      <header class="panel-heading">
        Chỉnh sửa sản phẩm
      </header>
      <div class="panel-body">
        <?php
          $message = Session::get('message');
          if ($message) {
              echo '<span class="text-alert">' . $message . '</span>';
              Session::put('message', null);
          }
        ?>
        @foreach($edit_product as $key => $pro)
        <div class="position-center">
          <form role="form" action="{{ URL::to('/update-product/'.$pro->product_id) }}" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="form-group">
              <label for="product_name">Tên sản phẩm</label>
              <input type="text" name="product_name" class="form-control" id="product_name" value="{{ $pro->product_name }}">
            </div>
            <div class="form-group">
              <label for="product_price">Giá sản phẩm</label>
              <input type="text" name="product_price" class="form-control" id="product_price" value="{{ $pro->product_price }}">
            </div>
            <div class="form-group">
              <label for="product_image">Hình ảnh sản phẩm</label>
              <input type="file" name="product_image" class="form-control" id="product_image">
              <img src="{{ asset('upload/product/'.$pro->product_image) }}" height="100" width="150" alt="Hình ảnh sản phẩm">
            </div>
            <div class="form-group">
              <label for="product_desc">Mô tả sản phẩm</label>
              <textarea style="resize: none;" rows="5" class="form-control" name="product_desc" id="product_desc">{{ $pro->product_desc }}</textarea>
            </div>
            <div class="form-group">
              <label for="product_content">Nội dung sản phẩm</label>
              <textarea style="resize: none;" rows="5" class="form-control" name="product_content" id="product_content">{{ $pro->product_content }}</textarea>
            </div>
            <div class="form-group">
              <label for="category_id">Danh mục sản phẩm</label>
              <select name="category_id" class="form-control input-sm m-bot15" id="category_id">
                @foreach($cate_product as $cate)
                <option value="{{ $cate->category_id }}" 
                  {{ $cate->category_id == $pro->category_id ? 'selected' : '' }}>
                  {{ $cate->category_name }}
                </option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label for="brand_product_id">Thương hiệu sản phẩm</label>
              <select name="brand_product_id" class="form-control input-sm m-bot15" id="brand_product_id">
                @foreach($brand_product as $brand)
                <option value="{{ $brand->brand_product_id }}" 
                  {{ $brand->brand_product_id == $pro->brand_product_id ? 'selected' : '' }}>
                  {{ $brand->brand_product_name }}
                </option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label for="product_status">Hiển thị</label>
              <select name="product_status" class="form-control input-sm m-bot15" id="product_status">
                <option value="0" {{ $pro->product_status==0 ? 'selected' : '' }}>Ẩn</option>
                <option value="1" {{ $pro->product_status==1 ? 'selected' : '' }}>Hiện thị</option>
              </select>
            </div>
            <button type="submit" class="btn btn-info">Cập nhật sản phẩm</button>
          </form>
        </div>
        @endforeach
      </div>
    </section>
  </div>
</div>
@endsection