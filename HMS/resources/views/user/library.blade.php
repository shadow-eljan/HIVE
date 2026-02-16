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
<div class="flex flex-col h-full bg-theme-bg overflow-hidden" 
     x-data="libraryComponent()">
    
    {{-- Main Content Area (Layout is handled by parent, this fills the @yield) --}}
    <div class="flex-1 flex flex-col h-full overflow-hidden relative">
        
        {{-- Scrollable Library Content --}}
        <div class="flex-1 overflow-y-auto bg-theme-bg p-6 lg:p-10 w-full relative">
            
            {{-- Hexagon Pattern Overlay --}}
            <div class="fixed inset-0 pointer-events-none z-0" 
                 style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                        background-repeat: repeat; 
                        background-size: 750px; 
                        opacity: 0.085;"></div>
            
            <div class="max-w-[1600px] mx-auto w-full relative z-10">
                
                {{-- Library Header --}}
                <section class="mb-10">
                    <h1 class="font-display text-4xl font-semibold text-theme-text-primary tracking-tight mb-2">
                        Library Catalog
                    </h1>
                    <p class="text-sm font-medium text-theme-text-secondary">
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
                        <div class="text-[0.72rem] font-semibold text-gray-500 uppercase tracking-wider px-1">Availability</div>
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
                        <div class="text-[0.72rem] font-semibold text-gray-500 uppercase tracking-wider px-1">Genre</div>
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
                        <div class="group cursor-pointer relative animate-fade-in-up flex flex-col h-full" 
                             x-data="{ 
                                 isRightEdge: false,
                                 isBottomEdge: false,
                                 checkPosition() {
                                     const rect = this.$el.getBoundingClientRect();
                                     const viewportWidth = window.innerWidth;
                                     const viewportHeight = window.innerHeight;
                                     // Only flip for rightmost books (beyond 85% of viewport)
                                     this.isRightEdge = rect.right > (viewportWidth * 0.85);
                                     // Flip up if book is near the bottom (lower 4% of screen)
                                     this.isBottomEdge = rect.bottom > (viewportHeight * 0.96);
                                 }
                             }"
                             @mouseenter="showHover = book.id; checkPosition()" 
                             @mouseleave="showHover = null">
                            
                            {{-- Book Thumbnail --}}
                            <div class="relative w-full aspect-[2/3] shrink-0 rounded-lg overflow-hidden bg-theme-surface border border-theme-border shadow-sm group-hover:shadow-[0_8px_24px_rgba(245,158,11,0.1)] group-hover:border-amber transition-all duration-300 group-hover:-translate-y-1">
                                <template x-if="book.cover_image">
                                    <img :src="book.cover_image" :alt="book.title" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!book.cover_image">
                                    <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-50">
                                        <svg class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    </div>
                                </template>
                                
                                {{-- Status Badge --}}
                                <div class="absolute top-2 right-2 px-2.5 py-1 rounded text-[0.65rem] font-bold uppercase tracking-wide text-white shadow-sm"
                                     :class="{
                                         'bg-amber text-charcoal': book.type === 'digital',
                                         'bg-green-500': book.type !== 'digital' && book.status === 'available',
                                         'bg-red-500': book.type !== 'digital' && book.status === 'borrowed'
                                     }">
                                    <span x-text="book.type === 'digital' ? 'Digital' : (book.status === 'available' ? 'Available' : 'Borrowed')"></span>
                                </div>
                            </div>
                            
                            {{-- Book Info --}}
                            <div class="mt-3 flex flex-col flex-1">
                                <div class="text-[0.65rem] font-bold text-gray-400 uppercase tracking-wide mb-1" x-text="book.category"></div>
                                <h3 class="text-sm font-bold text-theme-text-primary line-clamp-2 leading-tight mb-1" x-text="book.title"></h3>
                                <p class="text-xs text-theme-text-secondary font-medium mb-3" x-text="book.author"></p>
                                
                                {{-- Mobile Buttons (Always Visible on Mobile) --}}
                                <div class="mt-auto flex flex-col gap-2 lg:hidden">
                                     <template x-if="book.pdf_url">
                                        <button @click="openPDF(book)"
                                                class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-accent-gradient text-white rounded-lg text-xs font-bold shadow-btn-primary hover:shadow-btn-primary-hover transition-all">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                            Read PDF
                                        </button>
                                     </template>

                                     {{-- Borrow Button (Mobile) --}}
                                     <template x-if="book.type === 'physical'">
                                         <div>
                                            <template x-if="book.status === 'available' && !book.is_pending && !book.is_approved">
                                                <button @click="openBorrow(book)"
                                                        class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-crimson hover:bg-crimson/90 text-white rounded-lg text-xs font-bold transition-all">
                                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                                    Borrow
                                                </button>
                                            </template>
                                            <template x-if="book.is_pending">
                                                <button disabled class="w-full px-3 py-2 bg-amber/20 text-amber-dark rounded-lg text-xs font-bold cursor-default">Requested</button>
                                            </template>
                                            <template x-if="book.is_approved">
                                                 <button disabled class="w-full px-3 py-2 bg-green-100 text-green-700 rounded-lg text-xs font-bold cursor-default">Active Loan</button>
                                            </template>
                                         </div>
                                     </template>
                                </div>
                            </div>
                            
                            {{-- Hover Card with Smart Positioning --}}
                            <div x-show="showHover === book.id" 
                                 x-transition:enter="transition ease-out duration-350"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-200"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 :class="{
                                     'right-[55%]': isRightEdge,
                                     'left-[55%]': !isRightEdge,
                                     'bottom-[55%]': isBottomEdge,
                                     'top-[55%]': !isBottomEdge
                                 }"
                                 class="hidden lg:block absolute w-96 rounded-2xl p-6 z-50 pointer-events-none shadow-[0_20px_50px_rgba(0,0,0,0.3)]"
                                 :style="{
                                     display: 'none',
                                     transformOrigin: (isBottomEdge ? 'bottom ' : 'top ') + (isRightEdge ? 'right' : 'left'),
                                     background: 'rgba(0, 0, 0, 0.45)',
                                     backdropFilter: 'blur(20px) saturate(180%)',
                                     WebkitBackdropFilter: 'blur(24px) saturate(180%)',
                                     border: '1px solid rgba(255, 255, 255, 0.25)'
                                 }">
                                
                                {{-- Grain Texture Overlay --}}
                                <div class="absolute inset-0 rounded-2xl pointer-events-none" 
                                     style="background-image: url('data:image/svg+xml,%3Csvg viewBox=\'0 0 400 400\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cfilter id=\'noiseFilter\'%3E%3CfeTurbulence type=\'fractalNoise\' baseFrequency=\'1.2\' numOctaves=\'3\' stitchTiles=\'stitch\'/%3E%3C/filter%3E%3Crect width=\'100%25\' height=\'100%25\' filter=\'url(%23noiseFilter)\'/%3E%3C/svg%3E'); opacity: 0.08; mix-blend-mode: overlay;"></div>
                                
                                <div class="flex gap-5 mb-5">
                                    {{-- Mini Cover --}}
                                    <div class="w-24 aspect-[2/3] rounded-lg overflow-hidden bg-white/10 shrink-0 shadow-2xl ring-1 ring-white/20">
                                        <template x-if="book.cover_image">
                                            <img :src="book.cover_image" :alt="book.title" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!book.cover_image">
                                            <div class="w-full h-full flex items-center justify-center text-white/20">
                                                <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                            </div>
                                        </template>
                                    </div>
                                    
                                    {{-- Meta --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="text-[0.65rem] font-bold text-amber-400 uppercase tracking-widest mb-1.5" x-text="book.category"></div>
                                        <h4 class="text-lg font-bold text-white leading-tight mb-1 line-clamp-2" x-text="book.title"></h4>
                                        <p class="text-xs text-gray-300 mb-4" x-text="'by ' + book.author"></p>
                                        
                                        {{-- Quick Stats --}}
                                        <div class="flex flex-wrap gap-3 text-[0.65rem] text-gray-300 font-bold uppercase tracking-wider">
                                            <div class="flex items-center gap-1.5 px-2 py-1 bg-white/10 rounded-md">
                                                <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/></svg>
                                                <span x-text="book.rating || '4.8'"></span>
                                            </div>
                                            <div class="flex items-center gap-1.5 px-2 py-1 bg-white/10 rounded-md">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                                <span x-text="(book.pages || '320') + ' Pg'"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Description --}}
                                <p class="text-[0.8rem] leading-relaxed text-gray-200 mb-6 line-clamp-3 opacity-90" x-text="book.description"></p>
                                
                                {{-- Actions --}}
                                <div class="flex gap-3 pointer-events-auto">
                                     <template x-if="book.pdf_url">
                                        <button @click="openPDF(book)" class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 bg-accent-gradient text-white rounded-xl text-xs font-bold shadow-lg hover:shadow-amber/20 hover:-translate-y-0.5 transition-all">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                            Read Digital
                                        </button>
                                     </template>
                                    
                                     <template x-if="book.type === 'physical'">
                                         <div class="flex-1">
                                            <template x-if="book.status === 'available' && !book.is_pending && !book.is_approved">
                                                <button @click="openBorrow(book)" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-crimson hover:bg-crimson/90 text-white rounded-xl text-xs font-bold transition-all hover:-translate-y-0.5 hover:shadow-lg">
                                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                                    Borrow Physical
                                                </button>
                                            </template>
                                            <template x-if="book.is_pending">
                                                <button disabled class="w-full px-4 py-2.5 bg-white/10 text-white/40 rounded-xl text-xs font-bold">Pending Approval</button>
                                            </template>
                                            <template x-if="book.status === 'borrowed' && !book.is_approved">
                                                <button disabled class="w-full px-4 py-2.5 bg-white/10 text-white/40 rounded-xl text-xs font-bold">Currently Reserved</button>
                                            </template>
                                            <template x-if="book.is_approved">
                                                 <button disabled class="w-full px-4 py-2.5 bg-white/10 text-white/40 rounded-xl text-xs font-bold">Active Loan</button>
                                            </template>
                                         </div>
                                     </template>
                                </div>
                            </div>

                        </div>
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
        </div>
        
    </div>

    {{-- Refined PDF Reader Modal --}}
    <div x-show="pdfModalOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="closePDF()"
         class="fixed inset-0 bg-charcoal/90 backdrop-blur-md z-9999 flex items-center justify-center p-4 md:p-10"
         style="display: none;">
        
        <div x-show="pdfModalOpen"
             class="w-full max-w-7xl h-full bg-[#FFFEF9] border border-[#FFE8C5] rounded-[2.5rem] overflow-hidden flex flex-col shadow-[0_32px_64px_rgba(0,0,0,0.5)] relative"
             @click.stop>
            
            {{-- Premium Header --}}
            <div class="bg-[#FFF9E6] px-8 py-5 border-b border-[#FFE8C5] flex items-center justify-between shrink-0">
                <div class="flex items-center gap-5">
                    <button @click="closePDF()" class="w-12 h-12 rounded-2xl bg-white border border-[#FFE8C5] flex items-center justify-center hover:bg-[#FFF3DC] hover:-translate-x-1 transition-all shadow-sm group">
                        <svg class="w-6 h-6 text-theme-text-primary group-hover:text-amber-dark transition-colors" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    </button>
                    <div>
                        <h3 class="font-display text-xl font-bold text-charcoal leading-tight" x-text="currentBook?.title"></h3>
                        <p class="text-xs font-bold text-amber-dark uppercase tracking-widest mt-0.5" x-text="'by ' + currentBook?.author"></p>
                    </div>
                </div>
                
                {{-- Zoom Controls --}}
                <div class="hidden md:flex items-center gap-4 px-4 py-2 bg-white rounded-2xl border border-[#FFE8C5] shadow-inner-sm">
                    <button @click="zoom = Math.max(50, zoom - 10); renderPage(currentPage)" class="p-1.5 hover:text-amber-dark transition-colors text-theme-text-muted"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="8" y1="11" x2="14" y2="11"/></svg></button>
                    <div class="w-16 text-center font-bold text-sm text-charcoal tabular-nums" x-text="zoom + '%'"></div>
                    <button @click="zoom = Math.min(200, zoom + 10); renderPage(currentPage)" class="p-1.5 hover:text-amber-dark transition-colors text-theme-text-muted"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg></button>
                </div>

                <div class="flex items-center gap-3">
                     <div class="text-[0.65rem] font-bold text-gray-400 uppercase tracking-widest bg-gray-100/50 px-3 py-1.5 rounded-full border border-gray-200">Interactive Reader</div>
                </div>
            </div>

            {{-- Reader Area --}}
            <div class="flex-1 overflow-auto bg-[#F7F2E9] flex items-center justify-center p-6 md:p-12 relative">
                {{-- Texture Overlay --}}
                <div class="absolute inset-0 pointer-events-none opacity-[0.03] mix-blend-multiply" style="background-image: url('https://www.transparenttextures.com/patterns/natural-paper.png');"></div>
                
                <div class="relative group">
                    {{-- Decorative shadow behind canvas --}}
                    <div class="absolute -inset-4 bg-charcoal/5 blur-3xl rounded-full scale-150 group-hover:opacity-100 opacity-60 transition-opacity"></div>
                    <canvas id="pdf-canvas" class="relative shadow-[0_24px_48px_rgba(0,0,0,0.15)] ring-1 ring-black/5 bg-white"></canvas>
                </div>
            </div>

            {{-- Premium Footer --}}
            <div class="bg-[#FFF9E6] px-8 py-5 border-t border-[#FFE8C5] flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-bold text-charcoal">Page</span>
                    <div class="px-4 py-2 bg-white border border-[#FFE8C5] rounded-xl font-bold text-amber-dark tabular-nums shadow-sm">
                        <span x-text="currentPage"></span> / <span x-text="totalPages" class="text-gray-400"></span>
                    </div>
                </div>
                
                <div class="flex gap-4">
                     <button @click="if(currentPage > 1) { currentPage--; renderPage(currentPage); }" 
                             :disabled="currentPage <= 1" 
                             class="flex items-center gap-2 px-6 py-3 bg-white border border-[#FFE8C5] rounded-2xl font-bold text-xs uppercase tracking-widest text-theme-text-muted hover:text-amber-dark hover:border-amber-dark disabled:opacity-30 disabled:hover:text-theme-text-muted disabled:hover:border-[#FFE8C5] transition-all shadow-sm active:scale-95">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"/></svg>
                        Prev
                     </button>
                     <button @click="if(currentPage < totalPages) { currentPage++; renderPage(currentPage); }" 
                             :disabled="currentPage >= totalPages" 
                             class="flex items-center gap-2 px-8 py-3 bg-accent-gradient text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-0.5 disabled:opacity-30 disabled:hover:translate-y-0 transition-all active:scale-95">
                        Next
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"/></svg>
                     </button>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Borrow Modal (Keeping existing logic) --}}
    <div x-show="borrowModal" 
             class="fixed inset-0 z-9999 flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md rounded-lg"
             x-cloak
             x-transition.opacity
             @click.self="borrowModal = false">
            <div class="bg-white rounded-3xl w-full max-w-lg overflow-hidden shadow-2xl relative p-8">
                <!-- Close Button -->
                <div class="absolute top-6 right-6">
                    <button @click="borrowModal = false" class="text-gray-400 hover:text-charcoal transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <h3 class="text-2xl font-black text-charcoal mb-4">Confirm Request</h3>
                <p class="mb-6">Requesting <strong><span x-text="selectedBookTitle"></span></strong> for loan.</p>
                <div class="mb-6">
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-2">Starting Date</label>
                    <input type="date" 
                           x-model="startDate" 
                           :min="new Date().toISOString().split('T')[0]"
                           class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-amber/20 focus:border-amber transition">
                </div>
                <div class="mb-6">
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-2">Duration</label>
                    <select x-model="durationDays" class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-amber/20 focus:border-amber transition">
                        <option value="1">1 Day</option>
                        <option value="2">2 Days</option>
                        <option value="3">3 Days</option>
                        <option value="4">4 Days</option>
                        <option value="5">5 Days</option>
                        <option value="6">6 Days</option>
                        <option value="7" selected>7 Days</option>
                    </select>
                </div>
                <button @click="submitBorrow()" class="w-full py-4 bg-amber text-charcoal font-black uppercase rounded-xl hover:bg-amber-dark transition">Confirm</button>
            </div>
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
            borrowModal: false,
            pdfModalOpen: false,
            showHover: null,
            
            // Borrowing State
            selectedBook: null,
            selectedBookTitle: '',
            startDate: @json($defaultStartDate),
            durationDays: 7,
            
            // PDF State
            currentBook: null,
            currentPage: 1,
            totalPages: 1,
            zoom: 100,
            pdfDoc: null,
            scale: 1.0, 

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
            },

            openBorrow(book) {
                this.selectedBook = book.id;
                this.selectedBookTitle = book.title;
                this.borrowModal = true;
            },

            async submitBorrow() {
                try {
                    const response = await fetch(`/books/${this.selectedBook}/book`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            duration_days: this.durationDays,
                            start_date: this.startDate
                        })
                    });
                    const data = await response.json();
                    if (response.ok) {
                        window.dispatchEvent(new CustomEvent('notify', { detail: { message: 'Request submitted!', type: 'success' } }));
                        this.borrowModal = false;
                        // Optimistic update
                        const b = this.books.find(x => x.id === this.selectedBook);
                        if(b) b.is_pending = true; 
                    } else {
                        if (data.redirect_to_profile) {
                            window.location.href = "{{ route('profile.show') }}";
                            return;
                        }
                        window.dispatchEvent(new CustomEvent('notify', { detail: { message: data.message || 'Failed', type: 'error' } }));
                    }
                } catch(e) {
                    // Error already handled by notify event
                }
            },

            // PDF Logic
            openPDF(book) {
                this.currentBook = book;
                this.pdfModalOpen = true;
                this.currentPage = 1;
                this.zoom = 100;
                
                this.$nextTick(() => {
                    if (book.pdf_url) {
                        this.loadPDF(book.pdf_url);
                    }
                });
            },

            closePDF() {
                this.pdfModalOpen = false;
                this.currentBook = null;
            },

            loadPDF(url) {
                const self = this;
                pdfjsLib.getDocument(url).promise.then(function(pdf) {
                    self.pdfDoc = pdf;
                    self.totalPages = pdf.numPages;
                    self.renderPage(1);
                }).catch(err => {
                    alert('Could not load PDF');
                });
            },

            renderPage(num) {
                const self = this;
                if (!this.pdfDoc) return;
                
                const canvas = document.getElementById('pdf-canvas');
                const ctx = canvas.getContext('2d');
                
                this.pdfDoc.getPage(num).then(function(page) {
                    const viewport = page.getViewport({ scale: self.zoom / 100 * 1.5 });
                    canvas.height = viewport.height;
                    canvas.width = viewport.width;
                    
                    const renderContext = {
                        canvasContext: ctx,
                        viewport: viewport
                    };
                    page.render(renderContext);
                });
            }
        }
    }
</script>
@endpush
@endsection