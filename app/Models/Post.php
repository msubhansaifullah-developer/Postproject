<?php

namespace App\Models;

use App\Traits\HasDocuments;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasDocuments;
    
    protected $guarded=[];
     public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
    // public function getIsLikedAttribute() {
    //     return $this->likes()->where('user_id', Auth::id())->exists();
    // }



   public function isLikedBy($user = null)
    {
        $user = $user ?? Auth::user();

        if (!$user) {
            return false;
        }

        return $this->likes()->where('user_id', $user->id)->exists();
    }

    // Post.php
public function togglingLike()
{
    $user = Auth::user();
    if (!$user) return ['success' => false];

    $like = $this->likes()->where('user_id', $user->id)->first();

    if ($like) {
        $like->delete();
        $liked = false;
    } else {
        $this->likes()->create(['user_id' => $user->id]);
        $liked = true;
    }

    // Refresh the relation count specifically
    return [
        'success' => true,
        'liked'   => $liked,
        'count'   => $this->likes()->count(),
        'message'=>'liked'
    ];
}
}
