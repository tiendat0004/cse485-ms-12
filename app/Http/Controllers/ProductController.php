<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;


class ProductController extends Controller
{


    // ==========================
    // Phiếu 10
    // ==========================


    public function productsWithCategory()
    {

        $products = Product::with('category')
            ->get();


        return view(
            'products.with-category',
            compact('products')
        );

    }





    // ==========================
    // Phiếu 11
    // Dashboard
    // ==========================


    public function dashboard()
    {

        $stats = [

            'categories' => Category::count(),


            'products' => Product::count(),


            'inventory_value' => Product::query()
                ->selectRaw(
                    'COALESCE(SUM(price * qty),0) as v'
                )
                ->value('v')

        ];



        return view(
            'admin.dashboard',
            compact('stats')
        );

    }





    // ==========================
    // Product Index
    // ==========================


    public function index()
    {

        $products = Product::with('category')
            ->paginate(10);



        return view(
            'admin.products.index',
            compact('products')
        );

    }





    // ==========================
    // GET Create Product
    // ==========================


    public function create()
    {

        $categories = Category::orderBy('name')
            ->get();



        return view(
            'admin.products.create',
            compact('categories')
        );

    }





    // ==========================
    // POST Store Product
    // ==========================


    public function store(Request $request)
    {


        $data = $request->validate([


            'category_id'
                => 'required|exists:categories,id',


            'sku'
                => 'required|unique:products,sku',


            'name'
                => 'required',


            'price'
                => 'required|numeric|min:0',


            'qty'
                => 'required|integer|min:0',


            'description'
                => 'nullable'


        ]);



        Product::create($data);



        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Thêm sản phẩm thành công'
            );


    }





    // ==========================
    // Phiếu 12
    // GET Edit Product
    // ==========================


    public function edit(Product $product)
    {


        $categories = Category::orderBy('name')
            ->get();



        return view(
            'admin.products.edit',
            compact(
                'product',
                'categories'
            )
        );


    }





    // ==========================
    // Phiếu 12
    // PUT Update Product
    // ==========================


    public function update(Request $request, Product $product)
    {


        $data = $request->validate([


            'category_id'
                => 'required|exists:categories,id',


            'sku'
                => 'required|unique:products,sku,' . $product->id,


            'name'
                => 'required',


            'price'
                => 'required|numeric|min:0',


            'qty'
                => 'required|integer|min:0',


            'description'
                => 'nullable'


        ]);



        $product->update($data);



        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Cập nhật sản phẩm thành công'
            );


    }





    // ==========================
    // Phiếu 12
    // DELETE Product
    // ==========================


    public function destroy(Product $product)
    {


        $product->delete();



        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Xóa sản phẩm thành công'
            );


    }



}