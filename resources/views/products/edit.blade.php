<x-app-layout>
    <div class="py-10"
         x-data="{
             name: @js(old('name', $product->name)),
             nameEn: @js(old('name_en', $product->name_en ?? '')),
             category: @js(old('category', $product->category ?? '')),
             description: @js(old('description', $product->description ?? '')),
             isOfficial: {{ old('is_official', $product->is_official) ? 'true' : 'false' }},
             imagePreview: @js($product->image ? asset('storage/' . $product->image) : null),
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
                        {{ app()->getLocale() === 'en' ? 'Edit Software Product' : 'Modifier le Produit / Logiciel' }}
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">
                        {{ app()->getLocale() === 'en'
                            ? 'Update the license details and preview how the card appears on the site.'
                            : 'Mettez à jour les informations du logiciel et visualisez l’aperçu de la carte en direct.' }}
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

                {{-- LEFT COLUMN: LIVE PRODUCT CARD PREVIEW (>= 1000px) --}}
                <div class="hidden min-[1000px]:block min-[1000px]:col-span-5 sticky top-28">
                    <div class="bg-slate-100/80 border border-slate-200 rounded-2xl p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                                {{ app()->getLocale() === 'en' ? 'Live Card Preview' : 'Aperçu de la Carte' }}
                            </span>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-700">
                                Soft Solutions UI
                            </span>
                        </div>

                        {{-- Simulated Homepage / Catalog Product Card --}}
                        <div class="max-w-xs mx-auto bg-white rounded-2xl border border-slate-200 overflow-hidden text-center shadow-md flex flex-col justify-between min-h-[340px]">
                            <div>
                                <div class="h-44 w-full bg-slate-50 border-b border-slate-100 flex items-center justify-center overflow-hidden">
                                    <template x-if="imagePreview">
                                        <img :src="imagePreview" alt="Aperçu produit" class="w-full h-full object-contain p-3">
                                    </template>
                                    <template x-if="!imagePreview">
                                        <div class="w-full h-full bg-gradient-to-br from-blue-600 to-[#0B192C] text-white font-extrabold flex items-center justify-center text-2xl"
                                             x-text="name ? name.substring(0, 2).toUpperCase() : 'SS'">
                                        </div>
                                    </template>
                                </div>

                                <div class="p-6 pb-2">
                                    <span x-show="category" x-text="category"
                                          class="inline-block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                    </span>

                                    <h3 class="font-bold text-lg text-slate-900 break-words"
                                        x-text="name || '{{ app()->getLocale() === 'en' ? 'Software Name' : 'Nom du logiciel' }}'">
                                    </h3>

                                    <p class="text-xs text-slate-600 mt-2 line-clamp-3 break-words"
                                       x-text="description || '{{ app()->getLocale() === 'en' ? 'Your software description will appear here in real time...' : 'La description technique du logiciel s’affichera ici en temps réel...' }}'">
                                    </p>

                                    <span x-show="isOfficial"
                                          class="inline-block mt-3 text-[11px] font-semibold bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full">
                                        {{ app()->getLocale() === 'en' ? 'Official License' : 'Licence officielle' }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-6 pt-4">
                                <span class="text-xs font-bold text-blue-600">
                                    {{ app()->getLocale() === 'en' ? 'Request a Quote →' : 'Demander un devis →' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: REORDERED EDIT FORM --}}
                <div class="min-[1000px]:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- 1. IMAGE UPLOAD (FIRST) --}}
                        <div class="p-4 rounded-xl bg-slate-50 border border-dashed border-slate-300">
                            <label for="image" class="block text-sm font-bold text-slate-800 mb-1">
                                1. {{ app()->getLocale() === 'en' ? 'Product Logo / Image' : 'Logo / Image du Produit' }}
                            </label>
                            <p class="text-xs text-slate-500 mb-3">
                                {{ app()->getLocale() === 'en'
                                    ? 'Leave empty to keep the current image (PNG, JPG, WebP or SVG - max 2 MB).'
                                    : 'Laissez vide pour conserver l’image actuelle (PNG, JPG, WebP ou SVG - max 2 Mo).' }}
                            </p>
                            <input type="file" id="image" name="image" accept="image/*"
                                   @change="handleImageChange($event)"
                                   class="w-full text-xs text-slate-600 bg-white border border-slate-300 rounded-lg p-2">
                            @error('image') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        {{-- 2. NAME (SECOND) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-bold text-slate-800 mb-1">
                                    2. {{ app()->getLocale() === 'en' ? 'Product Name (FR) *' : 'Nom du Produit (FR) *' }}
                                </label>
                                <input type="text" id="name" name="name" x-model="name" required
                                       placeholder="Ex: AutoCAD 2026, Sage 100c..."
                                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-blue-500 focus:border-blue-500">
                                @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="name_en" class="block text-sm font-bold text-slate-800 mb-1">
                                    {{ app()->getLocale() === 'en' ? 'Product Name (EN - Optional)' : 'Nom du Produit (EN - Optionnel)' }}
                                </label>
                                <input type="text" id="name_en" name="name_en" x-model="nameEn"
                                       placeholder="Ex: AutoCAD 2026 License"
                                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-blue-500 focus:border-blue-500">
                                @error('name_en') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        {{-- 3. CATEGORY & OFFICIAL LICENSE --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                            <div>
                                <label for="category" class="block text-sm font-bold text-slate-800 mb-1">
                                    3. {{ app()->getLocale() === 'en' ? 'Sector / Category' : 'Secteur / Catégorie' }}
                                </label>
                                <input type="text" id="category" name="category" x-model="category"
                                       placeholder="Ex: BTP & Génie Civil, Mines, Comptabilité..."
                                       class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-blue-500 focus:border-blue-500">
                                @error('category') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="pt-5">
                                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                                    <input type="hidden" name="is_official" value="0">
                                    <input type="checkbox" name="is_official" value="1" x-model="isOfficial"
                                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 w-4 h-4">
                                    <span class="text-sm font-semibold text-slate-700">
                                        {{ app()->getLocale() === 'en' ? 'Official Certified License' : 'Licence Officielle Certifiée' }}
                                    </span>
                                </label>
                            </div>
                        </div>

                        {{-- 4. DESCRIPTION --}}
                        <div>
                            <label for="description" class="block text-sm font-bold text-slate-800 mb-1">
                                4. {{ app()->getLocale() === 'en' ? 'Description (FR) *' : 'Description (FR) *' }}
                            </label>
                            <textarea id="description" name="description" rows="4" x-model="description" required
                                      placeholder="Décrivez les fonctionnalités clés et usages métiers du logiciel..."
                                      class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-blue-500 focus:border-blue-500"></textarea>
                            @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="description_en" class="block text-sm font-bold text-slate-800 mb-1">
                                {{ app()->getLocale() === 'en' ? 'Description (EN - Optional)' : 'Description (EN - Optionnel)' }}
                            </label>
                            <textarea id="description_en" name="description_en" rows="3"
                                      placeholder="English description..."
                                      class="w-full border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description_en', $product->description_en ?? '') }}</textarea>
                            @error('description_en') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex justify-end gap-3">
                            <a href="{{ route('dashboard') }}"
                               class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                                {{ app()->getLocale() === 'en' ? 'Cancel' : 'Annuler' }}
                            </a>
                            <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-6 py-2.5 rounded-xl shadow transition">
                                {{ app()->getLocale() === 'en' ? 'Update Product' : 'Mettre à jour' }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>