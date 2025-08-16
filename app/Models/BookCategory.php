<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class BookCategory extends Model
{
    use SoftDeletes;

    protected $fillable = ['category'];

    public function books(){
        return $this->hasMany(Book::class, 'book_category');
    }
}
