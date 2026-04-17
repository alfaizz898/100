@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Kelola Buku</h1>
        <p class="text-gray-500 mt-1">Atur koleksi buku di perpustakaan.</p>
    </div>
    <a href="{{ route('admin.books.create') }}" class="inline-flex items-center px-4 py-2.5 bg-indigo-600 text-white font-semibold rounded-xl shadow-sm hover:bg-indigo-700 hover:shadow transition-all">
        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        Tambah Buku Baru
    </a>
</div>

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/50">
                <tr>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-24">Sampul</th>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Judul Buku</th>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Penulis</th>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Tahun & Stok</th>
                    <th scope="col" class="py-4 px-6 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach($books as $book)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="py-4 px-6 whitespace-nowrap">
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="Cover" class="w-12 h-16 object-cover rounded-lg shadow-sm border border-gray-100">
                        @else
                            <div class="w-12 h-16 bg-gray-100 rounded-lg flex items-center justify-center text-[10px] text-gray-400 font-medium border border-gray-200">Kosong</div>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-bold text-gray-900">{{ $book->title }}</div>
                        <div class="text-sm text-gray-500 mt-0.5">{{ $book->publisher }}</div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="text-sm font-medium text-gray-700">{{ $book->author }}</div>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <div class="text-sm text-gray-900 mb-1"><span class="text-gray-500 text-xs mr-1">Tahun</span>{{ $book->year }}</div>
                        <div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold {{ $book->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                Stok: {{ $book->stock }}
                            </span>
                        </div>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-right text-sm font-medium">
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.books.edit', $book) }}" class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors">Edit</a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
