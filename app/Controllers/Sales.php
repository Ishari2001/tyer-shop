<?php

namespace App\Controllers;

class Sales extends BaseController
{
    public function billing()
    {
        return view('sales/billing');
    }

    public function addItem()
    {
        // TODO: Add item to session/cart
        return $this->response->setJSON(['status' => 'added']);
    }

    public function removeItem()
    {
        // TODO: Remove item from cart
        return $this->response->setJSON(['status' => 'removed']);
    }

    public function completeSale()
    {
        // TODO: Save sale + items + calculate total
        return redirect()->to('/billing')->with('success', 'Sale completed');
    }
}