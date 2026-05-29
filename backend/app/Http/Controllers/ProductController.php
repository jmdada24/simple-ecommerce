<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return ProductResource::collection(Product::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        //
        $product = Product::create($request->validated());

        return response()->json([
                'message' => 'Product Created',
                'data' => new ProductResource($product),           
            ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
   
        return new ProductResource($product);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreProductRequest $request, Product $product)
    {
        //
        $product->update($request->validated());
        return response()->json([
            'message' => 'Product Updated',
            'data' => new ProductResource(($product)),

        ], 201);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
        $product->delete();
        return response()->json([
            'message' => 'Product successfully archived!',
        ], 201);
    }
}
