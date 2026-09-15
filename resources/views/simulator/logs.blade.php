@extends('layouts.app')

@section('title', 'Logs')

@section('content')
<h1 class="text-2xl font-bold text-slate-900 mb-6">Simulator Logs <span class="text-sm font-normal text-slate-400">(100 terakhir)</span></h1>

@if ($logs->isEmpty())
    <div class="bg-white rounded-xl border border-dashed border-slate-300 p-10 text-center text-slate-500">
        Belum ada log. Jalankan server lalu kirim request.
    </div>
@else
    <div class="space-y-3">
        @foreach ($logs as $log)
            <div class="bg-white rounded-xl border {{ $log->status === 'ok' ? 'border-slate-200' : 'border-red-300' }} p-4 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <span class="text-xs px-2 py-0.5 rounded-full {{ $log->status === 'ok' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                            {{ strtoupper($log->status) }}
                        </span>
                        <span class="font-mono text-sm font-semibold">{{ $log->mti ?? '-' }}</span>
                        <span class="text-xs text-slate-400">{{ $log->client_addr }}</span>
                    </div>
                    <span class="text-xs text-slate-400">{{ $log->created_at->format('d/m H:i:s') }}</span>
                </div>

                @if ($log->error)
                    <div class="text-xs text-red-700 bg-red-50 border border-red-200 rounded-lg p-2 mb-2 font-mono">
                        {{ $log->error }}
                    </div>
                @endif

                <details class="text-xs">
                    <summary class="cursor-pointer text-slate-500 hover:text-slate-800 font-medium">Detail raw message</summary>
                    <div class="grid md:grid-cols-2 gap-3 mt-2">
                        <div>
                            <div class="text-[10px] uppercase text-slate-400 mb-1">Request</div>
                            <pre class="bg-slate-50 border border-slate-200 rounded-lg p-2 overflow-x-auto text-[10px]">{{ $log->request_raw }}</pre>
                            @if ($log->request_parsed)
                                <details class="mt-1">
                                    <summary class="cursor-pointer text-slate-400">parsed JSON</summary>
                                    <pre class="bg-slate-50 border border-slate-200 rounded-lg p-2 overflow-x-auto text-[10px]">{{ json_encode($log->request_parsed, JSON_PRETTY_PRINT) }}</pre>
                                </details>
                            @endif
                        </div>
                        <div>
                            <div class="text-[10px] uppercase text-slate-400 mb-1">Response</div>
                            <pre class="bg-emerald-50 border border-emerald-200 rounded-lg p-2 overflow-x-auto text-[10px]">{{ $log->response_raw }}</pre>
                            @if ($log->response_parsed)
                                <details class="mt-1">
                                    <summary class="cursor-pointer text-slate-400">parsed JSON</summary>
                                    <pre class="bg-emerald-50 border border-emerald-200 rounded-lg p-2 overflow-x-auto text-[10px]">{{ json_encode($log->response_parsed, JSON_PRETTY_PRINT) }}</pre>
                                </details>
                            @endif
                        </div>
                    </div>
                </details>
            </div>
        @endforeach
    </div>
@endif
@endsection