<?php

namespace App\Http\Controllers;

use App\Models\Confess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    private function formatPost($item, $userId): array
    {
        $totalReacts = $item->reactions->count();
        $likes = $item->reactions->where('reaction_type', '1')->count();
        $percentText = $totalReacts > 0
            ? round(($likes / $totalReacts) * 100) . '% user setuju'
            : 'Belum ada reaksi';

        $userReaction = null;
        if ($userId) {
            $found = $item->reactions->firstWhere('user_id', $userId);
            $userReaction = $found?->reaction_type;
        }

        return [
            'id'            => $item->id_confess,
            'author'        => ($item->user_id === null || (int) $item->topic === 0) ? 'Anonim' : ($item->user?->name ?? 'Anonim'),
            'title'         => $item->title,
            'body'          => $item->content,
            'persen'        => $percentText,
            'user_reaction' => $userReaction,
        ];
    }

    public function index(Request $request)
    {
        $userId = Auth::id();
        $search = trim((string) $request->query('q', ''));

        $query = Confess::with(['user', 'reactions'])->orderByDesc('created_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        } else {
            $query->limit(10);
        }

        $posts = $query->get()->map(fn ($item) => $this->formatPost($item, $userId));

        return view('home', compact('posts', 'search'));
    }

    public function explore(Request $request)
    {
        $userId = Auth::id();
        $search = trim((string) $request->query('q', ''));

        $query = Confess::with(['user', 'reactions'])->orderByDesc('created_at');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(12)->withQueryString();
        $posts->through(fn ($item) => $this->formatPost($item, $userId));

        return view('explore', compact('posts', 'search'));
    }
	public function search(Request $request)
    {
        $userId = Auth::id();
        $search = trim((string)$request->query('q', ''));

        $query = Confess::with(['user', 'reactions'])->orderByDesc('created_at');

        if ($search !== '') {$query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        } else {
            $query->limit(10);
        }

        $posts =$query->get()->map(fn ($item) =>$this->formatPost($item,$userId))->values();

        return response()->json([
            'posts'        => $posts,
            'is_moderator' => Auth::check() && (int) Auth::user()->role === 1,
        ]);
    }
}