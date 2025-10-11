<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{

    public function add_category() // <--- This method must exist
    {
        // Example: Fetch all products
        // $products = Product::all(); 
        
        // This is where you return the view for the products list
        return view('admin.categories.add_category'); 
    }
}
