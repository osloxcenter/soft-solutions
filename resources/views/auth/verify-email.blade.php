<x-guest-layout>
    <div class="mb-6">
        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>

        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            {{ app()->getLocale() === 'en' ? 'Verify your email' : 'Vérifiez votre adresse email' }}
        </h2>

        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
            {{ app()->getLocale() === 'en'
                ? "Thanks for signing up! Before getting started, please verify your email address by clicking on the link we just emailed to you. If you didn't receive the email, we will gladly send you another."
                : "Merci pour votre inscription ! Avant de commencer, veuillez vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer. Si vous n'avez pas reçu l'email, nous vous en enverrons un autre avec plaisir." }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-medium text-emerald-800">
            {{ app()->getLocale() === 'en'
                ? 'A new verification link has been sent to the email address you provided during registration.'
                : 'Un nouveau lien de vérification a été envoyé à l’adresse email fournie lors de votre inscription.' }}
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3.5 px-4 rounded-xl shadow-md transition">
                {{ app()->getLocale() === 'en' ? 'Resend Verification Email' : 'Renvoyer l’email de vérification' }}
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="pt-4 border-t border-slate-100 text-center">
            @csrf

            <button type="submit" class="text-xs font-bold text-slate-500 hover:text-slate-900 underline transition">
                {{ app()->getLocale() === 'en' ? 'Log Out' : 'Se déconnecter' }}
            </button>
        </form>
    </div>
</x-guest-layout>