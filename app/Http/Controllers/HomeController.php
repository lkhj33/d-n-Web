<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
{
    $category = DB::table('tbl_category_product')->where('category_status','0')->orderby('category_id','desc')->get();

    $brand = DB::table('tbl_brand')->where('brand_product_status','0')->orderby('brand_product_id','desc')->get();

    $all_product = DB::table('tbl_product')
        ->join('tbl_category_product','tbl_category_product.category_id','=','tbl_product.category_id')
        ->join('tbl_brand','tbl_brand.brand_product_id','=','tbl_product.brand_product_id')
        ->orderby('tbl_product.product_id','desc')->get();

    return view('pages.home', compact('category', 'brand', 'all_product'));
}


    
}
