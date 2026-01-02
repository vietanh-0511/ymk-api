<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InformationController extends Controller
{
    public function index()
    {
        // Logic to retrieve and return product information
        return response()->json([
            'products' => [
                ['id' => 1, 'name' => 'Product A', 'price' => 100],
                ['id' => 2, 'name' => 'Product B', 'price' => 150],
                ['id' => 3, 'name' => 'Product C', 'price' => 200],
            ],
        ]);
    }
}
