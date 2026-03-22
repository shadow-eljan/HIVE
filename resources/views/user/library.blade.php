@extends('layouts.user')

@section('title', 'Library Catalog – HMS Platform')

@section('content')
@php
    $booksJson = $books->map(function($book) use ($userBookings) {
        $isPending = $userBookings->where('bookable_id', $book->id)->where('bookable_type', \App\Models\Book::class)->where('status', 'pending')->first();
        $isApproved = $userBookings->where('bookable_id', $book->id)->where('bookable_type', \App\Models\Book::class)->where('status', 'approved')->first();
        $currentBookingId = $isPending ? $isPending->id : ($isApproved ? $isApproved->id : null);

        // Normalize data for UI
        $type = strtolower($book->type) === 'virtual' ? 'digital' : 'physical';
        $status = 'available';
        if ($type === 'physical' && $book->remaining_stock <= 0) {
            $status = 'borrowed'; // Using 'borrowed' to represent out of stock/borrowed in the new UI
        }

        return [
            'id' => $book->id,
            'title' => $book->title ?? 'Untitled',
            'author' => $book->author ?? 'Unknown Author',
            'category' => 'General', // Placeholder as model lacks category
            'description' => 'No description available for this title.', // Placeholder
            'rating' => '4.8', // Placeholder
            'pages' => '300', // Placeholder
            'type' => $type,
            'status' => $status,
            'available_count' => $book->available_count ?? 0,
            'requested_count' => $book->requested_count ?? 0,
            'borrowed_count' => $book->borrowed_count ?? 0,
            'is_pending' => (bool)$isPending,
            'is_approved' => (bool)$isApproved,
            'booking_id' => $currentBookingId,
            'cover_image' => $book->cover_image_url,
            'pdf_url' => $book->pdf_path ? \Illuminate\Support\Facades\Storage::url($book->pdf_path) : null,
            'due_date' => null, // Placeholder
        ];
    });

    $defaultStartDate = date('Y-m-d');
@endphp

{{-- Alpine Data Scope --}}
<div class="flex-1 bg-theme-bg px-8 py-8 lg:px-10 lg:py-10 w-full relative h-full" 
     x-data="libraryComponent()">
            
            {{-- Hexagon Pattern Overlay --}}
            <div class="fixed inset-0 pointer-events-none z-0" 
                 style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                        background-repeat: repeat; 
                        background-size: 750px; 
                        opacity: 0.085;"></div>
            
        <div class="w-full relative z-10">
                
                {{-- Library Header --}}
                <section class="mb-10">
                    <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1">
                        Library Catalog
                    </h1>
                    <p class="text-sm font-medium text-theme-text-muted">
                        Browse our collection of physical books and digital resources
                    </p>
                </section>
                
                {{-- Filter Section --}}
                <section class="mb-9 flex flex-col gap-6">
                    
                    {{-- Search Bar (Integrated into filters) --}}
                    <div class="w-full max-w-md">
                        <div class="relative group">
                            <input type="text" 
                                   x-model="search"
                                   placeholder="Search title or author..."
                                   class="w-full px-5 py-3 bg-theme-surface border border-theme-border rounded-xl focus:ring-2 focus:ring-amber/20 focus:border-amber transition shadow-sm group-hover:shadow-md text-sm">
                            <svg class="w-4 h-4 text-gray-400 absolute right-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>

                    {{-- Availability Filters (Pill-Shaped) --}}
                    <div class="flex flex-col gap-3">
                        <div class="text-[0.72rem] font-semibold text-theme-text-muted uppercase tracking-wider px-1">Availability</div>
                        <div class="flex gap-2.5 flex-wrap">
                            <button @click="statusFilter = 'all'" 
                                    :class="statusFilter === 'all' ? 'bg-accent-gradient text-white border-amber shadow-btn-primary ring-4 ring-amber/5' : 'bg-theme-surface text-theme-text-muted border-theme-border hover:border-amber hover:bg-theme-surface hover:-translate-y-1 hover:shadow-md'"
                                    class="px-6 py-2.5 rounded-full text-[0.88rem] font-medium border-[1.5px] transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                                </svg>
                                All Books
                            </button>
                            <button @click="statusFilter = 'available'" 
                                    :class="statusFilter === 'available' ? 'bg-green-500 text-white border-green-500 shadow-lg ring-4 ring-green-500/10' : 'bg-theme-surface text-theme-text-muted border-theme-border hover:border-green-300 hover:bg-white hover:-translate-y-1 hover:shadow-md'"
                                    class="px-6 py-2.5 rounded-full text-[0.88rem] font-medium border-[1.5px] transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                                </svg>
                                Available
                            </button>
                            <button @click="statusFilter = 'borrowed'" 
                                    :class="statusFilter === 'borrowed' ? 'bg-red-500 text-white border-red-500 shadow-lg ring-4 ring-red-500/10' : 'bg-theme-surface text-theme-text-muted border-theme-border hover:border-red-300 hover:bg-white hover:-translate-y-1 hover:shadow-md'"
                                    class="px-6 py-2.5 rounded-full text-[0.88rem] font-medium border-[1.5px] transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                </svg>
                                Borrowed / Out
                            </button>
                            <button @click="statusFilter = 'digital'" 
                                    :class="statusFilter === 'digital' ? 'bg-accent-gradient text-white border-amber shadow-btn-primary ring-4 ring-amber/10' : 'bg-theme-surface text-theme-text-muted border-theme-border hover:border-amber hover:bg-theme-surface hover:-translate-y-1 hover:shadow-md'"
                                    class="px-6 py-2.5 rounded-full text-[0.88rem] font-medium border-[1.5px] transition-all duration-300 ease-in-out active:scale-95 inline-flex items-center gap-2">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                                </svg>
                                Digital
                            </button>
                        </div>
                    </div>
                    
                    {{-- Genre Filters (Visual Only for now as we lack genre data) --}}
                    <div class="flex flex-col gap-3">
                        <div class="text-[0.72rem] font-semibold text-theme-text-muted uppercase tracking-wider px-1">Genre</div>
                        <div class="flex gap-7 flex-wrap px-1">
                            <button @click="genreFilter = 'all'" 
                                    class="relative pb-3 text-[0.9rem] font-medium transition-all duration-300 ease-in-out inline-flex items-center gap-2 group">
                                <span :class="genreFilter === 'all' ? 'text-amber-dark font-semibold' : 'text-theme-text-muted group-hover:text-theme-text-primary'">All Genres</span>
                                <div class="absolute bottom-0 left-1/2 -translate-x-1/2 h-0.5 bg-amber-dark transition-all duration-300 ease-in-out"
                                     :class="genreFilter === 'all' ? 'w-full' : 'w-0'"></div>
                            </button>
                            {{-- Placeholder Genre Buttons --}}
                        </div>
                    </div>
                </section>
                
                {{-- Books Grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6 items-stretch">
                    <template x-for="book in filteredBooks" :key="book.id">
                        <a :href="'{{ route('user.library') }}/' + book.id" class="group cursor-pointer relative animate-fade-in-up flex flex-col h-full bg-white/50 backdrop-blur-sm rounded-2xl p-4 border border-theme-border/50 hover:bg-white hover:border-amber/50 hover:shadow-[0_8px_30px_rgba(245,158,11,0.12)] transition-all duration-300">
                            {{-- Book Thumbnail --}}
                            <div class="relative w-full aspect-[2/3] shrink-0 rounded-xl overflow-hidden bg-theme-surface border border-theme-border shadow-[0_2px_10px_rgba(0,0,0,0.06)] group-hover:shadow-[0_8px_24px_rgba(245,158,11,0.1)] group-hover:border-amber transition-all duration-300 group-hover:-translate-y-1">
                                <template x-if="book.cover_image">
                                    <img :src="book.cover_image" :alt="book.title" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!book.cover_image">
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-50">
                                        <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    </div>
                                </template>
                                
                                {{-- Status Badge --}}
                                <div class="absolute top-2 right-2 px-2.5 py-1 rounded-lg text-[0.65rem] font-bold uppercase tracking-wide text-white shadow-sm backdrop-blur-sm"
                                     :class="{
                                         'bg-amber/90 text-charcoal': book.type === 'digital',
                                         'bg-green-500/90': book.type !== 'digital' && book.status === 'available',
                                         'bg-red-500/90': book.type !== 'digital' && book.status === 'borrowed'
                                     }">
                                    <span x-text="book.type === 'digital' ? 'Digital' : (book.status === 'available' ? 'Available' : 'Out')"></span>
                                </div>
                            </div>
                            
                            {{-- Book Info --}}
                            <div class="mt-4 flex flex-col flex-1 px-1">
                                <div class="text-[0.65rem] font-semibold text-amber-600 uppercase tracking-widest mb-1.5" x-text="book.category"></div>
                                <h3 class="text-sm font-semibold text-theme-text-secondary line-clamp-2 leading-tight mb-1 group-hover:text-amber-dark transition-colors" x-text="book.title"></h3>
                                <p class="text-[0.7rem] text-theme-text-muted font-medium mb-3" x-text="'by ' + book.author"></p>
                                
                                {{-- Go to details arrow --}}
                                <div class="mt-auto pt-2 flex items-center gap-1.5 text-[0.7rem] font-bold text-amber-dark opacity-0 sm:opacity-0 max-sm:opacity-100 group-hover:opacity-100 transition-opacity uppercase tracking-wider">
                                    View Details
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                                </div>
                            </div>
                        </a>
                    </template>
                </div>
                
                {{-- Empty State --}}
                 <div x-show="filteredBooks.length === 0" class="flex flex-col items-center justify-center py-20">
                    <div class="w-16 h-16 bg-theme-surface rounded-full flex items-center justify-center mb-4 text-theme-text-muted border border-theme-border shadow-sm">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-theme-text-primary mb-1">No Books Found</h3>
                    <p class="text-sm text-theme-text-secondary">Try adjusting your search or filters.</p>
                </div>


</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    function libraryComponent() {
        return {
            search: '', 
            statusFilter: 'all',
            genreFilter: 'all',

            books: @json($booksJson),

            get filteredBooks() {
                return this.books.filter(book => {
                    const matchSearch = (book.title + book.author).toLowerCase().includes(this.search.toLowerCase());
                    
                    let matchStatus = true;
                    if (this.statusFilter === 'available') matchStatus = book.status === 'available';
                    if (this.statusFilter === 'borrowed') matchStatus = book.status === 'borrowed';
                    if (this.statusFilter === 'digital') matchStatus = book.type === 'digital';
                    
                    // Genre match placeholder
                    // const matchGenre = this.genreFilter === 'all' || book.category.toLowerCase() === this.genreFilter;

                    return matchSearch && matchStatus; 
                });
            }
        }
    }
</script>
@endpush
@endsection