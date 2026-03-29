@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Bienvenue, ' . auth()->user()->display_name)

@section('content')

{{-- Welcome banner — only on first visit --}}
@if ($totalDocuments === 0)
<div class="bg-gradient-to-r from-vert-profond to-vert-succes rounded-2xl p-6 mb-8 flex items-center justify-between overflow-hidden relative">
    <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-white opacity-5"></div>
    <div class="absolute right-20 -bottom-8 w-28 h-28 rounded-full bg-white opacity-5"></div>
    <div class="relative z-10">
        <h2 class="text-white text-xl font-bold mb-1">Bienvenue sur SmartBiz Manager 👋</h2>
        <p class="text-white/70 text-sm max-w-md">Commencez par importer votre premier document. SmartBiz Manager s'occupe du reste.</p>
    </div>

    {{-- Document type dropdown --}}
    <div class="relative z-10 hidden sm:block" id="import-dropdown-wrapper">
        <button onclick="toggleImportMenu()"
                class="bg-white text-vert-profond font-semibold text-sm px-5 py-2.5 rounded-xl
                       hover:bg-nude-warm transition-all duration-150 shadow-sm active:scale-95 flex items-center gap-2">
            Importer un document
            <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 12 15 18 9"/>
            </svg>
        </button>
        <div id="import-menu"
             class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden z-50">
            <a href="{{ route('company.quotes.create') }}"
               class="flex items-center gap-3 px-4 py-3 text-sm text-gray-700 hover:bg-nude-warm transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-profond" style="width:16px;height:16px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                Devis
            </a>
            <div class="flex items-center gap-3 px-4 py-3 text-sm text-gray-300 cursor-not-allowed border-t border-gray-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-gray-300" style="width:16px;height:16px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <line x1="2" y1="10" x2="22" y2="10"/>
                </svg>
                Facture
                <span class="ml-auto text-[10px] bg-gray-100 text-gray-400 px-1.5 py-0.5 rounded-md">bientôt</span>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleImportMenu() {
        const menu = document.getElementById('import-menu');
        menu.classList.toggle('hidden');
    }
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('import-dropdown-wrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            document.getElementById('import-menu').classList.add('hidden');
        }
    });
</script>
@endif

{{-- Stats cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    @php
        $stats = [
            [
                'label' => 'Devis en attente',
                'value' => $quotesEnAttente,
                'color' => 'vert-doux',
                'bg'    => 'bg-vert-doux/10',
                'icon'  => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
            ],
            [
                'label' => 'Relancés',
                'value' => $quotesRelances,
                'color' => 'vert-profond',
                'bg'    => 'bg-vert-profond/10',
                'icon'  => '<path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>',
            ],
            [
                'label' => 'Acceptés',
                'value' => $quotesAcceptes,
                'color' => 'vert-succes',
                'bg'    => 'bg-vert-succes/10',
                'icon'  => '<polyline points="20 6 9 17 4 12"/>',
            ],
            [
                'label' => 'Sans suite / Refusés',
                'value' => $quotesSansSuite,
                'color' => 'sable',
                'bg'    => 'bg-sable/40',
                'icon'  => '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>',
            ],
        ];
    @endphp

    @foreach ($stats as $stat)
        <div class="bg-white rounded-2xl p-6 shadow-sm shadow-gray-100/80 border border-gray-50 hover:shadow-md transition-shadow duration-200">
            <div class="flex items-start justify-between mb-4">
                <div class="{{ $stat['bg'] }} w-11 h-11 rounded-xl flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px"
                         class="text-{{ $stat['color'] }}"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round">
                        {!! $stat['icon'] !!}
                    </svg>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900 mb-1">{{ $stat['value'] }}</p>
            <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
        </div>
    @endforeach

</div>

{{-- AI Context / Description --}}
<div class="bg-white rounded-2xl border border-gray-50 shadow-sm shadow-gray-100/80 p-6 mb-6">
    <div class="flex items-start gap-4 mb-4">
        <div class="w-10 h-10 bg-vert-doux/15 rounded-xl flex items-center justify-center flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-profond" style="width:18px;height:18px"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
            </svg>
        </div>
        <div>
            <h3 class="font-semibold text-gray-900 text-sm">Contexte entreprise</h3>
            <p class="text-gray-400 text-xs mt-0.5">Utilisé par l'IA pour personnaliser vos messages de relance.</p>
        </div>
        @if (auth()->user()->description)
            <span class="ml-auto flex-shrink-0 text-xs bg-vert-succes/10 text-vert-profond px-2.5 py-1 rounded-full border border-vert-succes/20 font-medium">
                Configuré
            </span>
        @else
            <span class="ml-auto flex-shrink-0 text-xs bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full border border-amber-200 font-medium">
                Non renseigné
            </span>
        @endif
    </div>

    @if (session('description_saved'))
        <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-4">
            Contexte enregistré avec succès.
        </div>
    @endif

    <form method="POST" action="{{ route('company.description.update') }}">
        @csrf
        @method('PATCH')
        <textarea name="description" rows="4"
                  class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm
                         placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux
                         transition-all resize-none mb-3"
                  placeholder="Décrivez votre activité, vos clients types, votre ton de communication... Ex : Agence de communication B2B, clients PME, ton professionnel mais accessible.">{{ auth()->user()->description }}</textarea>
        @error('description')
            <p class="text-red-500 text-xs mb-3">{{ $message }}</p>
        @enderror
        <button type="submit"
                class="bg-vert-profond hover:bg-vert-succes text-white font-medium text-sm px-5 py-2.5 rounded-xl
                       transition-all duration-150 active:scale-95">
            Enregistrer
        </button>
    </form>
</div>

{{-- Empty state --}}
<div class="bg-white rounded-2xl border border-gray-50 shadow-sm shadow-gray-100/80 p-12 text-center">
    <div class="w-16 h-16 bg-nude-warm rounded-2xl flex items-center justify-center mx-auto mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-doux" style="width:28px;height:28px"
             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
             stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="12" y1="18" x2="12" y2="12"/>
            <line x1="9" y1="15" x2="15" y2="15"/>
        </svg>
    </div>
    <h3 class="text-gray-900 font-semibold text-lg mb-2">Aucun document importé</h3>
    <p class="text-gray-400 text-sm mb-6 max-w-sm mx-auto">
        Importez votre premier devis ou facture pour commencer à automatiser vos relances.
    </p>
    <a href="{{ route('company.quotes.create') }}"
       class="inline-block bg-vert-profond hover:bg-vert-succes text-white font-medium text-sm px-6 py-2.5 rounded-xl transition-all duration-150 active:scale-95">
        Importer un devis
    </a>
</div>

@endsection
