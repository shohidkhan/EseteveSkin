<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AvailabilitySlot;
use App\Models\BillingAddress;
use App\Models\Book;
use App\Models\BookItem;
use App\Models\TimeSlot;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class ServiceBookingController extends Controller
{
    use ApiResponse;

    public function __construct(){
        Stripe::setApiKey(config('services.stripe.secret_key'));
    }

    public function serviceCheckout(Request $request){


        $validator = Validator::make($request->all(), [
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
            'services' => 'required|array',
            'service.*.treatment_id' => 'required|exists:treatments,id',
            'service.*.availability_id' => 'required|exists:availabilities,id',
            'service.*.time_slot_id' => 'required|exists:time_slots,id',
            'service.*.details' =>'string',
            'service.*.duration' => 'required|numeric',
            'success_redirect_url' => 'required|url',
            'cancel_redirect_url' => 'required|url',
            'coupon_code' => 'nullable|string',
        ]);

        // return $request->all();
        // dd(auth()->user());

        if($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }
        // Billing Address

        // return $request->success_redirect_url;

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
            'success_url' => route('service.checkout.success') . '?session_id={CHECKOUT_SESSION_ID}'.'&redirect_url=' .  $request->success_redirect_url,
            'cancel_url' => route('service.checkout.cancel') . '?redirect_url=' . $request->cancel_redirect_url,
            'metadata' => [
                'total_amount' => $totalAmount,
                'sub_total_amount' => $subTotalAmount,
                'discount_amount' => $discountAmount,
                'user_id' => $user->id,
                'coupon_code' => $request->coupon_code ?? null,
                'services' => json_encode($request->services),
            ],
        ]);


        return $this->success($checkoutSession->url, 'Payment URL generated.', 200);
    }



    public function serviceCheckoutSuccess(Request $request){
        if (!$request->query('session_id')) {
            return $this->error([], 'Session ID not found.', 200);
        }

        DB::beginTransaction();
        try{
            $session = Session::retrieve($request->query('session_id'));
            $m = $session->metadata;


            $services =  json_decode($m->services,true);
            // return $services;
            $book  =  Book::create([
                'user_id' => $m->user_id,
                'total_amount' => $m->total_amount,
                'sub_total_amount' => $m->sub_total_amount,
                'discount_amount' => $m->discount_amount ?? 0,
                'coupon_code' => $m->coupon_code ?? null,
                'payment_method' => 'stripe',
                'payment_status' => 'paid',
                'status' => 'booked',
            ]);

            foreach($services as $service){
            $startTime = TimeSlot::find($service['time_slot_id'])->time;
            $duration = $service['duration'];
            $availabilityId = $service['availability_id'];
            $start = Carbon::parse($startTime);
            $end = $start->copy()->addMinutes($duration);

            $affectedSlots = TimeSlot::whereTime('time', '>=', $start->format('H:i:s'))
                ->whereTime('time', '<', $end->format('H:i:s'))
                ->pluck('id');

            foreach ($affectedSlots as $slotId) {
                AvailabilitySlot::updateOrCreate(
                    ['availability_id' => $availabilityId, 'time_slot_id' => $slotId],
                    ['status' => 'booked']
                );
            }

            $bookItem = BookItem::create([
                'book_id' => $book->id,
                'treatment_id' => $service['treatment_id'],
                'availability_id' => $availabilityId,
                'time_slot_id' => $service['time_slot_id'], // ✅ fixed here
                'start_time' => $start,
                'end_time' => $end,
                'details' => $service['details'],
                'duration' => $duration,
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

    public function serviceCheckoutCancel(Request $request){
        return redirect($request->query('redirect_url'));
    }
}
