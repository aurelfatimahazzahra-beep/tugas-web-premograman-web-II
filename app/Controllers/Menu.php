<?php

namespace App\Controllers;

/** Backward-compatible controller for the old duplicated /menu module. */
class Menu extends BaseController
{
    public function index()
    {
        return redirect()->to('/produk');
    }
}
