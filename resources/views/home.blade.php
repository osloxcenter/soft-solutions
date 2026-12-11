<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SOFT SOLUTIONS Tech & Ingénierie | Niamey, Niger</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-['Inter'] text-slate-800 bg-white antialiased" x-data="{ mobileMenu: false, quoteModal: false, quoteSubject: '' }">

    {{-- TOP UTILITY BAR --}}
    <div class="bg-[#0B192C] text-slate-300 text-xs py-2 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap justify-between items-center gap-2">
            <div class="flex flex-wrap items-center gap-4">
                <span>🇳🇪 Niamey, Niger</span>
                <a href="tel:+22796227914" class="hover:text-white transition">Tél: +227 96 22 79 14</a>
                <a href="mailto:kader.hamidou@softsolutions.ne" class="hidden md:inline hover:text-white transition">Email: kader.hamidou@softsolutions.ne</a>
                <span class="hidden xl:inline text-slate-400">CEO & Fondateur: HAMIDOU DOULA Kader</span>
            </div>
            <div class="flex items-center gap-2 font-semibold">
                <a href="{{ route('lang.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'text-emerald-400' : 'hover:text-white' }}">FR</a>
                <span class="text-slate-600">|</span>
                <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'text-emerald-400' : 'hover:text-white' }}">EN</a>
            </div>
        </div>
    </div>

    {{-- MAIN NAVIGATION BAR --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#0B192C] to-emerald-600 flex items-center justify-center text-white font-extrabold text-lg shadow">
                    SS
                </div>
                <div>
                    <span class="block font-extrabold text-slate-900 tracking-tight leading-none">SOFT SOLUTIONS</span>
                    <span class="block text-[11px] font-medium text-emerald-600 mt-0.5">Tech & Ingénierie</span>
                </div>
            </a>

            {{-- Desktop Nav Links --}}
            <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold">
                <a href="{{ route('home') }}" class="text-emerald-600 transition">
                    {{ app()->getLocale() === 'en' ? 'Home' : 'Accueil' }}
                </a>
                <a href="{{ route('products.index') }}" class="text-slate-700 hover:text-emerald-600 transition">
                    {{ app()->getLocale() === 'en' ? 'Products' : 'Produits' }}
                </a>
                <a href="{{ route('formations.index') }}" class="text-slate-700 hover:text-emerald-600 transition">
                    {{ app()->getLocale() === 'en' ? 'Training' : 'Formations' }}
                </a>
                <a href="#consulting" class="text-slate-700 hover:text-emerald-600 transition">Consulting</a>
                <a href="#apropos" class="text-slate-700 hover:text-emerald-600 transition">
                    {{ app()->getLocale() === 'en' ? 'About' : 'À propos' }}
                </a>
            </nav>

            {{-- Auth & Contact CTAs --}}
            <div class="hidden lg:flex items-center gap-3">
                @auth
                    <div x-data="{ userDropdown: false }"
                        @mouseenter="userDropdown = true"
                        @mouseleave="userDropdown = false"
                        class="relative">

                        {{-- User Icon Trigger Button --}}
                        <button type="button"
                                @click="userDropdown = !userDropdown"
                                aria-label="User menu"
                                title="{{ auth()->user()->name }}"
                                class="w-10 h-10 rounded-full bg-[#0B192C] hover:bg-emerald-600 text-white flex items-center justify-center shadow-sm border border-slate-200 transition focus:outline-none focus:ring-2 focus:ring-emerald-500/40">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </button>

                        {{-- Dropdown Menu (Profile, Dashboard, Log Out) --}}
                        <div x-show="userDropdown"
                            x-cloak
                            x-transition:enter="transition ease-out duration-150"
                            x-transition:enter-start="opacity-0 translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-100"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-1"
                            class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-200 py-2 z-50">

                            {{-- User Info Header --}}
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] font-semibold text-emerald-600 uppercase">{{ auth()->user()->role->value }}</p>
                            </div>

                            {{-- Profile --}}
                            <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-emerald-600 transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>{{ app()->getLocale() === 'en' ? 'Profile' : 'Profil' }}</span>
                            </a>

                            {{-- Dashboard --}}
                            <a href="{{ route('dashboard') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-emerald-600 transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            <div class="my-1 border-t border-slate-100"></div>

                            {{-- Log Out --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition text-left">
                                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>{{ app()->getLocale() === 'en' ? 'Log Out' : 'Se déconnecter' }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-emerald-600 px-3 py-2">
                        {{ app()->getLocale() === 'en' ? 'Log in' : 'Se connecter' }}
                    </a>
                @endauth

                <button type="button" @click="quoteSubject = ''; quoteModal = true"
                    class="bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-sm transition">
                    {{ app()->getLocale() === 'en' ? 'Contact Us' : 'Contactez-nous' }}
                </button>
            </div>

            {{-- Mobile Hamburger --}}
            <button @click="mobileMenu = !mobileMenu" class="lg:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-cloak class="lg:hidden bg-white border-t border-slate-200 px-4 py-4 space-y-2 text-sm font-semibold">
            <a href="{{ route('home') }}" class="block py-2 text-emerald-600">{{ app()->getLocale() === 'en' ? 'Home' : 'Accueil' }}</a>
            <a href="{{ route('products.index') }}" class="block py-2 text-slate-700">{{ app()->getLocale() === 'en' ? 'Products' : 'Produits' }}</a>
            <a href="{{ route('formations.index') }}" class="block py-2 text-slate-700">{{ app()->getLocale() === 'en' ? 'Training' : 'Formations' }}</a>
            <a href="#apropos" class="block py-2 text-slate-700">{{ app()->getLocale() === 'en' ? 'About' : 'À propos' }}</a>
            @auth
            <div class="pt-2 border-t border-slate-100 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block py-2 text-slate-700">
                    {{ app()->getLocale() === 'en' ? 'Profile' : 'Profil' }}
                </a>
                <a href="{{ route('dashboard') }}" class="block py-2 text-blue-600">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left py-2 text-red-600">
                        {{ app()->getLocale() === 'en' ? 'Log Out' : 'Se déconnecter' }}
                    </button>
                </form>
            </div>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-slate-700">
                    {{ app()->getLocale() === 'en' ? 'Log in' : 'Se connecter' }}
                </a>
            @endauth

        </div>

        

    </header>

    {{-- FLASH NOTIFICATION --}}
    @if(session('success'))
        <div class="bg-emerald-600 text-white text-sm font-medium py-3 px-4 text-center shadow">
            {{ session('success') }}
        </div>
    @endif

    {{-- HERO SLIDER SECTION --}}
    <section
        x-data="{
            activeSlide: 0,
            slides: [
                {
                    image: '{{ asset('images/hero/hero-bg.avif') }}',
                    badgeFr: 'INGÉNIERIE & SOLUTIONS LOGICIELLES',
                    badgeEn: 'ENGINEERING & SOFTWARE SOLUTIONS',
                    titleFr: 'LE LEADER DES SOLUTIONS LOGICIELLES & FORMATIONS TECHNIQUES AU NIGER',
                    titleEn: 'THE LEADER IN SOFTWARE SOLUTIONS & TECHNICAL TRAINING IN NIGER',
                    subFr: 'Vente de licences officielles (BTP, Génie Civil, Topographie, Mines, Comptabilité) et formations professionnelles certifiées.',
                    subEn: 'Official software licenses (Construction, Civil Engineering, Surveying, Mining, Accounting) and certified professional training.'
                },
                {
                    image: '{{ asset('images/hero/Formation.jpg') }}',
                    badgeFr: 'CENTRE DE FORMATION CERTIFIÉ',
                    badgeEn: 'CERTIFIED TRAINING CENTER',
                    titleFr: 'FORMATIONS PRATIQUES SUR AUTOCAD, REVIT, CIVIL 3D, PLAXIS & SAGE',
                    titleEn: 'HANDS-ON TRAINING IN AUTOCAD, REVIT, CIVIL 3D, PLAXIS & SAGE',
                    subFr: 'Montée en compétence de vos équipes techniques en présentiel à Niamey, en intra-entreprise ou à distance.',
                    subEn: 'Upskill your technical teams in person in Niamey, on-site at your company, or remotely.'
                },
                {
                    image: '{{ asset('images/hero/software_sale.jpg') }}',
                    badgeFr: 'DISTRIBUTEUR & PARTENAIRE OFFICIEL',
                    badgeEn: 'OFFICIAL DISTRIBUTOR & PARTNER',
                    titleFr: 'LICENCES LOGICIELLES OFFICIELLES POUR ENTREPRISES & BUREAUX D’ÉTUDES',
                    titleEn: 'OFFICIAL SOFTWARE LICENSES FOR COMPANIES & ENGINEERING FIRMS',
                    subFr: 'Déploiement, installation et assistance technique réactive au Niger pour tous vos outils métiers.',
                    subEn: 'Deployment, installation, and responsive technical support in Niger for all your professional software tools.'
                }
            ],
            timer: null,
            start() {
                this.timer = setInterval(() => {
                    this.next();
                }, 5000);
            },
            stop() {
                clearInterval(this.timer);
            },
            next() {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
            },
            prev() {
                this.activeSlide = (this.activeSlide - 1 + this.slides.length) % this.slides.length;
            }
        }"
        x-init="start()"
        @mouseenter="stop()"
        @mouseleave="start()"
        class="relative bg-[#081526] text-white overflow-hidden min-h-[540px] flex items-center">

        {{-- Slides Background Images --}}
        <template x-for="(slide, index) in slides" :key="index">
            <div
                x-show="activeSlide === index"
                x-transition:enter="transition ease-out duration-700"
                x-transition:enter-start="opacity-0 scale-105"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-500"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="absolute inset-0">
                <img :src="slide.image" :alt="slide.titleFr" class="w-full h-full object-cover object-center">
                {{-- Dark Gradient Overlay for Text Contrast --}}
                <div class="absolute inset-0 bg-gradient-to-r from-[#081526]/95 via-[#0B192C]/80 to-[#081526]/35"></div>
            </div>
        </template>

        {{-- Slide Content --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 relative z-10 w-full">
            <div class="max-w-2xl">
                <span class="inline-block text-xs font-bold tracking-wider uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 px-3 py-1 rounded-full mb-4"
                    x-text="{{ app()->getLocale() === 'en' ? 'slides[activeSlide].badgeEn' : 'slides[activeSlide].badgeFr' }}">
                </span>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight uppercase"
                    x-text="{{ app()->getLocale() === 'en' ? 'slides[activeSlide].titleEn' : 'slides[activeSlide].titleFr' }}">
                </h1>

                <p class="mt-5 text-base sm:text-lg text-slate-200 leading-relaxed"
                    x-text="{{ app()->getLocale() === 'en' ? 'slides[activeSlide].subEn' : 'slides[activeSlide].subFr' }}">
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3.5 rounded-xl shadow-lg transition">
                        {{ app()->getLocale() === 'en' ? 'Discover our Products' : 'Découvrir nos Produits' }}
                    </a>
                    <a href="{{ route('formations.index') }}" class="bg-white hover:bg-slate-100 text-slate-900 font-semibold px-6 py-3.5 rounded-xl shadow-lg transition">
                        {{ app()->getLocale() === 'en' ? 'Our Training Courses' : 'Nos Formations' }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Left / Right Navigation Arrows --}}
        <button type="button" @click="prev()" aria-label="Previous slide"
            class="hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 backdrop-blur text-white absolute left-4 top-1/2 -translate-y-1/2 z-20 transition">
            &#10094;
        </button>
        <button type="button" @click="next()" aria-label="Next slide"
            class="hidden sm:flex items-center justify-center w-10 h-10 rounded-full bg-white/15 hover:bg-white/30 backdrop-blur text-white absolute right-4 top-1/2 -translate-y-1/2 z-20 transition">
            &#10095;
        </button>

        {{-- Slide Dots Indicator --}}
        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2.5">
            <template x-for="(slide, index) in slides" :key="index">
                <button type="button" @click="activeSlide = index"
                    :class="activeSlide === index ? 'w-8 bg-emerald-400' : 'w-2.5 bg-white/50 hover:bg-white'"
                    class="h-2.5 rounded-full transition-all duration-300"
                    :aria-label="'Slide ' + (index + 1)">
                </button>
            </template>
        </div>
    </section>

    {{-- PARTNER STRIP --}}
    <section class="bg-white border-b border-slate-100 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-[11px] font-bold tracking-widest uppercase text-slate-400 mb-7">
                {{ app()->getLocale() === 'en' ? 'OFFICIAL PARTNER AND DISTRIBUTOR' : 'PARTENAIRE ET DISTRIBUTEUR OFFICIEL' }}
            </p>

            <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-12 lg:gap-16">
                @forelse($partners as $partner)
                    @if($partner->website_url)
                        <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer" title="{{ $partner->name }}">
                            <img src="{{ asset('storage/' . $partner->logo) }}"
                                 alt="{{ $partner->name }}"
                                 class="h-8 sm:h-9 w-auto object-contain opacity-90 hover:opacity-100 transition">
                        </a>
                    @else
                        <img src="{{ asset('storage/' . $partner->logo) }}"
                             alt="{{ $partner->name }}"
                             title="{{ $partner->name }}"
                             class="h-8 sm:h-9 w-auto object-contain opacity-90 hover:opacity-100 transition">
                    @endif
                @empty
                    {{-- Default fallback logos until partners are uploaded in Dashboard --}}
                    <img src="{{ asset('images/Partener_brand/autodesk.svg') }}"
                        alt="Autodesk"
                        class="h-7 sm:h-8 w-auto object-contain opacity-90 hover:opacity-100 transition">

                    <img src="{{ asset('images/Partener_brand/graphisoft.svg') }}"
                        alt="Graphisoft"
                        class="h-8 sm:h-9 w-auto object-contain opacity-90 hover:opacity-100 transition">

                    <img src="{{ asset('images/Partener_brand/trimble.svg') }}"
                        alt="Trimble"
                        class="h-7 sm:h-8 w-auto object-contain opacity-90 hover:opacity-100 transition">

                    <img src="{{ asset('images/Partener_brand/bentley.svg') }}"
                        alt="Bentley Systems"
                        class="h-8 sm:h-9 w-auto object-contain opacity-90 hover:opacity-100 transition">

                    <img src="{{ asset('images/Partener_brand/microsoft.svg') }}"
                        alt="Microsoft"
                        class="h-7 sm:h-8 w-auto object-contain opacity-90 hover:opacity-100 transition">

                    <img src="{{ asset('images/Partener_brand/cypecad.svg') }}"
                        alt="Cypecad MEP"
                        class="h-8 sm:h-9 w-auto object-contain opacity-90 hover:opacity-100 transition">
                @endforelse
            </div>
        </div>
    </section>

    {{-- QUI SOMMES-NOUS --}}
    <section id="apropos" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="inline-block text-xs font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">
                    SOFT SOLUTIONS NIGER
                </span>
                <h2 class="text-3xl font-extrabold text-slate-900 mt-3">
                    {{ app()->getLocale() === 'en' ? 'Who are we?' : 'Qui sommes-nous ?' }}
                </h2>
                <p class="font-semibold text-slate-700 mt-1">
                    {{ app()->getLocale() === 'en' ? 'Your trusted Tech partner in Niger' : 'Votre partenaire Tech de confiance au Niger' }}
                </p>
                <p class="text-slate-600 mt-4 leading-relaxed text-sm sm:text-base">
                    Soft Solutions est une société de Tech spécialisée dans la formation et la vente de solutions informatiques et électroniques pour les métiers de Bâtiment, Génie Civil, Mines et Gestion.
                </p>
                <p class="text-slate-600 mt-3 leading-relaxed text-sm sm:text-base">
                    Nous accompagnons les entreprises et professionnels vers l'excellence technique.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <button type="button" @click="quoteSubject = 'Demande d\'information générale'; quoteModal = true"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                        {{ app()->getLocale() === 'en' ? 'Learn more' : 'En savoir plus' }}
                    </button>
                    <a href="{{ route('products.index') }}"
                        class="border border-slate-300 hover:border-slate-900 text-slate-800 text-sm font-semibold px-5 py-2.5 rounded-lg transition">
                        {{ app()->getLocale() === 'en' ? 'Official Licenses' : 'Licences Officielles' }}
                    </a>
                </div>
            </div>

            <!-- <div class="rounded-2xl overflow-hidden shadow-xl bg-slate-100 border border-slate-200 aspect-video flex items-center justify-center">
                <div class="p-8 text-center">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-[#0B192C] text-emerald-400 flex items-center justify-center font-extrabold text-2xl mb-4">
                        SS
                    </div>
                    <p class="font-bold text-slate-900 text-lg">Centre de Formation & Ingénierie</p>
                    <p class="text-sm text-slate-500 mt-1">Niamey, République du Niger</p>
                </div>
            </div> -->
            <div class="rounded-2xl overflow-hidden shadow-xl border border-slate-200 aspect-video relative group">
                <img src="{{ asset('images/salle_de_formation_Nyameiy_2022.jpg') }}"
                    alt="Salle de formation Soft Solutions Niamey"
                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-[#0B192C]/85 to-transparent p-4">
                    <p class="text-white text-sm font-bold">Centre de Formation Soft Solutions</p>
                    <p class="text-emerald-300 text-xs">Niamey, République du Niger</p>
                </div>
            </div>
        </div>
    </section>

    {{-- POURQUOI CHOISIR SOFT SOLUTIONS --}}
    <section id="consulting" class="py-20 bg-[#0B192C] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-extrabold">Pourquoi choisir Soft Solutions ?</h2>
                <p class="text-slate-400 mt-2 text-sm">Nous répondons à tous vos besoins techniques et numériques</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-slate-800/60 border border-slate-700/80 rounded-2xl p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold shrink-0">01</div>
                    <div>
                        <h3 class="font-bold text-lg">Conseil & Analyse</h3>
                        <p class="text-sm text-slate-300 mt-1">Évaluation approfondie de vos besoins logiciels et matériels pour les projets d'ingénierie et de gestion.</p>
                    </div>
                </div>

                <div class="bg-slate-800/60 border border-slate-700/80 rounded-2xl p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold shrink-0">02</div>
                    <div>
                        <h3 class="font-bold text-lg">Matériels & Logiciels</h3>
                        <p class="text-sm text-slate-300 mt-1">Licences officielles et équipements de pointe certifiés Autodesk, Trimble, Plaxis, Sage et Microsoft.</p>
                    </div>
                </div>

                <div class="bg-slate-800/60 border border-slate-700/80 rounded-2xl p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold shrink-0">03</div>
                    <div>
                        <h3 class="font-bold text-lg">Cybersécurité</h3>
                        <p class="text-sm text-slate-300 mt-1">Protection des données, sauvegardes et conformité de votre infrastructure informatique.</p>
                    </div>
                </div>

                <div class="bg-slate-800/60 border border-slate-700/80 rounded-2xl p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold shrink-0">04</div>
                    <div>
                        <h3 class="font-bold text-lg">Formation & Assistance</h3>
                        <p class="text-sm text-slate-300 mt-1">Montée en compétence de vos équipes et support technique réactif au Niger.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- NOS PRODUITS (APERÇU DYNAMIQUE DEPUIS POSTGRESQL - SANS PRIX) --}}
    <section id="produits" class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-xs font-bold tracking-wider uppercase text-emerald-600">
                    {{ app()->getLocale() === 'en' ? 'OUR PRODUCTS' : 'NOS PRODUITS' }}
                </span>
                <h2 class="text-3xl font-extrabold text-slate-900 mt-1">
                    {{ app()->getLocale() === 'en' ? 'Our Products & Software' : 'Nos Produits' }}
                </h2>
                <p class="text-slate-600 mt-2 text-sm">Licences officielles pour tous les métiers techniques</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($products as $product)
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden text-center shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            {{-- Full-width top image container --}}
                            <div class="h-44 w-full bg-slate-50 border-b border-slate-100 flex items-center justify-center overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="w-full h-full object-contain p-3">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-blue-600 to-[#0B192C] text-white font-extrabold flex items-center justify-center text-2xl">
                                        {{ strtoupper(substr($product->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="p-6 pb-2">
                                <h3 class="font-bold text-lg text-slate-900">{{ $product->name }}</h3>
                                <p class="text-xs text-slate-600 mt-2 line-clamp-3">{{ $product->description }}</p>

                                @if($product->is_official)
                                    <span class="inline-block mt-3 text-[11px] font-semibold bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full">
                                        {{ app()->getLocale() === 'en' ? 'Official License' : 'Licence officielle' }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="p-6 pt-4">
                            <button type="button" @click="quoteSubject = @js($product->name); quoteModal = true"
                                class="text-xs font-bold text-blue-600 hover:text-blue-800 transition">
                                {{ app()->getLocale() === 'en' ? 'Request a Quote →' : 'Demander un devis →' }}
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-8 bg-white rounded-2xl border border-dashed border-slate-300">
                        <p class="text-sm text-slate-500">Aucun produit enregistré pour le moment.</p>
                        @can('create', App\Models\Product::class)
                            <a href="{{ route('products.create') }}" class="inline-block mt-3 text-xs font-bold text-emerald-600 hover:underline">
                                + Ajouter votre premier produit
                            </a>
                        @endcan
                    </div>
                @endforelse
            </div>

            {{-- BOUTON REDIRECTION VERS PAGE PRODUITS --}}
            <div class="mt-10 text-center">
                <a href="{{ route('products.index') }}"
                    class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-bold px-7 py-3.5 rounded-xl shadow-md transition">
                    <span>{{ app()->getLocale() === 'en' ? 'Discover all our products' : 'Découvrez tous nos produits' }}</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    {{-- NOS FORMATIONS (APERÇU DYNAMIQUE DEPUIS POSTGRESQL - SANS PRIX) --}}
    <section id="formations" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-xs font-bold tracking-wider uppercase text-emerald-600">
                    {{ app()->getLocale() === 'en' ? 'OUR TRAINING' : 'NOS FORMATIONS' }}
                </span>
                <h2 class="text-3xl font-extrabold text-slate-900 mt-1">
                    {{ app()->getLocale() === 'en' ? 'Our Training Courses' : 'Nos Formations' }}
                </h2>
                <p class="text-slate-600 mt-2 text-sm">Développez l'expertise de vos collaborateurs</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($formations as $formation)
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="h-40 bg-slate-100 overflow-hidden">
                                @if($formation->image)
                                    <img src="{{ asset('storage/' . $formation->image) }}" alt="{{ $formation->title }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[#0B192C] to-slate-700 text-white font-bold flex items-center justify-center p-4 text-center text-sm">
                                        {{ $formation->title }}
                                    </div>
                                @endif
                            </div>

                            <div class="p-5">
                                <h3 class="font-bold text-base text-slate-900">{{ $formation->title }}</h3>
                                <p class="text-xs text-slate-600 mt-2 line-clamp-3">{{ $formation->description }}</p>
                            </div>
                        </div>

                        <div class="px-5 pb-5">
                            <button type="button" @click="quoteSubject = @js($formation->title); quoteModal = true"
                                class="w-full bg-[#0B192C] hover:bg-slate-800 text-white text-xs font-bold py-2.5 rounded-lg transition">
                                {{ app()->getLocale() === 'en' ? 'Request a Quote' : 'Demander un devis' }}
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-8 bg-slate-50 rounded-2xl border border-dashed border-slate-300">
                        <p class="text-sm text-slate-500">Aucune formation enregistrée pour le moment.</p>
                        @can('create', App\Models\Formation::class)
                            <a href="{{ route('formations.create') }}" class="inline-block mt-3 text-xs font-bold text-emerald-600 hover:underline">
                                + Ajouter votre première formation
                            </a>
                        @endcan
                    </div>
                @endforelse
            </div>

            {{-- BOUTON REDIRECTION VERS PAGE FORMATIONS --}}
            <div class="mt-10 text-center">
                <a href="{{ route('formations.index') }}"
                    class="inline-flex items-center gap-2 bg-[#0B192C] hover:bg-slate-800 text-white text-sm font-bold px-7 py-3.5 rounded-xl shadow-md transition">
                    <span>{{ app()->getLocale() === 'en' ? 'Discover all our training' : 'Découvrez toutes nos formations' }}</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <!-- <footer class="bg-[#0B192C] text-slate-300 pt-14 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-slate-800">
            <div>
                <h4 class="text-white font-bold text-lg">SOFT SOLUTIONS</h4>
                <p class="text-xs text-emerald-400 mb-3">Tech & Ingénierie</p>
                <p class="text-sm text-slate-400">Solutions technologiques et formations de pointe au Niger.</p>
            </div>
            <div>
                <h5 class="text-white font-semibold mb-3">Liens Rapides</h5>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-emerald-400">Accueil</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-emerald-400">Produits</a></li>
                    <li><a href="{{ route('formations.index') }}" class="hover:text-emerald-400">Formations</a></li>
                    <li><a href="#apropos" class="hover:text-emerald-400">À propos</a></li>
                </ul>
            </div>
            <div>
                <h5 class="text-white font-semibold mb-3">Nos Secteurs</h5>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li>BTP & Génie Civil</li>
                    <li>Mines & Géologie</li>
                    <li>Topographie</li>
                    <li>Comptabilité & Gestion</li>
                </ul>
            </div>
            <div>
                <h5 class="text-white font-semibold mb-3">Contact & Direction</h5>
                <p class="text-sm text-slate-400">HAMIDOU DOULA Kader - CEO & Fondateur</p>
                <p class="text-sm mt-1">+227 96 22 79 14</p>
                <p class="text-sm">kader.hamidou@softsolutions.ne</p>
                <p class="text-sm text-slate-400 mt-1">Niamey, Niger</p>
            </div>
        </div>
        <p class="text-center text-xs text-slate-500 mt-6">© {{ date('Y') }} Soft Solutions Niger. Tous droits réservés.</p>
    </footer> -->
    @include('layouts.footer')

    {{-- QUOTE MODAL --}}
    <div x-show="quoteModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4">
        <div @click.away="quoteModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
            <div class="flex justify-between items-center border-b pb-3">
                <h3 class="text-lg font-extrabold text-slate-900">
                    {{ app()->getLocale() === 'en' ? 'Request a Quote' : 'Demander un Devis' }}
                </h3>
                <button @click="quoteModal = false" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
            </div>

            <form action="{{ route('quotes.store') }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <input type="hidden" name="quote_type" value="products">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">
                        {{ app()->getLocale() === 'en' ? 'Product or Training of Interest *' : 'Produit ou Formation souhaité(e) *' }}
                    </label>
                    <input type="text" name="selected_items" x-model="quoteSubject" required
                        placeholder="{{ app()->getLocale() === 'en' ? 'E.g., AutoCAD 2024, Revit BIM...' : 'Ex: AutoCAD 2024, Formation Revit BIM...' }}"
                        class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Full Name *' : 'Nom complet *' }}</label>
                        <input type="text" name="full_name" required class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Company' : 'Entreprise' }}</label>
                        <input type="text" name="company" class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" required class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Phone / WhatsApp *' : 'Téléphone *' }}</label>
                        <input type="text" name="phone" required placeholder="+227 ..." class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Message' : 'Précisions' }}</label>
                    <textarea name="message" rows="2" class="w-full text-sm border border-slate-200 rounded-lg p-2.5"></textarea>
                </div>

                <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-2.5 rounded-xl transition">
                    {{ app()->getLocale() === 'en' ? 'Submit Quote Request' : 'Envoyer la demande de devis' }}
                </button>
            </form>
        </div>
    </div>

</body>
</html>