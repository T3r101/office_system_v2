<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccessControlController extends Controller
{
    /**
     * Ipakita ang listahan ng lahat ng users.
     */
    public function index()
    {
        // Fetch all users except the current logged-in admin (optional security measure)
        $users = User::where('id', '!=', Auth::id())->get();
        
        return view('admin.access-control.index', compact('users'));
    }

    /**
     * I-update ang role ng isang specific user.
     */
    public function updateRole(Request $request, $userId)
    {
        // 1. Validation: Siguraduhin na valid ang role input
        $validated = $request->validate([
            'role' => 'required|in:admin,user',
        ]);

        // 2. Database Action: Hanapin ang user at i-update
        $user = User::findOrFail($userId);
        
        // Security check: Iwasan ang pag-downgrade sa sariling account kung admin
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $user->update([
            'role' => $validated['role']
        ]);

        // 3. Redirect: Balik sa page na may success message
        return redirect()->route('admin.access-control.index')
            ->with('success', "Role for {$user->name} has been updated to {$user->role}.");
    }
}