<div x-data="{ open: false }" class="sticky top-0 z-40 shadow-sm">
    {{-- TOP DARK CONTACT & LANGUAGE BAR --}}
    <div class="bg-[#0B192C] text-slate-300 text-xs py-2 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
                <span class="flex items-center gap-1.5">
                    <span>🇳🇪</span> Niamey, Niger
                </span>
                <span>Tél: <a href="tel:+22796227914" class="text-white hover:text-amber-400 transition">+227 96 22 79 14</a></span>
                <span class="hidden md:inline">Email: <a href="mailto:kader.hamidou@softsolutions.ne" class="text-white hover:text-amber-400 transition">kader.hamidou@softsolutions.ne</a></span>
                <span class="hidden xl:inline text-slate-400">CEO &amp; Fondateur: <strong class="text-slate-200 font-semibold">HAMIDOU DOULA Kader</strong></span>
            </div>

            @if (Route::has('lang.switch'))
                <div class="flex items-center gap-2 font-bold">
                    <a href="{{ route('lang.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'text-amber-400' : 'text-slate-300 hover:text-white' }}">FR</a>
                    <span class="text-slate-600">|</span>
                    <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'text-amber-400' : 'text-slate-300 hover:text-white' }}">EN</a>
                </div>
            @endif
        </div>
    </div>

    {{-- MAIN WHITE NAVBAR --}}
    <nav class="bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                {{-- Brand Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/logo.svg') }}"
                         alt="Soft Solutions Logo"
                         class="h-11 w-auto object-contain">
                    <div>
                        <span class="block font-extrabold text-slate-900 tracking-tight leading-none">SOFT SOLUTIONS</span>
                        <span class="block text-[11px] font-semibold text-amber-600 mt-0.5">Tech & Ingénierie</span>
                    </div>
                </a>

                {{-- Center Navigation Links --}}
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="{{ route('home') }}"
                       class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-blue-600' : 'text-slate-700 hover:text-blue-600' }} transition">
                        {{ app()->getLocale() === 'en' ? 'Home' : 'Accueil' }}
                    </a>

                    @if (Route::has('products.index'))
                        <a href="{{ route('products.index') }}"
                           class="text-sm font-semibold {{ request()->routeIs('products.*') ? 'text-blue-600' : 'text-slate-700 hover:text-blue-600' }} transition">
                            {{ app()->getLocale() === 'en' ? 'Products' : 'Produits' }}
                        </a>
                    @endif

                    @if (Route::has('formations.index'))
                        <a href="{{ route('formations.index') }}"
                           class="text-sm font-semibold {{ request()->routeIs('formations.*') ? 'text-blue-600' : 'text-slate-700 hover:text-blue-600' }} transition">
                            {{ app()->getLocale() === 'en' ? 'Training' : 'Formations' }}
                        </a>
                    @endif

                    <a href="{{ request()->routeIs('home') ? '#consulting' : route('home') . '#consulting' }}"
                       class="text-sm font-semibold text-slate-700 hover:text-blue-600 transition">
                        Consulting
                    </a>

                    <a href="{{ request()->routeIs('home') ? '#apropos' : route('home') . '#apropos' }}"
                       class="text-sm font-semibold text-slate-700 hover:text-blue-600 transition">
                        {{ app()->getLocale() === 'en' ? 'About' : 'À propos' }}
                    </a>
                </div>

                {{-- Right Auth Icon / Login + Contactez-nous CTA --}}
                <div class="hidden lg:flex items-center gap-4">
                    @auth
                        <div x-data="{ userDropdown: false }"
                             @mouseenter="userDropdown = true"
                             @mouseleave="userDropdown = false"
                             class="relative">
                            <button type="button"
                                    @click="userDropdown = !userDropdown"
                                    aria-label="User menu"
                                    title="{{ Auth::user()->name }}"
                                    class="w-10 h-10 rounded-full bg-[#0B192C] hover:bg-blue-600 text-white flex items-center justify-center shadow-sm border border-slate-200 transition focus:outline-none">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </button>

                            <div x-show="userDropdown"
                                 x-cloak
                                 x-transition
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-200 py-2 z-50">
                                <div class="px-4 py-2.5 border-b border-slate-100">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] font-semibold text-amber-600 uppercase">{{ Auth::user()->role->value ?? Auth::user()->role }}</p>
                                </div>

                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition">
                                    <span>{{ app()->getLocale() === 'en' ? 'Profile' : 'Profil' }}</span>
                                </a>

                                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition">
                                    <span>Dashboard</span>
                                </a>

                                <div class="my-1 border-t border-slate-100"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition">
                                        {{ app()->getLocale() === 'en' ? 'Log Out' : 'Se déconnecter' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-blue-600 px-3 py-2 transition">
                            {{ app()->getLocale() === 'en' ? 'Log in' : 'Se connecter' }}
                        </a>
                    @endauth

                    @if (request()->routeIs('home'))
                        <button type="button" @click="quoteSubject = ''; quoteModal = true"
                                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow-sm transition">
                            {{ app()->getLocale() === 'en' ? 'Contact Us' : 'Contactez-nous' }}
                        </button>
                    @else
                        <a href="{{ route('home') }}#contact"
                           class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-lg shadow-sm transition">
                            {{ app()->getLocale() === 'en' ? 'Contact Us' : 'Contactez-nous' }}
                        </a>
                    @endif
                </div>

                {{-- Mobile Hamburger --}}
                <div class="flex items-center lg:hidden">
                    <button @click="open = !open" class="p-2 rounded-md text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div :class="{'block': open, 'hidden': !open}" class="hidden lg:hidden border-t border-slate-100 bg-white px-4 pt-3 pb-5 space-y-2">
            <a href="{{ route('home') }}" class="block py-2 text-sm font-semibold {{ request()->routeIs('home') ? 'text-blue-600' : 'text-slate-700' }}">{{ app()->getLocale() === 'en' ? 'Home' : 'Accueil' }}</a>
            @if (Route::has('products.index'))
                <a href="{{ route('products.index') }}" class="block py-2 text-sm font-semibold {{ request()->routeIs('products.*') ? 'text-blue-600' : 'text-slate-700' }}">{{ app()->getLocale() === 'en' ? 'Products' : 'Produits' }}</a>
            @endif
            @if (Route::has('formations.index'))
                <a href="{{ route('formations.index') }}" class="block py-2 text-sm font-semibold {{ request()->routeIs('formations.*') ? 'text-blue-600' : 'text-slate-700' }}">{{ app()->getLocale() === 'en' ? 'Training' : 'Formations' }}</a>
            @endif
            <a href="{{ request()->routeIs('home') ? '#consulting' : route('home') . '#consulting' }}" @click="open = false" class="block py-2 text-sm font-semibold text-slate-700">Consulting</a>
            <a href="{{ request()->routeIs('home') ? '#apropos' : route('home') . '#apropos' }}" @click="open = false" class="block py-2 text-sm font-semibold text-slate-700">{{ app()->getLocale() === 'en' ? 'About' : 'À propos' }}</a>

            <div class="pt-3 border-t border-slate-100 space-y-2">
                @auth
                    <a href="{{ route('profile.edit') }}" class="block py-2 text-sm text-slate-700">{{ app()->getLocale() === 'en' ? 'Profile' : 'Profil' }}</a>
                    <a href="{{ route('dashboard') }}" class="block py-2 text-sm font-semibold text-blue-600">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left py-2 text-sm font-semibold text-red-600">
                            {{ app()->getLocale() === 'en' ? 'Log Out' : 'Se déconnecter' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 text-sm font-semibold text-slate-700">
                        {{ app()->getLocale() === 'en' ? 'Log in' : 'Se connecter' }}
                    </a>
                @endauth

                @if (request()->routeIs('home'))
                    <button type="button" @click="open = false; quoteSubject = ''; quoteModal = true"
                            class="w-full text-center bg-blue-600 text-white text-sm font-semibold py-2.5 rounded-lg">
                        {{ app()->getLocale() === 'en' ? 'Contact Us' : 'Contactez-nous' }}
                    </button>
                @else
                    <a href="{{ route('home') }}#contact" class="block text-center bg-blue-600 text-white text-sm font-semibold py-2.5 rounded-lg">
                        {{ app()->getLocale() === 'en' ? 'Contact Us' : 'Contactez-nous' }}
                    </a>
                @endif
            </div>
        </div>
    </nav>
</div>