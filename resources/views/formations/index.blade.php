<x-app-layout>
    <div x-data="{
        search: '',
        format: 'Présentiel Niamey',
        selected: [],
        quoteOpen: false,
        labelFor(title) {
            return `${title} [${this.format}]`;
        },
        isSelected(title) {
            return this.selected.includes(this.labelFor(title));
        },
        toggle(title) {
            const label = this.labelFor(title);
            const i = this.selected.indexOf(label);
            if (i > -1) this.selected.splice(i, 1);
            else this.selected.push(label);
        },
        openDirect(title) {
            const label = this.labelFor(title);
            if (!this.selected.includes(label)) this.selected.push(label);
            this.quoteOpen = true;
        }
    }">

        {{-- Bannière --}}
        <section class="bg-[#0B192C] text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <nav class="text-xs text-slate-400 mb-2">
                        <a href="{{ route('home') }}" class="hover:text-white transition">{{ __('Accueil') }}</a> &gt;
                        <span class="text-amber-400 font-semibold">{{ __('Formations') }}</span>
                    </nav>
                    <h1 class="text-3xl font-extrabold uppercase">
                        {{ app()->getLocale() === 'en' ? 'TECHNICAL & PROFESSIONAL TRAINING' : 'FORMATIONS TECHNIQUES & PROFESSIONNELLES' }}
                    </h1>
                    <p class="text-sm text-slate-300 mt-1">
                        {{ app()->getLocale() === 'en'
                            ? 'Select one or more training courses and request a tailored quote.'
                            : 'Sélectionnez une ou plusieurs formations et demandez un devis sur mesure.' }}
                    </p>
                </div>

                @can('create', App\Models\Formation::class)
                    <a href="{{ route('formations.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-5 py-2.5 rounded-xl shadow transition">
                        + {{ __('Ajouter une formation') }}
                    </a>
                @endcan
            </div>
        </section>

        {{-- Barre de filtre Format & Devis --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-5">
            <div class="bg-white rounded-xl shadow border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4">
                <input type="text" x-model="search"
                    placeholder="{{ app()->getLocale() === 'en' ? 'Search training...' : 'Rechercher une formation...' }}"
                    class="w-full sm:w-64 text-sm border border-slate-200 rounded-lg px-3.5 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none">

                <div class="flex flex-wrap gap-2">
                    @foreach(['Présentiel Niamey', 'Intra-Entreprise', 'À distance'] as $fmt)
                        <button type="button" @click="format = '{{ $fmt }}'"
                            :class="format === '{{ $fmt }}' ? 'bg-[#0B192C] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'"
                            class="text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                            {{ $fmt }}
                        </button>
                    @endforeach
                </div>

                <button type="button" @click="quoteOpen = true"
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition">
                    {{ app()->getLocale() === 'en' ? 'Request Training Quote' : 'Demander un devis' }} (<span x-text="selected.length">0</span>)
                </button>
            </div>
        </div>

        {{-- Grille des Formations (sans prix) --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            @if(session('success'))
                <div class="mb-6 bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($formations as $formation)
                    @php
                        $displayTitle = app()->getLocale() === 'en' && !empty($formation->title_en)
                            ? $formation->title_en
                            : $formation->title;
                        $displayDescription = app()->getLocale() === 'en' && !empty($formation->description_en)
                            ? $formation->description_en
                            : $formation->description;
                    @endphp

                    <div x-show="{{ json_encode(strtolower($formation->title . ' ' . ($formation->title_en ?? '') . ' ' . $formation->description . ' ' . ($formation->description_en ?? ''))) }}.includes(search.toLowerCase())"
                         :class="isSelected(@js($displayTitle)) ? 'border-blue-600 ring-2 ring-blue-600/20' : 'border-slate-200'"
                         class="bg-white rounded-2xl border overflow-hidden shadow-sm flex flex-col justify-between transition">

                        <div>
                            <div class="h-44 bg-slate-100 overflow-hidden">
                                @if($formation->image)
                                    <img src="{{ asset('storage/' . $formation->image) }}" alt="{{ $displayTitle }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#0B192C] to-slate-700 text-white font-bold text-lg px-4 text-center">
                                        {{ $displayTitle }}
                                    </div>
                                @endif
                            </div>

                            <div class="p-6">
                                @if(!empty($formation->duration) || !empty($formation->level))
                                    <div class="flex flex-wrap gap-1.5 mb-2">
                                        @if(!empty($formation->duration))
                                            <span class="inline-block text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200/70 px-2.5 py-0.5 rounded-full">
                                                {{ $formation->duration }}
                                            </span>
                                        @endif

                                        @if(!empty($formation->level))
                                            <span class="inline-block text-[11px] font-semibold bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full">
                                                {{ $formation->level }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <h3 class="font-bold text-lg text-slate-900">{{ $displayTitle }}</h3>

                                <p class="text-xs text-slate-600 mt-2 leading-relaxed line-clamp-3">
                                    {{ $displayDescription }}
                                </p>

                                <p class="text-[11px] font-semibold text-slate-500 mt-3">Format : <span class="text-slate-800" x-text="format"></span></p>
                            </div>
                        </div>

                        <div class="px-6 pb-6 space-y-2">
                            <div class="flex gap-2">
                                <button type="button" @click="openDirect(@js($displayTitle))"
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2.5 rounded-lg transition">
                                    {{ app()->getLocale() === 'en' ? 'Request a Quote' : 'Demander un devis' }}
                                </button>
                                <button type="button" @click="toggle(@js($displayTitle))"
                                    :class="isSelected(@js($displayTitle))
                                        ? 'bg-[#0B192C] border-[#0B192C] text-white'
                                        : 'bg-white border-slate-200 hover:border-slate-800 text-slate-700'"
                                    class="px-3.5 py-2.5 rounded-lg border text-xs font-bold transition">
                                    <span x-show="!isSelected(@js($displayTitle))">
                                        + {{ app()->getLocale() === 'en' ? 'Select' : 'Ajouter' }}
                                    </span>
                                    <span x-show="isSelected(@js($displayTitle))" x-cloak>
                                        ✓ {{ app()->getLocale() === 'en' ? 'Added' : 'Ajouté' }}
                                    </span>
                                </button>
                            </div>

                            {{-- Actions RBAC : Modifier / Supprimer --}}
                            @auth
                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                    @can('update', $formation)
                                        <a href="{{ route('formations.edit', $formation) }}" class="text-blue-600 font-semibold hover:underline">Modifier</a>
                                    @endcan
                                    @can('delete', $formation)
                                        <form action="{{ route('formations.destroy', $formation) }}" method="POST" onsubmit="return confirm('Supprimer cette formation ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 font-semibold hover:underline">Supprimer</button>
                                        </form>
                                    @endcan
                                </div>
                            @endauth
                        </div>
                    </div>
                @empty
                    <p class="col-span-3 text-center text-slate-500 py-12">Aucune formation disponible pour le moment.</p>
                @endforelse
            </div>
        </div>

        {{-- Modale Devis Formation (FR / EN) --}}
        <div x-show="quoteOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4">
            <div @click.away="quoteOpen = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
                <div class="flex justify-between items-center border-b pb-3">
                    <h3 class="text-lg font-extrabold text-slate-900">
                        {{ app()->getLocale() === 'en' ? 'Request a Training Quote' : 'Devis Formation Professionnelle' }}
                    </h3>
                    <button @click="quoteOpen = false" class="text-slate-400 hover:text-slate-700 text-xl">&times;</button>
                </div>

                <form action="{{ route('quotes.store') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <input type="hidden" name="quote_type" value="formations">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            {{ app()->getLocale() === 'en' ? 'Selected Courses *' : 'Formations sélectionnées *' }}
                        </label>
                        <textarea name="selected_items" rows="3" required :value="selected.join('\n')"
                            class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-2.5 focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Full Name *' : 'Nom complet *' }}</label>
                            <input type="text" name="full_name" required class="w-full text-sm border border-slate-200 rounded-lg px-3 py-2 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">{{ app()->getLocale() === 'en' ? 'Company / Trainees' : 'Entreprise / Participants' }}</label>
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
