<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    use SoftDeletes;
    protected $fillable = ['book_id', 'rate'];

    public function books(){
        return $this->belongsTo(Book::class, 'book_id');
    }
}
