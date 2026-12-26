<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactController extends Controller
{
    //
    public function index()
    {
        return Inertia::render('Front/Contact/Index', [
            'siteName' => config('app.name', 'Our Platform'),
            'contactEmail' => 'support@yourdomain.com',
            'responseTime' => 'Within 1–2 business days',
        ]);
    }

    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'topic' => ['required', 'string', 'in:general,data_correction,partnership,bug_report'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        // TODO: Kirim email via Mail::to(...) atau simpan ke tabel contact_messages

        return back()->with('success', 'Thank you! Your message has been sent.');
    }
}
