<x-app-layout>
    <div class="py-10"
         x-data="{
             title: @js(old('title', $formation->title)),
             titleEn: @js(old('title_en', $formation->title_en ?? '')),
             duration: @js(old('duration', $formation->duration ?? '')),
             level: @js(old('level', $formation->level ?? '')),
             description: @js(old('description', $formation->description ?? '')),
             imagePreview: @js($formation->image ? asset('storage/' . $formation->image) : null),
             handleImageChange(event) {
                 const file = event.target.files[0];
                 if (file) {
                     this.imagePreview = URL.createObjectURL(file);
                 }
             }
         }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                        {{ app()->getLocale() === 'en' ? 'Edit Training' : 'Modifier la Formation' }}
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ app()->getLocale() === 'en'
                            ? 'Update the training details and preview the card live.'
                            : 'Mettez à jour les informations et visualisez l’aperçu de la carte en direct.' }}
                    </p>
                </div>
                <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition">
                    &larr; {{ app()->getLocale() === 'en' ? 'Back to Dashboard' : 'Retour au Tableau de Bord' }}
                </a>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-800 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p class="font-semibold">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Split Grid: Left Preview (visible on >= 1000px) | Right Form --}}
            <div class="grid grid-cols-1 min-[1000px]:grid-cols-12 gap-8 items-start">

                {{-- LEFT COLUMN: LIVE FORMATION CARD PREVIEW (>= 1000px) --}}
                <div class="hidden min-[1000px]:block min-[1000px]:col-span-5 sticky top-28">
                    <div class="bg-slate-100/80 border border-slate-200 rounded-2xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                                {{ app()->getLocale() === 'en' ? 'Live Card Preview' : 'Aperçu de la Carte' }}
                            </span>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700">
                                Soft Solutions UI
                            </span>
                        </div>

                        {{-- Simulated Homepage / Catalog Training Card --}}
                        <div class="max-w-xs mx-auto bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-md flex flex-col justify-between min-h-[340px]">
                            <div>
                                <div class="h-44 bg-slate-100 overflow-hidden">
                                    <template x-if="imagePreview">
                                        <img :src="imagePreview" alt="Aperçu formation" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!imagePreview">
                                        <div class="w-full h-full bg-gradient-to-br from-[#0B192C] to-slate-700 text-white font-bold flex items-center justify-center p-4 text-center text-sm"
                                             x-text="title || '{{ app()->getLocale() === 'en' ? 'Course Title' : 'Intitulé de la formation' }}'">
                                        </div>
                                    </template>
                                </div>

                                <div class="p-5">
                                    <div class="flex flex-wrap gap-1.5 mb-2" x-show="duration || level">
                                        <span x-show="duration" x-text="duration"
                                              class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
                                        </span>
                                        <span x-show="level" x-text="level"
                                              class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">
                                        </span>
                                    </div>

                                    <h3 class="font-bold text-base text-slate-900 break-words"
                                        x-text="title || '{{ app()->getLocale() === 'en' ? 'Training Course Title' : 'Intitulé de la Formation' }}'">
                                    </h3>

                                    <p class="text-xs text-slate-600 mt-2 line-clamp-3 break-words"
                                       x-text="description || '{{ app()->getLocale() === 'en' ? 'Course objectives and target skills will appear here...' : 'Les objectifs pédagogiques et compétences visées s’afficheront ici...' }}'">
                                    </p>
                                </div>
                            </div>

                            <div class="px-5 pb-5">
                                <div class="w-full bg-[#0B192C] text-white text-xs font-bold py-2.5 rounded-lg text-center">
                                    {{ app()->getLocale() === 'en' ? 'Request a Quote' : 'Demander un devis' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: REORDERED EDIT FORM --}}
                <div class="min-[1000px]:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                    <form action="{{ route('formations.update', $formation) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- 1. COVER IMAGE UPLOAD (FIRST) --}}
                        <div class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-300">
                            <label for="image" class="block text-sm font-bold text-slate-800 mb-1">
                                1. {{ app()->getLocale() === 'en' ? 'Cover Image' : 'Image de couverture' }}
                            </label>
                            <p class="text-xs text-slate-500 mb-3">
                                {{ app()->getLocale() === 'en'
                                    ? 'Leave empty to keep the current image (JPG, PNG, WebP - max 2 MB).'
                                    : 'Laissez vide pour conserver l’image actuelle (JPG, PNG, WebP - max 2 Mo).' }}
                            </p>

                            <input type="file" id="image" name="image" accept="image/*"
                                   @change="handleImageChange($event)"
                                   class="w-full text-xs text-slate-600 bg-white border border-slate-300 rounded-lg p-2">
                            @error('image') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- 2. TITLE (SECOND) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="title" class="block text-sm font-bold text-slate-800 mb-1">
                                    2. {{ app()->getLocale() === 'en' ? 'Training Title (FR) *' : 'Titre de la formation (FR) *' }}
                                </label>
                                <input type="text" id="title" name="title" x-model="title" required
                                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                                @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="title_en" class="block text-sm font-bold text-slate-800 mb-1">
                                    {{ app()->getLocale() === 'en' ? 'Training Title (EN - Optional)' : 'Titre (EN - Optionnel)' }}
                                </label>
                                <input type="text" id="title_en" name="title_en" x-model="titleEn"
                                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                                @error('title_en') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- 3. DURATION & LEVEL --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="duration" class="block text-sm font-bold text-slate-800 mb-1">
                                    3. {{ app()->getLocale() === 'en' ? 'Duration' : 'Durée' }}
                                </label>
                                <input type="text" id="duration" name="duration" x-model="duration"
                                       placeholder="Ex: 5 jours (35h)"
                                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                                @error('duration') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="level" class="block text-sm font-bold text-slate-800 mb-1">
                                    {{ app()->getLocale() === 'en' ? 'Level / Mode' : 'Niveau / Modalité' }}
                                </label>
                                <input type="text" id="level" name="level" x-model="level"
                                       placeholder="Ex: Débutant / Avancé, Présentiel Niamey"
                                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-emerald-500 focus:border-emerald-500">
                                @error('level') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- 4. DESCRIPTION --}}
                        <div>
                            <label for="description" class="block text-sm font-bold text-slate-800 mb-1">
                                4. {{ app()->getLocale() === 'en' ? 'Description (FR)' : 'Description (FR)' }}
                            </label>
                            <textarea id="description" name="description" rows="4" x-model="description"
                                      class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                            @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="description_en" class="block text-sm font-bold text-slate-800 mb-1">
                                {{ app()->getLocale() === 'en' ? 'Description (EN - Optional)' : 'Description (EN - Optionnel)' }}
                            </label>
                            <textarea id="description_en" name="description_en" rows="3"
                                      class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-emerald-500 focus:border-emerald-500">{{ old('description_en', $formation->description_en ?? '') }}</textarea>
                            @error('description_en') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-end gap-3">
                            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                                {{ app()->getLocale() === 'en' ? 'Cancel' : 'Annuler' }}
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-6 py-2.5 rounded-xl shadow-sm transition">
                                {{ app()->getLocale() === 'en' ? 'Update Training' : 'Mettre à jour' }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>