@extends('layouts.main')

@section('content')
  <div class="card mb-3 p-4">
    <h3 class="fw-bold mb-1">Bekasi Juara Kebersihan</h3>
    <small class="text-muted d-block mb-3">Oleh Rumail Abas</small>
    <p>
      KDM memberikan penghargaan kepada Bekasi atas keberhasilannya menjadi kota terbersih di wilayah Jabodetabek.
      <br><br> Isi Berita...
    </p>
    <a href="{{ route('news.index') }}" class="btn btn-outline-primary btn-sm mt-2">← Kembali ke Daftar Berita</a>
  </div>

  <div class="card p-4">
    <h5 class="fw-bold mb-3">Komentar</h5>

    {{-- Form kirim komentar ke database --}}
    <form action="{{ route('comments.store') }}" method="POST" class="mb-3">
      @csrf
      <div class="mb-2">
        <label class="form-label">Nama</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label">Komentar</label>
        <input type="text" name="comment" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary mt-2">Kirim</button>
    </form>

    {{-- Tabel komentar dari database --}}
    <table class="table table-bordered">
      @foreach(App\Models\Comment::latest()->get() as $item)
        <tr>
          <td><strong>{{ $item->name }}</strong></td>
          <td>{{ $item->comment }}</td>
        </tr>
      @endforeach
    </table>
  </div>
@endsection
