<?php

namespace App\Http\Controllers;

use App\Models\Confess;
use App\Models\React;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConfessController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'  => ['required', 'string', 'max:64'],
            'konten' => ['required', 'string', 'max:1024'],
        ]);

		Confess::create([
			'user_id' => Auth::id(),
			'topic'   => $request->boolean('anonymous') ? 0 : 1,
			'title'   => $validated['judul'],
			'content' => $validated['konten'],
		]);

        return redirect()->back()->with('success', 'Postingan berhasil dikirim!');
    }

    public function update(Request $request, int $id)
    {
        $confess = Confess::where('id_confess', $id)->firstOrFail();

        if ((int) $confess->user_id !== (int) Auth::id()) {
            return response()->json(['message' => 'Tidak diizinkan.'], 403);
        }

        $validated = $request->validate([
            'title'   => ['required', 'string', 'max:64'],
            'content' => ['required', 'string', 'max:1024'],
        ]);

        $confess->update([
            'title'   => $validated['title'],
            'content' => $validated['content'],
            'edited'  => Auth::id(),
        ]);

        return response()->json([
            'status'  => 'ok',
            'title'   => $confess->title,
            'content' => $confess->content,
        ]);
    }

    public function destroy(int $id)
    {
        $confess = Confess::where('id_confess', $id)->firstOrFail();

        $isOwner = (int) $confess->user_id === (int) Auth::id();
        $isMod   = (int) Auth::user()->role === 1;

        if (!$isOwner && !$isMod) {
            return response()->json(['message' => 'Tidak diizinkan.'], 403);
        }

        $confess->delete();

        return response()->json(['status' => 'ok']);
    }

    public function react(Request $request, int $id)
    {
        $confess = Confess::where('id_confess', $id)->firstOrFail();

        $validated = $request->validate([
            'type' => ['required', 'in:like,dislike'],
        ]);

        $newType = $validated['type'] === 'like' ? '1' : '0';
        $userId  = Auth::id();

        $existing = React::where('confession_id', $confess->id_confess)
            ->where('user_id', $userId)
            ->first();

        $activeType = $validated['type'];

        if ($existing) {
            if ($existing->reaction_type === $newType) {
                $existing->delete();
                $activeType = null;
            } else {
                $existing->update(['reaction_type' => $newType]);
            }
        } else {
            React::create([
                'confession_id' => $confess->id_confess,
                'user_id'       => $userId,
                'reaction_type' => $newType,
            ]);
        }

        $totalReacts = React::where('confession_id', $confess->id_confess)->count();
        $likes       = React::where('confession_id', $confess->id_confess)
            ->where('reaction_type', '1')
            ->count();

        $percentText = $totalReacts > 0
            ? round(($likes / $totalReacts) * 100) . '% user setuju'
            : 'Belum ada reaksi';

        return response()->json([
            'status'      => 'ok',
            'active_type' => $activeType,
            'persen'      => $percentText,
        ]);
    }
}