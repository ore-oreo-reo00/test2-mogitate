<?php

namespace App\Http\Controllers;

use App\Models\products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function products()
  {
    return view('products');
  }

    public function registration(Request $request)
  {
    return view('registration');
  }

}