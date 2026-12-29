<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function store(Request $request, User $user): JsonResponse
    {
        if (auth('api')->id() != $user->id) {
            return response()->json([
                'message' => 'Forbidden'
            ], 403);
        }
        $data = $request->validate([
            'media_id' => ['required', 'integer', 'exists:media,id'],
        ]);

        // Cek duplikat -> 409 Conflict (padanan "sudah ada di koleksi" di Modul 3)
        if ($user->media()->wherePivot('media_id', $data['media_id'])->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi pengguna'], 409);
        }

        $user->media()->attach($data['media_id']);

        return response()->json([
            'message' => 'Media ditambahkan ke koleksi',
            'data'    => new UserResource($user->load('media')),
        ], 201);


    }

    public function destroy(User $user, Media $media): JsonResponse
    {
        if (auth('api')->id() != $user->id) {
            return response()->json([
                'message' => 'Forbidden'
            ], 403);
        }

        if (! $user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media dihapus dari koleksi']);
    }
}
