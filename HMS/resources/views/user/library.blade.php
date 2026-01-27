@extends('layouts.user')

@section('title', 'Library Catalog - HMS Platform')

@section('content')
<div class="p-8" x-data="{ 
    search: '', 
    authorFilter: '', 
    alphaFilter: '', 
    statusFilter: '',
    borrowModal: false,
    selectedBook: null,
    selectedBookTitle: '',
    borrowStep: 1,
    startDate: '{{ date('Y-m-d') }}',
    endDate: '{{ date('Y-m-d', strtotime('+7 days')) }}',

    get filteredBooks() {
        return this.books.filter(book => {
            const matchesSearch = book.title.toLowerCase().includes(this.search.toLowerCase()) || 
                                book.author.toLowerCase().includes(this.search.toLowerCase());
            const matchesAuthor = !this.authorFilter || book.author === this.authorFilter;
            const matchesAlpha = !this.alphaFilter || book.title.startsWith(this.alphaFilter);
            const matchesStatus = !this.statusFilter || 
                                (this.statusFilter === 'available' ? !book.is_borrowed : book.is_borrowed);
            
            return matchesSearch && matchesAuthor && matchesAlpha && matchesStatus;
        }).sort((a, b) => {
            if (this.alphaFilter === 'AZ') return a.title.localeCompare(b.title);
            if (this.alphaFilter === 'ZA') return b.title.localeCompare(a.title);
            return 0;
        });
    },

    books: [
        @foreach($books as $book)
        {
            id: {{ $book->id }},
            title: '{{ addslashes($book->title) }}',
            author: '{{ addslashes($book->author) }}',
            @php
                $isPending = $userBookings->where('bookable_id', $book->id)->where('status', 'pending')->first();
                $isApproved = $userBookings->where('bookable_id', $book->id)->where('status', 'approved')->first();
                $currentBookingId = $isPending ? $isPending->id : ($isApproved ? $isApproved->id : null);
            @endphp
            is_pending: {{ $isPending ? 'true' : 'false' }},
            is_approved: {{ $isApproved ? 'true' : 'false' }},
            booking_id: {{ $currentBookingId ?? 'null' }},
            is_borrowed: {{ $book->bookings()->where('status', 'approved')->exists() ? 'true' : 'false' }}
        },
        @endforeach
    ]
}">
    <div class="max-w-7xl mx-auto">
        <!-- Header & Filters -->
        <div class="mb-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
                <div>
                    <h1 class="text-4xl font-black text-charcoal mb-2 tracking-tighter">Library Catalog</h1>
                    <p class="text-gray-500 font-medium">Browse, discover, and reserve physical holdings.</p>
                </div>
                
                <!-- Search & Filters Row -->
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative group">
                        <input type="text" 
                               x-model="search"
                               placeholder="Search title or author..."
                               class="w-64 px-5 py-3 bg-white border border-gray-200 rounded-2xl focus:ring-2 focus:ring-amber focus:border-transparent transition shadow-sm group-hover:shadow-md">
                        <svg class="w-5 h-5 text-gray-400 absolute right-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>

                    <select x-model="authorFilter" class="px-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm font-bold text-gray-600 focus:ring-2 focus:ring-amber shadow-sm">
                        <option value="">All Authors</option>
                        @foreach($books->pluck('author')->unique() as $author)
                            <option value="{{ $author }}">{{ $author }}</option>
                        @endforeach
                    </select>

                    <select x-model="alphaFilter" class="px-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm font-bold text-gray-600 focus:ring-2 focus:ring-amber shadow-sm">
                        <option value="">Sort Order</option>
                        <option value="AZ">A-Z</option>
                        <option value="ZA">Z-A</option>
                    </select>

                    <select x-model="statusFilter" class="px-4 py-3 bg-white border border-gray-200 rounded-2xl text-sm font-bold text-gray-600 focus:ring-2 focus:ring-amber shadow-sm">
                        <option value="">All Status</option>
                        <option value="available">Available</option>
                        <option value="borrowed">Borrowed</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Book Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <template x-for="book in filteredBooks" :key="book.id">
                <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 border border-gray-100 flex flex-col">
                    <!-- Book Cover -->
                    <div class="h-64 bg-jack-grey flex items-center justify-center relative overflow-hidden">
                        <span class="text-6xl group-hover:scale-110 transition duration-500 transform drop-shadow-lg">📖</span>
                        <div class="absolute inset-0 bg-charcoal/0 group-hover:bg-charcoal/10 transition duration-300"></div>
                        
                        <!-- Status Badge Overlay -->
                        <div class="absolute top-4 right-4">
                            <span :class="book.is_borrowed ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'" 
                                  class="px-3 py-1 text-[10px] font-black uppercase rounded-full shadow-sm" 
                                  x-text="book.is_borrowed ? 'BORROWED' : 'AVAILABLE'"></span>
                        </div>
                    </div>

                    <!-- Book Details -->
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex-1">
                            <h3 class="font-black text-charcoal text-lg mb-1 leading-tight line-clamp-2" x-text="book.title"></h3>
                            <p class="text-sm text-gray-500 font-bold italic mb-4" x-text="'by ' + book.author"></p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-auto">
                            <!-- Step 1: Request -->
                            <template x-if="!book.is_pending && !book.is_approved">
                                <button @click="borrowModal = true; selectedBook = book.id; selectedBookTitle = book.title; borrowStep = 1;" 
                                        class="w-full py-3.5 bg-charcoal text-white rounded-2xl text-sm font-black uppercase tracking-widest hover:bg-amber transition shadow-lg active:scale-95">
                                    Request Borrow
                                </button>
                            </template>

                            <!-- Step 2: Pending (Toggle to Cancel) -->
                            <template x-if="book.is_pending">
                                <div class="space-y-2" x-data="{ confirmCancel: false }">
                                    <button x-show="!confirmCancel" @click="confirmCancel = true" 
                                            class="w-full py-3.5 bg-amber/20 text-amber font-black rounded-2xl text-sm uppercase tracking-widest border-2 border-amber/30">
                                        PENDING...
                                    </button>
                                    <div x-show="confirmCancel" class="flex flex-col gap-2">
                                        <div class="text-[10px] text-center font-black text-red-500 uppercase tracking-widest">Cancel this request?</div>
                                        <div class="flex gap-2">
                                            <form action="/bookings/cancel" method="POST" class="w-full">
                                                @csrf
                                                <input type="hidden" name="booking_id" :value="book.booking_id">
                                                <button type="submit" class="w-full py-2 bg-red-500 text-white rounded-xl text-[10px] font-black uppercase">YES</button>
                                            </form>
                                            <button @click="confirmCancel = false" class="w-full py-2 bg-gray-200 text-gray-600 rounded-xl text-[10px] font-black uppercase text-center">NO</button>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Step 3: Approved -->
                            <template x-if="book.is_approved">
                                <button class="w-full py-3.5 bg-green-500 text-white rounded-2xl text-sm font-black uppercase tracking-widest cursor-default shadow-lg shadow-green-500/20">
                                    APPROVED
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Borrowing Modal -->
        <div x-show="borrowModal" 
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-charcoal/80 backdrop-blur-sm"
             x-cloak
             @click.self="borrowModal = false; borrowStep = 1; selectedBook = null;">
            <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl transform transition-all"
                 x-show="borrowModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95">
                
                <div class="p-8">
                    <!-- Step 1: Confirmation -->
                    <div x-show="borrowStep === 1">
                        <div class="flex justify-between items-center mb-8">
                            <h3 class="text-3xl font-black text-charcoal tracking-tighter">Reserve Item</h3>
                            <button @click="borrowModal = false" class="text-gray-400 hover:text-charcoal transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <div class="bg-jack-grey rounded-2xl p-6 mb-8 text-center border border-gray-100">
                            <div class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Selected Asset</div>
                            <div class="text-xl font-black text-charcoal leading-tight" x-text="selectedBookTitle"></div>
                            <div class="mt-4 flex justify-center items-center gap-2">
                                <span class="px-3 py-1 bg-charcoal text-white text-[10px] font-black rounded-full uppercase tracking-tighter">Library Holding</span>
                            </div>
                        </div>

                        <button @click="borrowStep = 2" class="w-full py-5 bg-charcoal text-white rounded-2xl font-black uppercase tracking-widest hover:bg-amber transition shadow-xl active:scale-95 group">
                            Define Period <span class="ml-2 group-hover:translate-x-1 inline-block transition">→</span>
                        </button>
                    </div>

                    <!-- Step 2: Date Selection -->
                    <div x-show="borrowStep === 2" x-transition>
                        <div class="flex justify-between items-center mb-6">
                            <button @click="borrowStep = 1" class="text-gray-400 hover:text-charcoal transition flex items-center gap-2 text-xs font-black uppercase">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                Back
                            </button>
                            <h3 class="text-xl font-black text-charcoal uppercase">Loan Period</h3>
                            <button @click="borrowModal = false" class="text-gray-400 hover:text-charcoal transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <form :action="'/books/' + selectedBook + '/book'" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Start Date</label>
                                <input type="date" name="date" x-model="startDate" class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Estimated Return</label>
                                <input type="date" name="end_date" x-model="endDate" class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                                <p class="mt-2 text-[10px] text-gray-400 font-bold uppercase italic text-center">Standard loan period: 7 days</p>
                            </div>
    
                            <!-- Dummy hidden times for BookingController compatibility -->
                            <input type="hidden" name="start_time" value="09:00">
                            <input type="hidden" name="end_time" value="17:00">
    
                            <div class="pt-4">
                                <button type="submit" class="w-full py-5 bg-amber text-charcoal rounded-2xl font-black uppercase tracking-widest hover:bg-charcoal hover:text-white transition shadow-xl active:scale-95">
                                    Send Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection