<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class CommentSection extends Component
{
    public Post $post;
    public bool $showCommentBox = false;
    public bool $showComments = false;
    public string $newComment = '';

    public function mount(Post $post)
    {
        $this->post = $post->load('comments.user');
    }

    public function addComment()
    {
        if (!Auth::check()) return;

        $this->validate(['newComment' => 'required|string|min:1|max:1000']);

        $this->post->comments()->create([
            'user_id' => Auth::id(),
            'comment' => $this->newComment,
        ]);

        $this->newComment = '';
        $this->showCommentBox = false;
        $this->showComments = true;
        $this->post->refresh();
        $this->post->load('comments.user');

        $this->dispatch('feedback', message: 'Comment added!');
    }

    public function render()
    {
        return view('livewire.comment-section')->layout('layouts.app');
    }
}