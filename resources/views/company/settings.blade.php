@extends('layouts.app')
@section('title', 'Paramètres')
@section('page-title', 'Paramètres')
@section('page-subtitle', 'Gérez votre profil et vos configurations')

@section('content')
@php $tab = request('tab', 'profil'); @endphp
<div class="max-w-2xl">

    {{-- Tabs --}}
    <div class="flex gap-1 bg-gray-100 p-1 rounded-2xl mb-6 w-fit">
        @foreach([
            'profil'   => 'Profil',
            'relances' => 'Devis',
            'factures' => 'Factures',
            'whatsapp' => 'WhatsApp',
        ] as $key => $label)
        <a href="?tab={{ $key }}"
           class="px-5 py-2 rounded-xl text-sm font-medium transition-all
                  {{ $tab === $key ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700' }}">
            {{ $label }}
            @if ($key === 'whatsapp' && auth()->user()->whatsapp_enabled && auth()->user()->wasender_api_key)
                <span class="ml-1.5 inline-block w-1.5 h-1.5 rounded-full bg-green-500 align-middle"></span>
            @endif
        </a>
        @endforeach
    </div>

    {{-- ── Profil ───────────────────────────────────────────────────────────── --}}
    @if ($tab === 'profil')

        @if (session('profile_saved'))
            <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-5">
                Profil mis à jour avec succès.
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-6">
            <form method="POST" action="{{ route('company.settings.profile') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom de l'entreprise</label>
                        <input type="text" name="company_name" value="{{ old('company_name', auth()->user()->company_name) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Téléphone</label>
                        <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Secteur d'activité</label>
                        <input type="text" name="niche" value="{{ old('niche', auth()->user()->niche) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Logo</label>
                        <div class="flex items-center gap-4">
                            @if (auth()->user()->logo)
                                <img src="{{ Storage::url(auth()->user()->logo) }}"
                                     class="w-12 h-12 rounded-xl object-cover flex-shrink-0" alt="">
                            @else
                                <div class="w-12 h-12 rounded-xl bg-nude-warm flex items-center justify-center flex-shrink-0">
                                    <span class="text-vert-profond font-bold">{{ strtoupper(substr(auth()->user()->display_name, 0, 1)) }}</span>
                                </div>
                            @endif
                            <label class="flex-1 flex items-center gap-2 px-4 py-2.5 rounded-xl border border-dashed border-gray-300
                                          hover:border-vert-doux hover:bg-vert-doux/5 cursor-pointer transition-all text-sm text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="17 8 12 3 7 8"/>
                                    <line x1="12" y1="3" x2="12" y2="15"/>
                                </svg>
                                <span id="logo-name">Changer le logo</span>
                                <input type="file" name="logo" accept="image/*" class="hidden"
                                       onchange="document.getElementById('logo-name').textContent = this.files[0]?.name || 'Changer le logo'">
                            </label>
                        </div>
                    </div>
                </div>

                @if ($errors->any())
                    <p class="text-red-500 text-xs">{{ $errors->first() }}</p>
                @endif

                <button type="submit"
                        class="bg-vert-profond hover:bg-vert-succes text-white font-medium text-sm px-5 py-2.5 rounded-xl transition-all active:scale-95">
                    Enregistrer
                </button>
            </form>
        </div>

    {{-- ── Devis relances ───────────────────────────────────────────────────── --}}
    @elseif ($tab === 'relances')

        @if (session('delays_saved'))
            <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:13px;height:13px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Délais enregistrés.
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-6">
            <p class="text-xs text-gray-400 mb-5">Appliqués automatiquement à chaque devis confirmé</p>

            <form method="POST" action="{{ route('company.settings.delays') }}" class="space-y-6">
                @csrf

                {{-- Relance 1 --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-md bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 font-bold" style="font-size:10px">1</span>
                            Première relance — délai après confirmation
                        </span>
                    </label>
                    @php $d1 = auth()->user()->relance_1_delay_days ?? 15; @endphp
                    <div class="flex flex-wrap gap-2">
                        @foreach(['7' => '7 jours', '15' => '15 jours'] as $val => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="relance_1_delay_days" value="{{ $val }}" class="peer sr-only"
                                   {{ (int)$d1 === (int)$val ? 'checked' : '' }}
                                   onchange="toggleDelayInput('d1-custom', false)">
                            <span class="inline-block px-4 py-2 rounded-xl text-sm border border-gray-200 text-gray-600
                                         peer-checked:bg-vert-profond peer-checked:text-white peer-checked:border-vert-profond
                                         hover:border-gray-300 transition-all">{{ $label }}</span>
                        </label>
                        @endforeach
                        <label class="cursor-pointer">
                            <input type="radio" name="relance_1_delay_days"
                                   value="{{ !in_array((int)$d1, [7,15]) ? $d1 : 'custom' }}"
                                   class="peer sr-only" id="d1-custom-radio"
                                   {{ !in_array((int)$d1, [7,15]) ? 'checked' : '' }}
                                   onchange="toggleDelayInput('d1-custom', true)">
                            <span class="inline-block px-4 py-2 rounded-xl text-sm border border-gray-200 text-gray-600
                                         peer-checked:bg-vert-profond peer-checked:text-white peer-checked:border-vert-profond
                                         hover:border-gray-300 transition-all">Personnalisé</span>
                        </label>
                    </div>
                    <div id="d1-custom" class="{{ !in_array((int)$d1, [7,15]) ? '' : 'hidden' }} mt-3">
                        <input type="number" min="1" max="365"
                               value="{{ !in_array((int)$d1, [7,15]) ? $d1 : '' }}"
                               placeholder="Nombre de jours"
                               oninput="document.getElementById('d1-custom-radio').value = this.value || 'custom'"
                               class="w-44 px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                </div>

                {{-- Relance 2 --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-md bg-purple-50 border border-purple-100 flex items-center justify-center text-purple-600 font-bold" style="font-size:10px">2</span>
                            Deuxième relance — délai après la première
                        </span>
                    </label>
                    @php $d2 = auth()->user()->relance_2_delay_days ?? 15; @endphp
                    <div class="flex flex-wrap gap-2">
                        @foreach(['7' => '7 jours', '15' => '15 jours'] as $val => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="relance_2_delay_days" value="{{ $val }}" class="peer sr-only"
                                   {{ (int)$d2 === (int)$val ? 'checked' : '' }}
                                   onchange="toggleDelayInput('d2-custom', false)">
                            <span class="inline-block px-4 py-2 rounded-xl text-sm border border-gray-200 text-gray-600
                                         peer-checked:bg-vert-profond peer-checked:text-white peer-checked:border-vert-profond
                                         hover:border-gray-300 transition-all">{{ $label }}</span>
                        </label>
                        @endforeach
                        <label class="cursor-pointer">
                            <input type="radio" name="relance_2_delay_days"
                                   value="{{ !in_array((int)$d2, [7,15]) ? $d2 : 'custom' }}"
                                   class="peer sr-only" id="d2-custom-radio"
                                   {{ !in_array((int)$d2, [7,15]) ? 'checked' : '' }}
                                   onchange="toggleDelayInput('d2-custom', true)">
                            <span class="inline-block px-4 py-2 rounded-xl text-sm border border-gray-200 text-gray-600
                                         peer-checked:bg-vert-profond peer-checked:text-white peer-checked:border-vert-profond
                                         hover:border-gray-300 transition-all">Personnalisé</span>
                        </label>
                    </div>
                    <div id="d2-custom" class="{{ !in_array((int)$d2, [7,15]) ? '' : 'hidden' }} mt-3">
                        <input type="number" min="1" max="365"
                               value="{{ !in_array((int)$d2, [7,15]) ? $d2 : '' }}"
                               placeholder="Nombre de jours"
                               oninput="document.getElementById('d2-custom-radio').value = this.value || 'custom'"
                               class="w-44 px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                </div>

                <button type="submit"
                        class="bg-vert-profond hover:bg-vert-succes text-white font-medium text-sm px-5 py-2.5 rounded-xl transition-all active:scale-95">
                    Enregistrer les délais
                </button>
            </form>
        </div>

    {{-- ── Factures relances ────────────────────────────────────────────────── --}}
    @elseif ($tab === 'factures')

        @if (session('invoice_delays_saved'))
            <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:13px;height:13px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                Délais factures enregistrés.
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-6">
            <p class="text-xs text-gray-400 mb-1">Les relances de facture sont calculées par rapport à la <strong class="text-gray-600">date d'échéance</strong>.</p>
            <p class="text-xs text-gray-400 mb-5">Configurez ci-dessous les délais appliqués automatiquement à chaque nouvelle facture.</p>

            <form method="POST" action="{{ route('company.settings.invoice-delays') }}" class="space-y-6">
                @csrf

                {{-- Avant échéance --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-md bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 font-bold" style="font-size:10px">1</span>
                            Rappel avant échéance
                        </span>
                    </label>
                    <p class="text-xs text-gray-400 mb-2">Envoyé X jours <strong>avant</strong> la date d'échéance</p>
                    @php $before = auth()->user()->invoice_relance_before_days ?? 3; @endphp
                    <div class="flex flex-wrap gap-2">
                        @foreach(['3' => '3 jours', '7' => '7 jours'] as $val => $lbl)
                        <label class="cursor-pointer">
                            <input type="radio" name="invoice_relance_before_days" value="{{ $val }}" class="peer sr-only"
                                   {{ (int)$before === (int)$val ? 'checked' : '' }}
                                   onchange="toggleDelayInput('before-custom', false)">
                            <span class="inline-block px-4 py-2 rounded-xl text-sm border border-gray-200 text-gray-600
                                         peer-checked:bg-vert-profond peer-checked:text-white peer-checked:border-vert-profond
                                         hover:border-gray-300 transition-all">{{ $lbl }}</span>
                        </label>
                        @endforeach
                        <label class="cursor-pointer">
                            <input type="radio" name="invoice_relance_before_days"
                                   value="{{ !in_array((int)$before, [3,7]) ? $before : 'custom' }}"
                                   class="peer sr-only" id="before-custom-radio"
                                   {{ !in_array((int)$before, [3,7]) ? 'checked' : '' }}
                                   onchange="toggleDelayInput('before-custom', true)">
                            <span class="inline-block px-4 py-2 rounded-xl text-sm border border-gray-200 text-gray-600
                                         peer-checked:bg-vert-profond peer-checked:text-white peer-checked:border-vert-profond
                                         hover:border-gray-300 transition-all">Personnalisé</span>
                        </label>
                    </div>
                    <div id="before-custom" class="{{ !in_array((int)$before, [3,7]) ? '' : 'hidden' }} mt-3">
                        <input type="number" min="1" max="365"
                               value="{{ !in_array((int)$before, [3,7]) ? $before : '' }}"
                               placeholder="Nombre de jours"
                               oninput="document.getElementById('before-custom-radio').value = this.value || 'custom'"
                               class="w-44 px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                </div>

                {{-- Après échéance --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-md bg-orange-50 border border-orange-100 flex items-center justify-center text-orange-600 font-bold" style="font-size:10px">3</span>
                            Mise en demeure après échéance
                        </span>
                    </label>
                    <p class="text-xs text-gray-400 mb-2">Envoyée X jours <strong>après</strong> la date d'échéance</p>
                    @php $after = auth()->user()->invoice_relance_after_days ?? 7; @endphp
                    <div class="flex flex-wrap gap-2">
                        @foreach(['7' => '7 jours', '15' => '15 jours'] as $val => $lbl)
                        <label class="cursor-pointer">
                            <input type="radio" name="invoice_relance_after_days" value="{{ $val }}" class="peer sr-only"
                                   {{ (int)$after === (int)$val ? 'checked' : '' }}
                                   onchange="toggleDelayInput('after-custom', false)">
                            <span class="inline-block px-4 py-2 rounded-xl text-sm border border-gray-200 text-gray-600
                                         peer-checked:bg-vert-profond peer-checked:text-white peer-checked:border-vert-profond
                                         hover:border-gray-300 transition-all">{{ $lbl }}</span>
                        </label>
                        @endforeach
                        <label class="cursor-pointer">
                            <input type="radio" name="invoice_relance_after_days"
                                   value="{{ !in_array((int)$after, [7,15]) ? $after : 'custom' }}"
                                   class="peer sr-only" id="after-custom-radio"
                                   {{ !in_array((int)$after, [7,15]) ? 'checked' : '' }}
                                   onchange="toggleDelayInput('after-custom', true)">
                            <span class="inline-block px-4 py-2 rounded-xl text-sm border border-gray-200 text-gray-600
                                         peer-checked:bg-vert-profond peer-checked:text-white peer-checked:border-vert-profond
                                         hover:border-gray-300 transition-all">Personnalisé</span>
                        </label>
                    </div>
                    <div id="after-custom" class="{{ !in_array((int)$after, [7,15]) ? '' : 'hidden' }} mt-3">
                        <input type="number" min="1" max="365"
                               value="{{ !in_array((int)$after, [7,15]) ? $after : '' }}"
                               placeholder="Nombre de jours"
                               oninput="document.getElementById('after-custom-radio').value = this.value || 'custom'"
                               class="w-44 px-4 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all">
                    </div>
                </div>

                <div class="p-4 bg-blue-50 rounded-xl border border-blue-100">
                    <p class="text-xs text-blue-700">
                        <strong>Note :</strong> La relance à l'échéance (n°2) est toujours envoyée le jour même de l'échéance — aucun délai à configurer.
                    </p>
                </div>

                <button type="submit"
                        class="bg-vert-profond hover:bg-vert-succes text-white font-medium text-sm px-5 py-2.5 rounded-xl transition-all active:scale-95">
                    Enregistrer les délais
                </button>
            </form>
        </div>

    {{-- ── WhatsApp ──────────────────────────────────────────────────────────── --}}
    @else

        @if (session('whatsapp_saved'))
            <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-5">
                Configuration WhatsApp mise à jour.
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-6">
            <p class="text-xs text-gray-400 mb-5">Connectez votre compte <span class="font-medium text-gray-500">WaSender</span> pour envoyer des relances via WhatsApp</p>

            <form method="POST" action="{{ route('company.settings.whatsapp') }}" class="space-y-4">
                @csrf

                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                    <div>
                        <p class="text-sm font-medium text-gray-900">Activer les relances WhatsApp</p>
                        <p class="text-xs text-gray-400 mt-0.5">Les relances seront envoyées par WhatsApp</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="whatsapp_enabled" value="1" class="sr-only peer"
                               {{ auth()->user()->whatsapp_enabled ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer
                                    peer-checked:after:translate-x-full peer-checked:after:border-white
                                    after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                    after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all
                                    peer-checked:bg-vert-profond"></div>
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Clé API WaSender
                        <span class="text-gray-400 font-normal">(disponible dans votre dashboard WaSender)</span>
                    </label>
                    <input type="password" name="wasender_api_key"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                           placeholder="{{ auth()->user()->wasender_api_key ? '••••••••••••••••••••• (laisser vide pour conserver)' : 'Votre clé API WaSender...' }}">
                    @if (auth()->user()->wasender_api_key)
                        <p class="text-xs text-vert-profond mt-1.5 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            Clé configurée — laisser vide pour conserver
                        </p>
                    @endif
                </div>

                <button type="submit"
                        class="bg-vert-profond hover:bg-vert-succes text-white font-medium text-sm px-5 py-2.5 rounded-xl transition-all active:scale-95">
                    Enregistrer
                </button>
            </form>
        </div>

    @endif

</div>

<script>
function toggleDelayInput(id, show) {
    document.getElementById(id).classList.toggle('hidden', !show);
}
</script>
@endsection
