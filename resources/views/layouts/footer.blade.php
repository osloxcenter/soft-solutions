<footer class="bg-[#0B192C] text-slate-300 pt-14 pb-8">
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
    </footer>