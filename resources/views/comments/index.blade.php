<!DOCTYPE html>
<html>
<head>
    <title>Secure Comments</title>
</head>
<body>

<h2>Form Komentar Aman</h2>

<form method="POST">
    @csrf
    <textarea name="comment" placeholder="Tulis komentar"></textarea>
    <button type="submit">Kirim</button>
</form>

<hr>

<h3>Daftar Komentar:</h3>

@foreach($comments as $comment)
    <p>{{ $comment }}</p>
@endforeach

</body>
</html>