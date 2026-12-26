<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.messages', [
            'messages' => ContactMessage::visibleTo($request->user())->orderByRaw('read_at is not null')->latest()->paginate(20),
        ]);
    }

    public function update(ContactMessage $message): RedirectResponse
    {
        $message->forceFill(['read_at' => $message->read_at ? null : now()])->save();

        return back()->with('status', $message->read_at ? 'Mensagem marcada como lida.' : 'Mensagem marcada como não lida.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('status', 'Mensagem excluída.');
    }
}
