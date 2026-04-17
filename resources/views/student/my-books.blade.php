@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Buku Saya</h1>
            <p class="text-gray-500 mt-1">Daftar buku yang sedang dan pernah kamu pinjam.</p>
        </div>
        <a href="{{ route('student.dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-semibold rounded-xl shadow-sm hover:bg-gray-50 hover:text-indigo-600 transition-all">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Cari Buku Lain
        </a>
    </div>
</div>

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 font-medium px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 font-medium px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
        {{ session('error') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/50">
                <tr>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-20">Sampul</th>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Judul Buku</th>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                    <th scope="col" class="py-4 px-6 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th scope="col" class="py-4 px-6 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @forelse($transactions as $transaction)
                <tr class="hover:bg-gray-50/50 transition-colors group">
                    <td class="py-4 px-6 whitespace-nowrap">
                        @if($transaction->book->image)
                            <img src="{{ asset('storage/' . $transaction->book->image) }}" class="w-10 h-14 object-cover rounded shadow-sm border border-gray-100">
                        @else
                            <div class="w-10 h-14 bg-gray-100 rounded flex items-center justify-center text-[10px] text-gray-400 font-medium">Kosong</div>
                        @endif
                    </td>
                    <td class="py-4 px-6">
                        <div class="font-bold text-gray-900">{{ $transaction->book->title }}</div>
                        <div class="text-xs text-gray-500">{{ $transaction->book->author }}</div>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-700">
                        {{ \Carbon\Carbon::parse($transaction->borrow_date)->format('d M Y') }}
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-center">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-lg uppercase tracking-wider {{ $transaction->status === 'returned' ? 'bg-gray-100 text-gray-600 border border-gray-200' : 'bg-green-100 text-green-700 border border-green-200' }}">
                            {{ $transaction->status === 'returned' ? 'Dikembalikan' : 'Sedang Dipinjam' }}
                        </span>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-right text-sm">
                        @if($transaction->status === 'borrowed')
                            <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('student.read', $transaction) }}" class="inline-flex items-center text-white bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-xl transition-colors font-semibold shadow-sm">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    Baca Buku
                                </a>
                                <form action="{{ route('student.return', $transaction) }}" method="POST" onsubmit="return confirm('Kembalikan buku ini sekarang?');">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center text-red-700 bg-red-50 border border-red-200 hover:bg-red-100 px-4 py-2 rounded-xl transition-colors font-semibold">
                                        Kembalikan
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs text-gray-400 font-medium">Tertutup</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-12 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-50 mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Buku</h3>
                        <p class="text-gray-500">Kamu belum memiliki riwayat peminjaman buku.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
