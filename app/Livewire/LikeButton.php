<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class LikeButton extends Component
{
    public Post $post;
    public bool $liked;
    public int $likesCount;
    public bool $loading = false;
    public string $feedback = '';

    public function mount(Post $post)
    {
        $this->post = $post;
        $this->refreshLikeStatus();
    }

    public function refreshLikeStatus()
    {
        $this->liked = $this->post->isLikedBy(Auth::user());
        $this->likesCount = $this->post->likes()->count();
    }

    // LikeButton.php
public function toggleLike()
{
    if (!Auth::check()) {
        $this->dispatch('login-required', message: 'Please log in');
        return;
    }

    // 1. Optimistic Update (Visual only)
    // $this->liked = !$this->liked;
    // $this->liked ? $this->likesCount++ : $this->likesCount--;

    // 2. Perform DB Action
    $response = $this->post->togglingLike();

    if ($response['success']) {
        // 3. Sync with actual DB result
        $this->liked = $response['liked'];
        $this->likesCount = $response['count'];
        
        // IMPORTANT: Refresh the model so other parts of the UI (if any) see the change
        $this->post->refresh(); 
    } else {
        // Rollback on failure
        $this->refreshLikeStatus();
    }
}
    protected function showFeedback($message)
    {
        $this->feedback = $message;
        $this->dispatch('feedback', message: $message);
        $this->dispatch('clear-feedback')->delay(3000);
    }

    public function render()
    {
        return view('livewire.like-button')->layout('layouts.app');
    }
}