<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Contoh alur lengkap MVC (Route -> Controller -> Eloquent Model -> Blade View)
     * sesuai slide PPT PBKK Laravel (resources/views/product/display.blade.php).
     */
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $query = Product::query()->orderBy('id');
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', '%' . $keyword . '%')
                  ->orWhere('category', 'like', '%' . $keyword . '%');
            });
        }

        return view('product.display', [
            'products' => $query->get(),
            'keyword'  => $keyword,
        ]);
    }
}
