<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $posts = Post::latest()->get();

        return $this->success(
            PostResource::collection($posts)->toArray($request),
            'Posts fetched successfully'
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePost($request);
        $post = $request->user('api')->posts()->create($validated);

        return $this->success(
            (new PostResource($post))->toArray($request),
            'Post created successfully',
            201
        );
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $post = Post::find($id);

        if (! $post) {
            return $this->error("Post with id {$id} not found", [], 404);
        }

        return $this->success(
            (new PostResource($post))->toArray($request),
            'Post fetched successfully'
        );
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $post = Post::find($id);

        if (! $post) {
            return $this->error("Post with id {$id} not found", [], 404);
        }

        if ($post->user_id !== $request->user('api')->id) {
            return $this->error('You are not allowed to update this post', [], 403);
        }

        $post->update($this->validatePost($request, true));

        return $this->success(
            (new PostResource($post))->toArray($request),
            'Post updated successfully'
        );
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $post = Post::find($id);

        if (! $post) {
            return $this->error("Post with id {$id} not found", [], 404);
        }

        if ($post->user_id !== $request->user('api')->id) {
            return $this->error('You are not allowed to delete this post', [], 403);
        }

        $post->delete();

        return $this->success([], 'Post deleted successfully');
    }

    /**
     * @return array{title?: string, content?: string}
     */
    private function validatePost(Request $request, bool $isUpdate = false): array
    {
        if ($isUpdate) {
            return $request->validate([
                'title' => ['sometimes', 'required_without:content', 'string', 'min:5', 'max:255'],
                'content' => ['sometimes', 'required_without:title', 'string'],
            ]);
        }

        return $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:255'],
            'content' => ['required', 'string'],
        ]);
    }
}
