<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BillingAddress;
use App\Models\BookPackage;
use App\Models\BookPackageItem;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class BookPackageController extends Controller
{
    use ApiResponse;
    public function __construct(){
        Stripe::setApiKey(config('services.stripe.secret_key'));
    }


    public function packageCheckout(Request $request){
        $validator  = Validator::make($request->all(), [
            'package_id' => 'required|array',
            'package_id.*' => 'required|exists:packages,id',
            'total_amount' => 'required|numeric',
            'sub_total_amount' => 'required|numeric',
            'discount_amount' => 'nullable|numeric',
            'address1' => 'required|string',
            'address2' => 'nullable|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'country' => 'required|string',
            'phone' => 'required|numeric',
            'zip_code' => 'required',
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

         BillingAddress::updateOrCreate([
            'user_id' => auth()->user()->id,
        ], [
            'address1' => $request->address1,
            'address2' => $request->address2 ?? null,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'phone' => $request->phone,
            'zip_code' => $request->zip_code
        ]);

        $totalAmount = $request->integer('total_amount');
        $subTotalAmount = $request->integer('sub_total_amount');
        $discountAmount = $request->integer('discount_amount') ?? 0;
        $user  =    auth()->user();
        $package_ids   = json_encode($request->package_id);

        $checkoutSession = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'unit_amount' => (int) round($totalAmount * 100),
                    'product_data' => ['name' => $user->name],
                ],
                'quantity' => 1,
            ]],
            'customer_email' => $user->email,
            'mode' => 'payment',
            'success_url' => route('package.checkout.success') . '?session_id={CHECKOUT_SESSION_ID}'.'&redirect_url=' .  $request->success_redirect_url,
            'cancel_url' => route('package.checkout.cancel') . '?redirect_url=' . $request->cancel_redirect_url,
            'metadata' => [
                'total_amount' => $totalAmount,
                'sub_total_amount' => $subTotalAmount,
                'discount_amount' => $discountAmount,
                'user_id' => $user->id,
                'coupon_code' => $request->coupon_code ?? null,
                'package_ids' => $package_ids,
            ],
        ]);
         return $this->success($checkoutSession->url, 'Payment URL generated.', 200);
    }


    public function packageCheckoutSuccess(Request $request){
        if (!$request->query('session_id')) {
            return $this->error([], 'Session ID not found.', 200);
        }

        DB::beginTransaction();
        try{
            $session = Session::retrieve($request->query('session_id'));
            $m = $session->metadata;

            // return $m->package_ids;

            $package_ids =  json_decode($m->package_ids,true);
            // return $services;
            $bookPackage  =  BookPackage::create([
                'user_id' => $m->user_id,
                'total_amount' => $m->total_amount,
                'sub_total_amount' => $m->sub_total_amount,
                'discount_amount' => $m->discount_amount ?? 0,
                'coupon_code' => $m->coupon_code ?? null,
                'payment_method' => 'stripe',
                'payment_status' => 'paid',
                'status' => 'booked',
            ]);

            foreach($package_ids as $package_id){
                $bookPackageItems = BookPackageItem::create([
                    'book_package_id' => $bookPackage->id,
                    'package_id' => $package_id,
                ]);
            }

            DB::commit();
            // $carts->each->delete();
            return redirect($request->query('redirect_url'));
        }catch(\Exception $e){
            DB::rollBack();
            return $this->error([], $e->getMessage(), 200);
        }
    }

    public function packageCheckoutCancel(Request $request){
        return redirect($request->query('redirect_url'));
    }
}
