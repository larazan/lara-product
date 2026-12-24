<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SetLocaleController extends Controller
{
    //
    public function update(Request $request)
    {
        $request->validate([
            'locale' => 'required|in:en,id',
        ]);

        session(['locale' => $request->locale]);

        app()->setLocale($request->locale);

        return back();
    }
}
