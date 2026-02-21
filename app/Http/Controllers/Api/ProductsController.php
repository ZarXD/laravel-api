<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductsRequest;
use App\Http\Resources\ProductsResource;
use App\Models\Products;

class ProductsController extends Controller
{
    public function index() {
        $products = Products::paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'List Products',
            'data' => ProductsResource::collection($products)
        ]);
    }
    public function store(StoreProductsRequest $request) {
        $products = Products::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Products Created',
            'data' => new ProductsResource($products)
        ], 201);
    }
    public function show($id) {
        $products = Products::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new ProductsResource($products)
        ]);
    }
    public function update(StoreProductsRequest $request, $id) {
        $products = Products::findOrFail($id);
        $products->update($request->validated());
        return response()->json([
            'success' => true,
            'message' => 'Products Updated',
            'data' => new ProductsResource($products)
        ]);
    }
    public function destroy($id) {
        $products = Products::findOrFail($id);
        $products->delete();

        return response()->json([
            'success' => true,
            'message' => 'Products Deleted'
        ]);
    }
}
