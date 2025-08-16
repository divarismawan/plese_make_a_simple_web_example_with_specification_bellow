@extends('layouts.app')

@section('content')
<h3>Top 10 Authors</h3>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Author Name</th>
            <th>Total Voters</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($authors as $index => $author)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $author->author_name }}</td>
                <td>{{ $author->total_voters }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
