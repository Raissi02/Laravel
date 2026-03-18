<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForumTopic extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'content', 'category', 'likes', 'is_active'
    ];

    protected $appends = ['category_color'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comments()
    {
        return $this->hasMany(ForumComment::class, 'topic_id');
    }

    public function likedByUsers()
    {
        return $this->belongsToMany(User::class, 'topic_likes', 'topic_id', 'user_id')
                    ->withTimestamps();
    }

    // Accessor for category color
    public function getCategoryColorAttribute()
    {
        return match($this->category) {
            'Actualités' => 'bg-blue-100 text-blue-800',
            'Conseils' => 'bg-green-100 text-green-800',
            'Avis' => 'bg-purple-100 text-purple-800',
            'Questions' => 'bg-orange-100 text-orange-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }
}