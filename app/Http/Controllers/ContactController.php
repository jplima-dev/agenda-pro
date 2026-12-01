<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search'));

        $contacts = $request->user()->contacts()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('contacts.index', compact('contacts', 'search'));
    }

    public function create(): View
    {
        return view('contacts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'type' => ['required', 'string', 'max:40'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('contacts', 'public');
        }

        $request->user()->contacts()->create($data);

        return to_route('contacts.index')->with('success', 'Contato cadastrado com sucesso!');
    }

    public function edit(Contact $contact): View
    {
        abort_unless($contact->user_id === auth()->id(), 403);

        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact): RedirectResponse
    {
        abort_unless($contact->user_id === auth()->id(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'type' => ['required', 'string', 'max:40'],
            'notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('contacts', 'public');
        }

        $contact->update($data);

        return to_route('contacts.index')->with('success', 'Contato atualizado com sucesso!');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        abort_unless($contact->user_id === auth()->id(), 403);
        $contact->delete();

        return to_route('contacts.index')->with('success', 'Contato excluído com sucesso!');
    }

    public function exportPdf()
    {
        $contacts = auth()->user()->contacts()->orderBy('name')->get();

        return Pdf::loadView('contacts.pdf', compact('contacts'))
            ->setPaper('a4')
            ->download('minha-agenda.pdf');
    }
}
