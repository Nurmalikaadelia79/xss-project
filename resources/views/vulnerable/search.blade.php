<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable Page</title>
</head>
<body>

    <h2>Search Page (Vulnerable)</h2>

    <form method="GET">
        <input type="text" name="q" placeholder="Search..." />
        <button type="submit">Search</button>
    </form>

    @if($query)
        <p>Hasil pencarian:</p>
        {{ $query }}
    @endif

   <script>alert('CSP TEST')</script>
   
</body>
</html>