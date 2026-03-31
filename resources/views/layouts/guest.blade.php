<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SmartBiz Manager')</title>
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
    <script>
        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="min-h-screen font-sans flex bg-nude-warm dark:bg-gray-900 transition-colors duration-200 text-gray-800 dark:text-gray-200">

    {{-- ── Left brand panel ── --}}
    <div class="hidden lg:flex lg:w-5/12 xl:w-[45%] bg-vert-profond flex-col justify-between p-12 relative overflow-hidden">

        {{-- Decorative blobs --}}
        <div class="absolute -top-24 -left-24 w-72 h-72 rounded-full bg-vert-succes opacity-20 pointer-events-none"></div>
        <div class="absolute top-1/2 -right-16 w-56 h-56 rounded-full bg-vert-doux opacity-15 pointer-events-none"></div>
        <div class="absolute -bottom-20 left-10 w-80 h-80 rounded-full bg-vert-succes opacity-10 pointer-events-none"></div>

        {{-- Logo --}}
        <div class="relative z-10 flex items-center gap-3">
            <img src="/logo.png" alt="SmartBiz Manager" class="w-14 h-14 object-contain">
            <span class="text-white text-2xl font-bold tracking-tight">SmartBiz Manager</span>
        </div>

        {{-- Main copy --}}
        <div class="relative z-10 space-y-8">
            <div>
                <h1 class="text-white text-4xl xl:text-5xl font-extrabold leading-tight mb-4">
                    Automatisez vos relances.<br>
                    <span class="text-vert-doux">Encaissez plus vite.</span>
                </h1>
                <p class="text-white/60 text-lg leading-relaxed">
                    Importez vos devis et factures, SmartBiz Manager extrait les données et envoie les relances au bon moment.
                </p>
            </div>

            <div class="space-y-4">
                @foreach ([
                    'Extraction automatique par OCR',
                    'Relances email planifiées intelligemment',
                    'Tableau de bord de suivi en temps réel',
                ] as $feature)
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-6 h-6 rounded-full bg-vert-succes/30 border border-vert-succes/50 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-vert-doux" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"/>
                        </svg>
                    </div>
                    <span class="text-white/75 text-sm">{{ $feature }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Footer --}}
        <div class="relative z-10">
            <p class="text-white/30 text-xs">© {{ date('Y') }} SmartBiz Manager · Tous droits réservés</p>
        </div>
    </div>

    {{-- ── Right form panel ── --}}
    <div class="w-full lg:w-7/12 xl:w-[55%] flex items-center justify-center p-6 sm:p-10 lg:p-16">
        <div class="w-full max-w-md">

            {{-- Mobile logo --}}
            <div class="flex lg:hidden items-center gap-2 mb-10">
                <img src="/logo.png" alt="SmartBiz Manager" class="w-11 h-11 object-contain">
                <span class="text-vert-profond dark:text-vert-succes text-xl font-bold transition-colors">SmartBiz Manager</span>
            </div>

            @yield('content')
        </div>
    </div>

</body>
</html>
