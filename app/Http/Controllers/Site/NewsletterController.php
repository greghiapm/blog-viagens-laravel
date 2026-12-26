<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('newsletter', ['newsletter_email' => ['required', 'email', 'max:150']],
            attributes: ['newsletter_email' => 'e-mail']);

        if (! $request->filled('website')) {
            Subscriber::updateOrCreate(['email' => mb_strtolower($data['newsletter_email'])], ['unsubscribed_at' => null]);
        }

        // A mesma resposta para e-mail novo ou repetido, para não revelar quem já assina.
        return back()->withFragment('newsletter')->with('newsletter_status', 'Inscrição feita. Os próximos roteiros chegam no seu e-mail.');
    }

    public function confirmUnsubscribe(Request $request, Subscriber $subscriber): View
    {
        return view('site.unsubscribe', ['action' => $request->fullUrl(), 'done' => $subscriber->unsubscribed_at !== null]);
    }

    public function unsubscribe(Subscriber $subscriber): RedirectResponse
    {
        $subscriber->update(['unsubscribed_at' => now()]);

        return redirect($subscriber->unsubscribeUrl());
    }
}
