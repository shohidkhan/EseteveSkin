<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Coupon\CouponRequest;
use App\Models\Coupon;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $coupons = Coupon::latest()->get();
        if ($request->ajax()) {
            $coupons = Coupon::latest()->get();

            return DataTables::of($coupons)
                ->addIndexColumn()
                ->addColumn('status', function ($data) {
                    return $data->status();
                })
                ->addColumn('starts_at', function ($data) {
                    $formateDate = Carbon::parse($data->starts_at)->format('d-M-Y  H:i A');

                    return $formateDate;
                })
                ->addColumn('expires_at', function ($data) {
                    $formateDate = Carbon::parse($data->expires_at)->format('d-M-Y  H:i A');

                    return $formateDate;
                })
                ->addColumn('type', function ($data) {
                    return $data->type();
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.coupon.edit', ['coupon' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['expires_at', 'action', 'status', 'starts_at', 'type'])
                ->make(true);
        }

        return view('backend.layouts.coupon.index', compact('coupons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.layouts.coupon.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CouponRequest $request)
    {
        $validated = $request->validated();
        // Current time (HH:MM:SS)
        $currentTime = now()->format('H:i:s');

        // Merge date (from input) with current time
        $startAt = Carbon::parse($validated['starts_at']);
        $expiresAt = Carbon::parse($validated['expires_at']);
        $coupon = Coupon::create([
            'code' => $validated['code'],
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'usage_limit' => $validated['usage_limit'],
            'starts_at' => $startAt,
            'expires_at' => $expiresAt,
        ]);

        return redirect()->route('admin.coupon.index')->with('t-success', 'Coupon created successfully.');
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
    public function edit(string $id)
    {
        $data = Coupon::find($id);

        return view('backend.layouts.coupon.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CouponRequest $request, string $id)
    {
        $validated = $request->validated();

        $data = Coupon::find($id);

        $startAt = Carbon::parse($validated['starts_at']);
        $expiresAt = Carbon::parse($validated['expires_at']);
        $data->update([
            'code' => $validated['code'],
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'usage_limit' => $validated['usage_limit'],
            'starts_at' => $startAt,
            'expires_at' => $expiresAt,
        ]);

        return redirect()->route('admin.coupon.index')->with('t-success', 'Coupon updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Coupon::find($id);
        $data->delete();

        return response()->json([
            't-success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }


}