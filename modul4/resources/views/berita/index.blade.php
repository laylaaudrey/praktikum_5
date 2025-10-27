@extends('layout.app')

@section('content')
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-bold mb-4">Tambah Berita Baru</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('berita.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-2">Judul Berita</label>
                <input type="text" name="judul" class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring focus:ring-blue-200">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-semibold mb-2">Konten Berita</label>
                <textarea name="konten" rows="4" class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:ring focus:ring-blue-200"></textarea>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded w-full transition">
                Kirim Berita
            </button>
        </form>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-lg font-bold mb-4">Daftar Berita</h2>

        @foreach($berita as $item)
            <div class="border border-gray-200 rounded p-4 mb-4">
                <h3 class="font-semibold text-blue-700">{{ $item['judul'] }}</h3>
                <p class="text-gray-700">{{ $item['konten'] }}</p>
                <div class="text-sm text-gray-500 mt-2 flex justify-between">
                    <span>Oleh: {{ $item['penulis'] }}</span>
                    <span>Tanggal: {{ $item['tanggal'] }}</span>
                </div>
            </div>
        @endforeach
    </div>
@endsection
