@extends('layouts.app')
@section('title', 'Devis — ' . ($quote->client_name ?? 'Sans nom'))
@section('page-title', $quote->client_name ?? 'Devis sans nom')
@section('page-subtitle', $quote->original_filename)

@push('styles')
<style>
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>
@endpush

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('company.quotes.index') }}"
       class="flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-600 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Retour aux devis
    </a>
    <span class="text-gray-200">/</span>
    <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ \App\Models\Quote::statusColor($quote->status) }}">
        {{ \App\Models\Quote::statusLabel($quote->status) }}
    </span>
</div>

{{-- Flash messages --}}
@if (session('client_info_saved'))
    <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        Informations client mises à jour.
    </div>
@endif
@if (session('config_saved'))
    <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        Configuration des relances enregistrée.
    </div>
@endif
@if (session('relance_1_sent') || session('relance_2_sent'))
    <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
        Relance envoyée avec succès.
    </div>
@endif

<div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

    {{-- ── Left: Document + Client info ────────────────────────────────────── --}}
    <div class="xl:col-span-2 space-y-4">

        {{-- Document preview --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">Document</h3>
                <a href="{{ Storage::url($quote->file_path) }}" target="_blank"
                   class="text-xs text-vert-profond hover:underline flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    Ouvrir
                </a>
            </div>
            <div class="bg-gray-50" style="height:320px">
                @if ($isPdf)
                    <iframe src="{{ Storage::url($quote->file_path) }}"
                            class="w-full h-full" style="border:none"></iframe>
                @else
                    <img src="{{ Storage::url($quote->file_path) }}"
                         class="w-full h-full object-contain p-3" alt="Document">
                @endif
            </div>
        </div>

        {{-- Client info (editable) --}}
        <form method="POST" action="{{ route('company.quotes.client-info', $quote) }}"
              class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            @csrf @method('PATCH')

            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-700">Informations client</h3>
                <button type="submit"
                        class="text-xs bg-vert-profond text-white px-3 py-1.5 rounded-lg font-medium hover:bg-vert-profond/90 transition-all">
                    Sauvegarder
                </button>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Nom</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $quote->client_name) }}"
                           class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Email</label>
                    <input type="email" name="client_email" value="{{ old('client_email', $quote->client_email) }}"
                           class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Téléphone <span class="text-gray-300">(pour WhatsApp)</span></label>
                    <input type="tel" name="client_phone" value="{{ old('client_phone', $quote->client_phone) }}"
                           class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                           placeholder="+33 6 12 34 56 78">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Produits / Prestations</label>
                    <textarea name="products_summary" rows="3"
                              class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 leading-relaxed focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">{{ old('products_summary', $quote->products_summary) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-2">Nombre de relances</label>
                    <div class="flex gap-2">
                        @foreach([1 => '1 relance', 2 => '2 relances'] as $val => $label)
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="relances_count" value="{{ $val }}" class="peer sr-only"
                                   {{ $quote->relances_count == $val ? 'checked' : '' }}>
                            <span class="block text-center px-3 py-2 rounded-xl text-sm border border-gray-200 text-gray-600
                                         peer-checked:bg-vert-profond peer-checked:text-white peer-checked:border-vert-profond
                                         hover:border-gray-300 transition-all">
                                {{ $label }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-2">
                        <label class="block text-xs text-gray-400 mb-1">Montant total</label>
                        <input type="number" name="total_amount" value="{{ old('total_amount', $quote->total_amount) }}"
                               step="0.01" min="0"
                               class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Devise</label>
                        <select name="currency"
                                class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all bg-white">
                            @foreach($currencies as $c)
                                <option value="{{ $c->code }}" {{ strtoupper($quote->currency ?? 'EUR') === $c->code ? 'selected' : '' }}>
                                    {{ $c->code }} — {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </form>

        {{-- Quick status update (for active quotes) --}}
        @if (in_array($quote->status, ['en_attente','relance_1','relance_2']))
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Mettre à jour le statut</h3>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('company.quotes.status', $quote) }}" class="flex-1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="accepte">
                    <button class="w-full py-2 rounded-xl text-sm font-medium bg-vert-succes/10 text-vert-profond border border-vert-succes/20 hover:bg-vert-succes/20 transition-all">
                        Accepté
                    </button>
                </form>
                <form method="POST" action="{{ route('company.quotes.status', $quote) }}" class="flex-1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="refuse">
                    <button class="w-full py-2 rounded-xl text-sm font-medium bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition-all">
                        Refusé
                    </button>
                </form>
                <form method="POST" action="{{ route('company.quotes.status', $quote) }}" class="flex-1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="sans_suite">
                    <button class="w-full py-2 rounded-xl text-sm font-medium bg-gray-100 text-gray-500 border border-gray-200 hover:bg-gray-200 transition-all">
                        Sans suite
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    {{-- ── Right: Relance configuration ─────────────────────────────────────── --}}
    <div class="xl:col-span-3">
        <form method="POST" action="{{ route('company.quotes.relance-config', $quote) }}" class="space-y-5">
            @csrf @method('PATCH')

            {{-- ── Relance 1 ──────────────────────────────────────────────── --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

                {{-- Header --}}
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center">
                            <span class="text-blue-600 font-bold text-xs">1</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-800">Première relance</h3>
                            @if ($quote->relance_1_sent_at)
                                <p class="text-xs text-gray-400">Envoyée le {{ $quote->relance_1_sent_at->format('d/m/Y à H:i') }}</p>
                            @elseif ($quote->relance_1_scheduled_at)
                                <p class="text-xs text-amber-500">Planifiée le {{ $quote->relance_1_scheduled_at->format('d/m/Y à H:i') }}</p>
                            @else
                                <p class="text-xs text-gray-400">Non planifiée</p>
                            @endif
                        </div>
                    </div>

                    {{-- WhatsApp status badge --}}
                    @if ($quote->relance_1_whatsapp_status)
                        @php
                            $s = $quote->relance_1_whatsapp_status;
                            $badgeClass = match($s) {
                                'sent'   => 'bg-green-50 text-green-600 border-green-200',
                                'failed' => 'bg-red-50 text-red-600 border-red-200',
                                default  => 'bg-gray-100 text-gray-400 border-gray-200',
                            };
                            $badgeLabel = match($s) {
                                'sent'   => 'WhatsApp envoyé',
                                'failed' => 'WhatsApp échoué',
                                default  => 'WhatsApp: ' . $s,
                            };
                        @endphp
                        <span class="text-xs px-2.5 py-1 rounded-full border font-medium {{ $badgeClass }}">{{ $badgeLabel }}</span>
                    @endif
                </div>

                {{-- Message editor --}}
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-sm font-medium text-gray-700">Message WhatsApp</label>
                        @if (!$quote->relance_1_sent_at)
                        <button type="button"
                                onclick="regenerate({{ $quote->id }}, 1)"
                                class="flex items-center gap-1.5 text-xs text-vert-profond hover:text-vert-profond/70 transition-colors font-medium"
                                id="regen-btn-1">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.99"/></svg>
                            Régénérer
                        </button>
                        @endif
                    </div>
                    <textarea name="relance_1_message" rows="7" id="msg-1"
                              {{ $quote->relance_1_sent_at ? 'readonly' : '' }}
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm text-gray-700 leading-relaxed
                                     focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all
                                     {{ $quote->relance_1_sent_at ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : '' }}"
                    >{{ $quote->relance_1_message }}</textarea>
                </div>

                @if (!$quote->relance_1_sent_at)
                <div class="flex items-center gap-3 pt-4 border-t border-gray-50">
                    <button type="submit"
                            class="flex-1 bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2.5 px-5 rounded-xl text-sm transition-all active:scale-[0.98]">
                        Sauvegarder le message
                    </button>
                    <button type="button"
                            onclick="sendNow({{ $quote->id }}, 1)"
                            class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Envoyer maintenant
                    </button>
                </div>
                @else
                <div class="bg-gray-50 rounded-xl px-4 py-3 text-sm text-gray-400 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Relance 1 déjà envoyée le {{ $quote->relance_1_sent_at->format('d/m/Y') }}
                </div>
                @endif
            </div>

            {{-- ── Relance 2 (if configured) ──────────────────────────────── --}}
            @if ($quote->relances_count >= 2)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-purple-50 border border-purple-100 flex items-center justify-center">
                            <span class="text-purple-600 font-bold text-xs">2</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-800">Deuxième relance</h3>
                            @if ($quote->relance_2_sent_at)
                                <p class="text-xs text-gray-400">Envoyée le {{ $quote->relance_2_sent_at->format('d/m/Y à H:i') }}</p>
                            @elseif ($quote->relance_2_scheduled_at)
                                <p class="text-xs text-amber-500">Planifiée le {{ $quote->relance_2_scheduled_at->format('d/m/Y à H:i') }}</p>
                            @else
                                <p class="text-xs text-gray-400">Sera planifiée après la relance 1</p>
                            @endif
                        </div>
                    </div>

                    @if ($quote->relance_2_whatsapp_status)
                        @php
                            $s2 = $quote->relance_2_whatsapp_status;
                            $badge2Class = match($s2) {
                                'sent'   => 'bg-green-50 text-green-600 border-green-200',
                                'failed' => 'bg-red-50 text-red-600 border-red-200',
                                default  => 'bg-gray-100 text-gray-400 border-gray-200',
                            };
                            $badge2Label = match($s2) {
                                'sent'   => 'WhatsApp envoyé',
                                'failed' => 'WhatsApp échoué',
                                default  => 'WhatsApp: ' . $s2,
                            };
                        @endphp
                        <span class="text-xs px-2.5 py-1 rounded-full border font-medium {{ $badge2Class }}">{{ $badge2Label }}</span>
                    @endif
                </div>

                <div class="mb-5">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-sm font-medium text-gray-700">Message WhatsApp</label>
                        @if (!$quote->relance_2_sent_at)
                        <button type="button"
                                onclick="regenerate({{ $quote->id }}, 2)"
                                class="flex items-center gap-1.5 text-xs text-vert-profond hover:text-vert-profond/70 transition-colors font-medium"
                                id="regen-btn-2">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.99"/></svg>
                            Régénérer
                        </button>
                        @endif
                    </div>
                    <textarea name="relance_2_message" rows="7" id="msg-2"
                              {{ $quote->relance_2_sent_at ? 'readonly' : '' }}
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm text-gray-700 leading-relaxed
                                     focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all
                                     {{ $quote->relance_2_sent_at ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : '' }}"
                    >{{ $quote->relance_2_message }}</textarea>
                </div>

                @if (!$quote->relance_2_sent_at)
                <div class="flex items-center gap-3 pt-4 border-t border-gray-50">
                    <button type="submit"
                            class="flex-1 bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2.5 px-5 rounded-xl text-sm transition-all active:scale-[0.98]">
                        Sauvegarder le message
                    </button>
                    @if ($quote->relance_1_sent_at)
                    <button type="button"
                            onclick="sendNow({{ $quote->id }}, 2)"
                            class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Envoyer maintenant
                    </button>
                    @else
                    <span class="text-xs text-gray-400">Disponible après envoi de la relance 1</span>
                    @endif
                </div>
                @else
                <div class="bg-gray-50 rounded-xl px-4 py-3 text-sm text-gray-400 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Relance 2 déjà envoyée le {{ $quote->relance_2_sent_at->format('d/m/Y') }}
                </div>
                @endif
            </div>
            @endif

        </form>

        {{-- Hidden forms for send-now (POST, separate from config form) --}}
        <form id="send-now-form" method="POST" style="display:none">
            @csrf
        </form>
    </div>
</div>

<script>
async function regenerate(quoteId, relance) {
    const btn = document.getElementById('regen-btn-' + relance);
    const textarea = document.getElementById('msg-' + relance);
    if (!textarea) return;

    btn.disabled = true;
    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px;animation:spin 1s linear infinite" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.99"/></svg> Génération...';

    try {
        const res = await fetch('/quotes/' + quoteId + '/regenerate-message', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                    || '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ relance }),
        });
        const data = await res.json();
        if (data.message) {
            textarea.value = data.message;
        }
    } catch (e) {
        alert('Erreur lors de la génération du message.');
    }

    btn.disabled = false;
    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.99"/></svg> Régénérer';
}

function sendNow(quoteId, relance) {
    if (!confirm('Envoyer la relance ' + relance + ' maintenant via WhatsApp ?')) return;

    const messageField = document.querySelector('[name="relance_' + relance + '_message"]');
    const form = document.getElementById('send-now-form');

    form.action = '/quotes/' + quoteId + '/send-relance/' + relance;

    // Carry the current message content
    let hidden = form.querySelector('[name="relance_' + relance + '_message"]');
    if (!hidden) {
        hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'relance_' + relance + '_message';
        form.appendChild(hidden);
    }
    hidden.value = messageField ? messageField.value : '';

    form.submit();
}
</script>
@endsection
