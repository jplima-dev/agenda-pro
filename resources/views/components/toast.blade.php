<div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3500)" class="fixed right-5 top-5 z-50 max-w-sm rounded-xl bg-gray-900 px-5 py-4 text-sm font-medium text-white shadow-xl">
    <div class="flex items-start gap-3"><span class="text-emerald-400">✓</span><p>{{ $slot }}</p><button type="button" @click="show = false" class="text-gray-400 hover:text-white">×</button></div>
</div>
