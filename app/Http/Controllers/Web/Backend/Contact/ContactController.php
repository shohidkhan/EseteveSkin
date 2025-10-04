<?php

namespace App\Http\Controllers\Web\Backend\Contact;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ContactController extends Controller
{
    public function index(Request $request)
    {

        // dd('ok');
        $data = Contact::all();

        // return $data;
        if ($request->ajax()) {

            $data = Contact::all();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('message', function ($data) {
                    $short = strlen($data->message) > 60 ? substr($data->message, 0, 60).'...' : $data->message;

                    return $short;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="text-center"><div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                <a href="'.route('admin.contact.show', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['action', 'message'])
                ->make(true);
        }

        return view('backend.layouts.contact.index', compact('data'));
    }

    public function show($id)
    {
        $data = Contact::find($id);

        return view('backend.layouts.contact.show', compact('data'));
    }

    public function destroy($id)
    {
        $data = Contact::find($id);
        $data->delete();

        return response()->json([
            't-success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }
}
