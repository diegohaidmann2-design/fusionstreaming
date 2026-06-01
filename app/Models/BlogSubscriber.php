<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlogSubscriber extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_post_id',
        'whatsapp',
        'email',
        'post_title'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function blogPost()
    {
        return $this->belongsTo(BlogPost::class);
    }
}