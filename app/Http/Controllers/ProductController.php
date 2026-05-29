<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller {
    
    public function index() { 
        return response()->json(Product::all(), 200); 
    }

    public function store(Request $r) { 
        $dados = $r->validate([
            'name' => 'required',
            'price' => 'required|numeric'
        ]);

        $product = Product::create($dados);

        return response()->json($product, 201); 
    }
}