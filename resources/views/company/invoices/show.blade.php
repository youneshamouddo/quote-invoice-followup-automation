@extends('layouts.app')
@section('title', 'Facture — ' . ($invoice->client_name ?? 'Sans nom'))
@section('page-title', $invoice->client_name ?? 'Facture sans nom')
@section('page-subtitle', $invoice->invoice_number ? 'N° ' . $invoice->invoice_number . ' · ' . $invoice->original_filename : $invoice->original_filename)

@push('styles')
<style>
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
</style>
@endpush

@section('content')
<div class="flex items-center gap-3 mb-6 flex-wrap">
    <a href="{{ route('company.invoices.index') }}"
       class="flex items-center gap-1.5 text-sm text-gray-400 hover:text-gray-600 transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Retour aux factures
    </a>
    <span class="text-gray-200">/</span>
    <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ \App\Models\Invoice::statusColor($invoice->status) }}">
        {{ \App\Models\Invoice::statusLabel($invoice->status) }}
    </span>
    @if ($invoice->due_date)
        @php $overdue = $invoice->due_date->isPast() && !in_array($invoice->status, ['payee']); @endphp
        @if ($overdue)
            <span class="text-xs px-2.5 py-1 rounded-full font-medium bg-red-50 text-red-600 border border-red-200">
                Échue le {{ $invoice->due_date->format('d/m/Y') }}
            </span>
        @else
            <span class="text-xs text-gray-400">Échéance : {{ $invoice->due_date->format('d/m/Y') }}</span>
        @endif
    @endif
</div>

{{-- Flash messages --}}
@foreach(['client_info_saved' => 'Informations mises à jour.', 'config_saved' => 'Messages enregistrés.', 'success' => session('success')] as $key => $msg)
    @if (session($key))
        <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ $msg }}
        </div>
    @endif
@endforeach
@foreach(['avant', 'echeance', 'apres'] as $t)
    @if (session("relance_{$t}_sent"))
        <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-4 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            Relance envoyée avec succès.
        </div>
    @endif
@endforeach

<div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

    {{-- ── Left ────────────────────────────────────────────────────────────── --}}
    <div class="xl:col-span-2 space-y-4">

        {{-- Document preview --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">Document</h3>
                <a href="{{ Storage::url($invoice->file_path) }}" target="_blank"
                   class="text-xs text-vert-profond hover:underline flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    Ouvrir
                </a>
            </div>
            <div class="bg-gray-50" style="height:280px">
                @if ($isPdf)
                    <iframe src="{{ Storage::url($invoice->file_path) }}" class="w-full h-full" style="border:none"></iframe>
                @else
                    <img src="{{ Storage::url($invoice->file_path) }}" class="w-full h-full object-contain p-3" alt="Document">
                @endif
            </div>
        </div>

        {{-- Client info + relance toggles --}}
        <form method="POST" action="{{ route('company.invoices.client-info', $invoice) }}"
              class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            @csrf @method('PATCH')

            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-700">Informations</h3>
                <button type="submit"
                        class="text-xs bg-vert-profond text-white px-3 py-1.5 rounded-lg font-medium hover:bg-vert-profond/90 transition-all">
                    Sauvegarder
                </button>
            </div>

            <div class="space-y-3">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">N° Facture</label>
                        <input type="text" name="invoice_number" value="{{ old('invoice_number', $invoice->invoice_number) }}"
                               class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                               placeholder="FAC-001">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Échéance</label>
                        <input type="date" name="due_date" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}"
                               class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Nom</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $invoice->client_name) }}"
                           class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Email</label>
                    <input type="email" name="client_email" value="{{ old('client_email', $invoice->client_email) }}"
                           class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Téléphone <span class="text-gray-300">(WhatsApp)</span></label>
                    <input type="tel" name="client_phone" value="{{ old('client_phone', $invoice->client_phone) }}"
                           class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                           placeholder="+33 6 12 34 56 78">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Produits / Prestations</label>
                    <textarea name="products_summary" rows="2"
                              class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 leading-relaxed focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">{{ old('products_summary', $invoice->products_summary) }}</textarea>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div class="col-span-2">
                        <label class="block text-xs text-gray-400 mb-1">Montant</label>
                        <input type="number" name="total_amount" value="{{ old('total_amount', $invoice->total_amount) }}"
                               step="0.01" min="0"
                               class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Devise</label>
                        <select name="currency"
                                class="w-full px-3 py-2 rounded-xl border border-gray-200 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all bg-white">
                            @foreach($currencies as $c)
                                <option value="{{ $c->code }}" {{ strtoupper($invoice->currency ?? 'EUR') === $c->code ? 'selected' : '' }}>
                                    {{ $c->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Relances toggles --}}
                <div class="pt-2 border-t border-gray-50">
                    <label class="block text-xs text-gray-400 mb-2">Relances actives</label>
                    <div class="grid grid-cols-3 gap-1.5">
                        @foreach([
                            'avant'    => ['bg' => '#EFF6FF', 'color' => '#3B82F6', 'num' => '1', 'label' => 'Avant'],
                            'echeance' => ['bg' => '#F5F3FF', 'color' => '#8B5CF6', 'num' => '2', 'label' => 'Échéance'],
                            'apres'    => ['bg' => '#FFF7ED', 'color' => '#F97316', 'num' => '3', 'label' => 'Après'],
                        ] as $type => $opt)
                        @php $sentAt = $invoice->{"relance_{$type}_sent_at"}; @endphp
                        <label class="cursor-pointer select-none group {{ $sentAt ? 'opacity-60 pointer-events-none' : '' }}">
                            <input type="checkbox" name="relance_{{ $type }}_enabled" value="1"
                                   class="sr-only"
                                   {{ $invoice->{"relance_{$type}_enabled"} ? 'checked' : '' }}
                                   {{ $sentAt ? 'disabled' : '' }}>
                            <div class="flex flex-col items-center gap-1.5 py-2.5 px-1 rounded-xl border-2 border-gray-200 text-center
                                        group-has-[:checked]:border-vert-profond group-has-[:checked]:bg-vert-profond/5 transition-all hover:border-gray-300">
                                <div class="w-7 h-7 rounded-lg flex items-center justify-center font-bold text-xs"
                                     style="background:{{ $opt['bg'] }}; color:{{ $opt['color'] }}">
                                    {{ $opt['num'] }}
                                </div>
                                <span class="text-[10px] font-medium text-gray-600 leading-tight">{{ $opt['label'] }}</span>
                                @if ($sentAt)
                                    <span class="text-[9px] text-vert-profond font-semibold">✓ Envoyée</span>
                                @else
                                <div class="w-4 h-4 rounded-full border-2 border-gray-300 flex items-center justify-center
                                            group-has-[:checked]:bg-vert-profond group-has-[:checked]:border-vert-profond transition-all">
                                    <svg class="opacity-0 group-has-[:checked]:opacity-100 transition-opacity"
                                         xmlns="http://www.w3.org/2000/svg" style="width:8px;height:8px"
                                         viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3.5"
                                         stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </div>
                                @endif
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </form>

        {{-- Quick status update --}}
        @if (in_array($invoice->status, ['en_attente','relance_avant','relance_echeance','relance_apres','impayee']))
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Mettre à jour le statut</h3>
            <div class="flex gap-2">
                <form method="POST" action="{{ route('company.invoices.status', $invoice) }}" class="flex-1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="payee">
                    <button class="w-full py-2 rounded-xl text-sm font-medium bg-vert-succes/10 text-vert-profond border border-vert-succes/20 hover:bg-vert-succes/20 transition-all">Payée</button>
                </form>
                <form method="POST" action="{{ route('company.invoices.status', $invoice) }}" class="flex-1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="impayee">
                    <button class="w-full py-2 rounded-xl text-sm font-medium bg-red-50 text-red-600 border border-red-200 hover:bg-red-100 transition-all">Impayée</button>
                </form>
                <form method="POST" action="{{ route('company.invoices.status', $invoice) }}" class="flex-1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="litige">
                    <button class="w-full py-2 rounded-xl text-sm font-medium bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 transition-all">Litige</button>
                </form>
            </div>
        </div>
        @endif
    </div>

    {{-- ── Right: Relance panels ────────────────────────────────────────────── --}}
    <div class="xl:col-span-3">

        @php
        $relanceConfig = [
            'avant'    => ['color' => 'blue',   'num' => '1', 'label' => 'Rappel avant échéance'],
            'echeance' => ['color' => 'purple',  'num' => '2', 'label' => 'Relance à l\'échéance'],
            'apres'    => ['color' => 'orange',  'num' => '3', 'label' => 'Mise en demeure après échéance'],
        ];
        @endphp

        @php $anyEnabled = $invoice->relance_avant_enabled || $invoice->relance_echeance_enabled || $invoice->relance_apres_enabled; @endphp

        @if (!$anyEnabled)
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 text-center">
            <p class="text-gray-400 text-sm">Aucune relance activée. Activez-en depuis le panneau gauche.</p>
        </div>
        @endif

        <form method="POST" action="{{ route('company.invoices.relance-config', $invoice) }}" class="space-y-5">
            @csrf @method('PATCH')

            @foreach($relanceConfig as $type => $cfg)
            @php
                $enabled      = $invoice->{"relance_{$type}_enabled"};
                $sentAt       = $invoice->{"relance_{$type}_sent_at"};
                $scheduledAt  = $invoice->{"relance_{$type}_scheduled_at"};
                $wpStatus     = $invoice->{"relance_{$type}_whatsapp_status"};
                $message      = $invoice->{"relance_{$type}_message"};
            @endphp

            @if ($enabled)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-xl bg-{{ $cfg['color'] }}-50 border border-{{ $cfg['color'] }}-100 flex items-center justify-center">
                            <span class="text-{{ $cfg['color'] }}-600 font-bold text-xs">{{ $cfg['num'] }}</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-800">{{ $cfg['label'] }}</h3>
                            @if ($sentAt)
                                <p class="text-xs text-gray-400">Envoyée le {{ $sentAt->format('d/m/Y à H:i') }}</p>
                            @elseif ($scheduledAt)
                                <p class="text-xs text-amber-500">Planifiée le {{ $scheduledAt->format('d/m/Y à H:i') }}</p>
                            @else
                                <p class="text-xs text-gray-400">Non planifiée — utilisez "Envoyer maintenant"</p>
                            @endif
                        </div>
                    </div>

                    @if ($wpStatus)
                        @php
                            $badgeClass = match($wpStatus) { 'sent' => 'bg-green-50 text-green-600 border-green-200', 'failed' => 'bg-red-50 text-red-600 border-red-200', default => 'bg-gray-100 text-gray-400 border-gray-200' };
                            $badgeLabel = match($wpStatus) { 'sent' => 'WhatsApp envoyé', 'failed' => 'WhatsApp échoué', default => $wpStatus };
                        @endphp
                        <span class="text-xs px-2.5 py-1 rounded-full border font-medium {{ $badgeClass }}">{{ $badgeLabel }}</span>
                    @endif
                </div>

                <div class="mb-5">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-sm font-medium text-gray-700">Message WhatsApp</label>
                        @if (!$sentAt)
                        <button type="button"
                                onclick="regenerate('{{ $invoice->id }}', '{{ $type }}')"
                                class="flex items-center gap-1.5 text-xs text-vert-profond hover:text-vert-profond/70 transition-colors font-medium"
                                id="regen-btn-{{ $type }}">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.99"/></svg>
                            Régénérer
                        </button>
                        @endif
                    </div>
                    <textarea name="relance_{{ $type }}_message" rows="6" id="msg-{{ $type }}"
                              {{ $sentAt ? 'readonly' : '' }}
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm text-gray-700 leading-relaxed
                                     focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all
                                     {{ $sentAt ? 'bg-gray-50 text-gray-500 cursor-not-allowed' : '' }}"
                    >{{ $message }}</textarea>
                </div>

                @if (!$sentAt)
                <div class="flex items-center gap-3 pt-4 border-t border-gray-50">
                    <button type="submit"
                            class="flex-1 bg-gray-900 hover:bg-gray-800 text-white font-semibold py-2.5 px-5 rounded-xl text-sm transition-all active:scale-[0.98]">
                        Sauvegarder
                    </button>
                    <button type="button"
                            onclick="sendNow('{{ $invoice->id }}', '{{ $type }}')"
                            class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Envoyer
                    </button>
                </div>
                @else
                <div class="bg-gray-50 rounded-xl px-4 py-3 text-sm text-gray-400 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Envoyée le {{ $sentAt->format('d/m/Y') }}
                </div>
                @endif
            </div>
            @endif
            @endforeach

        </form>

        <form id="send-now-form" method="POST" style="display:none">@csrf</form>
    </div>
</div>

<script>
async function regenerate(invoiceId, type) {
    const btn = document.getElementById('regen-btn-' + type);
    const textarea = document.getElementById('msg-' + type);
    if (!textarea) return;

    btn.disabled = true;
    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px;animation:spin 1s linear infinite" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.99"/></svg> Génération...';

    try {
        const res = await fetch('/invoices/' + invoiceId + '/regenerate-message', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ type }),
        });
        const data = await res.json();
        if (data.message) textarea.value = data.message;
    } catch (e) {
        alert('Erreur lors de la génération du message.');
    }

    btn.disabled = false;
    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.99"/></svg> Régénérer';
}

function sendNow(invoiceId, type) {
    if (!confirm('Envoyer la relance "' + type + '" maintenant via WhatsApp ?')) return;

    const messageField = document.querySelector('[name="relance_' + type + '_message"]');
    const form = document.getElementById('send-now-form');
    form.action = '/invoices/' + invoiceId + '/send-relance/' + type;

    let hidden = form.querySelector('[name="relance_' + type + '_message"]');
    if (!hidden) {
        hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'relance_' + type + '_message';
        form.appendChild(hidden);
    }
    hidden.value = messageField ? messageField.value : '';
    form.submit();
}
</script>
@endsection
