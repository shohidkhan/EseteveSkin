<?php

namespace App\Http\Controllers\Web\Backend\TimeSlot;

use App\Http\Controllers\Controller;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class TimeSlotController extends Controller
{
      /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $slots = TimeSlot::latest()->get();
        if ($request->ajax()) {
            $slots = TimeSlot::latest()->get();

            return DataTables::of($slots)
                ->addIndexColumn()
                ->addColumn('time',function ($data){
                    return date('h:i A', strtotime($data->time));
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.time-slot.edit', ['time_slot' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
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

        return view('backend.layouts.time-slot.index', compact('slots'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.layouts.time-slot.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'time' => 'required',
        ]);

        TimeSlot::create([
            'time' => $request->time,
        ]);

        return redirect()->route('admin.time-slot.index')->with('t-success', 'Time slot created successfully.');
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
        $data = TimeSlot::find($id);

        return view('backend.layouts.time-slot.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'time' => 'required',
        ]);

        $time =  TimeSlot::find($id);

        $time->update([
            'time' => $request->time,
        ]);

        return redirect()->route('admin.time-slot.index')->with('t-success', 'Time Slot updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = TimeSlot::with('availabilities')->find($id);
        $data->availabilities()->detach();
        $data->delete();

        return response()->json([
            't-success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }
}