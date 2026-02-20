<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryIndexRequest;
use App\Models\Category;
use Illuminate\Support\Facades\Config;

class CategoryController extends Controller
{
    public function index(CategoryIndexRequest $request)
    {
        $parentId = $request->get('parent_id');
        $brandId = $request->get('brand_id') ?? $request->attributes->get('brand_id'); // Use brand_id from request attributes
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        $name = $request->get('name'); // Get name from request

        $query = Category::where('status', 'enabled');

        if ($parentId !== null) {
            $query->where('parent_id', $parentId);
        }

        if ($brandId !== null) {
            $query->where('brand_id', $brandId);
        }

        if ($name !== null) {
            $query->where('categories.name', 'like', '%' . $name . '%'); // Add name search condition
        }

        $query->orderBy('categories.' . $sortBy, $sortOrder);

        $categories = $query->paginate($request->get('per_page', 10));

        return response()->json($categories);
    }

    public function deleteCategory(int $categoryID)
    {
        $novaPath = Config::get('nova.path', 'admin');

        $category = Category::findOrFail($categoryID);
        $category->delete();

        return redirect($novaPath . '/resources/categories');
    }
}
