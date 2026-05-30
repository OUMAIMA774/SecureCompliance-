<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    /**
     * Liste tous les utilisateurs.
     */
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Modifier le rôle d'un utilisateur (sauf soi-même).
     */
    public function updateRole(Request $request, User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $request->validate([
            'role' => 'required|in:admin,analyste,auditeur',
        ]);

        $ancienRole = $user->role;

        $user->update(['role' => $request->role]);

        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'update_role',
            'description' => 'Rôle de ' . $user->name . ' changé de ' . $ancienRole . ' → ' . $request->role,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Le rôle de ' . $user->name . ' a été mis à jour : ' . ucfirst($request->role) . '.');
    }

    /**
     * Supprimer un utilisateur (sauf soi-même).
     */
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $userName = $user->name;

        AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => 'delete_user',
            'description' => 'Compte supprimé : ' . $userName . ' (' . $user->email . ')',
        ]);

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Le compte de ' . $userName . ' a été supprimé.');
    }
}