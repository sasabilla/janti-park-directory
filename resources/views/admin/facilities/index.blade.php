@extends('layouts.app')

@section('title', 'Kelola Fasilitas — Admin Janti Park')

@section('content')
<div class="min-h-screen bg-slate-100">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <div>
                <h1 class="text-lg font-bold text-slate-900">Panel Pengelola Janti Park</h1>
                <p class="text-xs text-slate-500">Kelola direktori fasilitas dan posisi pin pada denah</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('directory.index') }}"
                   class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Lihat Denah Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl p-4 sm:p-6">
        @if(session('status'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.facilities.index') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama fasilitas..."
                    class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm sm:w-64 focus:border-sky-500 focus:outline-none">
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-700">
                    Cari
                </button>
            </form>

            <a href="{{ route('admin.facilities.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-sky-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-sky-700">
                + Tambah Fasilitas Baru
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Fasilitas</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Zona</th>
                            <th class="px-4 py-3">Koordinat (X, Y)</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($facilities as $facility)
                            <tr class="hover:bg-slate-50/60">
                                <td class="px-4 py-3 font-semibold text-slate-900">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-white shadow-sm"
                                              style="background-color: {{ $facility->category->color_hex }}">
                                            <span data-facility-icon="{{ $facility->icon ?? 'map-pin' }}" data-icon-class="h-4 w-4 text-white"></span>
                                        </span>
                                        <span>{{ $facility->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium"
                                        style="background-color: {{ $facility->category->color_hex }}1A; color: {{ $facility->category->color_hex }}">
                                        <span class="h-2 w-2 rounded-full" style="background-color: {{ $facility->category->color_hex }}"></span>
                                        {{ $facility->category->name }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">{{ $facility->zone->name }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-600">
                                    {{ number_format($facility->coord_x, 2) }}%, {{ number_format($facility->coord_y, 2) }}%
                                </td>
                                <td class="px-4 py-3">
                                    @if($facility->is_active)
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Aktif</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.facilities.edit', $facility) }}"
                                           class="rounded-lg border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}"
                                              onsubmit="return confirm('Hapus fasilitas {{ $facility->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-semibold text-rose-600 hover:bg-rose-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data fasilitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $facilities->links() }}
        </div>
    </main>
</div>
@endsection
