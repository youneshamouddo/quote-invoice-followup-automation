@extends('layouts.admin')
@section('title', 'Entreprises')
@section('page-title', 'Entreprises')
@section('page-subtitle', 'Toutes les entreprises inscrites sur la plateforme')

@section('content')

@if (session('success'))
    <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-6">
        {{ session('success') }}
    </div>
@endif

@if ($companies->isEmpty())
    <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-16 text-center">
        <p class="text-gray-400 text-sm">Aucune entreprise inscrite pour l'instant.</p>
    </div>
@else
    <div class="bg-white rounded-2xl border border-gray-50 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-50">
                    <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-6 py-4">Entreprise</th>
                    <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Contact</th>
                    <th class="text-center text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Devis</th>
                    <th class="text-center text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Acceptés</th>
                    <th class="text-center text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">En attente</th>
                    <th class="text-center text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Factures</th>
                    <th class="text-center text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Payées</th>
                    <th class="text-center text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Impayées</th>
                    <th class="text-center text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">WhatsApp</th>
                    <th class="text-left text-xs font-medium text-gray-400 uppercase tracking-wide px-4 py-4">Inscrit le</th>
                    <th class="px-4 py-4"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach ($companies as $company)
                <tr class="hover:bg-nude-warm/20 transition-colors">
                    {{-- Company identity --}}
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            @if ($company->logo)
                                <img src="{{ Storage::url($company->logo) }}"
                                     class="w-9 h-9 rounded-full object-cover flex-shrink-0" alt="">
                            @else
                                <div class="w-9 h-9 rounded-full bg-vert-succes/15 flex items-center justify-center flex-shrink-0">
                                    <span class="text-vert-profond text-sm font-semibold">
                                        {{ strtoupper(substr($company->company_name ?? '?', 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-medium text-gray-900 truncate">{{ $company->company_name }}</p>
                                @if ($company->niche)
                                    <p class="text-xs text-gray-400 truncate">{{ $company->niche }}</p>
                                @endif
                            </div>
                        </div>
                    </td>

                    {{-- Contact --}}
                    <td class="px-4 py-4">
                        <p class="text-gray-700 text-xs">{{ $company->email }}</p>
                        <p class="text-gray-400 text-xs mt-0.5">{{ $company->phone ?? '—' }}</p>
                    </td>

                    {{-- Stats --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-gray-900 font-semibold">{{ $company->total_quotes }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="text-vert-profond font-semibold">{{ $company->accepted_quotes }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="text-amber-600 font-semibold">{{ $company->pending_quotes }}</span>
                    </td>

                    {{-- Invoice stats --}}
                    <td class="px-4 py-4 text-center">
                        <span class="text-gray-900 font-semibold">{{ $company->total_invoices }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        <span class="text-vert-profond font-semibold">{{ $company->paid_invoices }}</span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        @if ($company->unpaid_invoices > 0)
                            <span class="inline-flex items-center justify-center min-w-[1.5rem] h-6 px-1.5 text-xs font-semibold bg-red-50 text-red-600 rounded-full border border-red-200">
                                {{ $company->unpaid_invoices }}
                            </span>
                        @else
                            <span class="text-gray-400 font-semibold">0</span>
                        @endif
                    </td>

                    {{-- WhatsApp status --}}
                    <td class="px-4 py-4 text-center">
                        @if ($company->whatsapp_enabled && $company->wasender_api_key)
                            <span class="inline-flex items-center gap-1 text-xs bg-green-50 text-green-600 px-2.5 py-1 rounded-full border border-green-200">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                Actif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 text-xs bg-gray-100 text-gray-400 px-2.5 py-1 rounded-full">
                                <span class="w-1.5 h-1.5 bg-gray-300 rounded-full"></span>
                                Inactif
                            </span>
                        @endif
                    </td>

                    {{-- Date --}}
                    <td class="px-4 py-4 text-xs text-gray-400">
                        {{ $company->created_at->format('d/m/Y') }}
                    </td>

                    {{-- Actions --}}
                    <td class="px-4 py-4">
                        <a href="{{ route('admin.companies.edit', $company) }}"
                           class="flex items-center gap-1.5 text-xs text-gray-500 hover:text-vert-profond hover:bg-nude-warm px-3 py-1.5 rounded-lg transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:13px;height:13px" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                            Modifier
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
