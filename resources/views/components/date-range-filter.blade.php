@props([
    'action',
    'startDate',
    'endDate',
    'submitLabel' => 'Terapkan',
])

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-6">
    <form method="GET" action="{{ $action }}" class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
            <div class="min-w-[180px]">
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Dari</label>
                <input
                    type="date"
                    name="date_from"
                    value="{{ request('date_from', $startDate->format('Y-m-d')) }}"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('date_from') border-red-400 @enderror"
                >
                @error('date_from')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="min-w-[180px]">
                <label class="block text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1.5">Sampai</label>
                <input
                    type="date"
                    name="date_to"
                    value="{{ request('date_to', $endDate->format('Y-m-d')) }}"
                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition @error('date_to') border-red-400 @enderror"
                >
                @error('date_to')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-2 sm:pb-[1px]">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-900 hover:bg-black text-white text-sm font-semibold rounded-xl transition-colors"
                >
                    {{ $submitLabel }}
                </button>
                <a
                    href="{{ $action }}"
                    class="inline-flex items-center justify-center px-5 py-2.5 border border-gray-200 text-gray-500 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-colors"
                >
                    Reset
                </a>
            </div>
        </div>

        <div class="text-sm text-gray-400 lg:text-right">
            Periode {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
        </div>
    </form>
</div>
