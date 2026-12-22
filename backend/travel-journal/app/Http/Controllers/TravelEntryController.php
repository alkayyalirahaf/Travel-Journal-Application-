<?php

namespace App\Http\Controllers;

use App\Models\TravelEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TravelEntryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'date' => ['nullable', 'date_format:Y-m-d'],
            'location' => ['nullable', 'string', 'max:255'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $query = TravelEntry::query()->with('user:id,name');

        if (isset($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if (isset($filters['date'])) {
            $query->whereDate('date', $filters['date']);
        }

        if (isset($filters['location'])) {
            $query->where('location', 'like', '%'.$filters['location'].'%');
        }

        return response()->json(
            $query->latest('date')->orderByDesc('id')->paginate(15)->withQueryString()
        );
    }

    public function show(TravelEntry $travelEntry): JsonResponse
    {
        return response()->json(
            $travelEntry->load(['user:id,name', 'comments.user:id,name'])
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date_format:Y-m-d'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('travel-entries', 'public');
        }

        $entry = $request->user()->travelEntries()->create($data);

        return response()->json($entry, 201);
    }

    public function update(Request $request, TravelEntry $travelEntry): JsonResponse
    {
        if ($request->user()->id !== $travelEntry->user_id) {
            return response()->json([
                'message' => 'You are not allowed to update this travel entry.',
            ], 403);
        }

        $data = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'required', 'string'],
            'location' => ['sometimes', 'required', 'string', 'max:255'],
            'date' => ['sometimes', 'required', 'date_format:Y-m-d'],
            'photo' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldPhoto = $travelEntry->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('travel-entries', 'public');
        }

        $travelEntry->update($data);

        if (array_key_exists('photo', $data) && $oldPhoto && $oldPhoto !== $data['photo']) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return response()->json($travelEntry->fresh());
    }

    public function destroy(Request $request, TravelEntry $travelEntry): JsonResponse
    {
        if ($request->user()->id !== $travelEntry->user_id) {
            return response()->json([
                'message' => 'You are not allowed to delete this travel entry.',
            ], 403);
        }

        $photo = $travelEntry->photo;

        $travelEntry->delete();

        if ($photo) {
            Storage::disk('public')->delete($photo);
        }

        return response()->json([
            'message' => 'Travel entry deleted.',
        ]);
    }
}
