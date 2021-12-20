<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [ 'name', 'description', 'pages', 'author_id', 'user_id'];
    function images (): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Image::class,'book_id', 'id');
    }
    use HasFactory;
}
