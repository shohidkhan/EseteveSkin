<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBenefit;
use DB;
use Exception;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $data = Product::all();

        // return $data;
        if ($request->ajax()) {

            $data = Product::get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                    return '<img src="'.asset($data->image).'" class="img-fluid object-fit-cover" style="width: 70px; " alt="blog Image">';
                })
                ->addColumn('long_description', function ($data) {
                    $page_content = $data->long_description;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60).'...' : $page_content;

                    return '<p>'.$short_page_content.'</p>';
                })
                ->addColumn('short_description', function ($data) {
                    $page_content = $data->short_description;
                    $short_page_content = strlen($page_content) > 60 ? substr($page_content, 0, 60).'...' : $page_content;

                    return '<p>'.$short_page_content.'</p>';
                })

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
                                <a href="'.route('admin.product.edit', ['id' => $data->id]).'" class="text-white btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm('.$data->id.')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['long_description', 'action', 'status', 'image', 'short_description'])
                ->make(true);
        }

        return view('backend.layouts.product.index', compact('data'));
    }

    public function create()
    {
        return view('backend.layouts.product.create');
    }

    public function store(Request $request)
    {

        $request->validate([
            'product_name' => 'required|string|max:255',
            'short_description' => 'required|string',
            'long_description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price' => 'required|numeric',
            'benefit_names' => 'required|array|min:1',
            'benefit_names.*' => 'required|string|max:255',
        ]);

        //   return  $request->all();
        DB::beginTransaction();
        try {
            $imageName = null;

            if ($request->hasFile('image')) {
                $imageName = uploadImage($request->file('image'), 'products');
            }

            $product = Product::create([
                'product_name' => $request->input('product_name'),
                'short_description' => $request->input('short_description'),
                'long_description' => $request->input('long_description'),
                'price' => $request->input('price'),
                'image' => $imageName,
            ]);

            $benefitNames = $request->input('benefit_names');
            foreach ($benefitNames as $benefitName) {
                $product->ProductBenefits()->create([
                    'benefit_name' => $benefitName,
                ]);
            }
            DB::commit();

            return redirect()->route('admin.product.index')->with('t-success', 'Product created successfully.');
        } catch (Exception $e) {
            DB::rollBack();

            return redirect()->route('admin.product.index')->with('t-error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $data = Product::find($id);

        return view('backend.layouts.product.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {

        $request->validate([
            'product_name' => 'required|string|max:255',
            'short_description' => 'required|string',
            'long_description' => 'required|string',
            'image' => 'nullable|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'price' => 'required|numeric',
            'benefit_names' => 'nullable|array|min:1',
            'benefit_names.*' => 'nullable|string|max:255',
        ]);

        $product = Product::find($id);
        $imageName = null;
        if ($request->hasFile('image')) {
            if ($product->image) {
                $previousImagePath = public_path($product->image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $imageName = uploadImage($request->file('image'), 'products');
        } else {
            $imageName = $product->image;
        }
        $product->update([
            'product_name' => $request->input('product_name'),
            'short_description' => $request->input('short_description'),
            'long_description' => $request->input('long_description'),
            'price' => $request->input('price'),
            'image' => $imageName,
        ]);

        $benefitNames = $request->input('benefit_names');
        foreach ($benefitNames as $benefitName) {
            $product->ProductBenefits()->create([
                'benefit_name' => $benefitName,
            ]);
        }

        return redirect()->route('admin.product.index')->with('t-success', 'Product updated successfully.');
    }

    public function productBenefitDelete($id)
    {
        ProductBenefit::find($id)->delete();

        return redirect()->back()->with('t-success', 'Product benefit deleted successfully.');
    }

    public function productBenefitEdit($id)
    {
        $data = ProductBenefit::find($id);

        return view('backend.layouts.product.edit_benefit', compact('data'));
    }

    public function productBenefitUpdate(Request $request, $id)
    {
        $request->validate([
            'benefit_name' => 'required|string|max:255',
        ]);
        $data = ProductBenefit::find($id);
        $data->update([
            'benefit_name' => $request->input('benefit_name'),
        ]);

        return redirect()->route('admin.product.edit', $data->product_id)->with('t-success', 'Product benefit updated successfully.');
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if ($product->image) {
            $previousImagePath = public_path($product->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }

        $product->delete();

        return response()->json([
            't-success' => true,
            'message' => 'Deleted successfully.',
        ]);
    }
}
