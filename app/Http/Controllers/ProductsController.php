<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function index()
    {
        // how to pass data to view ?
//        $title = 'Laravel Course from My';
//        $x = 5;
//        $y = 6;
//        return view('products.index', compact('title', 'x', 'y'));

//        $name = 'Duy';
        // 'with' method can only send 1 parameter
//        return view('products.index')->with('name', $name);

//        $myphone = [
//            'name' => 'iPhone 13 Pro Max',
//            'year' => 2022,
//            'color' => 'black',
//            'isfavorited' => true
//
//        ];

//        return view('products.index', compact('myphone'));
        print_r(route('products'));
        return view('products.index');
    }

    public function detail($productName, $id)
    {
        return "product's id =" .$productName.
            " ,product's id = " .$id;
//        $phone = [
//          'iphone' => 'iphone X',
//          'samsung' => 'samsung S22Ultra',
//        ];
//        return view('products.index', [
//            'product' => $phone[@$productName] ?? 'Unknow product'
//        ]);
    }
}
