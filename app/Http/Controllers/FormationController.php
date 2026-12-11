<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class FormationController extends Controller
{
    use AuthorizesRequests;

    // Page publique Formations (/formations) - sans prix
    public function index()
    {
        $formations = Formation::with('user')->latest()->get();
        return view('formations.index', compact('formations'));
    }

    public function create()
    {
        $this->authorize('create', Formation::class);
        return view('formations.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Formation::class);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'title_en'       => 'nullable|string|max:255',
            'duration'       => 'nullable|string|max:120',
            'level'          => 'nullable|string|max:120',
            'description'    => 'required|string',
            'description_en' => 'nullable|string',
            'image'          => 'nullable|image|max:2048',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('formations', 'public')
            : null;

        $request->user()->formations()->create([
            'title'          => $validated['title'],
            'title_en'       => $validated['title_en'] ?? null,
            'duration'       => $validated['duration'] ?? null,
            'level'          => $validated['level'] ?? null,
            'description'    => $validated['description'],
            'description_en' => $validated['description_en'] ?? null,
            'image'          => $imagePath,
        ]);

        return redirect()->route('formations.index')->with('success', __('Formation créée avec succès.'));
    }

    public function edit(Formation $formation)
    {
        $this->authorize('update', $formation);
        return view('formations.edit', compact('formation'));
    }

    public function update(Request $request, Formation $formation)
    {
        $this->authorize('update', $formation);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'title_en'       => 'nullable|string|max:255',
            'duration'       => 'nullable|string|max:120',
            'level'          => 'nullable|string|max:120',
            'description'    => 'required|string',
            'description_en' => 'nullable|string',
            'image'          => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($formation->image) {
                Storage::disk('public')->delete($formation->image);
            }
            $formation->image = $request->file('image')->store('formations', 'public');
        }

        $formation->update([
            'title'          => $validated['title'],
            'title_en'       => $validated['title_en'] ?? null,
            'duration'       => $validated['duration'] ?? null,
            'level'          => $validated['level'] ?? null,
            'description'    => $validated['description'],
            'description_en' => $validated['description_en'] ?? null,
            'image'          => $formation->image,
        ]);

        return redirect()->route('formations.index')->with('success', __('Formation mise à jour.'));
    }

    public function destroy(Formation $formation)
    {
        $this->authorize('delete', $formation);

        if ($formation->image) {
            Storage::disk('public')->delete($formation->image);
        }
        $formation->delete();

        return redirect()->route('formations.index')->with('success', __('Formation supprimée.'));
    }
}