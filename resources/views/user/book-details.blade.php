@extends('layouts.user')

@section('title', $book->title . ' – HMS Platform')

@section('content')
@php
    $isPending = $userBookings->where('status', 'pending')->first();
    $isActive = $userBookings->whereIn('status', ['approved', 'out'])->first();
    
    $type = strtolower($book->type) === 'virtual' ? 'digital' : 'physical';
    $status = 'available';
    if ($type === 'physical' && $book->remaining_stock <= 0) {
        $status = 'borrowed';
    }

    $bookData = [
        'id' => $book->id,
        'title' => $book->title ?? 'Untitled',
        'author' => $book->author ?? 'Unknown Author',
        'category' => 'General',
        'description' => 'No description available for this title.',
        'rating' => '4.8',
        'pages' => '300',
        'type' => $type,
        'status' => $status,
        'available_count' => $book->available_count ?? 0,
        'requested_count' => $book->requested_count ?? 0,
        'borrowed_count' => $book->borrowed_count ?? 0,
        'is_pending' => (bool)$isPending,
        'is_approved' => (bool)$isActive,
        'cover_image' => $book->cover_image_url,
        'pdf_url' => $book->pdf_path ? route('user.library.pdf', $book->id) : null,
    ];
    $defaultStartDate = date('Y-m-d');
@endphp

<div class="flex-1 bg-theme-bg px-8 py-8 lg:px-10 lg:py-10 w-full relative min-h-full flex flex-col" 
     x-data="bookDetailsComponent()">
     
    {{-- Background Pattern --}}
    <div class="fixed inset-0 pointer-events-none z-0" 
         style="background-image: url('{{ asset('images/hexagon-pattern.png') }}'); 
                background-repeat: repeat; background-size: 750px; opacity: 0.085;"></div>

    <div class="w-full relative z-10">
        {{-- Back Button --}}
        <a href="{{ route('user.library') }}" class="inline-flex items-center gap-2 text-theme-text-muted hover:text-amber transition-colors mb-8 font-semibold text-sm uppercase tracking-wider">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Library
        </a>

        {{-- Book Details Layout --}}
        <div class="bg-theme-surface rounded-3xl p-8 lg:p-12 shadow-sm border border-theme-border flex flex-col md:flex-row gap-10 lg:gap-16">
            
            {{-- Left Column: Cover & Quick Stats --}}
            <div class="w-full md:w-1/3 lg:w-1/4 shrink-0 flex flex-col">
                <div class="w-full aspect-[2/3] rounded-2xl overflow-hidden bg-gray-100 shadow-xl border border-gray-200/50 mb-6 relative group">
                    <template x-if="book.cover_image">
                        <img :src="book.cover_image" :alt="book.title" class="w-full h-full object-cover">
                    </template>
                    <template x-if="!book.cover_image">
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-20 h-20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </div>
                    </template>
                    
                    {{-- Status Badge on Image --}}
                    <div class="absolute top-4 right-4 px-3 py-1.5 rounded-lg text-xs font-bold uppercase tracking-wide text-white shadow-lg backdrop-blur-md"
                         :class="{
                             'bg-amber/90 text-charcoal': book.type === 'digital',
                             'bg-green-500/90': book.type !== 'digital' && book.status === 'available',
                             'bg-red-500/90': book.type !== 'digital' && book.status === 'borrowed'
                         }">
                        <span x-text="book.type === 'digital' ? 'Digital' : (book.status === 'available' ? 'Available' : 'Out of Stock')"></span>
                    </div>
                </div>
            </div>

            {{-- Right Column: Information & Actions --}}
            <div class="flex-1 flex flex-col">
                <div class="text-[0.7rem] font-semibold text-amber-600 uppercase tracking-widest mb-2" x-text="book.category"></div>
                <h1 class="font-sans text-4xl font-semibold text-theme-text-primary mb-2" style="letter-spacing: -0.03em; line-height: 1.1" x-text="book.title"></h1>
                <p class="text-lg text-theme-text-muted font-medium mb-8" x-text="'by ' + book.author"></p>

                {{-- Physical Status --}}
                <template x-if="book.type === 'physical'">
                    <div class="flex gap-4 md:gap-8 mb-8 pb-8 border-b border-theme-border/50">
                        <div class="flex flex-col">
                            <span class="text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted mb-1">Available stock</span>
                            <span class="text-2xl font-bold text-green-500" x-text="book.available_count"></span>
                        </div>
                        <div class="w-px bg-theme-border rotate-12"></div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted mb-1">Requested</span>
                            <span class="text-2xl font-bold text-amber" x-text="book.requested_count"></span>
                        </div>
                        <div class="w-px bg-theme-border rotate-12"></div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-semibold uppercase tracking-widest text-theme-text-muted mb-1">Borrowed</span>
                            <span class="text-2xl font-bold text-red-500" x-text="book.borrowed_count"></span>
                        </div>
                    </div>
                </template>

                <h3 class="text-lg font-bold text-theme-text-primary uppercase tracking-widest mb-4">Description</h3>
                <p class="text-theme-text-secondary leading-relaxed mb-10 max-w-3xl opacity-90" x-text="book.description"></p>

                {{-- Actions Section --}}
                <div class="mt-auto flex flex-col sm:flex-row gap-4 max-w-xl">
                    <template x-if="book.type === 'digital'">
                        <div class="flex-1 w-full flex">
                            <template x-if="book.is_approved">
                                <button @click="openPDF()" class="flex-1 flex items-center justify-center gap-3 px-6 py-4 bg-accent-gradient text-white rounded-xl font-black uppercase tracking-wider shadow-btn-primary hover:shadow-btn-primary-hover hover:-translate-y-1 transition-all active:scale-95 text-sm lg:text-base">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                    Read Document
                                </button>
                            </template>
                            <template x-if="!book.is_approved && !book.is_pending">
                                <button @click="openBorrow()" class="w-full flex items-center justify-center gap-3 px-6 py-4 bg-crimson hover:bg-crimson/90 text-white rounded-xl font-black uppercase tracking-wider transition-all hover:-translate-y-1 hover:shadow-lg active:scale-95 text-sm lg:text-base">
                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                    Request Borrow
                                </button>
                            </template>
                            <template x-if="book.is_pending">
                                <button disabled class="w-full flex items-center justify-center gap-2 px-6 py-4 bg-amber/20 text-amber-dark border border-amber/30 rounded-xl font-bold uppercase tracking-wider cursor-not-allowed">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Request Pending
                                </button>
                            </template>
                        </div>
                    </template>
                    
                    <template x-if="book.type === 'physical'">
                        <div class="flex-1 w-full flex">
                        <template x-if="book.status === 'available' && !book.is_pending && !book.is_approved">
                            <button @click="openBorrow()" class="w-full flex items-center justify-center gap-3 px-6 py-4 bg-crimson hover:bg-crimson/90 text-white rounded-xl font-black uppercase tracking-wider transition-all hover:-translate-y-1 hover:shadow-lg active:scale-95 text-sm lg:text-base">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                                Request Borrow
                            </button>
                        </template>
                        <template x-if="book.is_pending">
                            <button disabled class="w-full flex items-center justify-center gap-2 px-6 py-4 bg-amber/20 text-amber-dark border border-amber/30 rounded-xl font-bold uppercase tracking-wider cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Request Pending
                            </button>
                        </template>
                        <template x-if="book.status === 'borrowed' && !book.is_approved">
                            <button disabled class="w-full flex items-center justify-center gap-2 px-6 py-4 bg-gray-100 text-gray-400 border border-gray-200 rounded-xl font-bold uppercase tracking-wider cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                Out of Stock
                            </button>
                        </template>
                        <template x-if="book.is_approved">
                            <button disabled class="w-full flex items-center justify-center gap-2 px-6 py-4 bg-green-500/10 text-green-600 border border-green-500/30 rounded-xl font-bold uppercase tracking-wider cursor-not-allowed">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Active Loan
                            </button>
                        </template>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    {{-- Borrow Modal --}}
    <div x-show="borrowModal" 
             class="fixed inset-0 z-9999 flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md rounded-lg"
             x-cloak
             x-transition.opacity
             @click.self="borrowModal = false"
             style="display: none;">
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
                <p class="mb-6">Requesting <strong x-text="book.title"></strong> for loan.</p>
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

    {{-- Refined PDF Reader Modal --}}
    <div x-show="pdfModalOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="closePDF()"
         class="fixed inset-0 bg-charcoal/40 backdrop-blur-md z-9999 flex items-center justify-center p-4 md:p-10"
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
                        <h3 class="font-display text-xl font-bold text-charcoal leading-tight" x-text="book.title"></h3>
                        <p class="text-xs font-bold text-amber-dark uppercase tracking-widest mt-0.5" x-text="'by ' + book.author"></p>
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
                    <canvas id="details-pdf-canvas" class="relative shadow-[0_24px_48px_rgba(0,0,0,0.15)] ring-1 ring-black/5 bg-white"></canvas>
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
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    function bookDetailsComponent() {
        return {
            book: @json($bookData),
            borrowModal: false,
            pdfModalOpen: false,
            
            // Borrowing State
            startDate: @json($defaultStartDate),
            durationDays: 7,
            
            // PDF State
            currentPage: 1,
            totalPages: 1,
            zoom: 100,
            pdfDoc: null,

            openBorrow() {
                this.borrowModal = true;
            },

            async submitBorrow() {
                try {
                    const response = await fetch(`/books/${this.book.id}/book`, {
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
                        this.book.is_pending = true; 
                    } else {
                        if (data.redirect_to_profile) {
                            window.location.href = "{{ route('profile.show') }}";
                            return;
                        }
                        window.dispatchEvent(new CustomEvent('notify', { detail: { message: data.message || 'Failed', type: 'error' } }));
                    }
                } catch(e) {
                }
            },

            // PDF Logic
            openPDF() {
                this.pdfModalOpen = true;
                this.currentPage = 1;
                this.zoom = 100;
                
                this.$nextTick(() => {
                    if (this.book.pdf_url) {
                        this.loadPDF(this.book.pdf_url);
                    }
                });
            },

            closePDF() {
                this.pdfModalOpen = false;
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
                
                const canvas = document.getElementById('details-pdf-canvas');
                if (!canvas) return;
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
