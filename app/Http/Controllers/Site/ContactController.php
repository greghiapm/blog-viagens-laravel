<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150'],
            'subject' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:4000'],
        ], attributes: ['subject' => 'assunto', 'message' => 'mensagem']);

        if (! $request->filled('website')) {
            ContactMessage::create($data);
        }

        return to_route('contact')->with('status', 'Mensagem enviada. A resposta vai para o e-mail que você informou.');
    }
}
