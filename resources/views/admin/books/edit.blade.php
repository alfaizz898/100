@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Edit Buku</h1>
            <p class="text-gray-500 mt-1">Ubah informasi buku yang sudah ada.</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 max-w-3xl overflow-hidden">
    <div class="p-6 md:p-8">
        <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan pada isian Anda:</h3>
                        <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="space-y-6">
                <!-- Title -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul</label>
                    <input type="text" name="title" value="{{ $book->title }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" required>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Author -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Penulis</label>
                        <input type="text" name="author" value="{{ $book->author }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" required>
                    </div>
                    
                    <!-- Publisher -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Penerbit</label>
                        <input type="text" name="publisher" value="{{ $book->publisher }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" required>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-6">
                    <!-- Year -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tahun</label>
                        <input type="number" name="year" value="{{ $book->year }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" required>
                    </div>
                    
                    <!-- Stock -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Stok</label>
                        <input type="number" name="stock" value="{{ $book->stock }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" required>
                    </div>
                </div>
                
                <!-- Image -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Sampul Buku (Opsional)</label>
                    
                    @if($book->image)
                        <div class="mb-4 flex items-center gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <img src="{{ asset('storage/' . $book->image) }}" alt="Current Image" class="w-16 h-24 object-cover rounded-lg shadow-sm border border-gray-200">
                            <div>
                                <p class="text-sm font-medium text-gray-900">Gambar Saat Ini</p>
                                <p class="text-xs text-gray-500 mt-0.5">Biarkan kosong jika tidak ingin mengubah foto.</p>
                            </div>
                        </div>
                    @else
                        <p class="text-xs text-gray-500 mb-3">Buku ini belum memiliki gambar profil.</p>
                    @endif
                    
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-indigo-400 transition-colors bg-gray-50 focus-within:border-indigo-500">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex items-center justify-center text-sm text-gray-600 mt-2">
                                <label for="image-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500 px-2 py-1">
                                    <span>Unggah foto baru</span>
                                    <input id="image-upload" name="image" type="file" class="sr-only" accept="image/*">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
                <a href="{{ route('admin.books') }}" class="px-6 py-2.5 rounded-xl font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl font-medium text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm hover:shadow transition-all">
                    Perbarui Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
