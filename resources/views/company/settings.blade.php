@extends('layouts.app')
@section('title', 'Paramètres')
@section('page-title', 'Paramètres')
@section('page-subtitle', 'Gérez votre profil et vos configurations')

@section('content')
<div class="max-w-2xl space-y-6">

    {{-- Profile --}}
    <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-6">
        <h3 class="font-semibold text-gray-900 text-sm mb-5 flex items-center gap-2">
            <div class="w-7 h-7 bg-nude-warm rounded-lg flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" class="text-vert-profond"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
            </div>
            Informations de l'entreprise
        </h3>

        @if (session('profile_saved'))
            <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-5">
                Profil mis à jour avec succès.
            </div>
        @endif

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

    {{-- WhatsApp --}}
    <div class="bg-white rounded-2xl border border-gray-50 shadow-sm p-6">
        <h3 class="font-semibold text-gray-900 text-sm mb-1 flex items-center gap-2">
            <div class="w-7 h-7 bg-green-50 rounded-lg flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" class="text-green-500"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
            </div>
            Configuration WhatsApp
        </h3>
        <p class="text-gray-400 text-xs mb-5 ml-9">Connectez votre compte <span class="font-medium text-gray-500">WaSender</span> pour envoyer des relances via WhatsApp</p>

        @if (session('whatsapp_saved'))
            <div class="bg-vert-succes/10 border border-vert-succes/20 text-vert-profond text-sm rounded-xl px-4 py-3 mb-5">
                Configuration WhatsApp mise à jour.
            </div>
        @endif

        <form method="POST" action="{{ route('company.settings.whatsapp') }}" class="space-y-4">
            @csrf

            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl">
                <div>
                    <p class="text-sm font-medium text-gray-900">Activer les relances WhatsApp</p>
                    <p class="text-xs text-gray-400 mt-0.5">Les relances seront envoyées par WhatsApp en plus de l'email</p>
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

</div>
@endsection
