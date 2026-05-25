<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class BookModel extends Model
{
    protected $table = 'books';
    
    protected $fillable = [
        'title', 'isbn', 'author_id', 'genre_id', 'publisher',
        'published_year', 'description', 'stock',
        'available_stock', 'location', 'cover_image'
    ];

    public function genre()
    {
        return $this->belongsTo(GenreModel::class, 'genre_id');
    }

    public function author()
    {
        return $this->belongsTo(AuthorModel::class, 'author_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(UserModel::class, 'collections', 'book_id', 'user_id');
    }
}
