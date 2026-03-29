@extends('layouts.admin')
@section('title', 'Administration')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble de la plateforme')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-50">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-vert-profond/10 w-11 h-11 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-profond" style="width:20px;height:20px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900 mb-1">{{ $totalCompanies }}</p>
        <p class="text-sm text-gray-500">Entreprises inscrites</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-50">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-vert-doux/15 w-11 h-11 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-profond" style="width:20px;height:20px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900 mb-1">{{ $totalAcceptes }}</p>
        <p class="text-sm text-gray-500">Devis acceptés</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-50">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-vert-succes/10 w-11 h-11 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-succes" style="width:20px;height:20px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900 mb-1">{{ $totalQuotes }}</p>
        <p class="text-sm text-gray-500">Devis importés</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-50">
        <div class="flex items-start justify-between mb-4">
            <div class="bg-blue-50 w-11 h-11 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-blue-400" style="width:20px;height:20px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900 mb-1">{{ $totalRelances }}</p>
        <p class="text-sm text-gray-500">Devis relancés</p>
    </div>

</div>

{{-- Recent companies --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-50 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-50 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900">Entreprises récentes</h3>
        <span class="text-xs text-gray-400">{{ $totalCompanies }} au total</span>
    </div>

    @if ($recentCompanies->isEmpty())
        <div class="py-16 text-center">
            <div class="w-12 h-12 bg-nude-warm rounded-xl flex items-center justify-center mx-auto mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-sable" style="width:22px;height:22px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                </svg>
            </div>
            <p class="text-gray-400 text-sm">Aucune entreprise inscrite pour l'instant.</p>
        </div>
    @else
        <div class="divide-y divide-gray-50">
            @foreach ($recentCompanies as $company)
                <div class="flex items-center gap-4 px-6 py-4 hover:bg-nude-warm/40 transition-colors">
                    {{-- Avatar --}}
                    @if ($company->logo)
                        <img src="{{ Storage::url($company->logo) }}"
                             class="w-10 h-10 rounded-full object-cover flex-shrink-0" alt="">
                    @else
                        <div class="w-10 h-10 rounded-full bg-vert-succes/15 flex items-center justify-center flex-shrink-0">
                            <span class="text-vert-profond text-sm font-semibold">
                                {{ strtoupper(substr($company->company_name ?? '?', 0, 1)) }}
                            </span>
                        </div>
                    @endif

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $company->company_name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $company->email }}</p>
                    </div>

                    {{-- Niche badge --}}
                    @if ($company->niche)
                        <span class="hidden sm:block text-xs bg-beige text-gray-600 px-2.5 py-1 rounded-full flex-shrink-0">
                            {{ $company->niche }}
                        </span>
                    @endif

                    {{-- Date --}}
                    <span class="text-xs text-gray-400 flex-shrink-0">
                        {{ $company->created_at->diffForHumans() }}
                    </span>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection
