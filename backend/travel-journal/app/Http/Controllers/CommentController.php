<?php

namespace App\Http\Controllers;

use App\Models\TravelEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index(TravelEntry $travelEntry): JsonResponse
    {
        return response()->json(
            $travelEntry->comments()->with('user:id,name')->latest()->get()
        );
    }

    public function store(Request $request, TravelEntry $travelEntry): JsonResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
        ]);

        $comment = $travelEntry->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $data['content'],
        ]);

        return response()->json($comment->load('user:id,name'), 201);
    }
}

