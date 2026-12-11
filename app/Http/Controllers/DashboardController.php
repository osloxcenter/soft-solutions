<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Formation;
use App\Models\Product;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $isStaff = in_array($user->role, [UserRole::Admin, UserRole::Manager], true);
        $isAdmin = $user->role === UserRole::Admin;

        $products = Product::latest()->get();
        $formations = Formation::latest()->get();

        return view('dashboard', [
            'products'        => $products,
            'formations'      => $formations,
            'productsCount'   => $products->count(),
            'formationsCount' => $formations->count(),
            'users'           => $isAdmin ? User::orderBy('name')->get() : collect(),
            'partners'        => $isAdmin ? Partner::orderBy('sort_order')->latest()->get() : collect(),
            'isStaff'         => $isStaff,
            'isAdmin'         => $isAdmin,
        ]);
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->role === UserRole::Admin, 403);

        if ($request->user()->id === $user->id) {
            return back()->with('error', app()->getLocale() === 'en'
                ? 'You cannot change your own role.'
                : 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $user->update(['role' => $validated['role']]);

        return back()->with('status', app()->getLocale() === 'en'
            ? "Role updated for {$user->name}."
            : "Rôle mis à jour pour {$user->name}.");
    }

    public function destroyUser(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->role === UserRole::Admin, 403);

        if ($request->user()->id === $user->id) {
            return back()->with('error', app()->getLocale() === 'en'
                ? 'You cannot delete your own account here.'
                : 'Vous ne pouvez pas supprimer votre propre compte ici.');
        }

        $user->delete();

        return back()->with('status', app()->getLocale() === 'en'
            ? 'User deleted successfully.'
            : 'Utilisateur supprimé avec succès.');
    }
}