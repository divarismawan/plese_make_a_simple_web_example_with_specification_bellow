@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Input Rating</h3>

    <form action="{{ url('/books/rate') }}" method="POST">
        @csrf

        <!-- Select Author -->
        <div class="mb-3">
            <label for="author_id" class="form-label">Author</label>
            <select name="author_id" id="author_id" class="form-select" required>
                <option value="">-- Choose Author --</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}">{{ $author->author_name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Select Book -->
        <div class="mb-3">
            <label for="book_id" class="form-label">Book</label>
            <select name="book_id" id="book_id" class="form-select" required>
                <option value="">-- Choose Book --</option>
            </select>
        </div>

        <!-- Select Rating -->
        <div class="mb-3">
            <label for="rate" class="form-label">Rating</label>
            <select name="rate" id="rate" class="form-select" required>
                @for($i=1; $i<=10; $i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>

        <button type="submit" class="btn btn-success">Submit Rating</button>
    </form>
</div>

<script>
    const authorSelect = document.getElementById('author_id');
    const bookSelect = document.getElementById('book_id');

    authorSelect.addEventListener('change', function() {
        const authorId = this.value;
        bookSelect.innerHTML = '<option value="">Loading...</option>';

        if(authorId) {
            fetch(`/books/by-author/${authorId}`)
                .then(res => res.json())
                .then(data => {
                    bookSelect.innerHTML = '<option value="">-- Choose Book --</option>';
                    data.forEach(book => {
                        const option = document.createElement('option');
                        option.value = book.id;
                        option.textContent = book.book_title;
                        bookSelect.appendChild(option);
                    });
                });
        } else {
            bookSelect.innerHTML = '<option value="">-- Choose Book --</option>';
        }
    });
    
</script>
@endsection
