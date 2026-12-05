<?php

namespace App\Http\Controllers;

use App\Models\Confess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $posts = Confess::with(['user', 'reactions'])
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->get()
            ->map(function ($item) use ($userId) {
                $totalReacts = $item->reactions->count();
                $likes = $item->reactions->where('reaction_type', '1')->count();
                $percentText = $totalReacts > 0
                    ? round(($likes / $totalReacts) * 100) . '% user setuju'
                    : 'Belum ada reaksi';

                $found = $item->reactions->firstWhere('user_id', $userId);

                return [
                    'id'            => $item->id_confess,
                    'author'        => (int) $item->topic === 0 ? 'Anonim (Anda)' : ($item->user?->name ?? 'Anda'),
                    'title'         => $item->title,
                    'body'          => $item->content,
                    'persen'        => $percentText,
                    'user_reaction' => $found?->reaction_type,
                ];
            });

        return view('profile', compact('posts'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:64'],
            'email'    => ['required', 'string', 'email', 'max:64', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->name  = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Profil berhasil diperbarui!');
    }
}