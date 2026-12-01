<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\Product;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $db_products = Product::all();

            return response()->json([
                'message' => 'loaded collection',
                'list' => $db_products
            ], 200);
        }
        catch(Exception $err){

            return response()->json([
                'message' => 'failed to load collection',
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $data = $request->all();
        Product::create($data);

        return response()->json([
            'message' => 'added new product',
            'status' => true,
            'code' => 200
        ]);
    }


    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $db_product = Product::find($id);
        if($db_product == null){
            return response()->json([
                'message' => 'product doesnt exist'
            ], 400);
        }

        return response()->json([
            'message' => 'product loaded',
            'product' => $db_product
        ], 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try{
            $data = $request->all();

            $db_product = Product::findOrFail($data['id']);
            $db_product::update(
                $data
            );

            return response()->json([
                'message' => 'product updated',
                'status' => true,
                'code' => 200
            ]);
        }catch(Exception $err){

            return response()->json([
                'message' => 'product couldnot be found',
                'status' => false,
                'code' => 400
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $db_product = Product::find($id);
        if($db_product == null){
            return response()->json([
                'message' => 'product couldnot be found',
                'status' => false,
                'code' => 400
            ]);
        }

        return response()->json([
            'message' => 'product deleted succesfully',
            'status' => true,
            'code' => 200
        ]);

    }
}
