@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto pb-12">
    <!-- Read Header -->
    <div class="mb-8 flex items-center justify-between">
        <a href="{{ route('student.my-books') }}" class="inline-flex items-center text-gray-500 hover:text-indigo-600 font-semibold transition-colors bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100">
            <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Tutup Buku & Kembali
        </a>
        <div class="text-sm font-medium text-gray-400 bg-gray-100 px-3 py-1 rounded-full">
            Reading Mode
        </div>
    </div>

    <!-- Reading Container -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden select-none">
        <!-- Top Title Bar -->
        <div class="bg-gray-50/80 border-b border-gray-100 px-8 py-5 flex items-center gap-6">
            @if($transaction->book->image)
                <img src="{{ asset('storage/' . $transaction->book->image) }}" class="w-12 h-16 object-cover rounded shadow shadow-gray-200">
            @else
                <div class="w-12 h-16 bg-gray-200 rounded flex flex-shrink-0 items-center justify-center">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
            @endif
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $transaction->book->title }}</h2>
                <p class="text-sm text-gray-500 font-medium">Oleh {{ $transaction->book->author }} &bull; Diterbitkan oleh {{ $transaction->book->publisher }}</p>
            </div>
        </div>

        <!-- Book Content / Payload -->
        <div class="px-8 md:px-16 py-12 prose prose-lg prose-indigo max-w-none text-gray-800 font-serif leading-relaxed" style="font-size: 1.15rem;">
            @if(stripos($transaction->book->title, 'Tak Harus Sempurna') !== false)
                <!-- Narrative Content: Kamu Tak Harus Sempurna -->
                <h1 class="text-3xl font-bold text-center mb-10 font-sans text-gray-900">Bab 1: Menemukan Diri yang Cukup</h1>
                <p class="mb-6 first-letter:text-6xl first-letter:font-bold first-letter:text-indigo-600 first-letter:mr-3 first-letter:float-left">
                    Seringkali kita merasa bahwa ada sebuah standar tak tertulis di dunia ini yang mengharuskan kita menjadi individu yang tanpa celah. Kita berusaha keras belajar dengan giat, bekerja melebihi kapasitas tubuh, dan terkadang melupakan suara batin kita sendiri hanya demi memenuhi ekspektasi orang lain.
                </p>
                <p class="mb-6">
                    Di era digital ini, membandingkan diri terasa sangat mudah. Setiap usapan layar di media sosial memperlihatkan kesuksesan orang lain, pencapaian luar biasa, dan hidup yang tampak sempurna. Namun, di balik itu, kita lupa bahwa kesempurnaan hanyalah ilusi—sebuah panggung di mana orang hanya memamerkan cuplikan terbaik hidup mereka.
                </p>
                <br>
                <div class="border-l-4 border-indigo-500 pl-6 my-8 italic text-gray-600 text-xl font-sans">
                    "Kamu tidak harus menjadi apa yang orang lain inginkan. Kamu tidak harus terus-menerus merombak dirimu. Kamu cukup menjadi dirimu hari ini, dengan segala kekurangan dan proses belajarmu."
                </div>
                <br>
                <h3 class="text-2xl font-bold text-gray-900 mb-4 font-sans mt-8">Napas yang Tertahan</h3>
                <p class="mb-6">
                    Kapan terakhir kali kamu benar-benar menarik napas panjang dan berterima kasih pada dirimu sendiri? Mengucapkan terima kasih kepada tubuhmu yang bersedia menopang segala kelelahan pikiranmu.
                </p>
                <p class="mb-6">
                    Menjadi manusia berarti mengizinkan diri kita untuk salah. Kegagalan bukanlah sebuah aib, melainkan bentuk paling murni dari pembelajaran. Dalam buku ini, kita akan berjalan perlahan menyusuri ruang-ruang penerimaan diri yang kerap kali kita gembok rapat-rapat.
                </p>
                <p class="mb-12">
                    Mari kita bedah mitos "Harus Sempurna", dan mulai merangkul kenyataan bahwa kamu—dengan segala ketidaksempurnaanmu—adalah sosok yang teramat layak untuk dicintai, terutama oleh dirimu sendiri.
                </p>
                <hr class="border-gray-200 my-12 hidden">
                <div class="text-center font-sans tracking-widest text-gray-400 mt-20 mb-8">* Bersambung ke Bab 2 *</div>
                
            @elseif(stripos($transaction->book->author, 'Peterson') !== false || stripos($transaction->book->title, 'Peterson') !== false || stripos($transaction->book->title, '12 Rules') !== false)
                <!-- Narrative Content: Jordan B. Peterson -->
                <h1 class="text-3xl font-bold text-center mb-10 font-sans text-gray-900">Rule 1: Stand Up Straight With Your Shoulders Back</h1>
                <p class="mb-6 first-letter:text-6xl first-letter:font-bold first-letter:text-indigo-600 first-letter:mr-3 first-letter:float-left">
                    Lobsters live on the bottom of the ocean. It’s a tough place, full of dangers and competitors. The history of lobsters is the history of life itself, establishing hierarchies and pecking orders. This fundamental mechanism of dominance and submission is woven deeply into the nervous systems of almost all social creatures, humans included.
                </p>
                <p class="mb-6">
                    When a lobster wins a fight, its serotonin levels rise. It stretches out, confident, and takes up more space. A defeated lobster shrinks, its serotonin drops, and it behaves submissively, unwilling to fight even if challenged again soon after. Our human brains, mirroring this ancient evolutionary biology, track our social standing with a similar neurochemical calculator.
                </p>
                <br>
                <div class="border-l-4 border-indigo-500 pl-6 my-8 italic text-gray-600 text-xl font-sans">
                    "To stand up straight with your shoulders back is to accept the terrible responsibility of life, with eyes wide open. It means deciding to voluntarily transform the chaos of potential into the realities of habitable order."
                </div>
                <br>
                <h3 class="text-2xl font-bold text-gray-900 mb-4 font-sans mt-8">Body and Mind</h3>
                <p class="mb-6">
                    If you slouch, dropping your shoulders and lowering your gaze, your body sends signals to your brain that you are defeated. You will feel smaller, more anxious, and less competent. Conversely, if you force your posture into a stance of confidence—shoulders back, chest out—you trick your nervous system into releasing serotonin. You literally alter your biochemical state.
                </p>
                <p class="mb-12">
                    So, carefully observe your posture. Quit drooping and hunching around. Speak your mind. Put your desires forward, as if you had a right to them—at least the same right as others. Walk tall and gaze forthrightly ahead. Dare to be dangerous.
                </p>
                <hr class="border-gray-200 my-12 hidden">
                <div class="text-center font-sans tracking-widest text-gray-400 mt-20 mb-8">* Bersambung ke Rule 2 *</div>
                
            @else
                <!-- Dummy Content for generic books -->
                <h1 class="text-3xl font-bold text-center mb-10 font-sans text-gray-900">Bab 1: Permulaan</h1>
                <p class="mb-6 first-letter:text-5xl first-letter:font-bold first-letter:text-gray-900 first-letter:mr-3 first-letter:float-left">
                    Pada suatu hari yang cerah, buku ini pun dimulai dengan sekumpulan cerita yang mengasyikkan. Ini adalah konten simulasi di mana kamu bisa merasakan sensasi membaca langsung dari aplikasi perpustakaan digital kita.
                </p>
                <p class="mb-6">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.
                </p>
                <p class="mb-6">
                    Membaca adalah jendela dunia, dan melalui satu klik tombol "Baca Buku", kamu sekarang bisa mengakses segala wawasan tanpa batas.
                </p>
            @endif
        </div>
        
        <!-- Bottom Pagination Footer -->
        <div class="bg-gray-50 border-t border-gray-100 px-8 py-4 flex justify-between items-center text-sm text-gray-500 font-medium">
            <button class="hover:text-indigo-600 transition-colors flex items-center disabled:opacity-50" disabled>
                <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg> Halaman Sebelumnya
            </button>
            <span>Halaman 1 dari 124</span>
            <button class="hover:text-indigo-600 transition-colors flex items-center">
                Halaman Selanjutnya <svg class="h-4 w-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
        </div>
    </div>
</div>
@endsection
