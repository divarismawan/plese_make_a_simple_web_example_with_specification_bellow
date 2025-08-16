<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use SoftDeletes;
    protected $fillable = ['author_name'];

    public function books(){
        return $this->hasMany(Book::class, 'book_author');
    }
}
