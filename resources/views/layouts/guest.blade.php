<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SOFT SOLUTIONS Tech & Ingénierie') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Inter'] text-slate-900 antialiased">

    {{-- Outer Container: Dark #0B192C on Mobile & Tablet, Split Screen on Desktop (lg:) --}}
    <div class="min-h-screen w-full flex flex-col lg:flex-row bg-[#0B192C] relative overflow-hidden">

        {{-- TABLET-ONLY BACKGROUND IMAGE (hidden on mobile <640px and hidden on desktop >=1024px) --}}
        <div class="hidden sm:block lg:hidden absolute inset-0 z-0 pointer-events-none">
            <img src="{{ asset('images/hero/hero-bg.avif') }}"
                 alt="Background"
                 class="w-full h-full object-cover object-center opacity-25">
            <div class="absolute inset-0 bg-gradient-to-b from-[#0B192C]/85 via-[#0B192C]/75 to-[#0B192C]/90"></div>
        </div>

        {{-- LEFT / TOP BRANDING PANEL --}}
        <div class="w-full lg:w-1/2 text-white flex flex-col justify-between p-6 sm:p-10 lg:p-16 relative z-10">
            {{-- Subtle Blueprint Grid on Desktop --}}
            <div class="hidden lg:block absolute inset-0 opacity-10 bg-[linear-gradient(to_right,#1e293b_1px,transparent_1px),linear-gradient(to_bottom,#1e293b_1px,transparent_1px)] bg-[size:3.5rem_3.5rem] pointer-events-none"></div>

            {{-- Top Navbar: Logo + Back to site --}}
            <div class="relative z-10 flex items-center justify-between gap-4 max-w-lg lg:max-w-none mx-auto lg:mx-0 w-full">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-emerald-600 flex items-center justify-center text-white font-extrabold text-lg shadow">
                        SS
                    </div>
                    <div>
                        <span class="block font-extrabold tracking-tight leading-none text-white">SOFT SOLUTIONS</span>
                        <span class="block text-[11px] font-medium text-emerald-400 mt-0.5">Tech & Ingénierie</span>
                    </div>
                </a>

                <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-300 hover:text-white transition">
                    &larr; {{ app()->getLocale() === 'en' ? 'Back to site' : 'Retour au site' }}
                </a>
            </div>

            {{-- Title, Slogan & Partner Logos --}}
            <div class="my-auto pt-8 pb-4 lg:py-12 relative z-10 max-w-lg mx-auto lg:mx-0 w-full">
                <h1 class="text-2xl sm:text-4xl xl:text-5xl font-extrabold tracking-tight leading-tight uppercase">
                    SOFT SOLUTIONS <br>
                    <span class="text-emerald-400">
                        Tech & Ingénierie 🇳🇪
                    </span>
                </h1>

                <p class="mt-3 sm:mt-4 text-sm sm:text-lg text-slate-300 font-medium leading-relaxed">
                    {{ app()->getLocale() === 'en'
                        ? 'Your trusted Tech partner in Niger'
                        : 'Votre partenaire Tech de confiance au Niger' }}
                </p>

                {{-- Partner Logos (Shown on Desktop Left Panel) --}}
                <div class="hidden lg:block mt-10 pt-8 border-t border-slate-800">
                    <span class="block text-[11px] font-bold tracking-widest text-slate-400 uppercase mb-4">
                        {{ app()->getLocale() === 'en' ? 'Official Partners / Brands' : 'Partenaires Officiels / Marques' }}
                    </span>

                    <div class="bg-white/95 rounded-2xl p-5 shadow-lg grid grid-cols-3 gap-5 items-center justify-items-center">
                        <img src="{{ asset('images/Partener_brand/autodesk.svg') }}" alt="Autodesk" class="h-6 sm:h-7 w-auto object-contain">
                        <img src="{{ asset('images/Partener_brand/graphisoft.svg') }}" alt="Graphisoft" class="h-7 sm:h-8 w-auto object-contain">
                        <img src="{{ asset('images/Partener_brand/trimble.svg') }}" alt="Trimble" class="h-6 sm:h-7 w-auto object-contain">
                        <img src="{{ asset('images/Partener_brand/bentley.svg') }}" alt="Bentley Systems" class="h-7 sm:h-8 w-auto object-contain">
                        <img src="{{ asset('images/Partener_brand/microsoft.svg') }}" alt="Microsoft" class="h-6 sm:h-7 w-auto object-contain">
                        <img src="{{ asset('images/Partener_brand/cypecad.svg') }}" alt="Cypecad MEP" class="h-7 sm:h-8 w-auto object-contain">
                    </div>
                </div>
            </div>

            {{-- Desktop Bottom Footer (hidden below 1024px, shown at bottom of page on mobile/tablet) --}}
            <div class="hidden lg:flex relative z-10 text-xs text-slate-400 justify-between items-center">
                <span>© {{ date('Y') }} Soft Solutions Niger</span>
                <div class="flex items-center gap-2 font-semibold">
                    <a href="{{ route('lang.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'text-emerald-400' : 'hover:text-white' }}">FR</a>
                    <span class="text-slate-700">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'text-emerald-400' : 'hover:text-white' }}">EN</a>
                </div>
            </div>
        </div>

        {{-- RIGHT / CENTER FORM PANEL --}}
        <div class="w-full lg:w-1/2 flex-1 flex items-center justify-center px-4 py-6 sm:px-8 sm:py-8 lg:p-20 lg:bg-white relative z-10">
            {{-- White Card on Mobile/Tablet, Seamless White Panel on Desktop --}}
            <div class="w-full max-w-md bg-white rounded-2xl lg:rounded-none p-6 sm:p-10 lg:p-0 shadow-2xl lg:shadow-none">
                {{ $slot }}
            </div>
        </div>

        {{-- MOBILE & TABLET BOTTOM FOOTER (< 1024px) --}}
        <div class="lg:hidden relative z-10 px-6 py-6 text-xs text-slate-400 flex justify-between items-center max-w-lg mx-auto w-full">
            <span>© {{ date('Y') }} Soft Solutions Niger</span>
            <div class="flex items-center gap-2 font-semibold">
                <a href="{{ route('lang.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'text-emerald-400' : 'hover:text-white' }}">FR</a>
                <span class="text-slate-700">|</span>
                <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'text-emerald-400' : 'hover:text-white' }}">EN</a>
            </div>
        </div>

    </div>
</body>
</html>