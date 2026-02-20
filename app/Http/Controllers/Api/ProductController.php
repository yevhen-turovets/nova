<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductIndexRequest;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request)
    {
        $categoryId = $request->get('category_id');
        $brandId = $request->get('brand_id') ?? $request->attributes->get('brand_id'); // Use brand_id from request attributes
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        $name = $request->get('name'); // Get name from request

        $query = Product::whereNotIn('stock_status', ['disabled', 'draft'])->with(['categories', 'customisationForm:id,title,json', 'loginForm:id,title,json']);

        if ($categoryId !== null) {
            $query->whereHas('categories', function ($query) use ($categoryId) {
                $query->where('categories.id', $categoryId);
            });
        }

        if ($brandId !== null) {
            $query->where('products.brand_id', $brandId);
        }

        if ($name !== null) {
            $query->where('products.name', 'like', '%' . $name . '%'); // Add name search condition
        }

        $query->orderBy('products.' . $sortBy, $sortOrder);

        $products = $query->paginate($request->get('per_page', 10));

        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with(['categories', 'customisationForm:id,title,json', 'loginForm:id,title,json'])->findOrFail($id);
        $product->icon = $product->icon ? asset("/storage/$product->icon") : null;
        return response()->json($product);
    }
}
