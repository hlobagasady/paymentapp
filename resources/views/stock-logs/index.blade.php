@extends('layouts.app')
@section('title', 'Stock Log')
@section('page-title', 'Stock Log')
@section('page-subtitle', 'Riwayat semua perubahan stok bahan baku')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-5">
    <form method="GET" class="flex flex-col sm:flex-row gap-3">
        <select name="ingredient_id" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition">
            <option value="">Semua Bahan</option>
            @foreach($ingredients as $ingredient)
                <option value="{{ $ingredient->id }}" @selected((string) request('ingredient_id') === (string) $ingredient->id)>{{ $ingredient->name }}</option>
            @endforeach
        </select>
        <select name="type" class="border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-primary-500 outline-none transition">
            <option value="">Semua Tipe</option>
            <option value="in" @selected(request('type') === 'in')>IN</option>
            <option value="out" @selected(request('type') === 'out')>OUT</option>
            <option value="adjustment" @selected(request('type') === 'adjustment')>Adjustment</option>
        </select>
        <button type="submit" class="px-5 py-2.5 bg-gray-800 hover:bg-gray-900 text-white text-sm font-semibold rounded-xl transition-colors">Filter</button>
        <a href="{{ route('stock-logs.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-500 text-sm font-semibold rounded-xl hover:bg-gray-50 transition-colors text-center">Reset</a>
    </form>
</div>

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    @if($logs->isEmpty())
        <div class="py-16 text-center text-gray-400 text-sm">Belum ada stock log.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Waktu</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Bahan</th>
                        <th class="px-5 py-3 text-center font-semibold text-gray-500 text-xs uppercase tracking-wider">Tipe</th>
                        <th class="px-5 py-3 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Perubahan</th>
                        <th class="px-5 py-3 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Sebelum</th>
                        <th class="px-5 py-3 text-right font-semibold text-gray-500 text-xs uppercase tracking-wider">Sesudah</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3.5 text-gray-600">{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-gray-800">{{ $log->ingredient?->name }}</p>
                                <p class="text-xs text-gray-400">{{ $log->ingredient?->unit }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $log->type === 'out' ? 'bg-red-50 text-red-700' : ($log->type === 'in' ? 'bg-primary-50 text-primary-700' : 'bg-amber-50 text-amber-700') }}">
                                    {{ strtoupper($log->type) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-bold {{ $log->quantity_change >= 0 ? 'text-primary-700' : 'text-red-600' }}">
                                {{ $log->quantity_change >= 0 ? '+' : '' }}{{ rtrim(rtrim(number_format($log->quantity_change, 2, ',', '.'), '0'), ',') }}
                            </td>
                            <td class="px-5 py-3.5 text-right text-gray-600">{{ rtrim(rtrim(number_format($log->quantity_before, 2, ',', '.'), '0'), ',') }}</td>
                            <td class="px-5 py-3.5 text-right text-gray-800 font-semibold">{{ rtrim(rtrim(number_format($log->quantity_after, 2, ',', '.'), '0'), ',') }}</td>
                            <td class="px-5 py-3.5 text-gray-500">{{ $log->notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
