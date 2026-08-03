<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryLabController extends Controller
{
    public function index()
    {
        return response()->json(Category::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string']
        ]);

        $category = Category::create($data);
        return response()->json($category, 201);
    }

    public function show($id)
    {
        return response()->json(Category::findOrFail($id));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,' . $id],
            'description' => ['nullable', 'string']
        ]);

        $category->update($data);
        return response()->json($category);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Chặn xóa nếu còn sản phẩm (Trả về 422)
        if (Product::where('category_id', $id)->exists()) {
            return response()->json(['message' => 'Không thể xóa danh mục đang chứa sản phẩm.'], 422);
        }

        $category->delete();
        return response()->json(['message' => 'Đã xóa danh mục thành công.'], 200);
    }
}