<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductApiController extends Controller
{
    public function index() {
        $products = Product::withSum('inventories as available_stock', 'stock_quantity')->get();
        $data = $products->map(function ($p) {
            return [
                'sku'             => $p->sku,
                'product_name'    => $p->name,
                'price'           => (float) $p->price,
                'available_stock' => (int) ($p->available_stock ?? 0),
            ];
        });
        return response()->json(['status' => 'success', 'data' => $data], 200);
    }
}
