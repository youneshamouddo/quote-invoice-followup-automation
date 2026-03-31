@extends('layouts.admin')
@section('title', 'Paramètres')
@section('page-title', 'Paramètres')
@section('page-subtitle', 'Clés API et configuration de la plateforme')

@section('content')
<div class="max-w-2xl">

    {{-- Tabs --}}
    @php $tab = request('tab', 'openai'); @endphp
    <div class="flex gap-1 bg-gray-100 p-1 rounded-2xl mb-6 w-fit">
        <a href="?tab=openai"
           class="px-5 py-2 rounded-xl text-sm font-medium transition-all
                  {{ $tab === 'openai' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
            OpenAI
        </a>
        <a href="?tab=devises"
           class="px-5 py-2 rounded-xl text-sm font-medium transition-all
                  {{ $tab === 'devises' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
            Devises
            <span class="ml-1.5 text-xs bg-gray-200 text-gray-500 px-1.5 py-0.5 rounded-full">{{ $currencies->count() }}</span>
        </a>
    </div>

    {{-- ── OpenAI tab ────────────────────────────────────────────────────────── --}}
    @if ($tab === 'openai')

        @if (session('success'))
            <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-6 mb-5">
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

            <button type="submit"
                    class="bg-gray-900 hover:bg-gray-800 text-white font-semibold py-3 px-8 rounded-xl
                           transition-all duration-150 text-sm active:scale-[0.98]">
                Enregistrer
            </button>
        </form>

    {{-- ── Devises tab ───────────────────────────────────────────────────────── --}}
    @else

        @if (session('currency_added'))
            <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6">
                Devise ajoutée avec succès.
            </div>
        @endif
        @if (session('currency_deleted'))
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3 mb-6">
                Devise supprimée.
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-6 mb-5">

            {{-- List --}}
            <div class="divide-y divide-gray-50 mb-6">
                @forelse ($currencies as $currency)
                <div class="flex items-center justify-between py-3">
                    <div class="flex items-center gap-3">
                        <span class="w-14 text-xs font-mono font-bold text-gray-700 bg-gray-100 px-2 py-1.5 rounded-lg text-center">{{ $currency->code }}</span>
                        <div>
                            <p class="text-sm text-gray-800">{{ $currency->name }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                Symbole : <span class="font-medium text-gray-600">{{ $currency->symbol }}</span>
                                &middot;
                                {{ $currency->position === 'before' ? 'avant le montant' : 'après le montant' }}
                            </p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.currencies.destroy', $currency->code) }}"
                          onsubmit="return confirm('Supprimer {{ $currency->code }} ?')">
                        @csrf @method('DELETE')
                        <button class="text-gray-300 hover:text-red-400 transition-colors p-1.5 rounded-lg hover:bg-red-50">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:15px;height:15px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                        </button>
                    </form>
                </div>
                @empty
                    <p class="text-sm text-gray-400 py-4 text-center">Aucune devise configurée.</p>
                @endforelse
            </div>

            {{-- Add new --}}
            <form method="POST" action="{{ route('admin.currencies.store') }}"
                  class="border-t border-gray-100 pt-5">
                @csrf
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Ajouter une devise</p>
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Code ISO <span class="text-gray-400">(ex: MAD)</span></label>
                        <input type="text" name="code" maxlength="10" placeholder="EUR"
                               class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm font-mono uppercase
                                      focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all"
                               value="{{ old('code') }}">
                        @error('code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Nom</label>
                        <input type="text" name="name" placeholder="Euro"
                               class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all"
                               value="{{ old('name') }}">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Symbole <span class="text-gray-400">(ex: €, MAD)</span></label>
                        <input type="text" name="symbol" maxlength="20" placeholder="€"
                               class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all"
                               value="{{ old('symbol') }}">
                        @error('symbol') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Position du symbole</label>
                        <select name="position"
                                class="w-full px-3 py-2.5 rounded-xl border border-gray-200 text-sm bg-white
                                       focus:outline-none focus:ring-2 focus:ring-gray-300 transition-all">
                            <option value="after"  {{ old('position') === 'after'  ? 'selected' : '' }}>Après le montant (1 200 €)</option>
                            <option value="before" {{ old('position') === 'before' ? 'selected' : '' }}>Avant le montant ($1 200)</option>
                        </select>
                    </div>
                </div>
                <button type="submit"
                        class="bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2.5 px-6 rounded-xl
                               transition-all text-sm active:scale-[0.98]">
                    Ajouter
                </button>
            </form>
        </div>

    @endif

</div>
@endsection
