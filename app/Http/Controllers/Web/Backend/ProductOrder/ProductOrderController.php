<?php

namespace App\Http\Controllers\Web\Backend\ProductOrder;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ProductOrderController extends Controller
{
     public function index(Request $request)
    {
        $data =  Order::all();

        // return $data;
        if ($request->ajax()) {

            $data = Order::with('user')->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('user_id', function ($data) {
                    return $data->user ? $data->user->name : '';
                })
                ->addColumn('coupon_code', function ($data) {
                    return $data->coupon_code ? $data->coupon_code : 'N/A';
                })
                ->addColumn('status', function ($data) {

                    if($data->status == 'pending'){
                        $status =  "<span class='badge bg-secondary text-dark'>Pending</span>";
                    }elseif($data->status == 'confirmed'){
                        $status =  "<span class='badge bg-primary text-white'>Confirmed</span>";
                    }elseif($data->status == 'delivered'){
                        $status =  "<span class='badge bg-success text-white'>Delivered</span>";
                    }elseif($data->status == 'processing'){
                        $status =  "<span class='badge bg-info text-white'>Processing</span>";
                    }elseif($data->status == 'on the way'){
                        $status =  "<span class='badge bg-warning text-white'>On the way</span>";
                    }
                    else{
                        $status =  "<span class='badge bg-danger text-white'>Cancelled</span>";
                    }
                    return $status;
                })
                ->editColumn('is_read', function ($row) {
                    return $row->is_read; // ✅ ensure it's sent
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.product-order.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['user_id', 'action', 'status','coupon_code','is_read'])
                ->make(true);
        }

        return view('backend.layouts.product-order.index', compact('data'));
    }


    public function edit($id)
    {
        $data = Order::with('user','orderItems','user.billingAddress','orderItems.product')->find($id);
        // return $data;
        $data->update(['is_read' => 1]);
        return view('backend.layouts.product-order.edit', compact('data'));
    }


    public function update(Request $request,$id){

        $order = Order::find($id);
        $order->status = $request->status;
        $order->save();
        return redirect()->back()->with('t-success','Order updated successfully');
    }

    public function destroy($id){
        $order = Order::find($id);
        $order->delete();
        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }
}
