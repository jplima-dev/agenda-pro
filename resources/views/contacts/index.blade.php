<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800">Minha agenda</h2>
            <div class="flex gap-2"><a href="{{ route('contacts.export.pdf') }}" class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Exportar PDF</a><a href="{{ route('contacts.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Novo contato</a></div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('contacts.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <input name="search" value="{{ $search }}" placeholder="Buscar por nome, e-mail ou telefone" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <button class="rounded-lg bg-gray-900 px-5 py-2 font-semibold text-white hover:bg-gray-700">Buscar</button>
        </form>

        @forelse ($contacts as $contact)
            @if ($loop->first)<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@endif
            <article class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-200">
                @if ($contact->photo)
                    <img src="{{ asset('storage/'.$contact->photo) }}" alt="Foto de {{ $contact->name }}" class="h-40 w-full object-cover">
                @else
                    <div class="flex h-40 items-center justify-center bg-indigo-50 text-5xl">👤</div>
                @endif
                <div class="space-y-3 p-5">
                    <div class="flex items-start justify-between gap-2"><h3 class="text-lg font-bold text-gray-900">{{ $contact->name }}</h3><span class="rounded-full bg-indigo-50 px-2 py-1 text-xs text-indigo-700">{{ $contact->type }}</span></div>
                    <p class="text-sm text-gray-600">{{ $contact->email ?: 'Sem e-mail' }}</p>
                    <p class="text-sm text-gray-600">{{ $contact->phone }}</p>
                    @if ($contact->notes)<p class="text-sm text-gray-500">{{ $contact->notes }}</p>@endif
                    <div class="flex gap-3 pt-2"><a href="{{ route('contacts.edit', $contact) }}" class="text-sm font-semibold text-indigo-600">Editar</a><form method="POST" action="{{ route('contacts.destroy', $contact) }}" onsubmit="return confirm('Excluir este contato?')">@csrf @method('DELETE')<button class="text-sm font-semibold text-red-600">Excluir</button></form></div>
                </div>
            </article>
            @if ($loop->last)</div>@endif
        @empty
            <div class="rounded-2xl bg-white p-10 text-center shadow-sm ring-1 ring-gray-200"><p class="text-gray-600">Nenhum contato encontrado.</p><a href="{{ route('contacts.create') }}" class="mt-4 inline-block font-semibold text-indigo-600">Cadastrar o primeiro contato</a></div>
        @endforelse
    </div>
</x-app-layout>
