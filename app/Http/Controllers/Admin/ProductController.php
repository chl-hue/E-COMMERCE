<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() // <--- This method must exist
    {
        // Example: Fetch all products
        // $products = Product::all(); 
        
        // This is where you return the view for the products list
        return view('admin.products.index'); 
    }

    public function add_product() // <--- This method must exist
    {
        // Example: Fetch all products
        // $products = Product::all(); 
        
        // This is where you return the view for the products list
        return view('admin.products.add_product'); 
    }
}
