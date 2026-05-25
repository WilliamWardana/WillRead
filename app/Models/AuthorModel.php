<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AuthorModel extends Model
{
    protected $table = 'author';
    protected $fillable = ['name','verified'];

    public function books(): HasMany
    {
        return $this->hasMany(BookModel::class, 'author_id');
    }
}
