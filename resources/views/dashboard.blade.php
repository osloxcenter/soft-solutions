<x-app-layout>
    <div x-data="{ activeTab: '{{ request('tab', 'products') }}' }" class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- Header Banner --}}
            <div class="bg-[#0B192C] text-white rounded-2xl p-6 sm:p-8 shadow-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <span class="inline-block text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 mb-2">
                        {{ strtoupper(auth()->user()->role->value) }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        {{ app()->getLocale() === 'en' ? 'Control Panel' : 'Tableau de Bord' }}
                    </h1>
                    <p class="text-sm text-slate-300 mt-1">
                        {{ app()->getLocale() === 'en'
                            ? 'Welcome back, ' . auth()->user()->name
                            : 'Bienvenue, ' . auth()->user()->name }}
                    </p>
                </div>

                @if ($isStaff)
                    <div class="flex flex-wrap gap-3">
                        @if (Route::has('products.create'))
                            <a href="{{ route('products.create') }}"
                               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow transition">
                                + {{ app()->getLocale() === 'en' ? 'New Product' : 'Nouveau Produit' }}
                            </a>
                        @endif
                        @if (Route::has('formations.create'))
                            <a href="{{ route('formations.create') }}"
                               class="bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow transition">
                                + {{ app()->getLocale() === 'en' ? 'New Training' : 'Nouvelle Formation' }}
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Flash & Validation Messages --}}
            @if (session('status') || session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm font-semibold text-emerald-800">
                    {{ session('status') ?? session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-sm font-semibold text-red-800">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-800 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="font-semibold">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- KPI Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 {{ $isAdmin ? 'lg:grid-cols-4' : '' }} gap-6">
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        {{ app()->getLocale() === 'en' ? 'Software Products' : 'Produits & Licences' }}
                    </p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $products->count() }}</p>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        {{ app()->getLocale() === 'en' ? 'Training Courses' : 'Formations Techniques' }}
                    </p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $formations->count() }}</p>
                </div>

                @if ($isAdmin)
                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            {{ app()->getLocale() === 'en' ? 'Registered Users' : 'Utilisateurs Inscrits' }}
                        </p>
                        <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $users->count() }}</p>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            {{ app()->getLocale() === 'en' ? 'Official Partners' : 'Partenaires Officiels' }}
                        </p>
                        <p class="text-3xl font-extrabold text-blue-600 mt-2">{{ $partners->count() }}</p>
                    </div>
                @endif
            </div>

            @if ($isStaff)
                {{-- Navigation Tabs --}}
                <div class="border-b border-slate-200 flex flex-wrap gap-6">
                    <button type="button" @click="activeTab = 'products'"
                        :class="activeTab === 'products' ? 'border-emerald-500 text-emerald-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="pb-3 border-b-2 text-sm font-bold transition">
                        {{ app()->getLocale() === 'en' ? 'Products (' . $products->count() . ')' : 'Produits (' . $products->count() . ')' }}
                    </button>

                    <button type="button" @click="activeTab = 'formations'"
                        :class="activeTab === 'formations' ? 'border-emerald-500 text-emerald-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                        class="pb-3 border-b-2 text-sm font-bold transition">
                        {{ app()->getLocale() === 'en' ? 'Trainings (' . $formations->count() . ')' : 'Formations (' . $formations->count() . ')' }}
                    </button>

                    @if ($isAdmin)
                        <button type="button" @click="activeTab = 'users'"
                            :class="activeTab === 'users' ? 'border-emerald-500 text-emerald-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                            class="pb-3 border-b-2 text-sm font-bold transition">
                            {{ app()->getLocale() === 'en' ? 'Users & Roles (' . $users->count() . ')' : 'Utilisateurs & Rôles (' . $users->count() . ')' }}
                        </button>

                        <button type="button" @click="activeTab = 'partners'"
                            :class="activeTab === 'partners' ? 'border-emerald-500 text-emerald-600' : 'border-transparent text-slate-500 hover:text-slate-800'"
                            class="pb-3 border-b-2 text-sm font-bold transition">
                            {{ app()->getLocale() === 'en' ? 'Partners (' . $partners->count() . ')' : 'Partenaires (' . $partners->count() . ')' }}
                        </button>
                    @endif
                </div>

                {{-- TAB 1: PRODUCTS TABLE --}}
                <div x-show="activeTab === 'products'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-base font-extrabold text-slate-900">
                            {{ app()->getLocale() === 'en' ? 'Manage Products' : 'Gestion des Produits' }}
                        </h2>
                        @if (Route::has('products.create'))
                            <a href="{{ route('products.create') }}" class="text-xs font-bold text-blue-600 hover:underline">
                                + {{ app()->getLocale() === 'en' ? 'Add Product' : 'Ajouter un produit' }}
                            </a>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                                <tr>
                                    <th class="px-6 py-3 text-left">{{ app()->getLocale() === 'en' ? 'Product' : 'Produit' }}</th>
                                    <th class="px-6 py-3 text-left">{{ app()->getLocale() === 'en' ? 'Category' : 'Catégorie' }}</th>
                                    <th class="px-6 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($products as $product)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-6 py-4 font-semibold text-slate-900">
                                            {{ app()->getLocale() === 'en' && !empty($product->name_en) ? $product->name_en : ($product->name_fr ?? $product->name) }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-500">
                                            {{ $product->category ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                                            @if (Route::has('products.edit'))
                                                <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                                    {{ app()->getLocale() === 'en' ? 'Edit' : 'Modifier' }}
                                                </a>
                                            @endif
                                            @if (Route::has('products.destroy'))
                                                <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline"
                                                      onsubmit="return confirm('{{ app()->getLocale() === 'en' ? 'Delete this product?' : 'Supprimer ce produit ?' }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                                        {{ app()->getLocale() === 'en' ? 'Delete' : 'Supprimer' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-8 text-center text-slate-400">
                                            {{ app()->getLocale() === 'en' ? 'No products recorded yet.' : 'Aucun produit enregistré pour le moment.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAB 2: FORMATIONS TABLE --}}
                <div x-show="activeTab === 'formations'" x-cloak class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-base font-extrabold text-slate-900">
                            {{ app()->getLocale() === 'en' ? 'Manage Training Courses' : 'Gestion des Formations' }}
                        </h2>
                        @if (Route::has('formations.create'))
                            <a href="{{ route('formations.create') }}" class="text-xs font-bold text-emerald-600 hover:underline">
                                + {{ app()->getLocale() === 'en' ? 'Add Training' : 'Ajouter une formation' }}
                            </a>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                                <tr>
                                    <th class="px-6 py-3 text-left">{{ app()->getLocale() === 'en' ? 'Title' : 'Intitulé' }}</th>
                                    <th class="px-6 py-3 text-left">{{ app()->getLocale() === 'en' ? 'Duration / Level' : 'Durée / Niveau' }}</th>
                                    <th class="px-6 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse ($formations as $formation)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-6 py-4 font-semibold text-slate-900">
                                            {{ app()->getLocale() === 'en' && !empty($formation->title_en) ? $formation->title_en : ($formation->title_fr ?? $formation->title) }}
                                        </td>
                                        <td class="px-6 py-4 text-slate-500">
                                            {{ $formation->duration ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                                            @if (Route::has('formations.edit'))
                                                <a href="{{ route('formations.edit', $formation) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                                    {{ app()->getLocale() === 'en' ? 'Edit' : 'Modifier' }}
                                                </a>
                                            @endif
                                            @if (Route::has('formations.destroy'))
                                                <form method="POST" action="{{ route('formations.destroy', $formation) }}" class="inline"
                                                      onsubmit="return confirm('{{ app()->getLocale() === 'en' ? 'Delete this training?' : 'Supprimer cette formation ?' }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
                                                        {{ app()->getLocale() === 'en' ? 'Delete' : 'Supprimer' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-8 text-center text-slate-400">
                                            {{ app()->getLocale() === 'en' ? 'No training courses recorded yet.' : 'Aucune formation enregistrée pour le moment.' }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAB 3: USERS & ROLES (ADMIN ONLY) --}}
                @if ($isAdmin)
                    <div x-show="activeTab === 'users'" x-cloak class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100">
                            <h2 class="text-base font-extrabold text-slate-900">
                                {{ app()->getLocale() === 'en' ? 'User Accounts & Roles' : 'Comptes Utilisateurs & Rôles' }}
                            </h2>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                                    <tr>
                                        <th class="px-6 py-3 text-left">{{ app()->getLocale() === 'en' ? 'Name' : 'Nom' }}</th>
                                        <th class="px-6 py-3 text-left">Email</th>
                                        <th class="px-6 py-3 text-left">{{ app()->getLocale() === 'en' ? 'Role' : 'Rôle' }}</th>
                                        <th class="px-6 py-3 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($users as $account)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $account->name }}</td>
                                            <td class="px-6 py-4 text-slate-500">{{ $account->email }}</td>
                                            <td class="px-6 py-4">
                                                @if ($account->id === auth()->id())
                                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 uppercase">
                                                        {{ $account->role->value }} ({{ app()->getLocale() === 'en' ? 'You' : 'Vous' }})
                                                    </span>
                                                @else
                                                    <form method="POST" action="{{ route('dashboard.users.role', $account) }}" class="inline-flex items-center gap-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="role" onchange="this.form.submit()"
                                                            class="text-xs font-semibold border border-slate-300 rounded-lg px-2.5 py-1.5 focus:ring-emerald-500 focus:border-emerald-500">
                                                            @foreach (\App\Enums\UserRole::cases() as $roleCase)
                                                                <option value="{{ $roleCase->value }}" @selected($account->role === $roleCase)>
                                                                    {{ strtoupper($roleCase->value) }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </form>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-right">
                                                @if ($account->id !== auth()->id())
                                                    <form method="POST" action="{{ route('dashboard.users.destroy', $account) }}" class="inline"
                                                          onsubmit="return confirm('{{ app()->getLocale() === 'en' ? 'Permanently delete this user?' : 'Supprimer définitivement cet utilisateur ?' }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-xs">
                                                            {{ app()->getLocale() === 'en' ? 'Delete' : 'Supprimer' }}
                                                        </button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- TAB 4: PARTNERS MANAGEMENT (ADMIN ONLY) --}}
                    <div x-show="activeTab === 'partners'" x-cloak class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
                        <div>
                            <h2 class="text-base font-extrabold text-slate-900">
                                {{ app()->getLocale() === 'en' ? 'Official Partners & Distributors' : 'Partenaires & Distributeurs Officiels' }}
                            </h2>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ app()->getLocale() === 'en'
                                    ? 'Upload partner logos (PNG, SVG, WebP, JPG) displayed in the homepage partner banner.'
                                    : 'Téléversez les logos partenaires (PNG, SVG, WebP, JPG) affichés sur la page d’accueil.' }}
                            </p>
                        </div>

                        {{-- Upload Form --}}
                        <form action="{{ route('partners.store') }}" method="POST" enctype="multipart/form-data"
                              class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200 items-end">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    {{ app()->getLocale() === 'en' ? 'Partner Name *' : 'Nom du partenaire *' }}
                                </label>
                                <input type="text" name="name" placeholder="Ex: Autodesk, Trimble, Sage..." required
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    {{ app()->getLocale() === 'en' ? 'Logo File (PNG, SVG, WebP) *' : 'Fichier Logo (PNG, SVG, WebP) *' }}
                                </label>
                                <input type="file" name="logo" accept=".png,.jpg,.jpeg,.webp,.avif,.svg,image/*" required
                                       class="w-full text-xs text-slate-600 bg-white border border-slate-300 rounded-lg p-1.5">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">
                                    {{ app()->getLocale() === 'en' ? 'Display Order' : 'Ordre d’affichage' }}
                                </label>
                                <input type="number" name="sort_order" value="0" min="0"
                                       class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-emerald-500 focus:border-emerald-500">
                            </div>

                            <div>
                                <button type="submit"
                                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-4 py-2 rounded-lg shadow-sm transition">
                                    + {{ app()->getLocale() === 'en' ? 'Upload Logo' : 'Ajouter le logo' }}
                                </button>
                            </div>
                        </form>

                        {{-- Partners Grid --}}
                        @if ($partners->isEmpty())
                            <p class="text-center text-sm text-slate-400 py-8">
                                {{ app()->getLocale() === 'en' ? 'No partner logos uploaded yet.' : 'Aucun logo partenaire enregistré pour le moment.' }}
                            </p>
                        @else
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                                @foreach ($partners as $partner)
                                    <div class="border border-slate-200 rounded-xl p-4 flex flex-col items-center justify-between bg-white hover:shadow-md transition">
                                        <div class="h-16 w-full flex items-center justify-center mb-3">
                                            <img src="{{ asset('storage/' . $partner->logo) }}"
                                                 alt="{{ $partner->name }}"
                                                 class="max-h-14 max-w-full object-contain">
                                        </div>
                                        <div class="w-full flex items-center justify-between border-t border-slate-100 pt-2 gap-2">
                                            <span class="text-xs font-bold text-slate-700 truncate" title="{{ $partner->name }}">
                                                {{ $partner->name }}
                                            </span>
                                            <form action="{{ route('partners.destroy', $partner) }}" method="POST"
                                                  onsubmit="return confirm('{{ app()->getLocale() === 'en' ? 'Delete this partner logo?' : 'Supprimer ce logo partenaire ?' }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-xs font-semibold text-red-600 hover:text-red-800">
                                                    {{ app()->getLocale() === 'en' ? 'Delete' : 'Supprimer' }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif
            @else
                {{-- STANDARD USER PORTAL --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm text-center max-w-2xl mx-auto space-y-4">
                    <h2 class="text-xl font-extrabold text-slate-900">
                        {{ app()->getLocale() === 'en' ? 'Explore Our Solutions & Training' : 'Découvrez nos Solutions & Formations' }}
                    </h2>
                    <p class="text-sm text-slate-500">
                        {{ app()->getLocale() === 'en'
                            ? 'Browse our official software licenses or register for certified engineering training in Niamey.'
                            : 'Parcourez notre catalogue de licences officielles ou inscrivez-vous à nos formations techniques certifiantes à Niamey.' }}
                    </p>
                    <div class="pt-2 flex flex-wrap justify-center gap-4">
                        <a href="{{ route('products.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                            {{ app()->getLocale() === 'en' ? 'View Products' : 'Voir les Produits' }}
                        </a>
                        <a href="{{ route('formations.index') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                            {{ app()->getLocale() === 'en' ? 'View Trainings' : 'Voir les Formations' }}
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>