<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
                 public function index()
    {
        // $category = Category::included()->findOrFail(2);
        // $categories=Category::included()->get();
      //  $categories=Category::included()->filter()->sort()->get();
        // $agenda=Agenda::included()->filter()->sort()->get();
        $deliveries=Delivery::included()->filter()->sort()->getOrPaginate();
        //$categories=Category::included()->filter()->get();

        //$categories = Category::all();
        //$categories = Category::with(['posts.user'])->get();

        return response()->json($deliveries);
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

        $delivery = Delivery::create($request->all());

        return response()->json($delivery);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show($id) //si se pasa $id se utiliza la comentada
    {
        $delivery = Delivery::findOrFail($id);
        // $category = Category::with(['posts.user'])->findOrFail($id);
        // $category = Category::with(['posts'])->findOrFail($id);
        return response()->json($delivery);
    }

    public function update(Request $request, Delivery $delivery)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'horarios' => 'required|max:255',
            'activo' => 'required|max:255' . $delivery->id,

        ]);

        $delivery->update($request->all());

        return $delivery;
    }

    public function destroy(Delivery $delivery)
    {
        $delivery->delete();
        return $delivery;
    }
}
