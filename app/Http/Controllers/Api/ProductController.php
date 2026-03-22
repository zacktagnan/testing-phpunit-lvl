<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductStoreRequest $request): JsonResponse
    {
        // -> Probando a introducir una Exception
        // $number = 100 / 0;

        // dump('Aloha desde ProductController@store');
        // dump('Auth->user dentro de ProductController@store', Auth::user());
        // dump(Auth::user());
        try {
            // Product::create($request->all());
            // o
            // Solo tomamos los datos validados, no todo el request
            $data = $request->validated();
            // o
            // $data = $request->only(['name', 'price', 'optional_field']);
            // o
            // $data = array_merge(
            //     $request->validated(),
            //     $request->only(['campo_sin_validacion'])
            // );

            // Product::create($data);
            $product = Product::create($data);

            return response()->json([
                'status' => true,
                'message' => __('Product status created'),
                'data' => $product,
                'error' => null,
            ], Response::HTTP_OK);
        } catch (\Exception $ex) {
            return response()->json([
                'status' => false,
                'message' => __('Failed to store the Product'),
                'data' => null,
                // 'error' => $ex->getMessage(),
                'error' => config('app.debug') ? $ex->getMessage() : __('Unexpected error'),
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
