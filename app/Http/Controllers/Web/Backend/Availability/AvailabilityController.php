<?php

namespace App\Http\Controllers\Web\Backend\Availability;

use App\Http\Controllers\Controller;
use App\Models\Availability;
use App\Models\Category;
use App\Models\TimeSlot;
use App\Models\Treatment;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AvailabilityController extends Controller
{
     /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $availabilities = Availability::latest()->get();
        if ($request->ajax()) {
            $availabilities = Availability::latest()->get();

            return DataTables::of($availabilities)
                ->addIndexColumn()
                ->addColumn('date', function ($data) {
                    return date('d M Y', strtotime($data->date));
                })
                 ->addColumn('time_slots', function ($data) {
                    if ($data->timeSlots->isEmpty()) {
                        return '<span class="badge bg-secondary">No Slots</span>';
                    }

                    $slots = '';
                    foreach ($data->timeSlots as $timeSlot) {
                        if($timeSlot->pivot->status === 'booked'){
                            $slots .= '<span class="badge bg-danger text-white me-1">' . date('h:i A', strtotime($timeSlot->time)) . '</span>';
                        }else{
                            $slots .= '<span class="badge bg-success text-white me-1">' . date('h:i A', strtotime($timeSlot->time)) . '</span>';
                        }

                    }

                    return $slots;
                })
                ->addColumn('treatment_id', function ($data) {
                    return $data->treatment->treatment_name;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.availability.edit', ['availability' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['expires_at', 'action', 'status', 'time_slots', 'type'])
                ->make(true);
        }

        return view('backend.layouts.availability.index', compact('availabilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $timeSlots  =  TimeSlot::select('time','id')->get();
        $categories =  Category::all();

        return view('backend.layouts.availability.create',compact('timeSlots','categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|after:today|date',
            'time_slot_ids' => 'required|array',
            'time_slot_ids.*' => 'exists:time_slots,id',
            'treatment_id' => 'required|exists:treatments,id',
        ],[
            'treatment_id.exists' => 'Service not found',
            'treatment_id.required' => 'Service is required',
        ]);

        $existsAvailability = Availability::where('date', $request->date)->where('treatment_id', $request->treatment_id)->first();
        if ($existsAvailability) {
            return back()->with('t-error', 'Availability already exists for this date.');
        }

        // dd($request->all());

        $availability = Availability::create([
            'date' => $request->date,
            'treatment_id' => $request->treatment_id
        ]);

        $availability->timeSlots()->attach($request->time_slot_ids);


        return redirect()->route('admin.availability.index')->with('t-success', 'Availability created successfully.');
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
        $data = Availability::with('timeSlots','treatment')->find($id);
        $timeSlots  =  TimeSlot::select('time','id')->get();
        $categories =  Category::all();
        $treatments  =  Treatment::all();
        return view('backend.layouts.availability.edit', compact('data','timeSlots','categories','treatments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update( Request $request, string $id)
    {
        $request->validate([
            'date' => 'required|after:today|date',
            'time_slot_ids' => 'required|array',
            'time_slot_ids.*' => 'exists:time_slots,id',
            'treatment_id' => 'required|exists:treatments,id',
        ],[
            'treatment_id.exists' => 'Service not found',
            'treatment_id.required' => 'Service is required',
        ]);
        $existsAvailability = Availability::where('date', $request->date)->where('treatment_id', $request->treatment_id)->first();
        if ($existsAvailability) {
            return back()->with('t-error', 'Availability already exists for this date.');
        }

        $availability = Availability::find($id);
        $availability->update([
            'date' => $request->date,
            'treatment_id' => $request->treatment_id
        ]);
        $availability->timeSlots()->sync($request->time_slot_ids);

        return redirect()->route('admin.availability.index')->with('t-success', 'Availability updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = Availability::find($id);
        $data->delete();

        return response()->json([
            't-success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }
}