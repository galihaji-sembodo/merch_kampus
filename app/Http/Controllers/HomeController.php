<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    /**
     * Landing page: produk unggulan, kategori, dan cuaca.
     */
    public function index()
    {
        $featured = Product::where('is_featured', true)
            ->latest()
            ->take(4)
            ->get();

        $counts = Product::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        // Mengambil data cuaca dari Open-Meteo
        $weather = null;

        try {
            $response = Http::timeout(10)->get(
                'https://api.open-meteo.com/v1/forecast',
                [
                    'latitude' => -6.21,
                    'longitude' => 106.85,
                    'current' => 'temperature_2m,wind_speed_10m',
                ]
            );

            if ($response->successful()) {
                $weather = $response->json('current');
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return view('home', [
            'featured' => $featured,
            'counts' => $counts,
            'totalProducts' => Product::count(),
            'weather' => $weather,
        ]);
    }
}
