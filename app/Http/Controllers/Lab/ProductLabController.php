<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Validation\Rule;


class ProductLabController extends Controller
{

    public function index()
    {
        return response()->json(
            Product::all()
        );
    }



    public function store(Request $request)
    {

        $data = $request->validate([

            'category_id'=>[
                'required',
                'exists:categories,id'
            ],

            'sku'=>[
                'required',
                'string',
                'max:30',
                'unique:products,sku'
            ],

            'name'=>[
                'required',
                'string'
            ],

            'price'=>[
                'required',
                'numeric'
            ],

            'qty'=>[
                'required',
                'integer'
            ],

            'description'=>[
                'nullable',
                'string'
            ]

        ]);


        $product = Product::create($data);


        return response()->json(
            $product,
            201
        );
    }




    public function show($id)
    {
        return response()->json(
            Product::findOrFail($id)
        );
    }





    public function update(Request $request,$id)
    {

        $product = Product::findOrFail($id);


        $data = $request->validate([

            'category_id'=>[
                'required',
                'exists:categories,id'
            ],

            'sku'=>[
                'required',
                'string',
                'max:30',
                Rule::unique('products','sku')
                    ->ignore($product->id)
            ],


            'name'=>[
                'required',
                'string'
            ],


            'price'=>[
                'required',
                'numeric'
            ],


            'qty'=>[
                'required',
                'integer'
            ],


            'description'=>[
                'nullable',
                'string'
            ]

        ]);



        $product->update($data);


        return response()->json(
            $product
        );

    }





    public function destroy($id)
    {

        $product = Product::findOrFail($id);


        $product->delete();


        return response()->json([
            'message'=>'Deleted'
        ]);

    }

}