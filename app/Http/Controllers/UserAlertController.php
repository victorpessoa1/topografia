<?php

namespace App\Http\Controllers;

use App\Models\UserAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserAlertController extends Controller
{
    public function index(Request $request): View
    {
        $alerts = $request->user()
            ->alerts()
            ->orderByDesc('created_at')
            ->paginate(30);

        return view('alerts.index', compact('alerts'));
    }

    public function read(Request $request, UserAlert $userAlert): RedirectResponse
    {
        if ($userAlert->user_id !== $request->user()->id) {
            abort(403);
        }

        $userAlert->update(['read_at' => now()]);

        if ($userAlert->url) {
            return redirect()->to($userAlert->url);
        }

        return redirect()->route('alerts.index');
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->unreadAlerts()->update(['read_at' => now()]);

        return redirect()->route('alerts.index')->with('success', 'Alertas marcados como lidos.');
    }
}
