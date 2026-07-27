<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\StoreTagRequest;
use App\Http\Requests\Tag\UpdateTagRequest;
use App\Http\Resources\TagResource;
use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Http\JsonResponse;

class TagController extends Controller
{
    public function __construct(protected TagService $tagService) {}

    public function index(): JsonResponse
    {
        return response()->json(['data' => TagResource::collection($this->tagService->all())]);
    }

    public function store(StoreTagRequest $request): JsonResponse
    {
        $tag = $this->tagService->create($request->validated());

        return response()->json([
            'message' => 'Tag created successfully.',
            'data' => new TagResource($tag),
        ], 201);
    }

    public function show(string $slug): JsonResponse
    {
        $tag = $this->tagService->findBySlug($slug);

        if (! $tag) {
            return response()->json(['message' => 'Tag not found.'], 404);
        }

        return response()->json(['data' => new TagResource($tag)]);
    }

    public function update(UpdateTagRequest $request, Tag $tag): JsonResponse
    {
        $tag = $this->tagService->update($tag, $request->validated());

        return response()->json([
            'message' => 'Tag updated successfully.',
            'data' => new TagResource($tag),
        ]);
    }

    public function destroy(Tag $tag): JsonResponse
    {
        $this->authorize('delete', $tag);

        $this->tagService->delete($tag);

        return response()->json(['message' => 'Tag deleted successfully.']);
    }
}