@extends('layouts.app')

@section('title', ($facility->exists ? 'Edit' : 'Tambah') . ' Fasilitas — Admin Janti Park')

@section('content')
<div class="min-h-screen bg-slate-100 p-4 sm:p-6">
    <div class="mx-auto max-w-5xl">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900">
                    {{ $facility->exists ? 'Edit Fasilitas: ' . $facility->name : 'Tambah Fasilitas Baru' }}
                </h1>
                <p class="text-xs text-slate-500">Klik langsung pada gambar denah di sebelah kanan untuk menentukan posisi pin.</p>
            </div>
            <a href="{{ route('admin.facilities.index') }}"
               class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                &larr; Kembali
            </a>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-700">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
              class="grid gap-6 lg:grid-cols-12">
            @csrf
            @if($facility->exists)
                @method('PUT')
            @endif

            <!-- Form Fields -->
            <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-5">
                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Nama Fasilitas</label>
                    <input type="text" name="name" value="{{ old('name', $facility->name) }}" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Ikon Denah</label>
                        <div class="flex items-center gap-2.5">
                            <span id="icon-preview-box" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-600 text-white shadow-sm">
                                <span data-facility-icon="{{ old('icon', $facility->icon ?? 'map-pin') }}" data-icon-class="h-5 w-5 text-white"></span>
                            </span>
                            <select id="icon-select" name="icon" required
                                class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
                                @foreach($icons as $key => $label)
                                    <option value="{{ $key }}" @selected(old('icon', $facility->icon ?? 'map-pin') === $key)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Kategori</label>
                        <select name="category_id" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $facility->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Zona</label>
                        <select name="zone_id" required
                            class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
                            @foreach($zones as $zone)
                                <option value="{{ $zone->id }}" @selected(old('zone_id', $facility->zone_id) == $zone->id)>
                                    {{ $zone->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" required
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">{{ old('description', $facility->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Koordinat X (%)</label>
                        <input type="number" step="0.01" min="0" max="100" id="coord_x" name="coord_x"
                            value="{{ old('coord_x', $facility->coord_x) }}" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-slate-700">Koordinat Y (%)</label>
                        <input type="number" step="0.01" min="0" max="100" id="coord_y" name="coord_y"
                            value="{{ old('coord_y', $facility->coord_y) }}" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 font-mono text-sm">
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Jam Operasional</label>
                    <input type="text" name="open_hours" value="{{ old('open_hours', $facility->open_hours ?? '08.00 - 16.00 WIB') }}"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>

                <div>
                    <label class="mb-1 block text-xs font-semibold text-slate-700">Kata Kunci Pencarian (pisahkan koma)</label>
                    <input type="text" name="tags" value="{{ old('tags', $facility->tags) }}"
                        placeholder="kolam, anak, air"
                        class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
                </div>

                <div class="flex items-center gap-6 pt-1">
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                        <input type="checkbox" name="is_accessible" value="1"
                            @checked(old('is_accessible', $facility->is_accessible))
                            class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                        Ramah Kursi Roda
                    </label>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                        <input type="checkbox" name="is_active" value="1"
                            @checked(old('is_active', $facility->is_active))
                            class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                        Tampilkan di Denah
                    </label>
                </div>

                <button type="submit"
                    class="w-full rounded-xl bg-sky-600 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-700">
                    {{ $facility->exists ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
                </button>
            </div>

            <!-- Interactive Coordinate Picker -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-7">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-800">Map Coordinate Picker</h2>
                    <span class="rounded-full bg-sky-50 px-2.5 py-0.5 text-xs font-medium text-sky-700">
                        Klik titik di peta untuk memindah pin
                    </span>
                </div>

                <div id="picker-container" class="relative cursor-crosshair overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                    <img src="{{ asset('images/denah-janti-park-realistis.jpg') }}"
                         alt="Picker Denah Realistis Janti Park"
                         draggable="false"
                         class="block h-auto w-full select-none">

                    <div id="picker-pin"
                         style="left: {{ old('coord_x', $facility->coord_x) }}%; top: {{ old('coord_y', $facility->coord_y) }}%;"
                         class="pointer-events-none absolute -translate-x-1/2 -translate-y-full">
                        <span id="picker-pin-badge" class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-white bg-rose-600 text-white shadow-lg ring-4 ring-rose-500/30">
                            <span data-facility-icon="{{ old('icon', $facility->icon ?? 'map-pin') }}" data-icon-class="h-4 w-4 text-white"></span>
                        </span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.getElementById('picker-container');
        const pin = document.getElementById('picker-pin');
        const inputX = document.getElementById('coord_x');
        const inputY = document.getElementById('coord_y');
        const iconSelect = document.getElementById('icon-select');
        const iconPreviewBox = document.getElementById('icon-preview-box');
        const pickerPinBadge = document.getElementById('picker-pin-badge');

        function syncIconPreview() {
            if (!iconSelect || !window.getFacilityIconSvg) return;
            const key = iconSelect.value || 'map-pin';
            if (iconPreviewBox) iconPreviewBox.innerHTML = window.getFacilityIconSvg(key, 'h-5 w-5 text-white');
            if (pickerPinBadge) pickerPinBadge.innerHTML = window.getFacilityIconSvg(key, 'h-4 w-4 text-white');
        }

        iconSelect?.addEventListener('change', syncIconPreview);

        function updatePin(x, y) {
            const clampedX = Math.max(0, Math.min(100, x)).toFixed(2);
            const clampedY = Math.max(0, Math.min(100, y)).toFixed(2);
            inputX.value = clampedX;
            inputY.value = clampedY;
            pin.style.left = `${clampedX}%`;
            pin.style.top = `${clampedY}%`;
        }

        container.addEventListener('click', (e) => {
            const rect = container.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            updatePin(x, y);
        });

        inputX.addEventListener('input', () => updatePin(parseFloat(inputX.value || 0), parseFloat(inputY.value || 0)));
        inputY.addEventListener('input', () => updatePin(parseFloat(inputX.value || 0), parseFloat(inputY.value || 0)));
    });
</script>
@endpush
