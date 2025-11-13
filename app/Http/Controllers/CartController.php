<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
     public function index()
    {
        // $category = Category::included()->findOrFail(2);
        // $categories=Category::included()->get();
      //  $categories=Category::included()->filter()->sort()->get();
        // $agenda=Agenda::included()->filter()->sort()->get();
        $carts=Cart::included()->filter()->sort()->getOrPaginate();
        //$categories=Category::included()->filter()->get();

        //$categories = Category::all();
        //$categories = Category::with(['posts.user'])->get();

        return response()->json($carts);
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

        $cart = Cart::create($request->all());

        return response()->json($cart);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id) //si se pasa $id se utiliza la comentada
    {
        $cart = Cart::findOrFail($id);
        // $category = Category::with(['posts.user'])->findOrFail($id);
        // $category = Category::with(['posts'])->findOrFail($id);
        return response()->json($cart);
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'horarios' => 'required|max:255',
            'activo' => 'required|max:255' . $cart->id,

        ]);

        $cart->update($request->all());

        return $cart;
    }

    public function destroy(Cart $cart)
    {
        $cart->delete();
        return $cart;
    }
}
