<?php

namespace App\Controllers;

class Reports extends BaseController
{
    public function index()
    {
        return view('reports/daily');
    }

    public function daily()
    {
        return view('reports/daily');
    }

    public function monthly()
    {
        return view('reports/monthly');
    }
}