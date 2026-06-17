<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{

    public function store(Request $request)
    {

        $validated = Validator::validate($request->all(), [
            'name' => ['string', 'required']
        ]);


        $product = Product::create($validated);
        return response()->json($product, 201);
    }


    // public function show($id){
    //     // Busca o produto pelo id e retorna 404 se não existir
    //     $product = Product::findOrFail($id);

    //     return response()->json($product, 200);
    // }

    public function show($id){
        $product = Product::findOrFail($id);

        return $product;
    }
}


