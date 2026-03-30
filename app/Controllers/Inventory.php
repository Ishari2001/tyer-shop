<?php

namespace App\Controllers;

class Inventory extends BaseController
{
    public function index()
    {
        return view('inventory/index');
    }

    public function add()
    {
        return view('inventory/add');
    }

    public function save()
    {
        // TODO: Save tyre to database
        return redirect()->to('/inventory');
    }

    public function edit($id)
    {
        return view('inventory/edit');
    }

    public function update($id)
    {
        // TODO: Update tyre
        return redirect()->to('/inventory');
    }

    public function delete($id)
    {
        // TODO: Delete tyre
        return redirect()->to('/inventory');
    }
}