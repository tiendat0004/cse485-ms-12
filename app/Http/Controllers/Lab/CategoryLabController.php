<?php

namespace App\Http\Controllers\Lab;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;



class CategoryLabController extends Controller
{


    public function index()
    {
        return response()->json(
            Category::all()
        );
    }




    public function store(Request $request)
    {

        $data=$request->validate([

            'name'=>[
                'required',
                'string',
                'unique:categories,name'
            ]

        ]);


        $category=Category::create($data);


        return response()->json(
            $category,
            201
        );

    }





    public function show($id)
    {
        return response()->json(
            Category::findOrFail($id)
        );
    }





    public function update(Request $request,$id)
    {

        $category=Category::findOrFail($id);


        $data=$request->validate([

            'name'=>[
                'required',
                'string'
            ]

        ]);


        $category->update($data);


        return response()->json($category);

    }





    public function destroy($id)
    {

        $category=Category::findOrFail($id);



        if(Product::where(
            'category_id',
            $id
        )->exists())
        {

            return response()->json([

                'message'=>'Cannot delete category with products'

            ],422);

        }



        $category->delete();


        return response()->json([

            'message'=>'Deleted'

        ]);

    }


}