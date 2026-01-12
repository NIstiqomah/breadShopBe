<?php

namespace App\Http\Controllers;

use App\Http\Requests\productRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class productController extends Controller
{
    public function getProducts(productRequest $request) {
        $query = DB::table('products');

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->price == 'low') {
            $query->orderBy('price', 'asc');
        } else if ($request->price == 'high') {
            $query->orderBy('price', 'desc');
        }

        $product = $query->get();

        return response()->json([
            'message' => 'Success get products',
            'data' => $product
        ]);
    }

    public function getBestSeller() {
        $product = DB::table('products')->take(6)->orderBy('sold', 'desc')->get();

        return response()->json([
            'message' => 'Success get products',
            'data' => $product
        ]);
    }
}
