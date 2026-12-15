<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Registrant;
use Illuminate\Foundation\Application;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'laravelVersion' => Application::VERSION,
            'phpVersion'     => PHP_VERSION,
            'productCount'   => Product::count(),
            'registrantCount'=> Registrant::count(),
        ]);
    }
}
