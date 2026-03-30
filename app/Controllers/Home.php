<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('frontend/home');
    }



    public function tyres()
{
    return view('frontend/tyres');
}

public function services()
{
    return view('frontend/services');
}
public function contact()
{
    return view('frontend/contact');
}
}
