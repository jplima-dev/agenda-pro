<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $contacts = $user->contacts();

        return view('dashboard', [
            'totalContacts' => $contacts->count(),
            'personalContacts' => (clone $contacts)->where('type', 'Pessoal')->count(),
            'workContacts' => (clone $contacts)->where('type', 'Trabalho')->count(),
            'otherContacts' => (clone $contacts)->whereNotIn('type', ['Pessoal', 'Trabalho'])->count(),
        ]);
    }
}
