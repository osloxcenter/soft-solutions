
<x-app-layout>
    <div class="max-w-2xl mx-auto py-12 px-4">
        <h1 class="text-2xl font-extrabold text-slate-900 mb-6">Ajouter une nouvelle Formation</h1>

        <form action="{{ route('formations.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Titre de la formation *</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full border border-slate-300 rounded-lg px-3 py-2">
                @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Description / Programme</label>
                <textarea name="description" rows="4" class="w-full border border-slate-300 rounded-lg px-3 py-2">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-1">Image de couverture</label>
                <input type="file" name="image" accept="image/*" class="w-full text-sm">
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('formations.index') }}" class="px-4 py-2 text-sm text-slate-600">Annuler</a>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold px-6 py-2.5 rounded-lg">Enregistrer</button>
            </div>
        </form>
    </div>
</x-app-layout>