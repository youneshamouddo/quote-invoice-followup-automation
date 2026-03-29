@extends('layouts.guest')
@section('title', 'Créer un compte')

@section('content')
<div>
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Créer un compte</h2>
        <p class="text-gray-500">Rejoignez SmartBiz Manager et automatisez vos relances.</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-6 space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('company.register') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- Company name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Nom de l'entreprise <span class="text-red-400">*</span></label>
            <input type="text" name="company_name" value="{{ old('company_name') }}" required
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm
                          placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                   placeholder="Acme SARL">
        </div>

        {{-- Email & Phone --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Email <span class="text-red-400">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm
                              placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                       placeholder="contact@acme.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Téléphone <span class="text-red-400">*</span></label>
                <input type="tel" name="phone" value="{{ old('phone') }}" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm
                              placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                       placeholder="+33 6 00 00 00 00">
            </div>
        </div>

        {{-- Niche --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Secteur d'activité <span class="text-red-400">*</span></label>
            <input type="text" name="niche" value="{{ old('niche') }}" required
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm
                          placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                   placeholder="ex: Agence marketing, BTP, Consulting...">
        </div>

{{-- Logo --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Logo <span class="text-gray-400 font-normal">(optionnel)</span></label>
            <label class="flex items-center gap-3 w-full px-4 py-3 rounded-xl border border-dashed border-gray-300 bg-white
                          cursor-pointer hover:border-vert-doux hover:bg-vert-doux/5 transition-all duration-150">
                <svg xmlns="http://www.w3.org/2000/svg" class="text-gray-400" style="width:20px;height:20px;flex-shrink:0"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                     stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <polyline points="21 15 16 10 5 21"/>
                </svg>
                <span class="text-sm text-gray-400" id="logo-label">Choisir une image (JPG, PNG · max 2Mo)</span>
                <input type="file" name="logo" accept="image/*" class="hidden"
                       onchange="document.getElementById('logo-label').textContent = this.files[0]?.name || 'Choisir une image'">
            </label>
        </div>

        {{-- Password --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Mot de passe <span class="text-red-400">*</span></label>
                <input type="password" name="password" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm
                              placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                       placeholder="Min. 8 caractères">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirmation <span class="text-red-400">*</span></label>
                <input type="password" name="password_confirmation" required
                       class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm
                              placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux transition-all"
                       placeholder="Répéter le mot de passe">
            </div>
        </div>

        <button type="submit"
                class="w-full bg-vert-profond hover:bg-vert-succes text-white font-semibold py-3.5 px-6 rounded-xl
                       transition-all duration-200 text-sm shadow-sm shadow-vert-profond/20 hover:shadow-md hover:shadow-vert-succes/20
                       active:scale-[0.98]">
            Créer mon compte
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-gray-500 text-sm">
            Déjà inscrit ?
            <a href="{{ route('company.login') }}" class="text-vert-profond font-semibold hover:text-vert-succes transition-colors">
                Se connecter
            </a>
        </p>
    </div>
</div>
@endsection
