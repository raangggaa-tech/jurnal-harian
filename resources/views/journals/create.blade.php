<!doctype html>
<html>
<head><meta charset="utf-8"><title>Buat Jurnal</title></head>
<body>
  <h1>Buat Entri Jurnal</h1>
  <a href="{{ route('journals.index') }}">Kembali</a>

  @if($errors->any())
    <ul>
      @foreach ($errors->all() as $err)
        <li style="color:red;">{{ $err }}</li>
      @endforeach
    </ul>
  @endif

  <form action="{{ route('journals.store') }}" method="post">
    @csrf
    <div>
      <label>Judul</label><br>
      <input type="text" name="title" value="{{ old('title') }}" required>
    </div>
    <div>
      <label>Isi</label><br>
      <textarea name="content" rows="8" required>{{ old('content') }}</textarea>
    </div>
    <div>
      <label>Nama (opsional)</label><br>
      <input type="text" name="author" value="{{ old('author') }}">
    </div>
    <button type="submit">Simpan</button>
  </form>
</body>
</html>
