<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            {{ app()->getLocale() === 'en' ? 'Forgot Password' : 'Mot de passe oublié' }}
        </h2>
        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
            {{ app()->getLocale() === 'en'
                ? 'Enter your email address and we will send you a link to reset your password.'
                : 'Indiquez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.' }}
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold uppercase text-slate-700 tracking-wide mb-1.5">
                {{ app()->getLocale() === 'en' ? 'Email Address' : 'Adresse Email' }}
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full text-sm border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition">
            {{ app()->getLocale() === 'en' ? 'Send Reset Link' : 'Envoyer le lien de réinitialisation' }}
        </button>

        <p class="text-center text-xs text-slate-500 pt-4 border-t border-slate-100 font-medium">
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-bold">
                &larr; {{ app()->getLocale() === 'en' ? 'Back to login' : 'Retour à la connexion' }}
            </a>
        </p>
    </form>
</x-guest-layout>