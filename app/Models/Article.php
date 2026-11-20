<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $table = 'articles';

    protected $fillable = [
        'slug',
        'title',
        'category',
        'badge',
        'read_time',
        'views',
        'published_at',
        'author',
        'image',
        'gradient',
        'icon',
        'summary',
        'key_takeaways',
        'content',
        'status',
    ];

    protected $casts = [
        'key_takeaways' => 'array',
        'views' => 'integer',
        'status' => 'integer',
    ];
}
