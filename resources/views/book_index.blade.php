@extends('layouts.app')

@section('content')
    <h3>Books List</h3>

    <!-- Form Filter -->
    <form method="GET" class="row g-3 mb-3 align-items-center">
        <div class="col-auto">
            <label for="per_page" class="form-label">List show</label>
            <select name="per_page" id="per_page" class="form-select">
                @for ($i = 1; $i <= 10; $i++)
                    <option value="{{ $i * 10 }}" {{ request('per_page', 10) == $i * 10 ? 'selected' : '' }}>
                        {{ $i * 10 }}
                    </option>
                @endfor
            </select>
        </div>

        <!-- Input Search -->
        <div class="col-auto">
            <label for="search" class="form-label">Search</label>
            <input type="text" name="search" id="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Author or Book's Title">
        </div>

        <!-- Submit Button -->
        <div class="col-auto align-self-end">
            <button type="submit" class="btn btn-success">Submit</button>
        </div>
    </form>

    <!-- Table -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Avg Rating</th>
                <th>Voters</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td>{{ $book->book_title }}</td>
                    <td>{{ $book->author->author_name ?? '-' }}</td>
                    <td>{{ $book->category->category_name ?? '-' }}</td>
                    <td>{{ number_format($book->avg_rating, 2) }}</td>
                    <td>{{ $book->voters }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $books->appends(request()->query())->links() }}
    </div>
</div>
@endsection
