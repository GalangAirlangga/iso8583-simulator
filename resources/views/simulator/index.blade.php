@extends('layouts.app')

@section('title', 'Profiles')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Simulator Profiles</h1>
</div>

<div class="grid md:grid-cols-3 gap-6">
    {{-- Create new profile --}}
    <div class="md:col-span-1">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <h2 class="font-semibold text-slate-900 mb-4">Buat Profile Baru</h2>
            <form method="POST" action="{{ route('simulator.create') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nama Profile</label>
                    <input type="text" name="name" required placeholder="mis: Bank SIM 1"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Mode Respons</label>
                    <select name="mode"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 outline-none">
                        <option value="echo">Echo (balikin semua field request)</option>
                        <option value="custom">Custom (cuma field yang di-set)</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Response MTI</label>
                        <input type="text" name="response_mti" value="0210" maxlength="4"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Response Code</label>
                        <input type="text" name="response_code" value="00" maxlength="2"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
                <button type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-lg px-4 py-2.5 text-sm transition">
                    + Buat Profile
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-200">
                <h3 class="text-xs font-semibold text-slate-500 uppercase mb-2">Test Parse Manual</h3>
                <form id="testForm" class="space-y-2">
                    @csrf
                    <textarea id="testRaw" rows="3" placeholder="Tempel raw ISO8583..."
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs font-mono outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                    <button type="button" onclick="testParse()"
                        class="w-full bg-slate-800 hover:bg-slate-700 text-white text-xs font-medium rounded-lg px-3 py-2">
                        Parse &amp; Inspect
                    </button>
                </form>
                <pre id="testResult" class="mt-3 text-[10px] text-slate-700 bg-slate-50 border border-slate-200 rounded-lg p-3 max-h-48 overflow-auto hidden"></pre>
            </div>
        </div>
    </div>

    {{-- Profile list --}}
    <div class="md:col-span-2">
        @if ($profiles->isEmpty())
            <div class="bg-white rounded-xl border border-dashed border-slate-300 p-10 text-center text-slate-500">
                Belum ada profile. Buat satu untuk mulai.
            </div>
        @else
            <div class="space-y-4">
                @foreach ($profiles as $profile)
                    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <a href="{{ route('simulator.edit', $profile->id) }}" class="text-lg font-semibold text-slate-900 hover:text-emerald-700">{{ $profile->name }}</a>
                                <div class="text-xs text-slate-500 mt-1 space-x-3">
                                    <span class="inline-flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $profile->active ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                        {{ $profile->active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <span class="px-1.5 py-0.5 bg-slate-100 rounded text-[10px] uppercase font-semibold">{{ $profile->mode }}</span>
                                    </span>
                                    <span>MTI resp: <code class="bg-slate-100 px-1 rounded">{{ $profile->response_mti }}</code></span>
                                    <span>RC: <code class="bg-slate-100 px-1 rounded">{{ $profile->response_code }}</code></span>
                                    <span>{{ $profile->fields_count }} field aktif</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('simulator.edit', $profile->id) }}"
                                    class="px-3 py-1.5 bg-slate-800 hover:bg-slate-700 text-white text-xs rounded-lg">Edit Bits</a>
                                <form method="POST" action="{{ route('simulator.toggle', $profile->id) }}">
                                    @csrf
                                    <button class="px-3 py-1.5 border border-slate-300 hover:bg-slate-50 text-xs rounded-lg">
                                        {{ $profile->active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('simulator.destroy', $profile->id) }}" onsubmit="return confirm('Hapus profile ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs rounded-lg">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<script>
async function testParse() {
    const raw = document.getElementById('testRaw').value.trim();
    const result = document.getElementById('testResult');
    if (!raw) return;
    result.classList.remove('hidden');
    result.textContent = 'Parsing...';
    try {
        const res = await fetch('{{ route('simulator.test') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
            },
            body: JSON.stringify({ raw })
        });
        const data = await res.json();
        result.textContent = JSON.stringify(data.ok ? data.parsed : { error: data.error }, null, 2);
    } catch (e) {
        result.textContent = 'Error: ' + e.message;
    }
}
</script>
@endsection