<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\admin\CategoryService;

class CategoryController extends Controller
{
    protected $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $category = Category::get();
        return view('admin.category.index', compact('category'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $this->service->storeCategory($request);

            DB::commit();

            return redirect()->route('admin.category.index')->with('alert', [
                'type' => 'success',
                'message' => 'category created successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->serverError($e->getMessage());
        }
    }

    public function update(Request $request)
    {
        try {
            DB::beginTransaction();

            $this->service->updateCategory($request);

            DB::commit();

            return redirect()->route('admin.category.index')->with('alert', [
                'type' => 'success',
                'message' => 'category updated successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->serverError($e->getMessage());
        }
    }

    public function destroy($id)
    {
        $category = category::findOrFail($id);
        $category->delete();

        return redirect()->route('admin.category.index')->with('alert', [
            'type' => 'success',
            'message' => 'category successfully deleted',
        ]);
    }

    public function updateStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->status = !$category->status;
        $category->save();

        return redirect()->route('admin.category.index')->with('alert', [
            'type' => 'success',
            'message' => 'Category status updated successfully',
        ]);
    }

}
