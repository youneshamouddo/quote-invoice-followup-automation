@extends('layouts.admin')
@section('title', 'Paramètres')
@section('page-title', 'Paramètres')
@section('page-subtitle', 'Clés API et configuration de la plateforme')

@section('content')
<div class="max-w-2xl">

    @if (session('success'))
        <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
        @csrf

        {{-- OpenAI --}}
        <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px" class="text-gray-600"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4l3 3"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 text-sm">OpenAI — Clé API</h3>
                    <p class="text-gray-400 text-xs mt-0.5">Utilisée pour l'extraction OCR des devis via GPT-4o</p>
                </div>
                @if ($hasOpenaiKey)
                    <span class="ml-auto text-xs bg-vert-succes/10 text-vert-profond px-2.5 py-1 rounded-full border border-vert-succes/20 font-medium flex-shrink-0">
                        Configurée
                    </span>
                @else
                    <span class="ml-auto text-xs bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full border border-amber-200 font-medium flex-shrink-0">
                        Manquante
                    </span>
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    {{ $hasOpenaiKey ? 'Remplacer la clé' : 'Clé API' }}
                </label>
                <input type="password" name="openai_api_key"
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm font-mono
                              placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-400/30 focus:border-gray-400 transition-all"
                       placeholder="{{ $hasOpenaiKey ? '••••••••••••••••••••• (laisser vide pour conserver)' : 'sk-...' }}">
                @error('openai_api_key')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-gray-400 text-xs mt-2">
                    La clé est stockée de manière chiffrée. Obtenez-la sur
                    <span class="text-gray-600 font-medium">platform.openai.com</span>
                </p>
            </div>
        </div>

        {{-- WhatsApp info --}}
        <div class="bg-green-50/50 border border-green-100 rounded-2xl p-5 flex items-start gap-4">
            <div class="w-9 h-9 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px" class="text-green-600"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm font-medium text-green-800">Configuration WhatsApp par entreprise</p>
                <p class="text-xs text-green-700/70 mt-1">Chaque entreprise configure son propre numéro WhatsApp depuis ses paramètres ou depuis l'onglet <a href="{{ route('admin.companies.index') }}" class="underline font-medium">Entreprises</a>.</p>
            </div>
        </div>

        <button type="submit"
                class="bg-gray-900 hover:bg-gray-800 text-white font-semibold py-3 px-8 rounded-xl
                       transition-all duration-150 text-sm active:scale-[0.98]">
            Enregistrer les paramètres
        </button>
    </form>
</div>
@endsection
