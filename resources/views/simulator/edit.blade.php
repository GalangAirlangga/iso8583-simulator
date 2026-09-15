@extends('layouts.app')

@section('title', 'Edit ' . $profile->name)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <a href="{{ route('simulator.index') }}" class="text-sm text-slate-500 hover:text-slate-800">← Kembali</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $profile->name }}</h1>
        <div class="text-xs text-slate-500 mt-1">
            Mode: <span class="uppercase font-semibold px-1.5 py-0.5 bg-slate-100 rounded">{{ $profile->mode }}</span>
            &middot; Status: {{ $profile->active ? 'Aktif' : 'Nonaktif' }}
        </div>
    </div>
    <div class="text-right">
        <div class="text-xs text-slate-500">Server</div>
        <code class="text-sm bg-slate-200 px-2 py-1 rounded">php artisan simulator:serve --profile={{ $profile->id }}</code>
    </div>
</div>

<form method="POST" action="{{ route('simulator.update', $profile->id) }}">
    @csrf

    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm mb-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Mode Respons</label>
                <select name="mode"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="echo" {{ $profile->mode === 'echo' ? 'selected' : '' }}>Echo (balikin field request)</option>
                    <option value="custom" {{ $profile->mode === 'custom' ? 'selected' : '' }}>Custom (field yang di-set saja)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Response MTI</label>
                <input type="text" name="response_mti" value="{{ $profile->response_mti }}" maxlength="4"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Response Code (Bit 39)</label>
                <input type="text" name="response_code" value="{{ $profile->response_code }}" maxlength="2"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <button type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-lg px-4 py-2.5 text-sm transition">
                    💾 Simpan
                </button>
            </div>
        </div>
    </div>

    {{-- Bit grid --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <h2 class="font-semibold text-slate-900">Field Grid <span class="text-xs text-slate-400 font-normal">(2-128)</span></h2>
            <div class="flex gap-2 text-xs">
                <button type="button" onclick="toggleAll(true)" class="px-3 py-1.5 bg-emerald-100 text-emerald-800 rounded-lg hover:bg-emerald-200">Aktifkan semua</button>
                <button type="button" onclick="toggleAll(false)" class="px-3 py-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200">Nonaktifkan semua</button>
            </div>
        </div>
        <p class="text-xs text-slate-400 mb-4">Centang bit yang mau masuk di respons. Nilai kosong = bit tidak dikirim.</p>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
            @for ($bit = 2; $bit <= 128; $bit++)
                @php
                    $existing = $profile->fields->firstWhere('bit', $bit);
                    $isEnabled = $existing?->enabled ?? false;
                    $value = $existing?->value ?? '';
                    $name = $fieldNames[$bit] ?? 'Field ' . $bit;
                @endphp
                <div class="border {{ $isEnabled ? 'border-emerald-400 bg-emerald-50' : 'border-slate-200 bg-slate-50' }} rounded-lg p-2 bit-card">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="checkbox"
                                name="bits[{{ $bit }}][enabled]"
                                {{ $isEnabled ? 'checked' : '' }}
                                class="bit-toggle accent-emerald-600 w-4 h-4"
                                onchange="this.closest('.bit-card').classList.toggle('!bg-emerald-50')">
                            <span class="font-mono font-bold text-sm {{ $isEnabled ? 'text-emerald-700' : 'text-slate-600' }}">Bit {{ $bit }}</span>
                        </label>
                        <span class="text-[9px] text-slate-400 truncate max-w-[80px] text-right" title="{{ $name }}">{{ $name }}</span>
                    </div>
                    <input type="text"
                        name="bits[{{ $bit }}][value]"
                        value="{{ $value }}"
                        placeholder="value..."
                        class="w-full border {{ $isEnabled ? 'border-emerald-300' : 'border-slate-200' }} rounded px-2 py-1.5 text-xs font-mono outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            @endfor
        </div>
    </div>
</form>

<script>
function toggleAll(checked) {
    document.querySelectorAll('.bit-toggle').forEach(cb => {
        cb.checked = checked;
        cb.closest('.bit-card').classList.toggle('!bg-emerald-50', checked);
    });
}
</script>
@endsection