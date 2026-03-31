@extends('layouts.admin')
@section('title', 'Administration')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble de la plateforme')

@section('content')

{{-- ── Row 1: Platform KPIs ─────────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-5">

    @php
    $kpis = [
        ['value' => $totalCompanies,    'label' => 'Entreprises',      'sub' => '+' . $newThisMonth . ' ce mois',  'icon_bg' => 'bg-vert-profond/10', 'icon_color' => 'text-vert-profond',
         'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
        ['value' => $whatsappActive,    'label' => 'WhatsApp actifs',  'sub' => 'sur ' . $totalCompanies . ' entreprises', 'icon_bg' => 'bg-green-50', 'icon_color' => 'text-green-500',
         'icon' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>'],
        ['value' => $totalQuotes,       'label' => 'Devis importés',   'sub' => $totalAcceptes . ' acceptés', 'icon_bg' => 'bg-blue-50', 'icon_color' => 'text-blue-500',
         'icon' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>'],
        ['value' => $totalInvoices,     'label' => 'Factures',         'sub' => $invoicesPaid . ' payées', 'icon_bg' => 'bg-purple-50', 'icon_color' => 'text-purple-500',
         'icon' => '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>'],
    ];
    @endphp

    @foreach ($kpis as $kpi)
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-50">
        <div class="flex items-start justify-between mb-4">
            <div class="{{ $kpi['icon_bg'] }} w-10 h-10 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $kpi['icon_color'] }}" style="width:18px;height:18px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">{!! $kpi['icon'] !!}</svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900 mb-0.5">{{ $kpi['value'] }}</p>
        <p class="text-sm text-gray-500 mb-1">{{ $kpi['label'] }}</p>
        <p class="text-xs text-gray-400">{{ $kpi['sub'] }}</p>
    </div>
    @endforeach
</div>

{{-- ── Row 2: Activity KPIs ──────────────────────────────────────────────────── --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    @php
    $acceptRate = $totalQuotes > 0 ? round($totalAcceptes / $totalQuotes * 100) : 0;
    $payRate    = $totalInvoices > 0 ? round($invoicesPaid / $totalInvoices * 100) : 0;
    $kpis2 = [
        ['value' => $totalAcceptes,      'label' => 'Devis acceptés',   'sub' => $acceptRate . '% de conversion',   'icon_bg' => 'bg-vert-succes/10', 'icon_color' => 'text-vert-succes',
         'icon' => '<polyline points="20 6 9 17 4 12"/>'],
        ['value' => $invoicesPaid,        'label' => 'Factures payées',  'sub' => $payRate . '% de recouvrement',    'icon_bg' => 'bg-emerald-50', 'icon_color' => 'text-emerald-500',
         'icon' => '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>'],
        ['value' => $invoicesUnpaid,      'label' => 'Impayées / Litige','sub' => 'à recouvrir',                     'icon_bg' => 'bg-red-50', 'icon_color' => 'text-red-400',
         'icon' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>'],
        ['value' => $totalRelancesSent,   'label' => 'Relances envoyées','sub' => 'devis + factures',                'icon_bg' => 'bg-amber-50', 'icon_color' => 'text-amber-500',
         'icon' => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>'],
    ];
    @endphp

    @foreach ($kpis2 as $kpi)
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-50">
        <div class="flex items-start justify-between mb-4">
            <div class="{{ $kpi['icon_bg'] }} w-10 h-10 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="{{ $kpi['icon_color'] }}" style="width:18px;height:18px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">{!! $kpi['icon'] !!}</svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900 mb-0.5">{{ $kpi['value'] }}</p>
        <p class="text-sm text-gray-500 mb-1">{{ $kpi['label'] }}</p>
        <p class="text-xs text-gray-400">{{ $kpi['sub'] }}</p>
    </div>
    @endforeach
</div>

{{-- ── Charts row ────────────────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">

    {{-- Companies registered per month --}}
    <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-50 p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-semibold text-gray-900 text-sm">Inscriptions entreprises</h3>
                <p class="text-xs text-gray-400 mt-0.5">7 derniers mois</p>
            </div>
            <div class="w-8 h-8 bg-vert-profond/10 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-vert-profond" style="width:15px;height:15px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                    <polyline points="17 6 23 6 23 12"/>
                </svg>
            </div>
        </div>
        <canvas id="companiesChart" height="110"></canvas>
    </div>

    {{-- Quotes by status donut --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-50 p-6">
        <div class="mb-5">
            <h3 class="font-semibold text-gray-900 text-sm">Devis par statut</h3>
            <p class="text-xs text-gray-400 mt-0.5">Répartition actuelle</p>
        </div>
        <div class="flex justify-center mb-4">
            <canvas id="quotesDonut" width="160" height="160"></canvas>
        </div>
        <div class="space-y-1.5" id="quotes-legend"></div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mb-6">

    {{-- Relances sent per month --}}
    <div class="xl:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-50 p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-semibold text-gray-900 text-sm">Relances envoyées</h3>
                <p class="text-xs text-gray-400 mt-0.5">7 derniers mois</p>
            </div>
            <div class="w-8 h-8 bg-amber-50 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-amber-500" style="width:15px;height:15px"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <line x1="22" y1="2" x2="11" y2="13"/>
                    <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                </svg>
            </div>
        </div>
        <canvas id="relancesChart" height="110"></canvas>
    </div>

    {{-- Invoices by status donut --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-50 p-6">
        <div class="mb-5">
            <h3 class="font-semibold text-gray-900 text-sm">Factures par statut</h3>
            <p class="text-xs text-gray-400 mt-0.5">Répartition actuelle</p>
        </div>
        <div class="flex justify-center mb-4">
            <canvas id="invoicesDonut" width="160" height="160"></canvas>
        </div>
        <div class="space-y-1.5" id="invoices-legend"></div>
    </div>
</div>

{{-- ── Recent companies ──────────────────────────────────────────────────────── --}}
<div class="bg-white rounded-2xl shadow-sm border border-gray-50 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-50 flex items-center justify-between">
        <h3 class="font-semibold text-gray-900 text-sm">Entreprises récentes</h3>
        <a href="{{ route('admin.companies.index') }}" class="text-xs text-vert-profond hover:underline">Voir toutes →</a>
    </div>

    @if ($recentCompanies->isEmpty())
        <div class="py-12 text-center">
            <p class="text-gray-400 text-sm">Aucune entreprise inscrite pour l'instant.</p>
        </div>
    @else
        <div class="divide-y divide-gray-50">
            @foreach ($recentCompanies as $company)
                <div class="flex items-center gap-4 px-6 py-3.5 hover:bg-nude-warm/40 transition-colors">
                    @if ($company->logo)
                        <img src="{{ Storage::url($company->logo) }}"
                             class="w-9 h-9 rounded-full object-cover flex-shrink-0" alt="">
                    @else
                        <div class="w-9 h-9 rounded-full bg-vert-succes/15 flex items-center justify-center flex-shrink-0">
                            <span class="text-vert-profond text-sm font-semibold">{{ strtoupper(substr($company->company_name ?? '?', 0, 1)) }}</span>
                        </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ $company->company_name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $company->email }}</p>
                    </div>
                    @if ($company->niche)
                        <span class="hidden sm:block text-xs bg-beige text-gray-600 px-2.5 py-1 rounded-full flex-shrink-0">{{ $company->niche }}</span>
                    @endif
                    @if ($company->whatsapp_enabled && $company->wasender_api_key)
                        <span class="flex items-center gap-1 text-xs text-green-600 flex-shrink-0">
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> WA
                        </span>
                    @endif
                    <span class="text-xs text-gray-400 flex-shrink-0">{{ $company->created_at->locale('fr')->diffForHumans() }}</span>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
Chart.defaults.color = '#9CA3AF';

// ── Helpers ──────────────────────────────────────────────────────────────────
function monthLabel(ym) {
    const [y, m] = ym.split('-');
    const names = ['Jan','Fév','Mar','Avr','Mai','Juin','Juil','Aoû','Sep','Oct','Nov','Déc'];
    return names[parseInt(m) - 1];
}

function buildLegend(containerId, labels, data, colors) {
    const el = document.getElementById(containerId);
    if (!el) return;
    el.innerHTML = labels.map((l, i) => `
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background:${colors[i]}"></span>
                <span class="text-xs text-gray-600">${l}</span>
            </div>
            <span class="text-xs font-semibold text-gray-800">${data[i]}</span>
        </div>
    `).join('');
}

// ── Month data ────────────────────────────────────────────────────────────────
const monthKeys   = @json(array_keys($months->toArray()));
const monthLabels = monthKeys.map(monthLabel);

// ── Companies bar chart ────────────────────────────────────────────────────────
new Chart(document.getElementById('companiesChart'), {
    type: 'bar',
    data: {
        labels: monthLabels,
        datasets: [{
            label: 'Inscriptions',
            data: @json(array_values($months->toArray())),
            backgroundColor: '#1F7A5620',
            borderColor: '#1F7A56',
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ' ' + ctx.parsed.y + ' entreprise(s)' } } },
        scales: {
            x: { grid: { display: false }, border: { display: false } },
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#F3F4F6' }, border: { display: false } }
        }
    }
});

// ── Relances bar chart (devis + factures) ────────────────────────────────────
new Chart(document.getElementById('relancesChart'), {
    type: 'bar',
    data: {
        labels: monthLabels,
        datasets: [
            {
                label: 'Devis',
                data: @json(array_values($relancesPerMonth->toArray())),
                backgroundColor: '#3B82F620',
                borderColor: '#3B82F6',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Factures',
                data: @json(array_values($invoiceRelancesPerMonth->toArray())),
                backgroundColor: '#8B5CF620',
                borderColor: '#8B5CF6',
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                align: 'end',
                labels: { boxWidth: 10, boxHeight: 10, borderRadius: 5, useBorderRadius: true, padding: 16, font: { size: 11 } }
            },
            tooltip: { callbacks: { label: ctx => ' ' + ctx.dataset.label + ': ' + ctx.parsed.y + ' relance(s)' } }
        },
        scales: {
            x: { grid: { display: false }, border: { display: false } },
            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#F3F4F6' }, border: { display: false } }
        }
    }
});

// ── Quotes donut ──────────────────────────────────────────────────────────────
@php
$quoteLabels = ['En attente','Relancé','2ème relance','Accepté','Refusé','Sans suite'];
$quoteKeys   = ['en_attente','relance_1','relance_2','accepte','refuse','sans_suite'];
$quoteColors = ['#F59E0B','#3B82F6','#8B5CF6','#1F7A56','#EF4444','#9CA3AF'];
$quoteData   = array_map(fn($k) => $quotesByStatus[$k] ?? 0, $quoteKeys);
@endphp

(function() {
    const labels = @json($quoteLabels);
    const data   = @json($quoteData);
    const colors = @json($quoteColors);
    const total  = data.reduce((a, b) => a + b, 0);

    new Chart(document.getElementById('quotesDonut'), {
        type: 'doughnut',
        data: { labels, datasets: [{ data, backgroundColor: colors, borderWidth: 2, borderColor: '#fff', hoverOffset: 4 }] },
        options: {
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.parsed } }
            }
        },
        plugins: [{
            id: 'centerText',
            beforeDraw(chart) {
                const { ctx, chartArea: { top, bottom, left, right } } = chart;
                const cx = (left + right) / 2, cy = (top + bottom) / 2;
                ctx.save();
                ctx.font = 'bold 22px Inter, sans-serif'; ctx.fillStyle = '#111827'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.fillText(total, cx, cy - 9);
                ctx.font = '11px Inter, sans-serif'; ctx.fillStyle = '#9CA3AF';
                ctx.fillText('devis', cx, cy + 10);
                ctx.restore();
            }
        }]
    });

    buildLegend('quotes-legend', labels, data, colors);
})();

// ── Invoices donut ────────────────────────────────────────────────────────────
@php
$invLabels = ['En attente','Relancé avant','Relancé éch.','Relancé après','Payée','Impayée','Litige'];
$invKeys   = ['en_attente','relance_avant','relance_echeance','relance_apres','payee','impayee','litige'];
$invColors = ['#F59E0B','#3B82F6','#8B5CF6','#F97316','#1F7A56','#EF4444','#F43F5E'];
$invData   = array_map(fn($k) => $invoicesByStatus[$k] ?? 0, $invKeys);
@endphp

(function() {
    const labels = @json($invLabels);
    const data   = @json($invData);
    const colors = @json($invColors);
    const total  = data.reduce((a, b) => a + b, 0);

    new Chart(document.getElementById('invoicesDonut'), {
        type: 'doughnut',
        data: { labels, datasets: [{ data, backgroundColor: colors, borderWidth: 2, borderColor: '#fff', hoverOffset: 4 }] },
        options: {
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.parsed } }
            }
        },
        plugins: [{
            id: 'centerText',
            beforeDraw(chart) {
                const { ctx, chartArea: { top, bottom, left, right } } = chart;
                const cx = (left + right) / 2, cy = (top + bottom) / 2;
                ctx.save();
                ctx.font = 'bold 22px Inter, sans-serif'; ctx.fillStyle = '#111827'; ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                ctx.fillText(total, cx, cy - 9);
                ctx.font = '11px Inter, sans-serif'; ctx.fillStyle = '#9CA3AF';
                ctx.fillText('factures', cx, cy + 10);
                ctx.restore();
            }
        }]
    });

    buildLegend('invoices-legend', labels, data, colors);
})();
</script>

@endsection
