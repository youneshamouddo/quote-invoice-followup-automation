@extends('layouts.guest')
@section('title', 'Administration · Connexion')

@section('content')
<div>
    <div class="mb-8">
        <div class="inline-flex items-center gap-2 bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 text-xs font-medium px-3 py-1.5 rounded-full mb-4 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:12px;height:12px" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            Espace administrateur
        </div>
        <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2 transition-colors">Administration</h2>
        <p class="text-gray-500 dark:text-gray-400 transition-colors">Connectez-vous pour gérer la plateforme.</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 text-sm rounded-xl px-4 py-3 mb-6 transition-colors">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5 transition-colors">Adresse email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white text-sm
                          placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-400/40 focus:border-gray-400 dark:focus:border-gray-500
                          transition-all duration-150"
                   placeholder="admin@smartbizmanager.com">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5 transition-colors">Mot de passe</label>
            <input type="password" name="password" required autocomplete="current-password"
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white text-sm
                          placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-400/40 focus:border-gray-400 dark:focus:border-gray-500
                          transition-all duration-150"
                   placeholder="••••••••">
        </div>

        <button type="submit"
                class="w-full bg-gray-900 dark:bg-white hover:bg-gray-800 dark:hover:bg-gray-100 text-white dark:text-gray-900 font-semibold py-3.5 px-6 rounded-xl
                       transition-all duration-200 text-sm active:scale-[0.98]">
            Accéder à l'administration
        </button>
    </form>

    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800 text-center transition-colors">
        <a href="{{ route('company.login') }}" class="text-xs text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
            ← Retour à l'espace entreprise
        </a>
    </div>
</div>
@endsection
