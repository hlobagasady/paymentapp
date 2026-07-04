@extends('layouts.app')
@section('title', 'Kategori Biaya')
@section('page-title', 'Kategori Biaya')
@section('page-subtitle', 'Kelola daftar kategori pengeluaran')

@section('header-actions')
    <a href="{{ route('expense-categories.create') }}"
       class="flex items-center gap-2 px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold rounded-xl transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Kategori
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
    @if($categories->isEmpty())
        <div class="py-16 text-center text-gray-400 text-sm">
            Belum ada kategori. <a href="{{ route('expense-categories.create') }}" class="text-primary-600 font-semibold">Tambah sekarang</a>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Nama</th>
                        <th class="px-5 py-3 text-left font-semibold text-gray-500 text-xs uppercase tracking-wider">Dipakai</th>
                        <th class="px-5 py-3 text-center font-semibold text-gray-500 text-xs uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($categories as $category)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3.5 font-semibold text-gray-800">{{ $category->name }}</td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $category->expenses_count }} pengeluaran</td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('expense-categories.edit', $category) }}"
                                       class="px-3 py-2 rounded-lg text-sm font-semibold text-primary-600 hover:bg-primary-50 transition-colors">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('expense-categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-2 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50 transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-5 py-3 border-t border-gray-100">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
