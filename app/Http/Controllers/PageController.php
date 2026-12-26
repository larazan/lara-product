<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Faq;
use App\Http\Resources\FaqResource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PageController extends Controller
{
    //
    public function about()
    {
        return Inertia::render('Front/About/Index', [
            'stats' => [
                'categories' => Category::count() ?: 50,
                'products' => Product::count() ?: 12000,
                'data_points' => 250000, // Atau hitung dari tabel spesifikasi
                'languages' => 2,
            ],
        ]);
    }

    public function faqs()
    {
        $faqs = Faq::select('question', 'answer', 'order_position')
            ->orderBy('order_position', 'desc')
            ->get();

        return Inertia::render('Front/Faq/Index', [
            'faqs' => FaqResource::collection($faqs),
        ]);
    }

    public function term()
    {
        return Inertia::render('Front/Term', [
            'lastUpdated' => 'December 26, 2026',
            'siteName' => config('app.name', 'Our Platform'),
            'contactEmail' => 'support@yourdomain.com',
        ]);
    }

    public function policy()
    {
        return Inertia::render('Front/Policy', [
            'lastUpdated' => 'December 26, 2026',
            'siteName' => config('app.name', 'Our Platform'),
            'contactEmail' => 'privacy@yourdomain.com',
        ]);
    }

    public function advertisement()
    {
        return Inertia::render('Front/Advertisement');
    }
}
