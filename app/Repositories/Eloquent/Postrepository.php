<?php

namespace App\Repositories\Eloquent;

use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class PostRepository implements PostRepositoryInterface
{
    protected $model;

    public function __construct(Post $model)
    {
        $this->model = $model;
    }

    public function allposts(): Collection
    {
        return $this->model->with('comments.user')->get();
    }

    public function create(array $data): Post
    {
        return $this->model->create($data);
    }

    public function findById(int $id): Post
    {
        return $this->model->findOrFail($id);
    }

    public function toggleLike(int $postId, int $userId): array
    {
        $post = $this->findById($postId);

        $existingLike = $post->likes()
            ->where('user_id', $userId)
            ->first();

        if ($existingLike) {
            $existingLike->delete();
            $liked = false;
        } else {
            $post->likes()->create(['user_id' => $userId]);
            $liked = true;
        }

        $likesCount = $post->likes()->count();

        return ([
            'liked' => $liked,
            'likes_count' => $likesCount,
        ]);
    }
}