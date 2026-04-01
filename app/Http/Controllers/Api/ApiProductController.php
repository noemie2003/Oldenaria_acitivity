<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::with('supplier:id,name', 'inventory')
            ->where('is_active', true)
            ->paginate(15);

        return response()->json($products);
    }

    public function show(int $id): JsonResponse
    {
        $product = Product::with('supplier:id,name', 'inventory')
            ->where('is_active', true)
            ->find($id);

        if (! $product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }
}

