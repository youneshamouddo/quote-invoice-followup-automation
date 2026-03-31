<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tableau de bord') · SmartBiz Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'nude-warm':   '#F5EFE7',
                        'vert-doux':   '#66B798',
                        'beige':       '#F3E7D8',
                        'vert-succes': '#27AE60',
                        'vert-profond':'#1F7A56',
                        'sable':       '#DFD1BF',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @stack('styles')
    <script>
        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }
    </script>
</head>
<body class="min-h-screen font-sans bg-nude-warm dark:bg-gray-900 flex transition-colors duration-200 text-gray-800 dark:text-gray-200">

    {{-- ── Sidebar ── --}}
    <aside class="fixed top-0 left-0 h-full w-64 bg-vert-profond flex flex-col z-40 overflow-hidden">

        {{-- Decorative blob --}}
        <div class="absolute -top-10 -right-10 w-40 h-40 rounded-full bg-vert-succes opacity-10 pointer-events-none"></div>

        {{-- Logo --}}
        <div class="relative z-10 flex items-center gap-3 px-6 py-6 border-b border-white/10">
            <img src="/logo.png" alt="SmartBiz Manager" class="w-12 h-12 object-contain flex-shrink-0">
            <span class="text-white font-bold text-lg tracking-tight">SmartBiz Manager</span>
        </div>

        {{-- Navigation --}}
        <nav class="relative z-10 flex-1 px-4 py-6 space-y-1 overflow-y-auto">

            @php
                $navItems = [
                    ['route' => 'company.dashboard', 'label' => 'Tableau de bord', 'icon' => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>'],
                    ['route' => 'company.quotes.index', 'label' => 'Devis', 'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>'],
                    ['route' => 'company.invoices.index', 'label' => 'Factures', 'icon' => '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>'],
                    ['route' => 'company.settings', 'label' => 'Paramètres', 'icon' => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>'],
                ];
            @endphp

            @foreach ($navItems as $item)
                @php
                    $isActive = $item['route'] !== '#' && request()->routeIs(
                        $item['route'],
                        // Also highlight parent nav item for child routes
                        str_replace('.index', '.*', $item['route'])
                    );
                    $isSoon   = $item['route'] === '#';
                @endphp
                <a href="{{ $item['route'] !== '#' ? route($item['route']) : '#' }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium transition-all duration-150
                          {{ $isActive
                              ? 'bg-white/15 text-white'
                              : 'text-white/60 hover:bg-white/10 hover:text-white/90' }}
                          {{ $isSoon ? 'cursor-not-allowed opacity-50' : '' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5 flex-shrink-0" style="width:18px;height:18px"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round">
                        {!! $item['icon'] !!}
                    </svg>
                    <span>{{ $item['label'] }}</span>
                    @if ($isSoon)
                        <span class="ml-auto text-[10px] bg-white/10 text-white/40 px-1.5 py-0.5 rounded-md font-normal">bientôt</span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- User info & logout --}}
        <div class="relative z-10 px-4 py-5 border-t border-white/10">
            <div class="flex items-center gap-3 mb-3">
                @if (auth()->user()->logo)
                    <img src="{{ Storage::url(auth()->user()->logo) }}"
                         class="w-9 h-9 rounded-full object-cover flex-shrink-0" alt="">
                @else
                    <div class="w-9 h-9 rounded-full bg-vert-succes/40 flex items-center justify-center flex-shrink-0">
                        <span class="text-white text-sm font-semibold">
                            {{ strtoupper(substr(auth()->user()->display_name, 0, 1)) }}
                        </span>
                    </div>
                @endif
                <div class="min-w-0">
                    <p class="text-white text-sm font-medium truncate">{{ auth()->user()->display_name }}</p>
                    <p class="text-white/40 text-xs truncate">{{ auth()->user()->niche }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('company.logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-4 py-2.5 rounded-xl text-white/60 hover:bg-white/10 hover:text-white/90 text-sm font-medium transition-all duration-150">
                    <svg xmlns="http://www.w3.org/2000/svg" class="flex-shrink-0" style="width:16px;height:16px"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main content ── --}}
    <div class="ml-64 flex-1 flex flex-col min-h-screen">

        {{-- Top bar --}}
        <header class="bg-white/60 dark:bg-gray-800/80 backdrop-blur border-b border-sable/60 dark:border-gray-700 px-8 py-4 flex items-center justify-between sticky top-0 z-30 transition-colors duration-200">
            <div>
                <h1 class="text-gray-800 dark:text-gray-100 font-semibold text-lg transition-colors">@yield('page-title', 'Tableau de bord')</h1>
                <p class="text-gray-400 dark:text-gray-400 text-xs mt-0.5 transition-colors">@yield('page-subtitle', '')</p>
            </div>
            <div class="flex items-center gap-4">
                {{-- Theme Toggle Button --}}
                <button onclick="toggleTheme()" type="button" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 p-2 rounded-lg transition-colors focus:outline-none">
                    {{-- Sun Icon (shown in dark mode) --}}
                    <svg class="hidden dark:block w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    {{-- Moon Icon (shown in light mode) --}}
                    <svg class="block dark:hidden w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>
                <div class="flex items-center gap-3">
                    <span class="text-xs text-gray-500 dark:text-gray-400 transition-colors">{{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span>
                    <div class="w-8 h-8 rounded-full bg-vert-succes/20 flex items-center justify-center">
                        <span class="text-vert-profond dark:text-vert-succes text-xs font-semibold transition-colors">
                            {{ strtoupper(substr(auth()->user()->display_name, 0, 1)) }}
                        </span>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="flex-1 p-8 transition-colors">
            @yield('content')
        </main>

    </div>

</body>
</html>
