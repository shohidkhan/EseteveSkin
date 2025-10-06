<?php

namespace App\Http\Controllers\Web\Backend\Service;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\SubService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
 use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $data = Service::all();

        // return $data;
        if ($request->ajax()) {

            $data = Service::all();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert('.$data->id.')" type="checkbox" class="form-check-input" id="customSwitch'.$data->id.'" getAreaid="'.$data->id.'" name="status"';
                    if ($data->status == 'active') {
                        $status .= 'checked';
                    }
                    $status .= '><label for="customSwitch'.$data->id.'" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.service.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('backend.layouts.service.index', compact('data'));
    }

    public function create()
    {
        return view('backend.layouts.service.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'subServices' => 'required|array',
        ]);

        try {
            DB::beginTransaction();
            $service = Service::create([
                'title' => $request->title,
            ]);

            if ($request->subServices && ! empty($request->subServices)) {
                foreach ($request->subServices as $subService) {
                    if (! empty($subService['name'])) {   // prevent null insert
                        $service->subServices()->create([
                            'name' => $subService['name'],
                            'slug' => Str::slug($subService['name'],'-'),
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.service.index')->with('t-success', 'Service created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $data = Service::with('SubServices')->find($id);

        return view('backend.layouts.service.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'subServices' => 'required|array',
        ]);

        try {
            DB::beginTransaction();

            $service = Service::with('SubServices')->find($id);
            $service->update([
                'title' => $request->title,
            ]);

            if ($request->subServices && ! empty($request->subServices)) {
                foreach ($request->subServices as $subService) {
                    if (! empty($subService['name'])) {   // prevent null insert
                        $service->subServices()->create([
                            'name' => $subService['name'],
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.service.index')->with('t-success', 'Service created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }

    public function editSubService($id)
    {
        $data = SubService::with('service')->find($id);

        return view('backend.layouts.service.edit-sub-service', compact('data'));
    }

    public function updateSubService(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $subService = SubService::with('service')->find($id);
        $subService->update([
            'name' => $request->name,
        ]);

        return redirect()->route('admin.service.edit', $subService->service_id)->with('t-success', 'Service created successfully.');
    }

    public function deleteSubService($id)
    {
        $subService = SubService::find($id);
        $subService->delete();

        return redirect()->back()->with('t-success', 'Sub Service deleted successfully.');
    }

    public function destroy($id)
    {
        $subService = Service::find($id);
        $subService->delete();

        return response()->json([
            't-success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }

    public function statusChange($id)
    {
        $data = Service::find($id);
        if ($data->status == 'inactive') {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data' => $data,
            ]);
        } else {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data' => $data,
            ]);
        }
    }
}
