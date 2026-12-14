<?php

namespace App\Http\Controllers;

use App\Models\Producte;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class ProducteController extends BaseController
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        return view('productes.index',
            compact('productes'));
    }
}
