@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Tambah Siswa Baru</h1>
            <p class="text-gray-500 mt-1">Buat akun untuk siswa baru agar bisa meminjam buku.</p>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 max-w-3xl overflow-hidden">
    <div class="p-6 md:p-8">
        
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-4 rounded-xl mb-6 flex shadow-sm">
                <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                <div class="text-sm">
                    <p class="font-bold mb-1">Terdapat kesalahan pengisian:</p>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.members.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <!-- Name & NISN -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" value="{{ old('name') }}" placeholder="John Doe" required>
                    </div>
                    
                    <div>
                        <label for="nisn" class="block text-sm font-semibold text-gray-700 mb-2">NISN</label>
                        <input type="text" inputmode="numeric" pattern="[0-9]*" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" name="nisn" id="nisn" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" value="{{ old('nisn') }}" required placeholder="Maks. 10 angka">
                        <p class="text-xs text-gray-500 mt-1.5">NISN ini digunakan oleh siswa untuk Login.</p>
                    </div>
                </div>

                <!-- Contact -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon <span class="text-gray-400 font-normal">(Opsional)</span></label>
                        <input type="text" name="phone" id="phone" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                    </div>
                    
                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Alamat <span class="text-gray-400 font-normal">(Opsional)</span></label>
                        <input type="text" name="address" id="address" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" value="{{ old('address') }}" placeholder="Jl. Raya No...">
                    </div>
                </div>

                <!-- Password -->
                <div class="border-t border-gray-100 pt-6 mt-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" id="password" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" required placeholder="••••••••">
                    </div>
                    
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-colors outline-none bg-gray-50 focus:bg-white" required placeholder="••••••••">
                    </div>
                </div>
            </div>
            
            <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-end gap-4">
                <a href="{{ route('admin.members') }}" class="px-6 py-2.5 rounded-xl font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl font-medium text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm hover:shadow transition-all">
                    Buat Akun Siswa
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
