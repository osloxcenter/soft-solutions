<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-lg bg-[#0B192C] text-emerald-400 font-extrabold flex items-center justify-center text-sm shadow-sm">
                            SS
                        </div>
                        <div class="leading-tight">
                            <span class="block text-sm font-extrabold text-slate-900 tracking-tight">SOFT SOLUTIONS</span>
                            <span class="block text-[10px] font-semibold text-emerald-600 uppercase">Tech & Ingénierie</span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex sm:items-center sm:space-x-6">
                    <a href="{{ route('home') }}"
                       class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-emerald-600' : 'text-slate-600 hover:text-slate-900' }} transition">
                        {{ app()->getLocale() === 'en' ? 'Home' : 'Accueil' }}
                    </a>

                    @if (Route::has('products.index'))
                        <a href="{{ route('products.index') }}"
                           class="text-sm font-semibold {{ request()->routeIs('products.*') ? 'text-emerald-600' : 'text-slate-600 hover:text-slate-900' }} transition">
                            {{ app()->getLocale() === 'en' ? 'Products' : 'Produits' }}
                        </a>
                    @endif

                    @if (Route::has('formations.index'))
                        <a href="{{ route('formations.index') }}"
                           class="text-sm font-semibold {{ request()->routeIs('formations.*') ? 'text-emerald-600' : 'text-slate-600 hover:text-slate-900' }} transition">
                            {{ app()->getLocale() === 'en' ? 'Training' : 'Formations' }}
                        </a>
                    @endif

                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="text-sm font-semibold {{ request()->routeIs('dashboard') ? 'text-emerald-600' : 'text-slate-600 hover:text-slate-900' }} transition">
                            Dashboard
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Right Side: Language + User Icon Dropdown or Login -->
            <div class="hidden sm:flex sm:items-center sm:gap-4">
                {{-- Language Switcher --}}
                @if (Route::has('lang.switch'))
                    <div class="flex items-center gap-1.5 text-xs font-bold text-slate-500">
                        <a href="{{ route('lang.switch', 'fr') }}" class="{{ app()->getLocale() === 'fr' ? 'text-emerald-600' : 'hover:text-slate-900' }}">FR</a>
                        <span class="text-slate-300">|</span>
                        <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'text-emerald-600' : 'hover:text-slate-900' }}">EN</a>
                    </div>
                @endif

                @auth
                    <div x-data="{ userDropdown: false }"
                         @mouseenter="userDropdown = true"
                         @mouseleave="userDropdown = false"
                         class="relative">

                        {{-- User Icon Trigger --}}
                        <button type="button"
                                @click="userDropdown = !userDropdown"
                                aria-label="User menu"
                                title="{{ Auth::user()->name }}"
                                class="w-10 h-10 rounded-full bg-[#0B192C] hover:bg-emerald-600 text-white flex items-center justify-center shadow-sm border border-slate-200 transition focus:outline-none">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div x-show="userDropdown"
                             x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-200 py-2 z-50">

                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] font-semibold text-emerald-600 uppercase">{{ Auth::user()->role->value ?? Auth::user()->role }}</p>
                            </div>

                            <a href="{{ route('profile.edit') }}"
                               class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-emerald-600 transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>{{ app()->getLocale() === 'en' ? 'Profile' : 'Profil' }}</span>
                            </a>

                            <a href="{{ route('dashboard') }}"
                               class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-emerald-600 transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                </svg>
                                <span>Dashboard</span>
                            </a>

                            <div class="my-1 border-t border-slate-100"></div>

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
                    <a href="{{ route('login') }}"
                       class="text-sm font-semibold text-slate-700 hover:text-emerald-600 px-3 py-2 transition">
                        {{ app()->getLocale() === 'en' ? 'Log in' : 'Se connecter' }}
                    </a>
                @endauth
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-slate-100 bg-white">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ route('home') }}" class="block py-2 text-sm font-semibold text-slate-700">{{ app()->getLocale() === 'en' ? 'Home' : 'Accueil' }}</a>
            @if (Route::has('products.index'))
                <a href="{{ route('products.index') }}" class="block py-2 text-sm font-semibold text-slate-700">{{ app()->getLocale() === 'en' ? 'Products' : 'Produits' }}</a>
            @endif
            @if (Route::has('formations.index'))
                <a href="{{ route('formations.index') }}" class="block py-2 text-sm font-semibold text-slate-700">{{ app()->getLocale() === 'en' ? 'Training' : 'Formations' }}</a>
            @endif
            @auth
                <a href="{{ route('dashboard') }}" class="block py-2 text-sm font-semibold text-emerald-600">Dashboard</a>
            @endauth
        </div>

        <div class="pt-4 pb-3 border-t border-slate-200 px-4">
            @auth
                <div class="mb-3">
                    <div class="font-bold text-sm text-slate-900">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-xs text-slate-500">{{ Auth::user()->email }}</div>
                </div>

                <div class="space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block py-2 text-sm text-slate-700">
                        {{ app()->getLocale() === 'en' ? 'Profile' : 'Profil' }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block w-full text-left py-2 text-sm font-semibold text-red-600">
                            {{ app()->getLocale() === 'en' ? 'Log Out' : 'Se déconnecter' }}
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="block py-2 text-sm font-bold text-emerald-600">
                    {{ app()->getLocale() === 'en' ? 'Log in' : 'Se connecter' }}
                </a>
            @endauth
        </div>
    </div>
</nav>