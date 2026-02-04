<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\Comment;
use Livewire\Component;

class ShowPost extends Component
{
    public Post $post;
    public $comments;

    public bool $liked = false;
    public int $likesCount = 0;

    public string $newComment = '';
    public string $feedback = ''; // Optional: if you want server-side feedback

  public function mount(Post $post)
    {
        $this->post = $post;

        $this->comments = $post->comments()->with('user')->latest()->get();

        $this->liked = auth()->check() && $post->likes()->where('user_id', auth()->id())->exists();
        $this->likesCount = $post->likes()->count();
    }

    public function toggleLike()
    {
        if (!auth()->check()) {
            $this->dispatch('like-failed', message: 'Please log in to like');
            return;
        }

        $userId = auth()->id();

        if ($this->liked) {
            $this->post->likes()->where('user_id', $userId)->delete();
            $this->liked = false;
            $this->likesCount--;
        } else {
            $this->post->likes()->create(['user_id' => $userId]);
            $this->liked = true;
            $this->likesCount++;
        }

        // Optional: send feedback to Alpine
        $this->dispatch('like-success', message: $this->liked ? 'Liked!' : 'Like removed');
    }

    public function addComment()
    {
        if (!auth()->check()) {
            return;
        }

        $this->validate([
            'newComment' => 'required|string|max:1000'
        ]);

        Comment::create([
            'post_id' => $this->post->id,
            'user_id' => auth()->id(),
            'comment' => $this->newComment,
        ]);

        $this->newComment = '';
        $this->comments = $this->post->comments()->with('user')->latest()->get();

        // Auto-open comments section after adding one
        $this->dispatch('comment-added');
    }

    public function render()
    {
        return view('livewire.ShowPost')->layout('layouts.app');
    }
}