<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
                         public function index()
    {
        // $category = Category::included()->findOrFail(2);
        // $categories=Category::included()->get();
      //  $categories=Category::included()->filter()->sort()->get();
        // $agenda=Agenda::included()->filter()->sort()->get();
        $products=Product::included()->filter()->sort()->getOrPaginate();
        //$categories=Category::included()->filter()->get();

        //$categories = Category::all();
        //$categories = Category::with(['posts.user'])->get();

        return response()->json($products);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'nombre' => 'required|max:255',
            'horarios' => 'required|max:255',
            'activo' => 'required|max:255'
        ]);

        $product = Product::create($request->all());

        return response()->json($product);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id) //si se pasa $id se utiliza la comentada
    {
        $product = Product::findOrFail($id);
        // $category = Category::with(['posts.user'])->findOrFail($id);
        // $category = Category::with(['posts'])->findOrFail($id);
        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'horarios' => 'required|max:255',
            'activo' => 'required|max:255' . $product->id,

        ]);

        $product->update($request->all());

        return $product;
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return $product;
    }
}
