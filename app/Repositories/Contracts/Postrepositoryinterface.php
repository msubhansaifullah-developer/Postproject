<?php

namespace App\Repositories\Contracts;

use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
interface PostRepositoryInterface{
    public function allposts(): Collection;
    public function create(array $data): Post;
    public function findById(int $id ): Post;
    public function toggleLike(int $postId,int $userid): array;
}