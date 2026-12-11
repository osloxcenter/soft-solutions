<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            {{ app()->getLocale() === 'en' ? 'Create an account' : 'Créer un compte' }}
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            {{ app()->getLocale() === 'en' ? 'Join Soft Solutions Niger' : 'Rejoignez Soft Solutions Niger' }}
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold uppercase text-slate-700 tracking-wide mb-1.5">
                {{ app()->getLocale() === 'en' ? 'Full Name' : 'Nom complet' }}
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="w-full text-sm border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <label for="email" class="block text-xs font-bold uppercase text-slate-700 tracking-wide mb-1.5">
                {{ app()->getLocale() === 'en' ? 'Email Address' : 'Adresse Email' }}
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="w-full text-sm border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-xs font-bold uppercase text-slate-700 tracking-wide mb-1.5">
                {{ app()->getLocale() === 'en' ? 'Password' : 'Mot de passe' }}
            </label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full text-sm border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-bold uppercase text-slate-700 tracking-wide mb-1.5">
                {{ app()->getLocale() === 'en' ? 'Confirm Password' : 'Confirmer le mot de passe' }}
            </label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full text-sm border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition mt-2">
            {{ app()->getLocale() === 'en' ? 'Register' : "S'inscrire" }}
        </button>

        <p class="text-center text-xs text-slate-500 pt-4 border-t border-slate-100 font-medium">
            {{ app()->getLocale() === 'en' ? 'Already registered?' : 'Déjà inscrit ?' }}
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-bold">
                {{ app()->getLocale() === 'en' ? 'Log in' : 'Se connecter' }}
            </a>
        </p>
    </form>
</x-guest-layout>