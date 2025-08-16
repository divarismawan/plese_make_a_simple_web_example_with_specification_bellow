<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function getTopAuthor(){
        $authors = Author::with('books')
                ->withSum(['books as total_voters' => function($q){
                        $q->where('avg_rating', '>', 5); 
                    }], 'voters')
                ->withAvg(['books as avg_rating_filtered' => function($q){
                        $q->where('avg_rating', '>', 5);
                    }], 'avg_rating')
                ->orderByDesc('total_voters')
                ->limit(10)
                ->get();
            return view('top_authors', compact('authors'));
    }
}
