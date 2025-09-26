<?php

namespace App\Http\Controllers\Web\Backend\ConditionTreat;

use App\Http\Controllers\Controller;
use App\Models\ConditionTreat;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ConditionTreatConfigController extends Controller
{
    public function index(Request $request){
         $data =ConditionTreat::all();

         if ($request->ajax()) {

             $data = ConditionTreat::all();
            //  return $data;

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.condition-treat-config.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('backend.layouts.condition_treat_config.index', compact('data'));
    }


    public function edit($id){
        $data = ConditionTreat::find($id);
        return view('backend.layouts.condition_treat_config.edit', compact('data'));
    }
}