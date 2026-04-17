@extends('layouts.app')

@section('content')
<div x-data="{ searchQuery: '' }">
    <div class="mb-8">
        <div class="flex flex-col md:flex-row justify-between items-end md:items-center gap-4">
            <div class="flex-1 w-full md:w-auto">
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Perpustakaan</h1>
                <p class="text-gray-500 mt-1">Temukan dan pinjam buku favoritmu hari ini.</p>
            </div>
            
            <div class="w-full md:w-auto flex-1 md:max-w-md">
                <div class="relative group border-transparent">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input x-model="searchQuery" type="text" placeholder="Cari judul buku..." class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all outline-none shadow-sm bg-white text-gray-700">
                </div>
            </div>

            <a href="{{ route('student.my-books') }}" class="w-full md:w-auto inline-flex justify-center items-center group relative px-6 py-2.5 overflow-hidden rounded-xl bg-white text-indigo-600 shadow-[0_2px_10px_rgba(79,70,229,0.1)] border border-indigo-100 hover:border-indigo-200 transition-all duration-300">
                <span class="absolute right-0 w-8 h-32 -mt-12 transition-all duration-1000 transform translate-x-12 bg-white opacity-10 rotate-12 group-hover:-translate-x-40 ease"></span>
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="font-bold">Buku Saya</span>
            </a>
        </div>
    </div>

@if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 font-medium px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 font-medium px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
        {{ session('success') }}
    </div>
@endif

<div x-show="searchQuery === ''" x-transition.opacity duration.300ms>
    @if(isset($topBooks) && count($topBooks) > 0)
    <div class="mb-10">
        <div class="flex items-center gap-2 mb-4 border-b border-gray-100 pb-2">
            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            <h2 class="text-xl font-bold text-gray-800">TOP 3 Buku Terpopuler</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-5 md:gap-8">
            @foreach($topBooks as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>
    </div>
    @endif
    
    <div class="flex items-center gap-2 mb-4 border-b border-gray-100 pb-2">
        <svg class="w-6 h-6 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
        <h2 class="text-xl font-bold text-gray-800">Buku Baru Dirilis</h2>
    </div>
</div>

<div x-show="searchQuery !== ''" style="display: none;" class="mb-4">
    <h2 class="text-xl font-bold text-gray-800 border-b border-gray-100 pb-2">Hasil Pencarian</h2>
</div>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-5 md:gap-8">
    @foreach($books as $book)
        <!-- Note: We are not adding 'transactions_count' check here in alpine so the "Populer" badge only shows in Top Books grid or if we pass it explicitly. But BookCard handles it correctly. -->
        <x-book-card :book="$book" />
    @endforeach
</div>
</div>
@endsection
