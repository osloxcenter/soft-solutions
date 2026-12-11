<?php

namespace App\Http\Controllers;

use App\Mail\QuoteRequested;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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

        try {
            $recipient = config('mail.quote_recipient');
            Mail::to($recipient)->send(new QuoteRequested($validated));
            
        } catch (\Throwable $e) {
            Log::error('Quote email delivery failed: ' . $e->getMessage(), [
                'quote' => $validated,
            ]);

            return back()->withInput()->with('error', app()->getLocale() === 'en'
                ? 'Unable to send your quote request right now. Please try again or contact us directly at +227 96 22 79 14.'
                : 'Impossible d’envoyer votre demande pour le moment. Veuillez réessayer ou nous contacter au +227 96 22 79 14.');
        }

        $feedback = app()->getLocale() === 'en'
            ? 'Your quote request has been submitted! Our team in Niamey will reply within 24 hours.'
            : 'Votre demande de devis a bien été envoyée ! Notre équipe à Niamey vous répondra sous 24h.';

        return back()->with('success', $feedback);
    }
}