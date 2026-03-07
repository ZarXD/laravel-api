<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductsRequest;
use App\Http\Resources\ProductsResource;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index(Request $request) {
        $query = Products::query();

        // Search by name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('products_name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Sort by price
        if ($request->filled('sort')) {
            $sort = $request->sort;

            if ($sort === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($sort === 'price_desc') {
                $query->orderBy('price', 'desc');
            }
        }

        $products = $query->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'List Products',
            'data' => ProductsResource::collection($products),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),

                'first_page_url' => $products->url(1),
                'last_page_url' => $products->url($products->lastPage()),
                'next_page_url' => $products->nextPageUrl(),
                'prev_page_url' => $products->previousPageUrl(),
                
                'list_items' => [
                    'from' => $products->firstItem(),
                    'to' => $products->lastItem(),
                ]
            ]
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
