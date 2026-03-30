<?php

namespace App\Controllers;

class Stock extends BaseController
{
    public function index()
    {
        return view('stock/index');
    }

    public function add()
    {
        // Add stock
        return redirect()->to('/stock');
    }

    public function stockOut()
    {
        // Reduce stock
        return redirect()->to('/stock');
    }
}