@extends('layouts.app')
@section('title', 'Factures')
@section('page-title', 'Factures')
@section('page-subtitle', 'Gérez vos factures et suivez les paiements')

@section('content')

@if (session('success'))
    <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6">
        {{ session('success') }}
    </div>
@endif

{{-- Header actions --}}
<div class="flex items-center justify-between mb-6">
    <div class="flex gap-2 flex-wrap">
        @php
            $statuses = ['', 'en_attente', 'relance_avant', 'relance_echeance', 'relance_apres', 'payee', 'impayee', 'litige'];
            $current  = request('status', '');
        @endphp
        @foreach ($statuses as $s)
            <a href="{{ $s ? route('company.invoices.index', ['status' => $s]) : route('company.invoices.index') }}"
               class="text-xs px-3 py-1.5 rounded-full border font-medium transition-all
                      {{ $current === $s
                          ? 'bg-vert-profond text-white border-vert-profond'
                          : 'bg-white text-gray-500 border-gray-200 hover:border-vert-doux hover:text-vert-profond' }}">
                {{ $s ? \App\Models\Invoice::statusLabel($s) : 'Toutes' }}
            </a>
        @endforeach
    </div>
    <a href="{{ route('company.invoices.create') }}"
       class="flex items-center gap-2 bg-vert-profond hover:bg-vert-succes text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-all duration-150 active:scale-95 flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Nouvelle facture
    </a>
</div>

{{-- Table --}}
@php
    $filtered = $current
        ? $invoices->where('status', $current)
        : $invoices;
@endphp

@if ($filtered->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-16 text-center">
        <div class="w-14 h-14 bg-nude-warm rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-doux" style="width:26px;height:26px"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                 stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="5" width="20" height="14" rx="2"/>
                <line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
        </div>
        <h3 class="text-gray-900 font-semibold mb-1">Aucune facture</h3>
        <p class="text-gray-400 text-sm mb-5">Importez votre première facture pour commencer.</p>
        <a href="{{ route('company.invoices.create') }}"
           class="inline-flex items-center gap-2 bg-vert-profond hover:bg-vert-succes text-white text-sm font-medium px-5 py-2.5 rounded-xl transition-all">
            Importer une facture
        </a>
    </div>
@else
    <div class="bg-white rounded-2xl border border-gray-50 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap min-w-[800px]">
                <thead>
                    <tr class="border-b border-gray-50">
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-6 py-4">Client</th>
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">N° Facture</th>
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Montant</th>
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Échéance</th>
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Statut</th>
                        <th class="px-4 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($filtered as $invoice)
                    <tr class="hover:bg-nude-warm/30 transition-colors cursor-pointer" onclick="window.location='{{ route('company.invoices.show', $invoice) }}'">
                        <td class="px-6 py-4">
                            <a href="{{ route('company.invoices.show', $invoice) }}" class="font-medium text-gray-900 hover:text-vert-profond transition-colors">{{ $invoice->client_name ?? '—' }}</a>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $invoice->client_email ?? '' }}</p>
                        </td>
                        <td class="px-4 py-4 text-gray-500 text-xs font-mono">
                            {{ $invoice->invoice_number ?? '—' }}
                        </td>
                        <td class="px-4 py-4 text-gray-700 font-medium">
                            {{ $invoice->total_amount ? number_format($invoice->total_amount, 2, ',', ' ') . ' ' . ($invoice->currency ?? '€') : '—' }}
                        </td>
                        <td class="px-4 py-4 text-gray-500 text-xs">
                            @if ($invoice->due_date)
                                @php $overdue = $invoice->due_date->isPast() && !in_array($invoice->status, ['payee']); @endphp
                                <span class="{{ $overdue ? 'text-red-500 font-medium' : '' }}">
                                    {{ $invoice->due_date->format('d/m/Y') }}
                                </span>
                            @else
                                —
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ \App\Models\Invoice::statusColor($invoice->status) }}">
                                {{ \App\Models\Invoice::statusLabel($invoice->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-2 justify-end">
                                @if (in_array($invoice->status, ['en_attente', 'relance_avant', 'relance_echeance', 'relance_apres', 'impayee']))
                                    <form method="POST" action="{{ route('company.invoices.status', $invoice) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="payee">
                                        <button type="submit"
                                                class="text-xs text-vert-profond hover:bg-vert-succes/10 px-2.5 py-1.5 rounded-lg transition-colors"
                                                title="Marquer comme payée">
                                            Payée
                                        </button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('company.invoices.destroy', $invoice) }}"
                                      onsubmit="return confirm('Supprimer cette facture ?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="text-gray-300 hover:text-red-400 transition-colors p-1.5 rounded-lg hover:bg-red-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="width:15px;height:15px"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                             stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/>
                                            <path d="M10 11v6"/><path d="M14 11v6"/>
                                            <path d="M9 6V4h6v2"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection
