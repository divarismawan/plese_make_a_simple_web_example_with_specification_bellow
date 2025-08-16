<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'book_title', 'book_release', 'book_author', 
        'book_category', 'voters', 'avg_rate'
    ];

    public function author(){
        return $this->belongsTo(Author::class, 'book_author');
    }

    public function category(){
        return $this->belongsTo(BookCategory::class, 'book_category');
    }

    public function ratings(){
        return $this->hasMany(Rating::class, 'book_id');
    }
}
