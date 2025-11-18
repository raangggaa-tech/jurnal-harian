<!doctype html>
<html>
<head><meta charset="utf-8"><title>{{ $journal->title }}</title></head>
<body>
  <h1>{{ $journal->title }}</h1>
  <p>oleh: {{ $journal->author ?? 'Anon' }} — {{ $journal->created_at->format('Y-m-d H:i') }}</p>
  <div>{!! nl2br(e($journal->content)) !!}</div>
  <p><a href="{{ route('journals.index') }}">Kembali</a></p>
</body>
</html>
