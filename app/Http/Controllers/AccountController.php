<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index()
    {
        if (!auth()->user()->hasRole('coordinator')) {
            abort(403, 'Akses ditolak.');
        }

        $users = User::with('role')->latest()->get();

        return view('account.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'role_id'  => 'required|exists:roles,id',
            'password' => 'required|min:8',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role_id'  => $request->role_id,
            'password' => Hash::make($request->password),
            'prodi'    => auth()->user()->prodi,
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function profile()
    {
        return view('account.index');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'             => 'required|string|max:100',
            'email'            => 'required|email|unique:users,email,' . auth()->id(),
            'prodi'            => 'nullable|string|max:100',
            'current_password' => 'nullable|required_with:password',
            'password'         => 'nullable|min:8|confirmed',
        ]);

        $user = auth()->user();
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'prodi' => $request->prodi,
        ]);

        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
            }
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}