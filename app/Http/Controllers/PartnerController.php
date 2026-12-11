<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class PartnerController extends Controller
{
    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()?->role === UserRole::Admin, 403);
    }

    public function store(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'name'        => 'required|string|max:150',
            'logo'        => 'required|file|mimes:jpg,jpeg,png,webp,avif,svg|max:2048',
            'website_url' => 'nullable|url|max:255',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $logoPath = $request->file('logo')->store('partners', 'public');

        Partner::create([
            'name'        => $validated['name'],
            'logo'        => $logoPath,
            'website_url' => $validated['website_url'] ?? null,
            'sort_order'  => $validated['sort_order'] ?? 0,
            'is_active'   => true,
        ]);

        return redirect()->route('dashboard', ['tab' => 'partners'])
            ->with('success', app()->getLocale() === 'en' ? 'Partner logo added.' : 'Logo partenaire ajouté.');
    }

    public function destroy(Request $request, Partner $partner)
    {
        $this->ensureAdmin($request);

        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }
        $partner->delete();

        return redirect()->route('dashboard', ['tab' => 'partners'])
            ->with('success', app()->getLocale() === 'en' ? 'Partner deleted.' : 'Partenaire supprimé.');
    }
}