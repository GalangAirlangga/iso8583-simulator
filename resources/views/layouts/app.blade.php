<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISO8583 Simulator - @yield('title', 'Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
        .bit-on { @apply bg-emerald-100 border-emerald-500; }
        .nav-link { @apply px-3 py-1.5 rounded text-sm hover:bg-slate-200 transition; }
        .nav-link.active { @apply bg-slate-900 text-white hover:bg-slate-800; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-white shadow-sm border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center gap-4">
            <span class="font-bold text-slate-900">ISO8583 <span class="text-emerald-600">Simulator</span></span>
            <a href="{{ route('simulator.index') }}" class="nav-link {{ request()->routeIs('simulator.index') || request()->routeIs('simulator.edit') ? 'active' : '' }}">Profiles</a>
            <a href="{{ route('simulator.logs') }}" class="nav-link {{ request()->routeIs('simulator.logs') ? 'active' : '' }}">Logs</a>
            <span class="ml-auto text-xs text-slate-500">
                TCP: <code class="bg-slate-100 px-1.5 py-0.5 rounded">127.0.0.1:9001</code>
            </span>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6">
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>