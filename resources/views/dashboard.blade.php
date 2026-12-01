<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['Total de contatos', $totalContacts, 'bg-indigo-600'], ['Pessoais', $personalContacts, 'bg-emerald-600'], ['Trabalho', $workContacts, 'bg-amber-500'], ['Outros', $otherContacts, 'bg-slate-700']] as [$label, $value, $color])
                <div class="rounded-2xl {{ $color }} p-5 text-white shadow-sm"><p class="text-sm opacity-80">{{ $label }}</p><p class="mt-2 text-3xl font-bold">{{ $value }}</p></div>
            @endforeach
        </div>
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200"><h3 class="text-lg font-bold text-gray-900">Bem-vindo à sua agenda</h3><p class="mt-2 text-gray-600">Organize seus contatos pessoais e profissionais em um só lugar.</p><a href="{{ route('contacts.create') }}" class="mt-5 inline-block rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">Adicionar contato</a></div>
        </div>
    </div>
</x-app-layout>
