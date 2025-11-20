<?php

namespace App\Http\Controllers\Bt;

use App\Models\Bt\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Product::orderBy('order')->get();
    }

    public function active()
    {        
        return Product::where('active', 1)->orderBy('order')->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {             
        $this->validate($request, [
            'name' => '',
            'multiplier' => '',
            'active' => '',
            'order' => ''
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->multiplier = $request->multiplier;
        $product->order = $request->order;
        $product->active = $request->active;

        if($product->save()){
            return response()->json(['id' => $product->id], 200);
        }else{
            return response()->json(['error' => 'Unable to save'], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {       
        $product = Product::where('id', $id)->first();
        return response()->json($product);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $product = Product::where('id', $id)->first();

        //
        $this->validate($request, [
            'name' => '',
            'multiplier' => '',
            'order' => '',
            'active' => ''
        ]);

        $product->name = $request->name;
        $product->multiplier = $request->multiplier;
        $product->order = $request->order;
        $product->active = $request->active;

        if($product->save()){
            return response()->json(['id' => $product->id], 200);
        }else{
            return response()->json(['error' => 'Unable to save'], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::where('id', $id)->first();
        
        return response()->json($product->delete());
    }
}
