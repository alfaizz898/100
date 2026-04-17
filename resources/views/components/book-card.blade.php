@props(['book'])

<div x-data="{ openModal: false }" 
     x-show="searchQuery === '' || '{{ strtolower(addslashes($book->title)) }}'.includes(searchQuery.toLowerCase())" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     class="h-full">
    <!-- Card -->
    <div @click="openModal = true" class="bg-white rounded-xl shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-200 cursor-pointer overflow-hidden flex flex-col h-full group">
        <div class="aspect-[3/4] w-full bg-gray-50 relative overflow-hidden">
            @if($book->image)
                <img src="{{ asset('storage/' . $book->image) }}" class="object-cover w-full h-full group-hover:scale-105 transition-transform duration-500 ease-in-out" alt="{{ $book->title }}">
            @else
                <div class="flex items-center justify-center w-full h-full text-gray-300 group-hover:scale-105 transition-transform duration-500">
                    <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            @endif
            
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            
            <!-- Badges Container -->
            <div class="absolute top-2 right-2 flex flex-col gap-2 items-end">
                <!-- Stock Badge -->
                <div class="bg-white/95 backdrop-blur-sm px-2 py-1 rounded-lg shadow-sm border border-gray-100/50">
                    <div class="flex items-center gap-1.5">
                        <div class="w-1.5 h-1.5 rounded-full {{ $book->stock > 0 ? 'bg-green-500' : 'bg-red-500' }}"></div>
                        <span class="text-[10px] sm:text-xs font-bold {{ $book->stock > 0 ? 'text-gray-800' : 'text-gray-500' }}">
                            {{ $book->stock }} Stok
                        </span>
                    </div>
                </div>
                
                <!-- Transaction Count Badge if popular -->
                @if(isset($book->transactions_count) && $book->transactions_count > 0)
                <div class="bg-gradient-to-r from-orange-400 to-red-500 text-white px-2 py-1 rounded-lg shadow-sm border border-orange-300/50">
                    <div class="flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"></path></svg>
                        <span class="text-[10px] sm:text-xs font-bold tracking-wide">Populer</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
        
        <div class="p-3 flex-1 flex flex-col justify-center bg-white relative z-10">
            <h3 class="font-bold text-gray-800 text-sm md:text-base leading-snug line-clamp-2 md:line-clamp-2 group-hover:text-indigo-600 transition-colors">{{ $book->title }}</h3>
        </div>
    </div>

    <!-- Modal Popup -->
    <div x-show="openModal" class="fixed inset-0 z-[100] flex items-center justify-center overflow-y-auto overflow-x-hidden p-4 md:p-6" style="display: none;">
        <div x-show="openModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm" @click="openModal = false"></div>
        
        <div x-show="openModal" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative bg-white rounded-2xl shadow-xl w-full max-w-2xl overflow-hidden flex flex-col md:flex-row transform transition-all">
             
             <!-- Close Button -->
             <button @click="openModal = false" class="absolute top-3 right-3 text-gray-100 md:text-gray-400 hover:text-gray-700 md:bg-gray-100 bg-black/30 hover:bg-gray-200 transition-colors rounded-full p-1.5 z-10 block">
                 <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                 </svg>
             </button>

             <!-- Cover Area -->
             <div class="w-full md:w-2/5 aspect-[4/5] md:aspect-auto relative bg-gray-50 flex-shrink-0">
                @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" class="object-cover w-full h-full" alt="{{ $book->title }}">
                @else
                    <div class="flex items-center justify-center w-full h-full text-gray-300">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                @endif
             </div>
             
             <!-- Detail Area -->
             <div class="p-5 md:p-6 w-full flex flex-col bg-white">
                <div class="mb-2">
                    <span class="inline-flex px-2 py-0.5 bg-indigo-50 text-indigo-700 text-[10px] font-bold rounded mt-1 uppercase border border-indigo-100">Buku Perpustakaan</span>
                </div>
                <h2 class="text-xl md:text-2xl font-bold text-gray-900 mb-4">{{ $book->title }}</h2>
                
                <div class="space-y-2 mb-6 flex-1">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-xs md:text-sm">Penulis</span>
                        <span class="font-semibold text-gray-900 text-xs md:text-sm text-right">{{ $book->author }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-xs md:text-sm">Penerbit</span>
                        <span class="font-semibold text-gray-900 text-xs md:text-sm text-right">{{ $book->publisher }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-500 text-xs md:text-sm">Tahun Terbit</span>
                        <span class="font-semibold text-gray-900 text-xs md:text-sm">{{ $book->year }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 bg-gray-50 px-3 rounded-lg border border-gray-100 mt-2">
                        <span class="text-gray-600 text-xs md:text-sm font-medium">Tersedia untuk dipinjam</span>
                        <div class="flex items-center gap-1.5">
                            <span class="text-lg font-bold {{ $book->stock > 0 ? 'text-green-600' : 'text-red-600' }}">{{ $book->stock }}</span>
                            <span class="text-[10px] text-gray-500 font-medium uppercase mt-0.5">Buku</span>
                        </div>
                    </div>
                </div>
                
                <!-- Action Button -->
                <div class="mt-auto">
                    @if($book->stock > 0)
                        <form action="{{ route('student.borrow', $book) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full flex items-center justify-center py-2.5 px-4 rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 hover:-translate-y-0.5 focus:outline-none transition-all duration-200">
                                <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                Pinjam Buku Ini
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full py-2.5 px-4 rounded-lg text-sm font-bold text-gray-500 bg-gray-100 border border-gray-200 cursor-not-allowed flex justify-center items-center">
                            Stok Habis
                        </button>
                    @endif
                </div>
             </div>
        </div>
    </div>
</div>
