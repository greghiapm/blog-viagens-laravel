<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.subscribers', [
            'subscribers' => Subscriber::visibleTo($request->user())->latest()->paginate(30),
            'active' => Subscriber::visibleTo($request->user())->active()->count(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Subscriber::visibleTo($request->user())->active()->orderBy('id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'inscrito_em', 'link_para_sair'], escape: '');
            foreach ($query->lazy() as $s) {
                // O apóstrofo impede que a planilha execute um e-mail que começa com fórmula.
                $email = preg_match('/^[=+\-@]/', $s->email) ? "'".$s->email : $s->email;
                fputcsv($out, [$email, $s->created_at->toDateString(), $s->unsubscribeUrl()], escape: '');
            }
            fclose($out);
        }, 'newsletter-'.today()->toDateString().'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
