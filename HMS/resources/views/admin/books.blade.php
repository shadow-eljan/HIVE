@extends('layouts.admin')

@section('title', 'Library Inventory - HMS Platform')

@section('content')
<div class="p-8" x-data="{ 
    bookModal: false, 
    deleteModal: false,
    editMode: false,
    search: '',
    selectedBook: { id: null, title: '', author: '', cover_image: '', stock: 1 },
    openCreate() {
        this.editMode = false;
        this.selectedBook = { id: null, title: '', author: '', cover_image: '', stock: 1 };
        this.bookModal = true;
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
    matchesSearch(title, author) {
        if (!this.search) return true;
        const q = this.search.toLowerCase();
        return title.toLowerCase().includes(q) || author.toLowerCase().includes(q);
    }
}">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-end mb-12">
            <div>
                <h1 class="text-4xl font-black text-charcoal tracking-tighter mb-2">Library Inventory</h1>
                <p class="text-gray-500 font-medium italic">Manage book catalog and track high-value physical holdings.</p>
            </div>
            <button @click="openCreate()" class="px-8 py-4 bg-charcoal text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-xl active:scale-95">
                + CATALOG NEW ASSET
            </button>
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
                        <select class="flex-1 md:flex-none px-6 py-4 border-none bg-white rounded-2xl text-[10px] font-black uppercase tracking-widest focus:ring-2 focus:ring-amber shadow-sm">
                            <option>ALL CATEGORIES</option>
                            <option>PROFESSIONAL DEV</option>
                            <option>ENGINEERING</option>
                            <option>DESIGN</option>
                        </select>
                        <select class="flex-1 md:flex-none px-6 py-4 border-none bg-white rounded-2xl text-[10px] font-black uppercase tracking-widest focus:ring-2 focus:ring-amber shadow-sm">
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
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Classification</th>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Inventory Status</th>
                            <th class="px-8 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Life-cycle Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($books as $book)
                        <tr class="hover:bg-jack-grey/30 transition group" x-show="matchesSearch('{{ addslashes($book->title) }}', '{{ addslashes($book->author) }}')" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-14 bg-jack-grey rounded-lg overflow-hidden flex-shrink-0 shadow-sm">
                                        <template x-if="{{ $book->cover_image ? 'true' : 'false' }}">
                                            <img src="{{ $book->cover_image }}" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="{{ !$book->cover_image ? 'true' : 'false' }}">
                                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            </div>
                                        </template>
                                    </div>
                                    <div>
                                        <div class="font-black text-charcoal transition-colors group-hover:text-amber leading-tight">{{ $book->title }}</div>
                                        <div class="text-[10px] font-extrabold text-gray-400 uppercase mt-1">{{ $book->author }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-3 py-1 bg-jack-grey text-gray-500 text-[9px] font-black uppercase rounded-full tracking-tighter">CENTRAL LIBRARY</span>
                            </td>
                            <td class="px-8 py-6">
                                @php
                                    $isAvailable = ($book->stock ?? 0) > 0;
                                @endphp
                                <span class="inline-flex items-center px-4 py-1.5 text-[9px] font-black rounded-full shadow-sm
                                    {{ $isAvailable ? 'bg-green-500 text-white' : 'bg-crimson text-white' }}">
                                    {{ $isAvailable ? 'AVAILABLE' : 'OUT OF STOCK' }}
                                </span>
                                <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-2">{{ $book->stock ?? 1 }}/{{ $book->stock ?? 1 }} COPIES IN SITU</div>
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
                        <tr x-show="search !== '' && !Array.from($el.parentElement.children).some(tr => tr.style.display !== 'none')" x-cloak>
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
                    <form action="{{ route('admin.books.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Asset Title</label>
                            <input type="text" name="title" x-model="selectedBook.title" required
                                   class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Primary Author</label>
                            <input type="text" name="author" x-model="selectedBook.author" required
                                   class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Cover Image URL</label>
                            <input type="url" name="cover_image" x-model="selectedBook.cover_image" placeholder="https://..."
                                   class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Stock Level</label>
                            <input type="number" name="stock" x-model="selectedBook.stock" min="1" required
                                   class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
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
                    <form :action="'/admin/books/' + selectedBook.id" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Asset Title</label>
                            <input type="text" name="title" x-model="selectedBook.title" required
                                   class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Primary Author</label>
                            <input type="text" name="author" x-model="selectedBook.author" required
                                   class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Cover Image URL</label>
                            <input type="url" name="cover_image" x-model="selectedBook.cover_image" placeholder="https://..."
                                   class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-gray-400 mb-2 uppercase tracking-widest">Stock Level</label>
                            <input type="number" name="stock" x-model="selectedBook.stock" min="1" required
                                   class="w-full px-4 py-4 bg-jack-grey border-none rounded-2xl font-black text-charcoal focus:ring-2 focus:ring-amber transition">
                        </div>
                        <div class="pt-6">
                            <button type="submit" class="w-full py-5 bg-charcoal text-white rounded-2xl font-black uppercase tracking-widest hover:bg-amber hover:text-charcoal transition shadow-2xl active:scale-95">
                                Update Inventory
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Deletion Confirmation Modal -->
    <div x-show="deleteModal" 
         class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-charcoal/80 backdrop-blur-md"
         x-cloak
         @click.self="deleteModal = false">
        <div class="bg-white rounded-3xl w-full max-w-sm overflow-hidden shadow-2xl transform transition-all border border-gray-100"
             x-show="deleteModal"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0">
            
            <div class="p-10 text-center">
                <div class="w-20 h-20 bg-red-50 text-crimson rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </div>
                
                <h3 class="text-2xl font-black text-charcoal tracking-tighter mb-2">Confirm Archival</h3>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-8 px-4">
                    Are you certain you want to remove <span class="text-crimson transition-colors" x-text="selectedBook.title"></span> from the inventory?
                </p>

                <div class="flex flex-col gap-3">
                    <form :action="'/admin/books/' + selectedBook.id" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-5 bg-crimson text-white rounded-2xl font-black uppercase tracking-widest hover:bg-red-700 transition shadow-xl active:scale-95">
                            Confirm Deletion
                        </button>
                    </form>
                    <button @click="deleteModal = false" class="w-full py-4 text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] hover:text-charcoal transition">
                        Cancel Request
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection