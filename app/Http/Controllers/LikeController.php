<?php

namespace App\Http\Controllers;

use App\Models\Like;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    //
    public function storeTwo(Request $request)
    {
        $request->validate([
            'likeable_id' => 'required|integer',
            'likeable_type' => 'required|string',
        ]);

        $user = auth()->user();

        $query = Like::query()
            ->where('likeable_id', $request->likeable_id)
            ->where('likeable_type', $request->likeable_type);

        if ($user) {
            $query->where('user_id', $user->id);
        } else {
            $query
                ->where('ip_address', $request->ip())
                ->where('user_agent', $request->header('User-Agent'));
        }

        $existing = $query->first();

        if ($existing) {
            $existing->delete();
            return ['liked' => false];
        }

        Like::create([
            'likeable_id' => $request->likeable_id,
            'likeable_type' => $request->likeable_type,
            'user_id' => $user?->id,
            'ip_address' => $user ? null : $request->ip(),
            'user_agent' => $user ? null : $request->header('User-Agent'),
        ]);

        return ['liked' => true];
    }

    public function store(Request $request)
    {
        $request->validate([
            'likeable_id' => 'required|integer',
            'likeable_type' => 'required|string',
        ]);

        $user = $request->user();

        $query = Like::where([
            'likeable_id' => $request->likeable_id,
            'likeable_type' => $request->likeable_type,
        ]);

        if ($user) {
            $query->where('user_id', $user->id);
        } else {
            $query->where('ip_address', $request->ip())
                ->where('user_agent', $request->userAgent());
        }

        $like = $query->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create([
                'user_id' => $user?->id,
                'ip_address' => $user ? null : $request->ip(),
                'user_agent' => $user ? null : $request->userAgent(),
                'likeable_id' => $request->likeable_id,
                'likeable_type' => $request->likeable_type,
            ]);

            $liked = true;
        }

        return back()->with([
            'liked' => $liked,
        ]);
    }

    public function toggle(Request $request, string $type, int $id)
    {
        // Resolve model dynamically (quiz, post, etc.)
        $modelClass = match ($type) {
            'quiz' => \App\Models\Product::class,
            default => abort(404),
        };

        $likeable = $modelClass::findOrFail($id);

        $query = $likeable->likes();

        if (auth()->check()) {
            $existing = $query->where('user_id', auth()->id())->first();
        } else {
            $existing = $query
                ->whereNull('user_id')
                ->where('ip_address', $request->ip())
                ->where('user_agent', $request->userAgent())
                ->first();
        }

        if ($existing) {
            $existing->delete();
        } else {
            $likeable->likes()->create([
                'user_id' => auth()->id(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return back();
    }
}
