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