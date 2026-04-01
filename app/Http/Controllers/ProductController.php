<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Products/Index', [
            'products' => Product::with('supplier:id,name')->paginate(10),
        ]);
    }

    public function create()
    {
        return Inertia::render('Products/Create', [
            'suppliers' => Supplier::pluck('name', 'id'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'sku' => 'required|max:100|unique:products',
            'supplier_id' => 'required|exists:suppliers,id',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create($validated);

        return to_route('products.index');
    }

    // Add other methods as needed
}
