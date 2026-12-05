<?php

namespace App\Http\Controllers;

use App\Models\Confess;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index()
    {
        $confessions = Confess::with(['user', 'reactions'])
            ->orderByDesc('created_at')
            ->get();

        $users = User::withCount('confessions')
            ->orderBy('id_user')
            ->get();

        return view('admin.dashboard', compact('confessions', 'users'));
    }

    // --- CONFESSIONS CRUD ---
    public function updateConfess(Request $request, int $id)
    {
        $confess = Confess::where('id_confess', $id)->firstOrFail();

        $validated = $request->validate([
            'title'   => ['required', 'string', 'max:64'],
            'content' => ['required', 'string', 'max:1024'],
        ]);

        $confess->update([
            'title'   => $validated['title'],
            'content' => $validated['content'],
            'edited'  => Auth::id(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Confession berhasil diperbarui.');
    }

    public function destroyConfess(int $id)
    {
        Confess::where('id_confess', $id)->firstOrFail()->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Confession berhasil dihapus.');
    }

    // --- USERS CRUD ---
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:64'],
            'email'    => ['required', 'string', 'email', 'max:64', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role'     => ['required', 'in:0,1'],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => (int) $validated['role'],
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'User baru berhasil ditambahkan.');
    }

    public function updateUser(Request $request, int $id)
    {
        $user = User::where('id_user', $id)->firstOrFail();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:64'],
            'email'    => ['required', 'string', 'email', 'max:64', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
            'role'     => ['required', 'in:0,1'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->name  = $validated['name'];
        $user->email = $validated['email'];
        $user->role  = (int) $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.dashboard')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroyUser(int $id)
    {
        if ($id === (int) Auth::id()) {
            return redirect()->route('admin.dashboard')->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        User::where('id_user', $id)->firstOrFail()->delete();
        return redirect()->route('admin.dashboard')->with('success', 'User berhasil dihapus.');
    }
}