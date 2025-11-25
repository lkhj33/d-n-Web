<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;



session_start();

class CheckoutController extends Controller
{
    public function login_checkout()
    {
        $category = DB::table('tbl_category_product')->where('category_status', '0')->orderBy('category_id', 'desc')->get();
        $brand = DB::table('tbl_brand')->where('brand_product_status', '0')->orderBy('brand_product_id', 'desc')->get();

        return view('pages.checkout.login_checkout')
            ->with('category', $category)
            ->with('brand', $brand);
    }

    public function add_customer(Request $request)
    {
        $data = [
            'customer_name'     => $request->customer_name,
            'customer_phone'    => $request->customer_phone,
            'customer_email'    => $request->customer_email,
            'customer_password' => md5($request->customer_password),
        ];

        $customer_id = DB::table('tbl_customers')->insertGetId($data);

        Session::put('customer_id', $customer_id);
        Session::put('customer_name', $request->customer_name);

        return Redirect('/checkout');
    }

    public function checkout()
    {
        $category = DB::table('tbl_category_product')->where('category_status', '0')->orderBy('category_id', 'desc')->get();
        $brand = DB::table('tbl_brand')->where('brand_product_status', '0')->orderBy('brand_product_id', 'desc')->get();

        return view('pages.checkout.checkout')
            ->with('category', $category)
            ->with('brand', $brand);
    }

    public function save_checkout_customer(Request $request)
    {
        // VALIDATE
        $validator = Validator::make($request->all(), [
            'shipping_name'    => 'required|max:255',
            'shipping_email'   => 'required|email',
            'shipping_address' => 'required',
            'shipping_phone'   => 'required|digits_between:9,11',
            'shipping_notes'   => 'nullable',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // INSERT
        $data = [
            'shipping_name'    => $request->shipping_name,
            'shipping_email'   => $request->shipping_email,
            'shipping_address' => $request->shipping_address,
            'shipping_phone'   => $request->shipping_phone,
            'shipping_notes'   => $request->shipping_notes,
            'created_at'       => now(),
        ];

        $shipping_id = DB::table('tbl_shipping')->insertGetId($data);
        Session::put('shipping_id', $shipping_id);

        return redirect('/payment')->with('success', 'Gửi thông tin thành công!');
    }
    public function order_place(Request $request)
{
    $request->validate([
        'payment_option' => 'required',
    ], [
        'payment_option.required' => 'Bạn phải chọn phương thức thanh toán.',
    ]);

    // 1. Thanh toán
    $payment_data = [
        'payment_method' => $request->payment_option,
        'payment_status' => 'Đang chờ xử lý',
        'created_at'     => now(),
    ];
    $payment_id = DB::table('tbl_payment')->insertGetId($payment_data);

    // 2. Tổng đơn
    $cart = session('cart');
    $total = 0;
    if ($cart && count($cart) > 0) {
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
    }

    // 3. Tạo đơn hàng
    $order_data = [
        'customer_id'  => Session::get('customer_id'),
        'shipping_id'  => Session::get('shipping_id'),
        'payment_id'   => $payment_id,
        'order_total'  => $total,
        'order_status' => 'Đang chờ xử lý',
        'created_at'   => now(),
    ];
    $order_id = DB::table('tbl_order')->insertGetId($order_data);

    // 4. Chi tiết đơn hàng
    foreach ($cart as $item) {
        $order_detail = [
            'order_id'              => $order_id,
            'product_id'            => $item['id'],
            'product_name'          => $item['name'],
            'product_price'         => $item['price'],
            'product_sales_quantity'=> $item['quantity'],
            'created_at'            => now(),
        ];
        DB::table('tbl_order_details')->insert($order_detail);
    }

    // 5. Xoá giỏ hàng sau khi đặt xong
    Session::forget('cart');

    return redirect('/thank-you')->with('success', 'Đặt hàng thành công!');
}


    public function payment()
    {
        $category = DB::table('tbl_category_product')->where('category_status', '0')->orderBy('category_id', 'desc')->get();
        $brand = DB::table('tbl_brand')->where('brand_product_status', '0')->orderBy('brand_product_id', 'desc')->get();
        return view('pages.checkout.payment')
        ->with('category', $category)
            ->with('brand', $brand);;
    }
    public function logout_checkout(){
        Session::flush();
        return Redirect('login-checkout');  
    }
    public function login_customer(Request $request)
{
    $email = $request->email_account;
    $password = md5($request->password_account); // Mã hoá giống lúc tạo
    $result = DB::table('tbl_customers')
                ->where('customer_email', $email)
                ->where('customer_password', $password)
                ->first(); // fix: dùng first thay vì get

    if ($result) {
        Session::put('customer_id', $result->customer_id);
        Session::put('customer_name', $result->customer_name); // optional
        return Redirect('checkout');
    } else {
        return Redirect('login-checkout')->with('error', 'Sai thông tin đăng nhập!');
    }
}
public function thank_you(){
     $category = DB::table('tbl_category_product')->where('category_status', '0')->orderBy('category_id', 'desc')->get();
    $brand = DB::table('tbl_brand')->where('brand_product_status', '0')->orderBy('brand_product_id', 'desc')->get();

    return view('pages.checkout.thank_you')->with('category', $category)->with('brand', $brand);
}


}
