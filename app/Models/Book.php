<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author_id',
        'description',
        'cover_image',
        'isbn',
        'publisher',
        'published_date',
        'price',
        'is_published',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_published' => 'boolean',
        'published_date' => 'date',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    public function chapters()
    {
        return $this->hasMany(Chapter::class)->orderBy('chapter_number');
    }

    public function previewChapters()
    {
        return $this->hasMany(Chapter::class)->where('is_preview', true)->orderBy('chapter_number');
    }

    public function isFree(): bool
    {
        return $this->price == 0 || $this->chapters()->where('is_preview', false)->doesntExist();
    }

    public function readingProgress()
    {
        return $this->hasMany(ReadingProgress::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
}
