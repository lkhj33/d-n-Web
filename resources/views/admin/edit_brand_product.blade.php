@extends('admin_layout')
@section('admin_content')

<div class="row">
    <div class="col-lg-12">
        <section class="panel">
            <header class="panel-heading">
                Cập nhật danh mục sản phẩm
            </header>
            
            @if(Session::get('message'))
                <span class="text-alert">{{ Session::get('message') }}</span>
                {{ Session::put('message', null) }}
            @endif

            <div class="panel-body">
                @foreach ($edit_brand_product as $edit_value)
                    <div class="position-center">
                        <form role="form" action="{{ URL::to('/update-brand-product/'.$edit_value->brand_product_id) }}" method="post">
                            {{ csrf_field() }}

                            <div class="form-group">
                                <label for="brand_name">Tên danh mục</label>
                                <input type="text" value="{{ $edit_value->brand_product_name }}" name="brand_product_name" class="form-control" id="brand_name" placeholder="Tên danh mục">
                            </div>

                            <div class="form-group">
                                <label for="brand_product_desc">Mô tả danh mục</label>
                                <textarea style="resize: none;" rows="5" class="form-control" name="brand_product_desc" id="brand_product_desc">{{ $edit_value->brand_product_desc }}</textarea>
                            </div>

                            <button type="submit" name="update_brand_product" class="btn btn-info">Cập nhật danh mục</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</div>

@endsection