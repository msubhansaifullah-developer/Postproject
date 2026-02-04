<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Traits\HasDocuments;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Contracts\PostRepositoryInterface;

class PostController extends Controller
{

    protected $postRepository;

    public function __construct(PostRepositoryInterface $postRepository)
    {
        $this->postRepository = $postRepository;
    }

    public function allposts()
    {
        $posts = $this->postRepository->allposts();

        return view('posts', compact('posts'));
    }

    public function index()
    {
        return view('addpost');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'postimage' => 'nullable|image|mimes:jpeg,png,webp,jpg|max:2048'
        ]);

        $data = [
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->description,
        ];

        $post = $this->postRepository->create($data);

        if ($request->hasFile('postimage')) {
            $post->uploadDocuments($request->file('postimage')); // assuming this is a model method
        }

        return redirect('posts');
    }

    public function toggleLike($postId): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $result = $this->postRepository->toggleLike($postId, Auth::id());

        return response()->json([
            'liked' => $result['liked'],
            'likes_count' => $result['likes_count'],
        ]);
    }

   public function show()
{
    $post = Post::get();
    // ya with relationships:
    // $post = Post::with(['user', 'documents', 'comments.user', 'likes'])->findOrFail($id);

    return view('posts.show', compact('post'));
}
}



