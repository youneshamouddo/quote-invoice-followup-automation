@extends('layouts.app')
@section('title', 'Vérifier le devis')
@section('page-title', 'Vérifier les informations')
@section('page-subtitle', 'Corrigez si nécessaire avant d\'enregistrer')

@section('content')
<div class="max-w-2xl mx-auto">

    {{-- OCR status banner --}}
    @if ($quote->ocr_processed)
        <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;flex-shrink:0" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
            Informations extraites automatiquement — vérifiez et corrigez si nécessaire.
        </div>
    @else
        <div class="bg-amber-50 border border-amber-200 text-amber-700 text-sm rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;flex-shrink:0" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            OCR non disponible (clé API manquante) — remplissez les informations manuellement.
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-6">
            @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('company.quotes.confirm', $quote) }}">
        @csrf

        <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-8 space-y-6">

            {{-- Document info --}}
            <div class="flex items-center gap-3 pb-5 border-b border-gray-50">
                <div class="w-10 h-10 bg-nude-warm rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-doux" style="width:18px;height:18px"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $quote->original_filename }}</p>
                    <p class="text-xs text-gray-400">Document importé</p>
                </div>
            </div>

            {{-- Client info section --}}
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">Informations client</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nom du client <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="client_name" value="{{ old('client_name', $quote->client_name) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="Nom de l'entreprise">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Email <span class="text-red-400">*</span>
                        </label>
                        <input type="email" name="client_email" value="{{ old('client_email', $quote->client_email) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="client@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Téléphone</label>
                        <input type="tel" name="client_phone" value="{{ old('client_phone', $quote->client_phone) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="+33 6 00 00 00 00">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Montant total (€)</label>
                        <input type="number" name="total_amount" value="{{ old('total_amount', $quote->total_amount) }}"
                               step="0.01" min="0"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="0.00">
                    </div>
                </div>
            </div>

            {{-- Products summary --}}
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">Contenu du devis</h3>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Résumé des produits / services
                    <span class="text-gray-400 font-normal">(utilisé pour l'IA)</span>
                </label>
                <textarea name="products_summary" rows="4"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux
                                 transition-all resize-none"
                          placeholder="Description des produits ou services proposés dans ce devis…">{{ old('products_summary', $quote->products_summary) }}</textarea>
            </div>

            {{-- Relances option --}}
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">Options de relance</h3>
                <div class="grid grid-cols-2 gap-3">
                    @foreach ([1 => ['label' => '1 relance', 'desc' => 'Envoi automatique après 15 jours'], 2 => ['label' => '2 relances', 'desc' => '1ère après 15 j · 2ème si toujours sans réponse']] as $val => $opt)
                        <label class="relative cursor-pointer">
                            <input type="radio" name="relances_count" value="{{ $val }}" class="peer sr-only"
                                   {{ old('relances_count', $quote->relances_count ?? 1) == $val ? 'checked' : '' }}>
                            <div class="border-2 border-gray-200 rounded-xl p-4 peer-checked:border-vert-profond
                                        peer-checked:bg-vert-profond/5 transition-all">
                                <p class="font-semibold text-gray-900 text-sm">{{ $opt['label'] }}</p>
                                <p class="text-gray-400 text-xs mt-1">{{ $opt['desc'] }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- Save button --}}
        <div class="mt-6">
            <button type="submit"
                    class="w-full bg-vert-profond hover:bg-vert-succes text-white font-semibold py-3.5 rounded-xl
                           transition-all duration-150 text-sm active:scale-[0.98]">
                Enregistrer le devis
            </button>
        </div>
    </form>

    {{-- Cancel (outside the confirm form to avoid nesting) --}}
    <form method="POST" action="{{ route('company.quotes.destroy', $quote) }}"
          onsubmit="return confirm('Annuler et supprimer ce brouillon ?')" class="mt-3">
        @csrf @method('DELETE')
        <button type="submit"
                class="w-full px-5 py-3 rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 text-sm font-medium transition-all">
            Annuler
        </button>
    </form>
</div>
@endsection
