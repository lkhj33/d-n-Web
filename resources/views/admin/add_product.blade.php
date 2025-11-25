@extends('admin_layout')
@section('admin_content')
<div class="row">
  <div class="col-lg-12">
    <section class="panel">
      <header class="panel-heading">
        Thêm sản phẩm
      </header>
      <div class="panel-body">
        <?php
          $message = Session::get('message');
          if($message){
              echo '<span class="text-alert">'.$message.'</span>';
              Session::put('message', null);
          }
        ?>
        <div class="position-center">
          <form role="form" action="{{ URL::to('/save-product') }}" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="form-group">
              <label for="product_name">Tên sản phẩm</label>
              <input type="text" name="product_name" class="form-control" id="product_name" placeholder="Tên sản phẩm">
            </div>
            <div class="form-group">
              <label for="product_price">Giá sản phẩm</label>
              <input type="text" name="product_price" class="form-control" id="product_price" placeholder="Giá sản phẩm">
            </div>
            <div class="form-group">
              <label for="product_image">Hình ảnh sản phẩm</label>
              <input type="file" name="product_image" class="form-control" id="product_image">
            </div>
            <div class="form-group">
              <label for="product_desc">Mô tả sản phẩm</label>
              <textarea style="resize: none;" rows="5" class="form-control" name="product_desc" id="product_desc" placeholder="Mô tả sản phẩm"></textarea>
            </div>
            <div class="form-group">
              <label for="product_content">Nội dung sản phẩm</label>
              <textarea style="resize: none;" rows="5" class="form-control" name="product_content" id="product_content" placeholder="Nội dung sản phẩm"></textarea>
            </div>
            <div class="form-group">
              <label for="category__id">Danh mục sản phẩm</label>
              <select name="category_id" class="form-control input-sm m-bot15" id="category_id">
                @foreach ($cate_product as $cate)
                  <option value="{{ $cate->category_id }}">{{ $cate->category_name }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label for="brand_product_id">Thương hiệu sản phẩm</label>
              <select name="brand_product_id" class="form-control input-sm m-bot15" id="brand_product_id">
                @foreach ($brand_product as $brand)
                  <option value="{{ $brand->brand_product_id }}">{{ $brand->brand_product_name }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group">
              <label for="product_status">Hiển thị</label>
              <select name="product_status" class="form-control input-sm m-bot15" id="product_status">
                <option value="0">Ẩn</option>
                <option value="1">Hiện thị</option>
              </select>
            </div>
            <button type="submit" name="add_product" class="btn btn-info">Thêm sản phẩm</button>
          </form>
        </div>
      </div>
    </section>
  </div>
</div>
@endsection