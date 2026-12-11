<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            {{ app()->getLocale() === 'en' ? 'Reset Password' : 'Nouveau mot de passe' }}
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            {{ app()->getLocale() === 'en' ? 'Choose a new secure password for your account.' : 'Choisissez un nouveau mot de passe sécurisé.' }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-xs font-bold uppercase text-slate-700 tracking-wide mb-1.5">
                {{ app()->getLocale() === 'en' ? 'Email Address' : 'Adresse Email' }}
            </label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                class="w-full text-sm border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <label for="password" class="block text-xs font-bold uppercase text-slate-700 tracking-wide mb-1.5">
                {{ app()->getLocale() === 'en' ? 'New Password' : 'Nouveau mot de passe' }}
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
            {{ app()->getLocale() === 'en' ? 'Reset Password' : 'Réinitialiser le mot de passe' }}
        </button>
    </form>
</x-guest-layout>