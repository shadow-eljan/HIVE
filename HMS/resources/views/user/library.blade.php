@extends('layouts.user')

@section('title', 'Library Resources - HMS Platform')

@section('content')
@php
    $booksJson = $books->map(function($book) use ($userBookings) {
        $isPending = $userBookings->where('bookable_id', $book->id)->where('bookable_type', \App\Models\Book::class)->where('status', 'pending')->first();
        $isApproved = $userBookings->where('bookable_id', $book->id)->where('bookable_type', \App\Models\Book::class)->where('status', 'approved')->first();
        $currentBookingId = $isPending ? $isPending->id : ($isApproved ? $isApproved->id : null);

        return [
            'id' => $book->id,
            'title' => $book->title ?? 'Untitled',
            'author' => $book->author ?? 'Unknown Author',
            'is_pending' => (bool)$isPending,
            'is_approved' => (bool)$isApproved,
            'booking_id' => $currentBookingId,
            'cover_image' => $book->cover_image_url,
            'stock' => $book->remaining_stock,
            'type' => $book->type,
            'is_out' => $book->remaining_stock <= 0 && $book->type === 'Physical',
        ];
    });

    $defaultStartDate = date('Y-m-d');
    $defaultEndDate = date('Y-m-d', strtotime('+7 days'));
@endphp

<script>
    function libraryComponent() {
        return {
            search: '', 
            alphaFilter: '', 
            statusFilter: '',
            typeFilter: '',
            borrowModal: false,
            selectedBook: null,
            selectedBookTitle: '',
            selectedBookAuthor: '',
            borrowStep: 1,
            startDate: @json($defaultStartDate),
            durationDays: 7,
            books: @json($booksJson),

            get filteredBooks() {
                let filtered = this.books.filter(book => {
                    const title = (book.title || '').toLowerCase();
                    const author = (book.author || '').toLowerCase();
                    const search = this.search.toLowerCase();
                    
                    const matchesSearch = title.includes(search) || author.includes(search);
                    const matchesAlpha = !this.alphaFilter || (book.title || '').startsWith(this.alphaFilter);
                    const matchesStatus = !this.statusFilter || 
                                         (this.statusFilter === 'available' ? !book.is_out : book.is_out);
                    
                    const matchesType = !this.typeFilter || book.type === this.typeFilter;
                    
                    return matchesSearch && matchesAlpha && matchesStatus && matchesType;
                });

                if (this.alphaFilter === 'AZ') filtered.sort((a, b) => (a.title || '').localeCompare(b.title || ''));
                else if (this.alphaFilter === 'ZA') filtered.sort((a, b) => (b.title || '').localeCompare(a.title || ''));
                
                return filtered;
            },

            openBorrow(book) {
                this.selectedBook = book.id;
                this.selectedBookTitle = book.title;
                this.selectedBookAuthor = book.author;
                this.borrowStep = 1;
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
                            date: this.startDate,
                            end_date: this.calculateEndDate(),
                            start_time: '09:00',
                            end_time: '17:00'
                        })
                    });

                    const data = await response.json();

                    if (response.ok) {
                        window.dispatchEvent(new CustomEvent('notify', { 
                            detail: { message: data.success, type: 'success' } 
                        }));
                        this.borrowModal = false;
                        // Optionally update book status in UI without reload
                        const book = this.books.find(b => b.id === this.selectedBook);
                        if (book) book.is_pending = true;
                    } else {
                        if (data.redirect_to_profile) {
                            window.dispatchEvent(new CustomEvent('notify', { 
                                detail: { message: data.error, type: 'error' } 
                            }));
                            setTimeout(() => window.location.href = '{{ route('profile.show') }}', 2000);
                        } else {
                            window.dispatchEvent(new CustomEvent('notify', { 
                                detail: { message: data.error || 'Request failed', type: 'error' } 
                            }));
                        }
                    }
                } catch (error) {
                    window.dispatchEvent(new CustomEvent('notify', { 
                        detail: { message: 'Network error. Please try again.', type: 'error' } 
                    }));
                }
            },

            calculateEndDate() {
                const date = new Date(this.startDate);
                date.setDate(date.getDate() + parseInt(this.durationDays));
                return date.toISOString().split('T')[0];
            }
        }
    }
</script>

<div class="p-8" x-data="libraryComponent()">
    <div class="max-w-7xl mx-auto">
        <!-- Header & Filters -->
        <div class="mb-10">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div>
                    <h1 class="text-4xl font-black text-charcoal mb-2 tracking-tighter">Library Resources</h1>
                    <div class="flex items-center gap-2 text-gray-500 font-medium">
                        <span class="w-2 h-2 bg-amber rounded-full"></span>
                        <p>Browse and request physical holdings from our collection.</p>
                    </div>
                </div>
                
                <!-- Search & Filters Row -->
                <div class="flex flex-wrap items-center gap-3">
                    <div class="relative group">
                        <input type="text" 
                               x-model="search"
                               placeholder="Search title or author..."
                               class="w-72 px-5 py-3.5 bg-white border-2 border-transparent rounded-2xl focus:ring-4 focus:ring-amber/20 focus:border-amber transition shadow-sm group-hover:shadow-md">
                        <svg class="w-5 h-5 text-gray-400 absolute right-4 top-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>

                    <select x-model="statusFilter" class="px-4 py-3.5 bg-white border-2 border-transparent rounded-2xl text-sm font-bold text-gray-600 focus:ring-4 focus:ring-amber/20 focus:border-amber shadow-sm appearance-none min-w-[160px]">
                        <option value="">All Status</option>
                        <option value="available">Available</option>
                        <option value="borrowed">Borrowed</option>
                    </select>

                    <select x-model="typeFilter" class="px-4 py-3.5 bg-white border-2 border-transparent rounded-2xl text-sm font-bold text-gray-600 focus:ring-4 focus:ring-amber/20 focus:border-amber shadow-sm appearance-none min-w-[140px]">
                        <option value="">All Types</option>
                        <option value="Physical">Physical</option>
                        <option value="Virtual">Virtual</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Book Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8" x-show="filteredBooks.length > 0">
            <template x-for="book in filteredBooks" :key="book.id">
                <div class="group bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 flex flex-col relative">
                    <!-- Book Cover Area -->
                    <div class="h-64 bg-jack-grey flex items-center justify-center relative overflow-hidden transition-all duration-500">
                        <!-- Decorative geometric background (fallback) -->
                        <div class="absolute inset-0 opacity-5 group-hover:opacity-10 transition duration-500">
                            <div class="absolute -right-4 -top-4 w-32 h-32 bg-amber rounded-full"></div>
                            <div class="absolute -left-4 -bottom-4 w-32 h-32 bg-crimson rounded-full"></div>
                        </div>

                        <!-- Actual Image -->
                        <template x-if="book.cover_image">
                            <img :src="book.cover_image" 
                                 class="w-full h-full object-cover relative z-10 transition-transform duration-700 group-hover:scale-110 shadow-2xl" 
                                 :alt="book.title">
                        </template>

                        <!-- Fallback Placeholder -->
                        <template x-if="!book.cover_image">
                            <div class="text-charcoal group-hover:scale-110 transition duration-500 transform drop-shadow-2xl relative z-10">
                                <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        </template>

                        <!-- Status Badge -->
                        <div class="absolute top-6 left-6 z-30">
                            <template x-if="book.is_out">
                                <span class="px-3 py-1.5 bg-red-50 text-red-600 text-[10px] font-black uppercase rounded-full border border-red-100 backdrop-blur-md shadow-sm">Out of Stock</span>
                            </template>
                            <template x-if="!book.is_out">
                                <span class="px-3 py-1.5 bg-green-50 text-green-600 text-[10px] font-black uppercase rounded-full border border-green-100 backdrop-blur-md shadow-sm">
                                    <span x-text="book.type === 'Virtual' ? 'Cloud Instance' : book.stock + ' Available'"></span>
                                </span>
                            </template>
                        </div>
                    </div>

                    <!-- Book Details -->
                    <div class="p-8 flex-1 flex flex-col bg-white rounded-t-[2.5rem] -mt-8 relative z-40">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-0.5 text-[9px] font-bold rounded uppercase" 
                                      :class="book.type === 'Virtual' ? 'bg-amber text-charcoal' : 'bg-jack-grey text-gray-500'">
                                    <span x-text="book.type"></span>
                                </span>
                                <span class="w-1 h-1 bg-gray-300 rounded-full"></span>
                                <span class="text-[9px] font-bold text-gray-400 uppercase">Archive ID: <span x-text="'#' + (1000 + book.id)"></span></span>
                            </div>
                            <h3 class="font-black text-charcoal text-xl mb-1 leading-tight line-clamp-2 h-14" x-text="book.title"></h3>
                            <p class="text-sm text-gray-400 font-bold italic mb-6" x-text="'by ' + book.author"></p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-auto pt-4">
                            <!-- Step 1: Request -->
                            <template x-if="!book.is_pending && !book.is_approved">
                                <button type="button" @click="openBorrow(book)" 
                                        :disabled="book.is_out"
                                        :class="book.is_out ? 'opacity-50 cursor-not-allowed bg-gray-200 text-gray-400' : 'bg-charcoal text-white hover:bg-amber hover:text-charcoal shadow-lg hover:shadow-amber/20'"
                                        class="w-full py-4 rounded-2xl text-xs font-black uppercase tracking-widest transition duration-300 active:scale-95 flex items-center justify-center gap-2">
                                    <span x-text="book.is_out ? 'Waitlisted' : 'Request Loan'"></span>
                                    <template x-if="!book.is_out">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                    </template>
                                </button>
                            </template>

                            <!-- Step 2: Pending -->
                            <template x-if="book.is_pending">
                                <div class="space-y-2" x-data="{ confirmCancel: false }">
                                    <button x-show="!confirmCancel" @click="confirmCancel = true" 
                                            class="w-full py-4 bg-amber text-charcoal font-black rounded-2xl text-xs uppercase tracking-widest border-2 border-amber/20 shadow-lg shadow-amber/10 flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Pending Review
                                    </button>
                                    <div x-show="confirmCancel" class="flex flex-col gap-2">
                                        <div class="text-[10px] text-center font-black text-red-500 uppercase tracking-widest mb-1">Confirm Cancellation?</div>
                                        <div class="flex gap-2">
                                            <form action="/bookings/cancel" method="POST" class="w-full">
                                                @csrf
                                                <input type="hidden" name="booking_id" :value="book.booking_id">
                                                <button type="submit" class="w-full py-2.5 bg-red-500 text-white rounded-xl text-[10px] font-black uppercase hover:bg-red-600 transition">Kill Request</button>
                                            </form>
                                            <button @click="confirmCancel = false" class="w-full py-2.5 bg-gray-100 text-gray-600 rounded-xl text-[10px] font-black uppercase text-center hover:bg-gray-200 transition">Keep It</button>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- Step 3: Approved -->
                            <template x-if="book.is_approved">
                                <div class="flex flex-col gap-2">
                                    <template x-if="book.type === 'Virtual'">
                                        <a :href="'/user/library/read/' + book.id" 
                                           class="w-full py-4 bg-charcoal text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal shadow-lg transition duration-300 text-center flex items-center justify-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            Read Online
                                        </a>
                                    </template>
                                    <button class="w-full py-4 bg-green-500 text-white rounded-2xl text-xs font-black uppercase tracking-widest cursor-default shadow-lg shadow-green-500/20 flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                        <span x-text="book.type === 'Virtual' ? 'Access Granted' : 'Active Loan'"></span>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Empty State -->
        <div x-show="filteredBooks.length === 0" class="flex flex-col items-center justify-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-gray-200">
            <div class="w-20 h-20 bg-jack-grey rounded-full flex items-center justify-center mb-6 text-gray-300">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <h3 class="text-2xl font-black text-charcoal mb-2">No Holdings Found</h3>
            <p class="text-gray-400 font-medium max-w-xs text-center">We couldn't find any books matching your current search or status criteria.</p>
        </div>

        <!-- Borrowing Modal -->
        <div x-show="borrowModal" 
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md"
             x-cloak
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click.self="borrowModal = false">
            
            <div class="bg-white rounded-[3rem] w-full max-w-lg overflow-hidden shadow-2xl relative"
                 x-show="borrowModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-90 translate-y-10"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-90 translate-y-10">
                
                <div class="p-10">
                    <!-- Step 1: Confirmation -->
                    <div x-show="borrowStep === 1">
                        <div class="flex justify-between items-center mb-10">
                            <div>
                                <h3 class="text-3xl font-black text-charcoal tracking-tighter">Reserve Asset</h3>
                                <p class="text-gray-400 font-bold uppercase text-[10px] tracking-widest mt-1">Review your selection</p>
                            </div>
                            <button @click="borrowModal = false" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-jack-grey text-gray-400 hover:text-charcoal hover:bg-gray-200 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <div class="bg-jack-grey/50 rounded-[2rem] p-8 mb-10 text-center border-2 border-white relative overflow-hidden">
                            <div class="relative z-10">
                                <div class="w-16 h-16 bg-charcoal text-white rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-xl">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                </div>
                                <div class="text-2xl font-black text-charcoal leading-tight mb-2" x-text="selectedBookTitle"></div>
                                <div class="text-sm font-bold text-gray-400 italic mb-6 shadow-sm" x-text="'by ' + selectedBookAuthor"></div>
                                <div class="inline-flex items-center px-4 py-2 bg-charcoal/5 rounded-full text-[10px] font-black text-charcoal uppercase tracking-tighter border border-charcoal/10">
                                    <span x-text="book.type === 'Virtual' ? 'Digital Library Asset' : 'Standard Library Asset'"></span>
                                </div>
                            </div>
                            
                            <!-- background decoration -->
                            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-amber/10 rounded-full blur-3xl"></div>
                        </div>

                        <button @click="borrowStep = 2" class="w-full py-5 bg-charcoal text-white rounded-[1.5rem] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition-all duration-300 shadow-xl shadow-charcoal/10 active:scale-95 group flex items-center justify-center gap-3">
                            Define Loan Period 
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </button>
                    </div>

                    <!-- Step 2: Date Selection -->
                    <div x-show="borrowStep === 2" x-transition>
                        <div class="flex justify-between items-center mb-8">
                            <button @click="borrowStep = 1" class="text-gray-400 hover:text-charcoal transition flex items-center gap-2 text-[10px] font-black uppercase tracking-widest">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                                Back
                            </button>
                            <h3 class="text-xl font-black text-charcoal uppercase tracking-tighter">Loan Schedule</h3>
                            <button @click="borrowModal = false" class="text-gray-400 hover:text-charcoal transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>

                        <div class="space-y-6">
                            <div class="grid grid-cols-1 gap-6">
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-4">Start Picking Date</label>
                                    <input type="date" name="date" x-model="startDate" 
                                           class="w-full px-6 py-5 bg-jack-grey border-2 border-transparent rounded-[1.5rem] font-black text-charcoal focus:ring-4 focus:ring-amber/10 focus:border-amber transition appearance-none">
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest ml-4">Loan Duration</label>
                                    <select x-model="durationDays" 
                                            class="w-full px-6 py-5 bg-jack-grey border-2 border-transparent rounded-[1.5rem] font-black text-charcoal focus:ring-4 focus:ring-amber/10 focus:border-amber transition appearance-none">
                                        <option value="1">1 Day</option>
                                        <option value="2">2 Days</option>
                                        <option value="3">3 Days</option>
                                        <option value="4">4 Days</option>
                                        <option value="5">5 Days</option>
                                        <option value="6">6 Days</option>
                                        <option value="7" selected>1 Week (Max)</option>
                                    </select>
                                    <div class="mt-4 p-4 bg-amber/5 rounded-2xl border border-amber/10 flex items-start gap-3">
                                        <svg class="w-5 h-5 text-amber mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <p class="text-[10px] text-amber/80 font-bold uppercase leading-relaxed">System policy: Max 1 week loan. Return by <span x-text="calculateEndDate()"></span>.</p>
                                    </div>
                                </div>
                            </div>
    
                            <div class="pt-6">
                                <button type="button" @click="submitBorrow()" class="w-full py-5 bg-amber text-charcoal rounded-[1.5rem] font-black uppercase tracking-widest hover:bg-charcoal hover:text-white transition-all duration-300 shadow-xl shadow-amber/20 active:scale-95 flex items-center justify-center gap-3">
                                    Confirm Reservation
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .animate-spin-slow {
        animation: spin-slow 8s linear infinite;
    }
    [x-cloak] { display: none !important; }
    
    /* Custom select styling */
    select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23333333' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.75rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
    }
</style>
@endsection