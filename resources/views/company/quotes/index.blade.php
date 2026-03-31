@extends('layouts.app')
@section('title', 'Devis')
@section('page-title', 'Devis')
@section('page-subtitle', 'Gérez vos devis et suivez leur statut')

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
            $statuses = ['', 'en_attente', 'relance_1', 'relance_2', 'accepte', 'refuse', 'sans_suite'];
            $current  = request('status', '');
        @endphp
        @foreach ($statuses as $s)
            <a href="{{ $s ? route('company.quotes.index', ['status' => $s]) : route('company.quotes.index') }}"
               class="text-xs px-3 py-1.5 rounded-full border font-medium transition-all
                      {{ $current === $s
                          ? 'bg-vert-profond text-white border-vert-profond'
                          : 'bg-white text-gray-500 border-gray-200 hover:border-vert-doux hover:text-vert-profond' }}">
                {{ $s ? \App\Models\Quote::statusLabel($s) : 'Tous' }}
            </a>
        @endforeach
    </div>
    <a href="{{ route('company.quotes.create') }}"
       class="flex items-center gap-2 bg-vert-profond hover:bg-vert-succes text-white text-sm font-medium px-4 py-2.5 rounded-xl transition-all duration-150 active:scale-95 flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Nouveau devis
    </a>
</div>

{{-- Table --}}
@php
    $filtered = $current
        ? $quotes->where('status', $current)
        : $quotes;
@endphp

@if ($filtered->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-16 text-center">
        <div class="w-14 h-14 bg-nude-warm rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-doux" style="width:26px;height:26px"
                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                 stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
        </div>
        <h3 class="text-gray-900 font-semibold mb-1">Aucun devis</h3>
        <p class="text-gray-400 text-sm mb-5">Importez votre premier devis pour commencer.</p>
        <a href="{{ route('company.quotes.create') }}"
           class="inline-flex items-center gap-2 bg-vert-profond hover:bg-vert-succes text-white text-sm font-medium px-5 py-2.5 rounded-xl transition-all">
            Importer un devis
        </a>
    </div>
@else
    <div class="bg-white rounded-2xl border border-gray-50 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap min-w-[700px]">
                <thead>
                    <tr class="border-b border-gray-50">
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-6 py-4">Client</th>
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Montant</th>
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Relances</th>
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Statut</th>
                        <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Date</th>
                        <th class="px-4 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach ($filtered as $quote)
                    <tr class="hover:bg-nude-warm/30 transition-colors cursor-pointer" onclick="window.location='{{ route('company.quotes.show', $quote) }}'">
                        <td class="px-6 py-4">
                            <a href="{{ route('company.quotes.show', $quote) }}" class="font-medium text-gray-900 hover:text-vert-profond transition-colors">{{ $quote->client_name ?? '—' }}</a>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $quote->client_email ?? '' }}</p>
                        </td>
                        <td class="px-4 py-4 text-gray-700 font-medium">
                            {{ $quote->total_amount ? number_format($quote->total_amount, 2, ',', ' ') . ' ' . ($quote->currency ?? '€') : '—' }}
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-gray-500">{{ $quote->relances_count }}x</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ \App\Models\Quote::statusColor($quote->status) }}">
                                {{ \App\Models\Quote::statusLabel($quote->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-4 text-gray-400 text-xs">
                            {{ $quote->created_at->format('d/m/Y') }}
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-2 justify-end">
                                {{-- Mark as accepted --}}
                                @if (in_array($quote->status, ['en_attente', 'relance_1', 'relance_2']))
                                    <form method="POST" action="{{ route('company.quotes.status', $quote) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="accepte">
                                        <button type="submit"
                                                class="text-xs text-vert-profond hover:bg-vert-succes/10 px-2.5 py-1.5 rounded-lg transition-colors"
                                                title="Marquer comme accepté">
                                            Accepté
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('company.quotes.status', $quote) }}">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="refuse">
                                        <button type="submit"
                                                class="text-xs text-red-500 hover:bg-red-50 px-2.5 py-1.5 rounded-lg transition-colors"
                                                title="Marquer comme refusé">
                                            Refusé
                                        </button>
                                    </form>
                                @endif
                                {{-- Delete --}}
                                <form method="POST" action="{{ route('company.quotes.destroy', $quote) }}"
                                      onsubmit="return confirm('Supprimer ce devis ?')">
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
