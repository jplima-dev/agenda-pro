<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Editar contato</h2></x-slot>
    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6"><form method="POST" action="{{ route('contacts.update', $contact) }}" enctype="multipart/form-data" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200">@csrf @method('PUT') @include('contacts._form')<button class="rounded-lg bg-indigo-600 px-5 py-2 font-semibold text-white">Atualizar contato</button></form></div>
</x-app-layout>
