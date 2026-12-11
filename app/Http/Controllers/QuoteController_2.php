<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'quote_type'     => 'required|in:products,formations',
            'selected_items' => 'required|string|max:2000',
            'full_name'      => 'required|string|max:120',
            'company'        => 'nullable|string|max:120',
            'email'          => 'required|email|max:150',
            'phone'          => 'required|string|max:40',
            'message'        => 'nullable|string|max:1500',
        ]);

        // Optionnel : Mail::to('admin@softsolutions.ne')->send(new QuoteRequested($validated));

        $feedback = app()->getLocale() === 'en'
            ? 'Your quote request has been submitted! Our team in Niamey will reply within 24 hours.'
            : 'Votre demande de devis a bien été envoyée ! Notre équipe à Niamey vous répondra sous 24h.';

        return back()->with('success', $feedback);
    }
}