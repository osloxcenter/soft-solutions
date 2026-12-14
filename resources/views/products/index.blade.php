<x-app-layout>
    <div x-data="{
        search: '',
        selected: [],
        seats: {},
        quoteOpen: false,
        toggle(id, name) {
            const i = this.selected.findIndex(x => x.id === id);
            if (i > -1) this.selected.splice(i, 1);
            else this.selected.push({ id, name, seat: this.seats[id] || '1 poste • Mono-utilisateur' });
        },
        setSeat(id, val) {
            this.seats[id] = val;
            const item = this.selected.find(x => x.id === id);
            if (item) item.seat = val;
        },
        isSelected(id) {
            return this.selected.some(x => x.id === id);
        },
        openDirect(id, name) {
            if (!this.isSelected(id)) this.toggle(id, name);
            this.quoteOpen = true;
        },
        get summary() {
            return this.selected.map(i => `${i.name} (${i.seat})`).join('\n');
        }
    }">

        {{-- Bannière --}}
        <section class="bg-[#0B192C] text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <nav class="text-xs text-slate-400 mb-2">
                        <a href="{{ route('home') }}" class="hover:text-white transition">{{ __('Accueil') }}</a> &gt;
                        <span class="text-amber-400 font-semibold">{{ __('Produits') }}</span>
                    </nav>
                    <h1 class="text-3xl font-extrabold uppercase">
                        {{ app()->getLocale() === 'en' ? 'OFFICIAL SOFTWARE LICENSES' : 'LICENCES LOGICIELLES OFFICIELLES' }}
                    </h1>
                    <p class="text-sm text-slate-300 mt-1">
                        {{ app()->getLocale() === 'en'
                            ? 'Select the software you need and request a personalized quote.'
                            : 'Sélectionnez les logiciels souhaités et demandez votre devis personnalisé.' }}
                    </p>
                </div>

                @can('create', App\Models\Product::class)
                    <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow transition">
                        + {{ __('Ajouter un produit') }}
                    </a>
                @endcan
            </div>
        </section>

        {{-- Barre de recherche & compteur devis --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-5">
            <div class="bg-white rounded-xl shadow border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4">
                <input type="text" x-model="search"
                    placeholder="{{ app()->getLocale() === 'en' ? 'Search software...' : 'Rechercher un produit...' }}"
                    class="w-full sm:w-72 text-sm border border-slate-200 rounded-lg px-3.5 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none">

                <div class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-slate-700">
                        <span class="text-blue-600 font-bold" x-text="selected.length">0</span>
                        {{ app()->getLocale() === 'en' ? 'selected' : 'sélectionné(s)' }}
                    </span>
                    <button type="button" @click="quoteOpen = true"
                        class="bg-[#0B192C] hover:bg-slate-800 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
                        {{ app()->getLocale() === 'en' ? 'Request a Quote' : 'Demander un devis' }}
                    </button>
                </div>
            </div>
        </div>

        {{-- Grille des Produits (sans prix) --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            @if(session('success'))
                <div class="mb-6 bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    @php
                        $displayName = app()->getLocale() === 'en' && !empty($product->name_en)
                            ? $product->name_en
                            : $product->name;
                        $displayDescription = app()->getLocale() === 'en' && !empty($product->description_en)
                            ? $product->description_en
                            : $product->description;
                    @endphp

                    <div x-show="{{ json_encode(strtolower($product->name . ' ' . ($product->name_en ?? '') . ' ' . ($product->category ?? '') . ' ' . $product->description . ' ' . ($product->description_en ?? ''))) }}.includes(search.toLowerCase())"
                         :class="isSelected({{ $product->id }}) ? 'border-blue-600 ring-2 ring-blue-600/20' : 'border-slate-200'"
                         class="bg-white rounded-2xl border overflow-hidden shadow-sm flex flex-col justify-between relative transition">

                        {{-- Checkbox de sélection devis --}}
                        <button type="button" @click="toggle({{ $product->id }}, @js($displayName))"
                            :class="isSelected({{ $product->id }}) ? 'bg-blue-600 border-blue-600 text-white' : 'bg-white/90 backdrop-blur border-slate-300 hover:border-blue-500'"
                            class="w-7 h-7 rounded-lg border shadow-sm flex items-center justify-center absolute top-3.5 right-3.5 z-10 transition">
                            <span x-show="isSelected({{ $product->id }})" x-cloak class="text-xs font-bold">✓</span>
                        </button>

                        <div>
                            {{-- Full-width top image banner --}}
                            <div class="h-48 w-full bg-slate-50 border-b border-slate-100 flex items-center justify-center overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         alt="{{ $displayName }}"
                                         class="w-full h-full object-contain p-3">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-blue-600 to-[#0B192C] text-white font-extrabold flex items-center justify-center text-2xl">
                                        {{ strtoupper(substr($displayName, 0, 2)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="p-6 pb-0">
                                <div class="text-center">
                                    @if(!empty($product->category))
                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                            {{ $product->category }}
                                        </span>
                                    @endif

                                    @if($product->is_official)
                                        <span class="inline-block text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70 px-2.5 py-0.5 rounded-full mb-2">
                                            {{ app()->getLocale() === 'en' ? 'Official License' : 'Licence Officielle' }}
                                        </span>
                                    @endif

                                    <h3 class="font-bold text-lg text-slate-900">{{ $displayName }}</h3>
                                    <p class="text-xs text-slate-600 mt-2 line-clamp-3">{{ $displayDescription }}</p>
                                </div>

                                {{-- Nombre de postes (remplace le prix) --}}
                                <div class="mt-4">
                                    <select @change="setSeat({{ $product->id }}, $event.target.value)"
                                        class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                                        <option value="1 poste • Mono-utilisateur">1 poste • Mono-utilisateur</option>
                                        <option value="2 postes • Multi-utilisateur">2 postes • Multi-utilisateur</option>
                                        <option value="5 postes • Entreprise">5 postes • Entreprise</option>
                                        <option value="Licence Réseau">Licence Réseau</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 pt-5 space-y-2">
                            <button type="button" @click="toggle({{ $product->id }}, @js($displayName))"
                                :class="isSelected({{ $product->id }}) ? 'bg-[#0B192C] text-white' : 'bg-slate-100 text-slate-800 hover:bg-slate-200'"
                                class="w-full py-2.5 rounded-lg text-xs font-bold transition">
                                <span x-show="!isSelected({{ $product->id }})">+ {{ app()->getLocale() === 'en' ? 'Add to quote' : 'Ajouter au devis' }}</span>
                                <span x-show="isSelected({{ $product->id }})" x-cloak>✓ {{ app()->getLocale() === 'en' ? 'Selected' : 'Sélectionné' }}</span>
                            </button>

                            <button type="button" @click="openDirect({{ $product->id }}, @js($displayName))"
                                class="w-full py-2.5 rounded-lg text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white transition">
                                {{ app()->getLocale() === 'en' ? 'Request direct quote' : 'Demander un devis direct' }}
                            </button>

                            {{-- Actions RBAC : Modifier / Supprimer --}}
                            @auth
                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                    @can('update', $product)
                                        <a href="{{ route('products.edit', $product) }}" class="text-blue-600 font-semibold hover:underline">Modifier</a>
                                    @endcan
                                    @can('delete', $product)
                                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 font-semibold hover:underline">Supprimer</button>
                                        </form>
                                    @endcan
                                </div>
                            @endauth
                        </div>
                    </div>
                @empty
                    <p class="col-span-3 text-center text-slate-500 py-12">Aucun produit disponible pour le moment.</p>
                @endforelse
            </div>
        </div>

        {{-- Modale Formulaire de Devis (FR / EN) --}}
        <div x-show="quoteOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4">
            <div @click.away="quoteOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="text-lg font-extrabold text-slate-900">
                        {{ app()->getLocale() === 'en' ? 'Request a Software Quote' : 'Demander un Devis Logiciel' }}
                    </h3>
                    <button @click="quoteOpen = false" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                </div>

                <form action="{{ route('quotes.store') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="quote_type" value="products">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            {{ app()->getLocale() === 'en' ? 'Selected Software *' : 'Produits sélectionnés *' }}
                        </label>
                        <textarea name="selected_items" rows="3" required x-model="summary"
                            class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-2.5 focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Full Name *' : 'Nom complet *' }}</label>
                            <input type="text" name="full_name" required class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Company' : 'Entreprise' }}</label>
                            <input type="text" name="company" class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                            <input type="email" name="email" required class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Phone / WhatsApp *' : 'Téléphone *' }}</label>
                            <input type="text" name="phone" required placeholder="+227 ..." class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Additional Notes' : 'Besoins spécifiques' }}</label>
                        <textarea name="message" rows="2" class="w-full text-sm border border-slate-200 rounded-lg p-2.5 focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl transition">
                        {{ app()->getLocale() === 'en' ? 'Submit Quote Request' : 'Envoyer la demande de devis' }}
                    </button>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>