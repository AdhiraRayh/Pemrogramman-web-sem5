<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $media = Media::query()
            ->search($request->query('title'))
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
            ->latest()
            ->paginate(10);

        return MediaResource::collection($media);
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
    $data = $request->validated();

    if ($request->hasFile('thumbnail')) {
        $data['thumbnail'] = $request
            ->file('thumbnail')
            ->store('thumbnails', 'public');
    }

    $media = Media::create($data);

    return (new MediaResource($media))
        ->response()
        ->setStatusCode(201);
    }

    public function show(Media $media): MediaResource
    {
        return new MediaResource($media->load('users'));
    }

   public function update(StoreMediaRequest $request, Media $media): MediaResource
    {
    $data = $request->validated();
    $oldThumbnail = $media->thumbnail;

    if ($request->hasFile('thumbnail')) {
        $data['thumbnail'] = $request
            ->file('thumbnail')
            ->store('thumbnails', 'public');
    }

    $media->update($data);

    if ($request->hasFile('thumbnail') && $oldThumbnail) {
        Storage::disk('public')->delete($oldThumbnail);
    }

    return new MediaResource($media);
    }

    public function destroy(Media $media): JsonResponse
    {
    $thumbnail = $media->thumbnail;

    $media->delete();

    if ($thumbnail) {
        Storage::disk('public')->delete($thumbnail);
    }

    return response()->json([
        'message' => 'Media berhasil dihapus'
    ]);
    }
}
