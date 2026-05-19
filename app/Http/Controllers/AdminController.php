<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.index')
                         ->with('success', 'Rôle mis à jour avec succès !');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.index')
                             ->with('error', 'Vous ne pouvez pas supprimer votre propre compte !');
        }

        $user->delete();
        return redirect()->route('admin.index')
                         ->with('success', 'Utilisateur supprimé !');
    }
}
