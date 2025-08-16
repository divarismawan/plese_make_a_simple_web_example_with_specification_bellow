<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Rating;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $req)
    {
        $perPage = $req->per_page ?? 10;
        $search = $req->search;

        $books = Book::with(['author:id,author_name', 'category:id,category_name'])
                ->when($search, function($query) use ($search) {
                    $query->where(function($q) use ($search) {
                        $q->where('book_title', 'like', "%{$search}%")
                        ->orWhereHas('author', function($q2) use ($search) {
                            $q2->where('author_name', 'like', "%{$search}%");
                        });
                    });
                })
                ->orderByDesc('avg_rating')
                ->orderByDesc('voters')
                ->paginate($perPage);

        return view('book_index', compact('books', 'perPage'));
    }

    public function showRateForm(){
        $authors = Author::orderBy('author_name')->get();;
        return view('form_rating', compact('authors'));
    }

    public function getBooksByAuthor($authorId){
        $books = Book::where('book_author', $authorId)->orderBy('book_title')->get();
        return response()->json($books);
    }

    public function storeRate(Request $request){
        $request->validate([
            'author_id' => 'required|exists:authors,id',
            'book_id' => 'required|exists:books,id',
            'rate' => 'required|integer|min:1|max:10',
        ]);

        $rating = Rating::create([
            'book_id' => $request->book_id,
            'rate' => $request->rate,
        ]);

        // Update rate and voters
        $rateData = Rating::where('book_id', $request->book_id)->get();
        $avgRate = $rateData->avg('rate');
        $voters = $rateData->count();

        Book::where('id', $request->book_id)->update([
            'avg_rating' => $avgRate,
            'voters' => $voters,
        ]);

        return redirect('/')->with('success', 'Rating has been successfully submitted!');
    }
}
