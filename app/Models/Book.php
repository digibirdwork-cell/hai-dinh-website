<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'cover_image',
        'publisher',
        'published_date',
        'purchase_link',
        'ebook_link',
    ];

    protected $casts = [
        'published_date' => 'date',
    ];
}
