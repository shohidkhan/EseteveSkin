<?php

namespace App\Http\Controllers\Api\Cart;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    use ApiResponse;

    public function index()
    {
        $cart = Cart::with('product', 'user')->where('user_id', auth()->user()->id)->get();

        if ($cart->isEmpty()) {
            return $this->error('Cart is empty', 'Cart is empty', 404);
        }

        return $this->success($cart, 'Cart details', 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 404);
        }

        $user = auth()->user();
        $cart = Cart::create([
            'user_id' => $user->id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
        ]);

        return $this->success($cart, 'Product added to cart successfully.', 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 404);
        }

        $cart = Cart::find($id);

        $cart->update([
            'quantity' => $request->quantity,
        ]);

        return $this->success($cart, 'Product cart updated successfully.', 200);
    }

    public function destroy($id)
    {
        $cart = Cart::find($id);

        if (! $cart) {
            return $this->error([], 'Cart not found', 404);
        }
        $cart->delete();

        return $this->success([], 'Product cart deleted successfully.', 200);
    }

    public function applyCoupon(Request $request){
        $validator = Validator::make($request->all(), [
            'coupon_code' => 'required',
            'sub_total' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 404);
        }

        $alreadyAppliedCouponProduct = Order::where('user_id',auth()->user()->id)->where('coupon_code', $request->coupon_code)->exists();
        $alreadyAppliedCouponService = Book::where('user_id',auth()->user()->id)->where('coupon_code', $request->coupon_code)->exists();


        if($alreadyAppliedCouponProduct || $alreadyAppliedCouponService) return $this->error([], 'Coupon code already applied', 422);

        $coupon = Coupon::where('code', $request->coupon_code)->first();

        if (!$coupon) return $this->error([], 'Coupon code in invalid', 404);

        if(Carbon::parse($coupon->expires_at)->isPast()) return $this->error([], 'Coupon code is expired', 422);



        $code =  $request->string('coupon_code');
        $sub_total = $request->integer('sub_total');
        $discount = 0;
        if($coupon->type == 'fixed'){
            $discount = $coupon->amount;
        }else{
            $discount = $sub_total * $coupon->amount / 100;
        }

        return $this->success(['code' => $code, 'sub_total' => $sub_total, 'discount' => (int) $discount], 'Coupon code applied successfully.', 200);
    }
}