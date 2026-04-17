@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Transaksi</h1>
    <p class="text-gray-500 mt-1">Pantau lalu lintas peminjaman dan pengembalian.</p>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-gray-50/50">
                <tr>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Anggota</th>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Buku</th>
                    <th scope="col" class="py-4 px-6 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th scope="col" class="py-4 px-6 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach($transactions as $transaction)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="py-4 px-6 whitespace-nowrap">
                        <div class="font-bold text-gray-900 text-sm">{{ $transaction->user->name }}</div>
                    </td>
                    <td class="py-4 px-6">
                        <div class="text-sm font-medium text-gray-900 line-clamp-2">{{ $transaction->book->title }}</div>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap">
                        <div class="text-[13px] text-gray-900"><span class="text-gray-400 mr-2 text-xs">P:</span>{{ \Carbon\Carbon::parse($transaction->borrow_date)->format('d M Y') }}</div>
                        <div class="text-[13px] text-gray-900 mt-1"><span class="text-gray-400 mr-2 text-xs">K:</span>{{ $transaction->return_date ? \Carbon\Carbon::parse($transaction->return_date)->format('d M Y') : 'Belum kembali' }}</div>
                    </td>
                    <td class="py-4 px-6 whitespace-nowrap text-center">
                        <span class="px-3 py-1 inline-flex text-[11px] leading-5 font-bold rounded-lg uppercase tracking-wide {{ $transaction->status === 'returned' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-yellow-100 text-yellow-700 border border-yellow-200 animate-pulse' }}">
                            {{ $transaction->status === 'returned' ? 'Dikembalikan' : 'Dipinjam' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
