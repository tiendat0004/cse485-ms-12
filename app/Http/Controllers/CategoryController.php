<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;


class CategoryController extends Controller
{

    /*
    |-------------------------------------------------------------------------- 
    | Phiếu 10
    |-------------------------------------------------------------------------- 
    */

    public function categoriesWithCount()
    {

        $categories = Category::withCount('products')
            ->get();


        return view(
            'categories.with-count',
            compact('categories')
        );

    }



    public function show(Category $category)
    {

        return view(
            'categories.show',
            compact('category')
        );

    }




    /*
    |-------------------------------------------------------------------------- 
    | Phiếu 11
    |-------------------------------------------------------------------------- 
    */


    public function index()
    {

        $categories = Category::withCount('products')
            ->orderBy('name')
            ->paginate(10);


        return view(
            'admin.categories.index',
            compact('categories')
        );

    }




    public function create()
    {

        return view(
            'admin.categories.create'
        );

    }





    public function store(Request $request)
    {


        $data = $request->validate([

            'name' => [
                'required',
                'max:255',
                'unique:categories,name'
            ],


            'description' => [
                'nullable'
            ]

        ]);



        Category::create($data);



        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Thêm danh mục thành công'
            );

    }





    /*
    |--------------------------------------------------------------------------
    | Phiếu 12
    | Category Update + Delete
    |--------------------------------------------------------------------------
    */


    // GET /admin/categories/{category}/edit

    public function edit(Category $category)
    {

        return view(
            'admin.categories.edit',
            compact('category')
        );

    }





    // PUT /admin/categories/{category}

    public function update(Request $request, Category $category)
    {


        $data = $request->validate([

            'name' => [
                'required',
                'max:255',
                'unique:categories,name,' . $category->id
            ],


            'description' => [
                'nullable'
            ]

        ]);



        $category->update($data);



        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Cập nhật danh mục thành công'
            );

    }





    // DELETE /admin/categories/{category}

    public function destroy(Category $category)
    {


        if ($category->products()->count() > 0) {


            return redirect()
                ->route('categories.index')
                ->with(
                    'error',
                    'Không thể xóa danh mục còn sản phẩm'
                );

        }




        $category->delete();



        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Xóa danh mục thành công'
            );

    }


}