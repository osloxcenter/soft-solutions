<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            {{ app()->getLocale() === 'en' ? 'Log in' : 'Se connecter' }}
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            {{ app()->getLocale() === 'en' ? 'Access your workspace' : 'Accédez à votre espace' }}
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold uppercase text-slate-700 tracking-wide mb-1.5">
                {{ app()->getLocale() === 'en' ? 'Email Address' : 'Adresse Email' }}
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                class="w-full text-sm border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <div class="flex justify-between items-center mb-1.5">
                <label for="password" class="block text-xs font-bold uppercase text-slate-700 tracking-wide">
                    {{ app()->getLocale() === 'en' ? 'Password' : 'Mot de passe' }}
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs text-blue-600 hover:text-blue-800 transition font-semibold">
                        {{ app()->getLocale() === 'en' ? 'Forgot password?' : 'Mot de passe oublié ?' }}
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="w-full text-sm border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition">
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span class="ms-2 text-xs text-slate-600 font-medium">
                    {{ app()->getLocale() === 'en' ? 'Remember me' : 'Se souvenir de moi' }}
                </span>
            </label>
        </div>

        <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition">
            {{ app()->getLocale() === 'en' ? 'Log In' : 'Se connecter' }}
        </button>

        @if (Route::has('register'))
            <p class="text-center text-xs text-slate-500 pt-4 border-t border-slate-100 font-medium">
                {{ app()->getLocale() === 'en' ? "Don't have an account?" : "Pas encore de compte ?" }}
                <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-bold">
                    {{ app()->getLocale() === 'en' ? 'Register' : "S'inscrire" }}
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>