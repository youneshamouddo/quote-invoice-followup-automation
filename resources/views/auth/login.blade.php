@extends('layouts.guest')
@section('title', 'Connexion')

@section('content')
<div>
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Bon retour !</h2>
        <p class="text-gray-500">Connectez-vous à votre espace entreprise.</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl px-4 py-3 mb-6">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('company.login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Adresse email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm
                          placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux
                          transition-all duration-150"
                   placeholder="vous@entreprise.com">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Mot de passe</label>
            <input type="password" name="password" required autocomplete="current-password"
                   class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white text-gray-900 text-sm
                          placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-vert-doux/50 focus:border-vert-doux
                          transition-all duration-150"
                   placeholder="••••••••">
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer select-none">
                <input type="checkbox" name="remember"
                       class="w-4 h-4 rounded border-gray-300 text-vert-profond focus:ring-vert-doux accent-vert-profond">
                <span class="text-sm text-gray-600">Se souvenir de moi</span>
            </label>
        </div>

        <button type="submit"
                class="w-full bg-vert-profond hover:bg-vert-succes text-white font-semibold py-3.5 px-6 rounded-xl
                       transition-all duration-200 text-sm shadow-sm shadow-vert-profond/20 hover:shadow-md hover:shadow-vert-succes/20
                       active:scale-[0.98]">
            Se connecter
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-gray-500 text-sm">
            Pas encore de compte ?
            <a href="{{ route('company.register') }}" class="text-vert-profond font-semibold hover:text-vert-succes transition-colors">
                Créer un compte
            </a>
        </p>
    </div>

    <div class="mt-8 pt-6 border-t border-gray-100 text-center">
        <a href="{{ route('admin.login') }}" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">
            Accès administrateur →
        </a>
    </div>
</div>
@endsection
