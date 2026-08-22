@extends('layouts.app')

@section('judul', 'Katalog Produk')

@section('konten')
    <h1>Katalog Produk</h1>

    @if ($kategori)
        <p>
            Menyaring kategori:
            <strong>{{ $kategori }}</strong> —
            <a href="{{ route('katalog.index') }}">tampilkan semua</a>
        </p>
    @endif

    @forelse ($produk as $item)
        <x-kartu-produk :produk="$item" />
    @empty
        <p>Belum ada produk pada kategori ini.</p>
    @endforelse
@endsection
