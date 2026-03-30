<?php

namespace App\Controllers;

class Services extends BaseController
{
    public function index()
    {
        return view('services/index');
    }

    public function add()
    {
        return view('services/add');
    }

    public function save()
    {
        return redirect()->to('/services');
    }

    public function edit($id)
    {
        return view('services/edit');
    }

    public function update($id)
    {
        return redirect()->to('/services');
    }

    public function delete($id)
    {
        return redirect()->to('/services');
    }
}