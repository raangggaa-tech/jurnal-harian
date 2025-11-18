<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Jurnal Harian</title>
</head>
<body>
  <h1>Jurnal Harian</h1>
  <a href="{{ route('journals.create') }}">Buat Entri Baru</a>

  @if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
  @endif

  @foreach($journals as $j)
    <article style="border:1px solid #ccc; padding:8px; margin:8px 0;">
      <h3><a href="{{ route('journals.show', $j) }}">{{ $j->title }}</a></h3>
      <p>oleh: {{ $j->author ?? 'Anon' }} — {{ $j->created_at->format('Y-m-d H:i') }}</p>
      <p>{{ \Illuminate\Support\Str::limit($j->content, 200) }}</p>
    </article>
  @endforeach

  {{ $journals->links() }}
</body>
</html>
