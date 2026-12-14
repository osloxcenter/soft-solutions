<footer class="bg-[#0B192C] text-slate-300 pt-14 pb-8 border-t border-slate-800/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8 pb-10 border-b border-slate-800">
        {{-- Brand Column --}}
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-3 mb-3">
                <img src="{{ asset('images/logo.svg') }}"
                     alt="Soft Solutions Logo"
                     class="h-10 w-auto object-contain">
                <div>
                    <span class="block text-white font-extrabold text-base tracking-tight leading-none">SOFT SOLUTIONS</span>
                    <span class="block text-[11px] font-semibold text-amber-400 mt-0.5">Tech & Ingénierie</span>
                </div>
            </a>
            <p class="text-sm text-slate-400 leading-relaxed">
                {{ app()->getLocale() === 'en'
                    ? 'Cutting-edge software solutions and technical training in Niger.'
                    : 'Solutions technologiques et formations de pointe au Niger.' }}
            </p>
        </div>

        {{-- Quick Links --}}
        <div>
            <h5 class="text-white font-semibold mb-3">
                {{ app()->getLocale() === 'en' ? 'Quick Links' : 'Liens Rapides' }}
            </h5>
            <ul class="space-y-2 text-sm">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-amber-400 transition">
                        {{ app()->getLocale() === 'en' ? 'Home' : 'Accueil' }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('products.index') }}" class="hover:text-amber-400 transition">
                        {{ app()->getLocale() === 'en' ? 'Products' : 'Produits' }}
                    </a>
                </li>
                <li>
                    <a href="{{ route('formations.index') }}" class="hover:text-amber-400 transition">
                        {{ app()->getLocale() === 'en' ? 'Training' : 'Formations' }}
                    </a>
                </li>
                <li>
                    <a href="{{ request()->routeIs('home') ? '#apropos' : route('home') . '#apropos' }}" class="hover:text-amber-400 transition">
                        {{ app()->getLocale() === 'en' ? 'About' : 'À propos' }}
                    </a>
                </li>
            </ul>
        </div>

        {{-- Sectors --}}
        <div>
            <h5 class="text-white font-semibold mb-3">
                {{ app()->getLocale() === 'en' ? 'Our Sectors' : 'Nos Secteurs' }}
            </h5>
            <ul class="space-y-2 text-sm text-slate-400">
                <li>{{ app()->getLocale() === 'en' ? 'Construction & Civil Engineering' : 'BTP & Génie Civil' }}</li>
                <li>{{ app()->getLocale() === 'en' ? 'Mining & Geology' : 'Mines & Géologie' }}</li>
                <li>{{ app()->getLocale() === 'en' ? 'Surveying & Topography' : 'Topographie' }}</li>
                <li>{{ app()->getLocale() === 'en' ? 'Accounting & Management' : 'Comptabilité & Gestion' }}</li>
            </ul>
        </div>

        {{-- Contact & Leadership --}}
        <div>
            <h5 class="text-white font-semibold mb-3">
                {{ app()->getLocale() === 'en' ? 'Contact & Leadership' : 'Contact & Direction' }}
            </h5>
            <p class="text-sm text-slate-300 font-medium">HAMIDOU DOULA Kader</p>
            <p class="text-xs text-amber-400 mb-2">
                {{ app()->getLocale() === 'en' ? 'CEO & Founder' : 'CEO & Fondateur' }}
            </p>
            <p class="text-sm">
                <a href="tel:+22796227914" class="hover:text-sky-400 transition">+227 96 22 79 14</a>
            </p>
            <p class="text-sm mt-1">
                <a href="mailto:kader.hamidou@softsolutions.ne" class="hover:text-sky-400 transition">kader.hamidou@softsolutions.ne</a>
            </p>
            <p class="text-sm text-slate-400 mt-1">🇳🇪 Niamey, Niger</p>
        </div>
    </div>

    <p class="text-center text-xs text-slate-500 mt-6">
        © {{ date('Y') }} Soft Solutions Niger. {{ app()->getLocale() === 'en' ? 'All rights reserved.' : 'Tous droits réservés.' }}
    </p>
</footer>