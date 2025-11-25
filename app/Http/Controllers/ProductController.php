<?php

namespace App\Http\Controllers;

use DB;
use Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;

session_start();

class ProductController extends Controller
{
    // Hiển thị giao diện thêm sản phẩm (admin)
    public function AuthLongin(){
        $admin_id=Session::get('admin_id');
        if($admin_id){
            return Redirect::to('dashboard');
        }else{
            return Redirect::to('admin')->send();
        }
        
    }
    public function add_product(){
        $this->AuthLongin();
        $cate_product = DB::table('tbl_category_product')
                          ->orderBy('category_id', 'desc')
                          ->get();

        $brand_product = DB::table('tbl_brand')
                           ->orderBy('brand_product_id', 'desc')
                           ->get();

        return view('admin.add_product')
               ->with('cate_product', $cate_product)
               ->with('brand_product', $brand_product);
    }
    
    // Lấy danh sách sản phẩm và truyền ra view admin
    public function all_product(){
        $this->AuthLongin();
        $all_product = DB::table('tbl_product')
            ->join('tbl_category_product', 'tbl_product.category_id', '=', 'tbl_category_product.category_id')
            ->join('tbl_brand', 'tbl_product.brand_product_id', '=', 'tbl_brand.brand_product_id')
            ->select(
                'tbl_product.*', 
                'tbl_category_product.category_name as category_name', 
                'tbl_brand.brand_product_name as brand_product_name'
            )
            ->orderBy('tbl_product.product_id', 'desc')
            ->get();
        
        // Tạo nội dung view danh sách sản phẩm
        $manager_product = view('admin.all_product')->with('all_product', $all_product);
        // Gói vào layout admin_layout và truyền biến con (lưu ý: cách đặt tên biến có thể thay đổi theo ý bạn)
        return view('admin_layout')->with('admin_content', $manager_product);
    }
    
    // Lưu sản phẩm từ form nhập (admin)
    public function save_product(Request $request) {
        $this->AuthLongin();
        $data = [];
        $data['product_name']        = $request->product_name;
        $data['product_price']       = $request->product_price;
        $data['product_desc']        = $request->product_desc;
        $data['product_content']     = $request->product_content;
        $data['category_id']         = $request->category_id;
        $data['brand_product_id']    = $request->brand_product_id;
        $data['product_status']      = $request->product_status;
        $data['product_image']       = ""; // mặc định nếu không có ảnh

        $get_image = $request->file('product_image');
        if ($get_image) {
            $get_name_image = $get_image->getClientOriginalName();
            $name_image     = current(explode('.', $get_name_image));
            $new_image      = $name_image . rand(0, 99) . '.' . $get_image->getClientOriginalExtension();
            $get_image->move('upload/product', $new_image);
            $data['product_image'] = $new_image;
        }

        DB::table('tbl_product')->insert($data);
        Session::put('message', 'Thêm sản phẩm thành công');
        return Redirect::to('add-product');
    }
    
    // Chuyển trạng thái ẩn sản phẩm (không kích hoạt)
    public function unactive_product($product_id){
        $this->AuthLongin();
        DB::table('tbl_product')
          ->where('product_id', $product_id)
          ->update(['product_status' => 1]);
        Session::put('message','Ẩn sản phẩm thành công!');
        return Redirect::to('all-product');
    }
    
    // Chuyển trạng thái hiển thị sản phẩm (kích hoạt)
    public function active_product($product_id){
        $this->AuthLongin();
        DB::table('tbl_product')
          ->where('product_id', $product_id)
          ->update(['product_status' => 0]);
        Session::put('message','Kích hoạt sản phẩm thành công!');
        return Redirect::to('all-product');
    }
    
    // Hiển thị giao diện chỉnh sửa sản phẩm (admin)
    public function edit_product($product_id){
        $this->AuthLongin();
        $cate_product = DB::table('tbl_category_product')
                          ->orderBy('category_id','desc')
                          ->get();
        $brand_product = DB::table('tbl_brand')
                           ->orderBy('brand_product_id','desc')
                           ->get();
        $edit_product = DB::table('tbl_product')
                        ->where('product_id', $product_id)
                        ->get();
        $manager_product = view('admin.edit_product')
                           ->with('edit_product', $edit_product)
                           ->with('cate_product', $cate_product)
                           ->with('brand_product', $brand_product);
                           
        return view('admin_layout')->with('admin_content', $manager_product);
    }
    
    // Cập nhật sản phẩm (admin)
    public function update_product(Request $request, $product_id) {
        $this->AuthLongin();
        $data = [];
        $data['product_name']        = $request->product_name;
        $data['product_price']       = $request->product_price;
        $data['product_desc']        = $request->product_desc;
        $data['product_content']     = $request->product_content;
        $data['category_id'] = $request->category_id;
        $data['brand_product_id']    = $request->brand_product_id;
        $data['product_status']      = $request->product_status;
        
        $get_image = $request->file('product_image');
        if ($get_image) {
            $get_name_image = $get_image->getClientOriginalName();
            $name_image     = current(explode('.', $get_name_image));
            $new_image      = $name_image . rand(0, 99) . '.' . $get_image->getClientOriginalExtension();
            $get_image->move('upload/product', $new_image);
            $data['product_image'] = $new_image;
        }
        
        DB::table('tbl_product')
          ->where('product_id', $product_id)
          ->update($data);
        Session::put('message', 'Cập nhật sản phẩm thành công');
        return Redirect::to('all-product');
    }
    
    // Xóa sản phẩm (admin)
    public function delete_product($product_id){
        $this->AuthLongin();
        DB::table('tbl_product')
          ->where('product_id', $product_id)
          ->delete();
        Session::put('message','Xóa sản phẩm thành công');
        return Redirect::to('all-product');
    }
    // End function admin page
    public function details_product($product_id){
        $cate_product = DB::table('tbl_category_product')->where('category_status','0')->orderby('category_id','desc')->get();

            $brand = DB::table('tbl_brand')->where('brand_product_status','0')->orderby('brand_product_id','desc')->get();
        $details_product = DB::table('tbl_product')
            ->join('tbl_category_product', 'tbl_product.category_id', '=', 'tbl_category_product.category_id')
            ->join('tbl_brand', 'tbl_product.brand_product_id', '=', 'tbl_brand.brand_product_id')
            ->where('tbl_product.product_id',$product_id)->get();

        foreach($details_product as $key =>$value){
            $category_id =$value->category_id;
        }

        $related_product = DB::table('tbl_product')
            ->join('tbl_category_product', 'tbl_product.category_id', '=', 'tbl_category_product.category_id')
            ->join('tbl_brand', 'tbl_product.brand_product_id', '=', 'tbl_brand.brand_product_id')
            ->where('tbl_category_product.category_id',$category_id)
            ->whereNotIn('tbl_product.product_id',[$product_id])
            ->get();

        return view('pages.sanpham.show_details')->with('category',$cate_product)
        ->with('brand',$brand)
        ->with('product_details',$details_product)
        ->with('relate',$related_product);
    }
    
}