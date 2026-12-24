<?php

namespace App\Http\Controllers;

use App\Http\Resources\FaqResource;
use App\Models\Faq;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PageController extends Controller
{
    //
    public function about()
    {
        return Inertia::render('Front/About/Index');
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
        return Inertia::render('Front/Term');
    }

    public function policy()
    {
        return Inertia::render('Front/Policy');
    }

    public function advertisement()
    {
        return Inertia::render('Front/Advertisement');
    }
}
