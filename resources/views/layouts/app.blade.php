<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>John Doe Book Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<div class="container">
    <h1 class="mb-4">John Doe Book Store</h1>
    <div class="d-flex justify-content-start mb-4 gap-2">
        <a href="/" class="btn btn-primary">Book List</a>
        <a href="/top-authors" class="btn btn-warning">Top 10 Author</a>
        <a href="/books/rate" class="btn btn-success">Input Rating</a>
    </div>

    @yield('content')

</div>
@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
