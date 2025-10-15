<?php

namespace App\Http\Controllers\Web\Backend\BookPackage;

use App\Http\Controllers\Controller;
use App\Models\BookItem;
use App\Models\BookPackage;
use App\Models\BookPackageItem;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class BookPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data =  BookPackage::all();

        // return $data;
        if ($request->ajax()) {

            $data = BookPackage::with('user')->latest()->get();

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
                    }elseif($data->status == 'booked'){
                        $status =  "<span class='badge bg-primary text-white'>Booked</span>";
                    }elseif($data->status == 'completed'){
                        $status =  "<span class='badge bg-success text-white'>Completed</span>";
                    }elseif($data->status == 'running'){
                        $status =  "<span class='badge bg-info text-white'>Running</span>";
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
                                <a href="'.route('admin.book-package.edit', ['book_package' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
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

        return view('backend.layouts.book-package.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = BookPackage::with('user','bookPackageItems','user.billingAddress','bookPackageItems.package')->find($id);

        // return $data;
        // return $data;s
        $data->update(['is_read' => 1]);
        return view('backend.layouts.book-package.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id){

        $order = BookPackage::find($id);
        $order->status = $request->status;
        $order->save();
        return redirect()->back()->with('t-success','Package status updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id){
        $order = BookPackage::find($id);
        $order->delete();
        return response()->json([
            'success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }
}
