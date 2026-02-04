<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;

class ShareButton extends Component
{
    public Post $post;

    public function share()
    {
        $url = url()->current() . '#post-' . $this->post->id;
        $title = $this->post->title;

        $this->dispatch('share-post', url: $url, title: $title);
        $this->dispatch('feedback', message: 'Share options opened!');
    }

    public function render()
    {
        return view('livewire.share-button')->layout('layouts.app');
    }
}