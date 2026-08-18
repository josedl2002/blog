<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NewsletterController extends Controller
{
    /**
     * Store a new newsletter subscription.
     */
    public function subscribe(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('newsletter_subscribers', 'email')],
            'consent' => ['accepted'],
        ]);

        NewsletterSubscriber::create([
            'email' => $data['email'],
            'subscribed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Gracias por suscribirte. Te mantendremos al día.',
        ]);
    }
}
