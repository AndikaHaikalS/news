@extends('layouts.main')

@section('content')
  <h3 class="fw-bold mb-4">Radar Jabodetabek</h3>

  @php
    $news = [
      ['id'=>1, 'judul'=>'Bekasi Juara Kebersihan', 'penulis'=>'Rumail Abas', 'isi'=>'KDM memberikan penghargaan kepada Bekasi'],
      ['id'=>2, 'judul'=>'Viral di Depok ada Hantu mencuri Seblak', 'penulis'=>'Sigit Handoko', 'isi'=>'Video hantu mencuri seblak di Depok viral di media sosial dan membuat warga geger.'],
    ];
  @endphp

  @foreach($news as $item)
    <div class="card mb-3 p-3">
      <div class="card-body">

        {{-- Judul besar dan bold --}}
        <h4 class="fw-bold text-dark mb-1">{{ $item['judul'] }}</h4>

        {{-- Nama penulis warna abu-abu --}}
        <p class="text-muted fw-semibold mb-2">Oleh {{ $item['penulis'] }}</p>

        {{-- Isi berita singkat --}}
        <p class="mb-2">{{ \Illuminate\Support\Str::limit($item['isi'], 150) }}</p>

        <a href="{{ route('news.show', $item['id']) }}" class="text-primary text-decoration-none fw-semibold">Baca Selengkapnya</a>
      </div>
    </div>
  @endforeach
@endsection
