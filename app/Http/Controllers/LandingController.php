<?php

namespace App\Http\Controllers;

use App\Models\Barber;
use App\Models\Haircut;
use App\Models\Product;
use App\Models\Service;

class LandingController extends Controller
{
    public function index()
    {
        $haircuts = Haircut::where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->take(8)
            ->get();

        $services = Service::where('is_active', true)
            ->orderBy('price')
            ->get();

        $products = Product::where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->take(8)
            ->get();

        $barbers = Barber::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('home', compact('haircuts', 'services', 'barbers', 'products'));
    }
}
