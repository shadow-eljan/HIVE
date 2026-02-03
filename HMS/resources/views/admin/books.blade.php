@extends('layouts.admin')

@section('title', 'Library Inventory - HMS Platform')

@section('content')
<div class="p-8" x-data="createBookManager()">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Library Inventory</h1>
                <p class="text-gray-500 font-medium italic">Manage book library and track physical holdings.</p>
            </div>
            <div class="flex gap-4 items-end">
                <button @click="openSmartCatalog()" class="px-8 py-4 bg-amber text-charcoal rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-charcoal hover:text-white transition shadow-xl active:scale-95 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v-3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 17h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    Smart Catalog
                </button>
                <button @click="openCreate()" class="px-8 py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-xl active:scale-95">
                    + Add Book 
                </button>
            </div>
        </div>


        <div class="mb-6">
            {{ $books->links('vendor.pagination.tailwind-custom') }}
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Advanced Filters -->
            <div class="p-8 bg-jack-grey/30 border-b border-gray-100">
                <div class="flex flex-col md:flex-row gap-6 items-center justify-between">
                    <div class="flex-1 w-full max-w-xl relative group">
                        <div class="absolute left-6 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-amber transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" x-model="search" placeholder="Search by title, author, or asset ID..." 
                               class="w-full pl-16 pr-8 py-4 bg-white border-none rounded-2xl shadow-sm focus:ring-2 focus:ring-amber font-black text-charcoal placeholder:text-gray-300 transition-all text-xs tracking-widest uppercase">
                    </div>
                    <div class="flex gap-4 w-full md:w-auto">
                        <select x-model="typeFilter" class="flex-1 md:flex-none px-6 py-4 border-none bg-white rounded-2xl text-[10px] font-black uppercase tracking-widest focus:ring-2 focus:ring-amber shadow-sm min-w-[140px]">
                            <option value="ALL">TYPE: ALL</option>
                            <option value="Physical">PHYSICAL</option>
                            <option value="Virtual">VIRTUAL</option>
                        </select>
                        <select class="flex-1 md:flex-none px-6 py-4 border-none bg-white rounded-2xl text-[10px] font-black uppercase tracking-widest focus:ring-2 focus:ring-amber shadow-sm min-w-[140px]">
                            <option>STATUS: ALL</option>
                            <option>AVAILABLE</option>
                            <option>OUT OF STOCK</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Enhanced Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-jack-grey/50">
                        <tr>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Asset Details</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Asset Type</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Inventory Status</th>
                            <th class="px-8 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Life-cycle Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($books as $book)
                        <tr class="hover:bg-jack-grey/30 transition group" 
                            x-show="matchesSearch('{{ addslashes($book->title) }}', '{{ addslashes($book->author) }}', '{{ $book->type }}')" 
                            x-transition:enter="transition ease-out duration-200" 
                            x-transition:enter-start="opacity-0" 
                            x-transition:enter-end="opacity-100">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-14 bg-jack-grey rounded-lg overflow-hidden flex-shrink-0 shadow-sm">
                                        <template x-if="{{ $book->cover_image_url ? 'true' : 'false' }}">
                                            <img src="{{ $book->cover_image_url }}" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="{{ !$book->cover_image_url ? 'true' : 'false' }}">
                                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            </div>
                                        </template>
                                    </div>
                                    <div>
                                        <div class="font-black text-charcoal transition-colors group-hover:text-amber leading-tight">{{ $book->title }}</div>
                                        <div class="text-[10px] font-extrabold text-gray-400 uppercase mt-1">{{ $book->author }}</div>
                                        @if($book->isbn)
                                            <div class="text-[8px] font-bold text-gray-300 uppercase mt-0.5">ISBN: {{ $book->isbn }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 text-[8px] font-black rounded-full shadow-sm border {{ $book->type === 'Virtual' ? 'bg-amber/10 text-amber border-amber/20' : 'bg-charcoal/5 text-charcoal border-charcoal/10' }}">
                                    {{ strtoupper($book->type) }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                @php
                                    $remainingStock = $book->remaining_stock ?? $book->stock;
                                    $isVirtual = $book->type === 'Virtual';
                                    $isAvailable = $isVirtual || $remainingStock > 0;
                                @endphp
                                <span class="inline-flex items-center px-4 py-1.5 text-[9px] font-black rounded-full shadow-sm
                                    {{ $isAvailable ? 'bg-green-500 text-white' : 'bg-crimson text-white' }}">
                                    {{ $isAvailable ? 'AVAILABLE' : 'OUT OF STOCK' }}
                                </span>
                                @if(!$isVirtual)
                                    <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-2">{{ $remainingStock }}/{{ $book->stock ?? 1 }} AVAILABLE</div>
                                @else
                                    <div class="text-[9px] font-bold text-amber uppercase tracking-widest mt-2">Unlimited Digital</div>
                                @endif
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button @click="openEdit({{ json_encode($book) }})" class="p-3 bg-jack-grey text-gray-500 rounded-xl hover:bg-charcoal hover:text-white transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button @click="triggerDelete({{ json_encode($book) }})" class="p-3 bg-red-50 text-crimson rounded-xl hover:bg-crimson hover:text-white transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        
                        <!-- Empty State -->
                        <tr x-show="!Array.from($el.parentElement.children).some(tr => tr.style.display !== 'none' && !tr.classList.contains('empty-state'))" class="empty-state" x-cloak>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-16 h-16 bg-jack-grey rounded-2xl flex items-center justify-center text-gray-300 mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    </div>
                                    <h4 class="text-lg font-black text-charcoal tracking-tighter mb-1">No matching assets found</h4>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Try adjusting your search criteria</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-8">
            {{ $books->links('vendor.pagination.tailwind-custom') }}
        </div>
    </div>

    <!-- Asset Modal -->
    <div x-show="bookModal" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-charcoal/80 backdrop-blur-sm"
         x-cloak
         @click.self="bookModal = false">
        <div class="bg-white rounded-3xl w-full max-w-md overflow-hidden shadow-2xl transform transition-all"
             x-show="bookModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-3xl font-black text-charcoal tracking-tighter" x-text="editMode ? 'Edit Asset' : 'Catalog Asset'"></h3>
                    <button @click="bookModal = false" class="text-gray-400 hover:text-charcoal transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Create Form -->
                <div x-show="!editMode">
                    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <!-- Type Toggle -->
                        <div class="bg-jack-grey p-2 rounded-2xl flex gap-2 mb-8">
                            <button type="button" @click="selectedBook.type = 'Physical'" 
                                    :class="selectedBook.type === 'Physical' ? 'bg-charcoal text-white shadow-lg' : 'text-gray-400 hover:text-charcoal'"
                                    class="flex-1 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                Physical Book
                            </button>
                            <button type="button" @click="selectedBook.type = 'Virtual'" 
                                    :class="selectedBook.type === 'Virtual' ? 'bg-amber text-charcoal shadow-lg' : 'text-gray-400 hover:text-charcoal'"
                                    class="flex-1 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                Digital eBook
                            </button>
                            <input type="hidden" name="type" :value="selectedBook.type">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Asset Details</label>
                            <div class="space-y-4">
                                <input type="text" name="title" x-model="selectedBook.title" placeholder="Book Title" required
                                       class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                                <input type="text" name="author" x-model="selectedBook.author" placeholder="Author Name" required
                                       class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                                <input type="text" name="isbn" x-model="selectedBook.isbn" placeholder="ISBN (Optional)"
                                       class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div x-show="selectedBook.type === 'Physical'">
                                <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Stock Level</label>
                                <input type="number" name="stock" x-model="selectedBook.stock" min="0" :required="selectedBook.type === 'Physical'"
                                       class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                            </div>
                            <div class="col-span-2" x-show="selectedBook.type === 'Virtual'">
                                <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">PDF File</label>
                                <input type="file" name="pdf_file" accept=".pdf" :required="selectedBook.type === 'Virtual' && !editMode"
                                       class="w-full px-4 py-3 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-charcoal file:text-white hover:file:bg-amber hover:file:text-charcoal cursor-pointer">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 mt-4 uppercase tracking-widest">Cover Image</label>
                            <input type="text" name="cover_image" x-model="selectedBook.cover_image" placeholder="Image URL (Alternative)"
                                   class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition text-xs mb-3">
                            <div class="relative group">
                                <label class="block text-[8px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-2">OR Physical Upload</label>
                                <input type="file" name="cover_file" accept="image/*"
                                       class="w-full px-4 py-3 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-charcoal file:text-white hover:file:bg-amber hover:file:text-charcoal cursor-pointer">
                            </div>
                        </div>
                        <div class="pt-6">
                            <button type="submit" class="w-full py-5 bg-charcoal text-white rounded-2xl font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-2xl active:scale-95">
                                Finalize Cataloging
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Edit Form -->
                <div x-show="editMode">
                    <form :action="'/admin/books/' + selectedBook.id" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Type Toggle (Disabled for Edit usually, but keeping for flexibility) -->
                        <div class="bg-jack-grey p-2 rounded-2xl flex gap-2">
                            <button type="button" @click="selectedBook.type = 'Physical'" 
                                    :class="selectedBook.type === 'Physical' ? 'bg-charcoal text-white shadow-lg' : 'text-gray-400 hover:text-charcoal'"
                                    class="flex-1 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                Physical
                            </button>
                            <button type="button" @click="selectedBook.type = 'Virtual'" 
                                    :class="selectedBook.type === 'Virtual' ? 'bg-amber text-charcoal shadow-lg' : 'text-gray-400 hover:text-charcoal'"
                                    class="flex-1 py-3 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                                Virtual
                            </button>
                            <input type="hidden" name="type" :value="selectedBook.type">
                        </div>

                        <div class="grid grid-cols-1 gap-4">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Asset Title</label>
                                    <input type="text" name="title" x-model="selectedBook.title" required
                                           class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Author</label>
                                        <input type="text" name="author" x-model="selectedBook.author" required
                                               class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">ISBN</label>
                                        <input type="text" name="isbn" x-model="selectedBook.isbn"
                                               class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                                    </div>
                                </div>
                            </div>

                            <div x-show="selectedBook.type === 'Virtual'">
                                <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Update PDF File (Optional)</label>
                                <input type="file" name="pdf_file" accept=".pdf"
                                       class="w-full px-4 py-3 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-charcoal file:text-white hover:file:bg-amber hover:file:text-charcoal cursor-pointer">
                            </div>

                            <div x-show="selectedBook.type === 'Physical'">
                                <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Stock Level</label>
                                <input type="number" name="stock" x-model="selectedBook.stock" min="0" :required="selectedBook.type === 'Physical'"
                                       class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                            </div>

                            <div>
                                <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Cover Image</label>
                                <input type="text" name="cover_image" x-model="selectedBook.cover_image" placeholder="Image URL (Alternative)"
                                       class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition text-xs mb-3">
                                <div class="relative group">
                                    <label class="block text-[8px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-2">OR Physical Upload</label>
                                    <input type="file" name="cover_file" accept="image/*"
                                           class="w-full px-4 py-3 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-black file:bg-charcoal file:text-white hover:file:bg-amber hover:file:text-charcoal cursor-pointer">
                                </div>
                            </div>
                        </div>
                        <div class="pt-6">
                            <button type="submit" class="w-full py-5 bg-charcoal text-white rounded-2xl font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-2xl active:scale-95">
                                Update Asset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Smart Catalog Modal -->
    <div x-show="smartCatalogModal" 
         class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-charcoal/90 backdrop-blur-md"
         x-cloak
         @click.self="closeSmartCatalog()">
        <div class="bg-white rounded-[3rem] w-full max-w-2xl overflow-hidden shadow-2xl transform transition-all"
             x-show="smartCatalogModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            
            <div class="flex h-[600px]">
                <!-- Left: Scanner/Input -->
                <div class="w-1/2 p-10 border-r border-gray-100 flex flex-col justify-center">
                    <h3 class="text-3xl font-black text-charcoal tracking-tighter mb-8 leading-none italic">Smart<br>Cataloging</h3>
                    
                    <div class="space-y-6">
                        <div id="smart-reader" class="w-full aspect-square bg-jack-grey rounded-3xl overflow-hidden border-2 border-dashed border-gray-200 flex items-center justify-center relative min-h-[300px]">
                            <div x-show="!isScanning" class="text-center p-6">
                                <button @click="startSmartScanner()" class="w-16 h-16 bg-amber text-charcoal rounded-full flex items-center justify-center mx-auto mb-4 hover:scale-110 transition active:scale-95 shadow-lg">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </button>
                                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Start Scanning</p>
                            </div>
                        </div>

                        <div class="text-center font-black text-gray-200 text-[10px] uppercase tracking-[0.3em]">OR</div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest ml-2">Manual ISBN Entry</label>
                            <input type="text" x-model="selectedBook.isbn" @input.debounce.500ms="fetchBookData()" 
                                   placeholder="9780132350884..."
                                   class="w-full px-6 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-4 focus:ring-amber/10 transition text-center tracking-widest">
                        </div>
                    </div>
                </div>

                <!-- Right: Preview & Add -->
                <div class="w-1/2 bg-gray-50/50 p-10 flex flex-col">
                    <div class="flex-1 flex flex-col items-center justify-center text-center">
                        <template x-if="selectedBook.title">
                            <div class="space-y-6 animate-fade-in">
                                <!-- Preview Cover -->
                                <div class="w-32 h-44 bg-white rounded-xl shadow-2xl mx-auto overflow-hidden ring-4 ring-white">
                                    <template x-if="selectedBook.cover_image">
                                        <img :src="selectedBook.cover_image" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedBook.cover_image">
                                        <div class="w-full h-full flex items-center justify-center text-gray-200">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                    </template>
                                </div>

                                <div>
                                    <h4 class="text-xl font-black text-charcoal leading-tight mb-1" x-text="selectedBook.title"></h4>
                                    <p class="text-xs font-bold text-amber uppercase tracking-widest" x-text="selectedBook.author"></p>
                                </div>

                                <div class="bg-white p-4 rounded-2xl border border-gray-100 inline-block mx-auto">
                                    <div class="text-[8px] font-black text-gray-400 uppercase tracking-widest mb-1">Asset Match</div>
                                    <div class="text-xs font-black text-charcoal uppercase" x-text="'ISBN ' + selectedBook.isbn"></div>
                                </div>
                            </div>
                        </template>

                        <template x-if="!selectedBook.title">
                            <div class="text-center opacity-20">
                                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                <p class="text-xs font-black uppercase tracking-widest">Waiting for Input</p>
                            </div>
                        </template>
                    </div>

                    <div class="space-y-3 pt-6 border-t border-gray-200">
                        <template x-if="selectedBook.title">
                            <div class="grid grid-cols-2 gap-3">
                                <button @click="addToInventory('Physical')" class="py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-black transition shadow-lg active:scale-95">
                                    Add Physical
                                </button>
                                <button @click="addToInventory('Virtual')" class="py-4 bg-amber text-charcoal rounded-2xl text-[10px] font-black uppercase tracking-widest hover:scale-105 transition shadow-lg active:scale-95 border border-amber/50">
                                    Add Digital
                                </button>
                            </div>
                        </template>
                        <button @click="closeSmartCatalog()" class="w-full py-4 text-[9px] font-black text-gray-400 uppercase tracking-widest hover:text-charcoal transition">
                            Dismiss Cataloger
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Delete Modal -->
    <div x-show="deleteModal" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-charcoal/40 backdrop-blur-md"
         x-cloak
         @click.self="deleteModal = false">
        <div class="bg-white rounded-[2.5rem] w-full max-w-sm overflow-hidden shadow-2xl p-10 text-center">
            <div class="w-20 h-20 bg-red-50 text-crimson rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-sm">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </div>
            <h3 class="text-2xl font-black text-charcoal mb-2">Delete Asset?</h3>
            <p class="text-gray-400 font-bold text-[8px] uppercase tracking-widest mb-8">This action is permanent and cannot be undone.</p>
            
            <div class="flex gap-4">
                <button @click="deleteModal = false" class="flex-1 py-4 bg-jack-grey text-gray-400 rounded-2xl font-black uppercase tracking-widest hover:text-charcoal transition text-[10px]">Cancel</button>
                <form :action="'/admin/books/' + selectedBook.id" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full py-4 bg-crimson text-white rounded-2xl font-black uppercase tracking-widest hover:bg-red-700 transition shadow-lg shadow-crimson/20 text-[10px]">Confirm</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
function createBookManager() {
    return {
        bookModal: false,
        deleteModal: false,
        smartCatalogModal: false,
        editMode: false,
        isScanning: false,
        search: '',
        typeFilter: 'ALL',
        selectedBook: {
            id: null,
            title: '',
            author: '',
            isbn: '',
            type: 'Physical',
            cover_image: '',
            stock: 1
        },

        html5QrCode: null,

        startScanner() {
            const reader = document.getElementById('qr-reader');
            reader.classList.remove('hidden');
            
            if (!this.html5QrCode) {
                this.html5QrCode = new Html5Qrcode("qr-reader");
            }

            const config = { fps: 10, qrbox: { width: 250, height: 250 } };
            
            this.html5QrCode.start({ facingMode: "environment" }, config, (decodedText) => {
                this.selectedBook.isbn = decodedText;
                this.fetchBookData();
                this.stopScanner();
            }).catch(err => {
                console.error("Scanner failed", err);
                alert("Could not start camera. Please check permissions.");
            });
        },

        stopScanner() {
            if (this.html5QrCode) {
                this.html5QrCode.stop().then(() => {
                    document.getElementById('qr-reader').classList.add('hidden');
                });
            }
        },

        async fetchBookData() {
            if (!this.selectedBook.isbn || this.selectedBook.isbn.length < 10) return;

            try {
                const response = await fetch(`https://www.googleapis.com/books/v1/volumes?q=isbn:${this.selectedBook.isbn}`);
                const data = await response.json();
                
                if (data.totalItems > 0) {
                    const info = data.items[0].volumeInfo;
                    this.selectedBook.title = info.title || '';
                    this.selectedBook.author = info.authors ? info.authors.join(', ') : '';
                    this.selectedBook.cover_image = info.imageLinks ? info.imageLinks.thumbnail.replace('http:', 'https:') : '';
                }
            } catch (err) {
                console.error("Failed to fetch book data", err);
            }
        },

        openCreate() {
            this.editMode = false;
            this.selectedBook = { id: null, title: '', author: '', isbn: '', type: 'Physical', cover_image: '', stock: 1 };
            this.bookModal = true;
            this.stopScanner();
        },

        openSmartCatalog() {
            this.selectedBook = { id: null, title: '', author: '', isbn: '', type: 'Physical', cover_image: '', stock: 1 };
            this.smartCatalogModal = true;
        },

        closeSmartCatalog() {
            this.stopSmartScanner();
            this.smartCatalogModal = false;
        },

        startSmartScanner() {
            this.isScanning = true;
            const config = { fps: 10, qrbox: { width: 250, height: 250 } };
            
            if (!this.html5QrCode) {
                this.html5QrCode = new Html5Qrcode("smart-reader");
            }

            this.html5QrCode.start({ facingMode: "environment" }, config, (decodedText) => {
                this.selectedBook.isbn = decodedText;
                this.fetchBookData();
                this.stopSmartScanner();
            }).catch(err => {
                console.error("Scanner failed", err);
                this.isScanning = false;
            });
        },

        stopSmartScanner() {
            if (this.html5QrCode && this.isScanning) {
                this.html5QrCode.stop().then(() => {
                    this.isScanning = false;
                });
            }
        },

        async addToInventory(type) {
            this.selectedBook.type = type;
            
            // For Virtual books, we MUST have a PDF file, so open the manual modal instead
            if (type === 'Virtual') {
                this.smartCatalogModal = false;
                this.editMode = false;
                this.bookModal = true;
                return;
            }

            // Create a temporary form to submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.books.store") }}';
            form.enctype = 'multipart/form-data'; // Added for completeness, though smart catalog usually only sends text
            
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';
            form.appendChild(csrf);

            Object.keys(this.selectedBook).forEach(key => {
                if (this.selectedBook[key] !== null) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = this.selectedBook[key];
                    form.appendChild(input);
                }
            });

            document.body.appendChild(form);
            form.submit();
        },

        openEdit(book) {
            this.editMode = true;
            this.selectedBook = { ...book };
            this.bookModal = true;
        },

        triggerDelete(book) {
            this.selectedBook = { ...book };
            this.deleteModal = true;
        },

        matchesSearch(title, author, type) {
            const matchesText = !this.search || 
                title.toLowerCase().includes(this.search.toLowerCase()) || 
                author.toLowerCase().includes(this.search.toLowerCase());
            
            const matchesType = this.typeFilter === 'ALL' || type === this.typeFilter;
            
            return matchesText && matchesType;
        }
    };
}
</script>
@endpush