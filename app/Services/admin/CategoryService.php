<?php

namespace App\Services\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class CategoryService extends Controller
{
    public function storeCategory(Request $request)
    {
        $logoPath = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $logoPath = uploadFile($request->file('image'), 'category');
        }

        Category::create([
            'name' => $request->name,
            'image' => $logoPath,
            'description' => $request->description,
        ]);
    }


    public function updateCategory(Request $request)
    {
        $category = Category::find($request->category_id);

        $logoPath = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $logoPath = uploadFile($request->file('image'), 'category');
        }

        $category->update([
            'name' => $request->name ? $request->name : $category->name,
            'image' => $request->image ? $logoPath : $category->image,
            'description' => $request->description ? $request->description  : $category->description ,
        ]);
    }

}
