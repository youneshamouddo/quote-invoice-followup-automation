@extends('layouts.app')
@section('title', 'Vérifier la facture')
@section('page-title', 'Vérifier les informations')
@section('page-subtitle', 'Corrigez si nécessaire avant d\'enregistrer')

@section('content')
<div class="max-w-2xl mx-auto">

    {{-- OCR status banner --}}
    @if ($invoice->ocr_processed)
        <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Informations extraites automatiquement — vérifiez et corrigez si nécessaire.
        </div>
    @else
        <div class="bg-amber-50 border border-amber-200 text-amber-700 text-sm rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;flex-shrink:0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

    <form method="POST" action="{{ route('company.invoices.confirm', $invoice) }}">
        @csrf

        <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-8 space-y-6">

            {{-- Document info --}}
            <div class="flex items-center gap-3 pb-5 border-b border-gray-50">
                <div class="w-10 h-10 bg-nude-warm rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-doux" style="width:18px;height:18px"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="5" width="20" height="14" rx="2"/>
                        <line x1="2" y1="10" x2="22" y2="10"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-900">{{ $invoice->original_filename }}</p>
                    <p class="text-xs text-gray-400">Document importé</p>
                </div>
            </div>

            {{-- Invoice meta --}}
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">Informations facture</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Numéro de facture</label>
                        <input type="text" name="invoice_number" value="{{ old('invoice_number', $invoice->invoice_number) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="FAC-2024-001">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Date d'échéance</label>
                        <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                </div>
            </div>

            {{-- Client info --}}
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-4">Informations client</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom du client <span class="text-red-400">*</span></label>
                        <input type="text" name="client_name" value="{{ old('client_name', $invoice->client_name) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="Nom de l'entreprise">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email <span class="text-red-400">*</span></label>
                        <input type="email" name="client_email" value="{{ old('client_email', $invoice->client_email) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="client@email.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Téléphone</label>
                        <input type="tel" name="client_phone" value="{{ old('client_phone', $invoice->client_phone) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="+33 6 00 00 00 00">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Montant total</label>
                        <input type="number" name="total_amount" value="{{ old('total_amount', $invoice->total_amount) }}"
                               step="0.01" min="0"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                      placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="0.00">
                    </div>
                </div>
            </div>

            {{-- Products summary --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Résumé des produits / services
                    <span class="text-gray-400 font-normal">(utilisé pour les messages)</span>
                </label>
                <textarea name="products_summary" rows="3"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 text-gray-900 text-sm
                                 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux
                                 transition-all resize-none"
                          placeholder="Description des produits ou services facturés…">{{ old('products_summary', $invoice->products_summary) }}</textarea>
            </div>

            {{-- Relances selection --}}
            <div>
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Relances à activer</h3>
                <p class="text-xs text-gray-400 mb-4">
                    Basé sur vos paramètres :
                    <strong class="text-gray-600">{{ $company->invoice_relance_before_days ?? 3 }}j avant</strong> ·
                    <strong class="text-gray-600">jour J</strong> ·
                    <strong class="text-gray-600">{{ $company->invoice_relance_after_days ?? 7 }}j après</strong>
                </p>

                <div class="grid grid-cols-3 gap-2">
                    @foreach([
                        'avant'    => ['bg' => '#EFF6FF', 'color' => '#3B82F6', 'num' => '1', 'label' => 'Avant échéance',  'desc' => ($company->invoice_relance_before_days ?? 3) . 'j avant'],
                        'echeance' => ['bg' => '#F5F3FF', 'color' => '#8B5CF6', 'num' => '2', 'label' => 'À l\'échéance',    'desc' => 'Le jour de l\'échéance'],
                        'apres'    => ['bg' => '#FFF7ED', 'color' => '#F97316', 'num' => '3', 'label' => 'Après échéance',   'desc' => ($company->invoice_relance_after_days ?? 7) . 'j après'],
                    ] as $type => $opt)
                    <label class="cursor-pointer select-none has-[:checked]:ring-2 has-[:checked]:ring-vert-profond
                                  has-[:checked]:bg-vert-profond/5 rounded-2xl transition-all duration-150 group">
                        <input type="checkbox" name="relance_{{ $type }}_enabled" value="1"
                               class="sr-only"
                               {{ old('relance_' . $type . '_enabled') ? 'checked' : '' }}>

                        <div class="flex flex-col items-center gap-3 p-4 rounded-2xl border-2 border-gray-200 text-center
                                    group-has-[:checked]:border-vert-profond transition-all duration-150 hover:border-gray-300">

                            {{-- Number badge --}}
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-base"
                                 style="background:{{ $opt['bg'] }}; color:{{ $opt['color'] }}; border: 1.5px solid {{ $opt['color'] }}30">
                                {{ $opt['num'] }}
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-gray-800 leading-tight">{{ $opt['label'] }}</p>
                                <p class="text-[10px] text-gray-400 mt-0.5">{{ $opt['desc'] }}</p>
                            </div>

                            {{-- Dot indicator --}}
                            <div class="w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center
                                        group-has-[:checked]:bg-vert-profond group-has-[:checked]:border-vert-profond transition-all">
                                <svg class="opacity-0 group-has-[:checked]:opacity-100 transition-opacity"
                                     xmlns="http://www.w3.org/2000/svg" style="width:10px;height:10px"
                                     viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3.5"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                            </div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

        </div>

        <div class="mt-6">
            <button type="submit"
                    class="w-full bg-vert-profond hover:bg-vert-succes text-white font-semibold py-3.5 rounded-xl
                           transition-all duration-150 text-sm active:scale-[0.98]">
                Enregistrer la facture
            </button>
        </div>
    </form>

    {{-- Cancel --}}
    <form method="POST" action="{{ route('company.invoices.destroy', $invoice) }}"
          onsubmit="return confirm('Annuler et supprimer ce brouillon ?')" class="mt-3">
        @csrf @method('DELETE')
        <button type="submit"
                class="w-full px-5 py-3 rounded-xl border border-gray-200 text-gray-500 hover:bg-gray-50 text-sm font-medium transition-all">
            Annuler
        </button>
    </form>
</div>
@endsection
