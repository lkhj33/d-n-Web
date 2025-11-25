<?php

namespace App\Http\Controllers;

use DB;
use Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;

session_start();

class CartController extends Controller
{
    public function save_cart(Request $request)
    {
        $productId = $request->productid_hidden;
        $quantity = $request->qty;

        // Lấy thông tin sản phẩm
        $product_info = DB::table('tbl_product')->where('product_id', $productId)->first();

        // Lấy giỏ hàng hiện tại từ session (nếu có)
        $cart = session()->get('cart', []);

        // Nếu sản phẩm đã có trong giỏ thì tăng số lượng
        if (isset($cart[$productId])) {
    // Kiểm tra và cộng 1 lần
    $cart[$productId]['quantity'] = $cart[$productId]['quantity'] + $quantity;
} else {
            // Nếu chưa có thì thêm mới
            $cart[$productId] = [
                'id' => $product_info->product_id,
                'name' => $product_info->product_name,
                'price' => $product_info->product_price,
                'image' => $product_info->product_image,
                'quantity' => $quantity
            ];
        }

        // Lưu lại giỏ hàng vào session
        session()->put('cart', $cart);

        return Redirect::to('/show_cart')->with('success', 'Thêm vào giỏ hàng thành công');
    }

    public function show_cart()
    {
        $category = DB::table('tbl_category_product')
            ->where('category_status', '0')
            ->orderby('category_id', 'desc')
            ->get();

        $brand = DB::table('tbl_brand')
            ->where('brand_product_status', '0')
            ->orderby('brand_product_id', 'desc')
            ->get();

        // Lấy giỏ hàng từ session
        $cart = session()->get('cart', []);

        return view('pages.cart.show_cart')
            ->with('category', $category)
            ->with('brand', $brand)
            ->with('cart', $cart);
    }
    public function update_cart(Request $request)
{
    $productId = $request->product_id;
    $action = $request->action;

    $cart = session()->get('cart', []);

    if (isset($cart[$productId])) {
        if ($action === 'increase') {
            $cart[$productId]['quantity']++;
        } elseif ($action === 'decrease' && $cart[$productId]['quantity'] > 1) {
            $cart[$productId]['quantity']--;
        }

        session()->put('cart', $cart);

        $itemTotal = $cart[$productId]['price'] * $cart[$productId]['quantity'];
        $cartTotal = 0;
        foreach ($cart as $item) {
            $cartTotal += $item['price'] * $item['quantity'];
        }

        return response()->json([
            'quantity' => $cart[$productId]['quantity'],
            'item_total' => number_format($itemTotal),
            'cart_total' => number_format($cartTotal)
        ]);
    }

    return response()->json(['error' => 'Sản phẩm không tồn tại'], 404);
}
public function delete_cart(Request $request)
{
    $productId = $request->product_id;
    $cart = session()->get('cart', []);

    if (isset($cart[$productId])) {
        unset($cart[$productId]);
        session()->put('cart', $cart);

        $cartTotal = array_reduce($cart, function($carry, $item) {
            return $carry + $item['price'] * $item['quantity'];
        }, 0);

        return response()->json([
            'cart_total' => number_format($cartTotal),
            'cart_empty' => count($cart) === 0
        ]);
    }

    return response()->json(['error' => 'Không tìm thấy sản phẩm'], 404);
}
public function addToCartAjax(Request $request)
{
    $productId = $request->input('product_id');
    $quantity = $request->input('quantity', 1);

    // Lấy sản phẩm từ DB
    $product = DB::table('tbl_product')->where('product_id', $productId)->first();

    if (!$product) {
        return response()->json(['message' => 'Sản phẩm không tồn tại.'], 404);
    }

    // Lấy giỏ hàng từ session
    $cart = session('cart', []);

    // Nếu đã có sản phẩm trong giỏ -> tăng số lượng
    if (isset($cart[$productId])) {
        $cart[$productId]['quantity'] += $quantity;
    } else {
        // Nếu chưa có -> thêm mới
        $cart[$productId] = [
            'id' => $product->product_id,
            'name' => $product->product_name,
            'price' => $product->product_price,
            'image' => $product->product_image,
            'quantity' => $quantity
        ];
    }

    // Lưu lại giỏ hàng vào session
    session(['cart' => $cart]);

    return response()->json(['message' => 'Đã thêm sản phẩm vào giỏ hàng.']);
}


}
