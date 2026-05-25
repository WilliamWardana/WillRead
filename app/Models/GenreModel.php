<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GenreModel extends Model
{
    protected $table = 'genres';
    protected $primaryKey = 'id';
    protected $fillable = ['name'];

    public function books()
    {
        return $this->hasMany(BookModel::class, 'genre_id');
    }
}
