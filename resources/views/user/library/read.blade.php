@extends('layouts.user')

@section('title', 'Read: ' . $book->title . ' - HMS Platform')

@section('content')
<div class="fixed inset-0 z-50 bg-charcoal flex flex-col overflow-hidden" x-data="pdfReader()" x-init="initData()">
    <!-- Reader Header -->
    <div class="h-16 px-6 bg-charcoal border-b border-white/10 flex items-center justify-between relative z-10 shadow-2xl shrink-0">
        <div class="flex items-center gap-4">
            <a href="{{ route('user.books') }}" class="p-2 text-gray-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div class="hidden md:block">
                <h1 class="text-sm font-black text-white tracking-widest uppercase truncate max-w-[300px]">{{ $book->title }}</h1>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight">{{ $book->author }}</p>
            </div>
        </div>

        <!-- Controls -->
        <div class="flex items-center gap-2 md:gap-6">
            <div class="flex items-center bg-white/5 rounded-xl px-4 py-2 border border-white/5">
                <span class="text-gray-400 font-bold text-xs uppercase tracking-widest">Page <span x-text="pageNum" class="text-white"></span> / <span x-text="pageCount"></span></span>
            </div>

            <div class="hidden sm:flex items-center bg-white/5 rounded-xl px-2 py-1 border border-white/5">
                <button @click="zoomOut()" class="p-2 text-gray-400 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
                </button>
                <span class="text-[10px] font-black text-white w-12 text-center" x-text="Math.round(scale * 100) + '%'"></span>
                <button @click="zoomIn()" class="p-2 text-gray-400 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                </button>
            </div>

            <button @click="toggleFullscreen()" class="p-3 bg-amber text-charcoal rounded-xl font-black transition hover:scale-105 active:scale-95 shadow-lg">
                <svg x-show="!isFullscreen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                <svg x-show="isFullscreen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 14h6m0 0v6m0-6l-7 7m17-7h-6m0 0v6m0-6l7 7M4 10h6m0 0V4m0 6l-7-7m17 7h-6m0 0V4m0 6l7-7"></path></svg>
            </button>
        </div>
    </div>

    <!-- Viewer Area -->
    <div class="flex-1 overflow-auto bg-charcoal/50 p-4 md:p-8 flex flex-col items-center custom-scrollbar gap-8 relative" 
         id="viewer-container" 
         @contextmenu.prevent=""
         @keydown.window.ctrl.p.prevent=""
         @keydown.window.meta.p.prevent="">
         
        <!-- Loading Overlay -->
        <div x-show="loading" class="fixed inset-0 bg-charcoal/80 backdrop-blur-sm flex flex-col items-center justify-center z-50">
            <div class="w-12 h-12 border-4 border-amber border-t-transparent rounded-full animate-spin mb-4"></div>
            <p class="text-[10px] font-black text-white uppercase tracking-[0.2em]">Loading Document...</p>
        </div>

        <template x-for="i in pageCount" :key="i">
            <div :id="'page-container-' + i" class="relative shadow-2xl bg-white rounded-sm transition-all duration-300 flex-shrink-0" style="width: min-content;">
                <canvas :id="'pdf-canvas-' + i" class="block mx-auto"></canvas>
            </div>
        </template>
    </div>

    <!-- Mobile Navigation Overlay (Visible on small screens) - Zoom Controls -->
    <div class="md:hidden fixed bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-4 bg-charcoal/90 backdrop-blur-xl border border-white/10 p-2 rounded-2xl shadow-2xl">
        <button @click="zoomOut()" class="p-4 text-white hover:text-amber transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
        </button>
        <span class="text-xs font-black text-white w-12 text-center" x-text="Math.round(scale * 100) + '%'"></span>
        <button @click="zoomIn()" class="p-4 text-white hover:text-amber transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
        </button>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 8px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }
    canvas { display: block; margin: 0 auto; }
</style>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
<script>
    const pdfjsLib = window['pdfjs-dist/build/pdf'];
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';

    let _pdfDoc = null;

    function pdfReader() {
        return {
            pageNum: {{ $progress->last_page ?? 1 }},
            scale: 0.75, // Default scale set to 75%
            pageCount: 0,
            loading: true,
            isFullscreen: false,
            isMobile: window.innerWidth < 768,
            observer: null,

            initData() {
                if (this.isMobile) this.scale = 0.5;

                this.loadDocument();

                window.addEventListener('resize', () => {
                    this.isMobile = window.innerWidth < 768;
                });

                // IntersectionObserver to track visible page
                this.observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const id = entry.target.id;
                            const num = parseInt(id.replace('page-container-', ''));
                            if (num && num !== this.pageNum) {
                                this.pageNum = num;
                                this.saveProgress();
                            }
                        }
                    });
                }, { threshold: 0.5 });
            },

            async loadDocument() {
                try {
                    const loadingTask = pdfjsLib.getDocument('{{ route("user.library.pdf", $book) }}');
                    _pdfDoc = await loadingTask.promise;
                    this.pageCount = _pdfDoc.numPages;
                    
                    this.$nextTick(() => {
                        this.renderAllPages();
                    });
                } catch (err) {
                    console.error('PDF.js Error:', err);
                    this.loading = false;
                    const errorMsg = err.message || 'Unknown error';
                    alert(`Technical error: ${errorMsg}. Please ensure you are logged in and the document is valid.`);
                }
            },

            async renderAllPages() {
                this.loading = true;
                
                // Allow UI to update with loading screen
                await new Promise(r => setTimeout(r, 50)); 
                
                let renderedValidly = 0;
                for(let i = 1; i <= this.pageCount; i++) {
                    await this.renderPage(i);
                    const container = document.getElementById('page-container-' + i);
                    if (container && this.observer) {
                        this.observer.observe(container);
                        renderedValidly++;
                    }
                }
                
                this.loading = false;
                
                // Scroll to saved progress point
                if(this.pageNum > 1) {
                    this.$nextTick(() => {
                        const target = document.getElementById('page-container-' + this.pageNum);
                        if(target) target.scrollIntoView({ behavior: 'smooth' });
                    });
                }
            },

            async renderPage(num) {
                try {
                    if (!_pdfDoc) return;
                    const page = await _pdfDoc.getPage(num);
                    const canvas = document.getElementById('pdf-canvas-' + num);
                    if (!canvas) return;
                    
                    const ctx = canvas.getContext('2d');
                    const outputScale = window.devicePixelRatio || 1;
                    const viewport = page.getViewport({ scale: this.scale });
                    
                    canvas.height = Math.floor(viewport.height * outputScale);
                    canvas.width = Math.floor(viewport.width * outputScale);
                    canvas.style.width = Math.floor(viewport.width) + "px";
                    canvas.style.height = Math.floor(viewport.height) + "px";

                    const transform = outputScale !== 1
                        ? [outputScale, 0, 0, outputScale, 0, 0]
                        : null;

                    const renderContext = {
                        canvasContext: ctx,
                        viewport: viewport,
                        transform: transform
                    };

                    await page.render(renderContext).promise;
                } catch (err) {
                    console.error('Error rendering page:', err);
                }
            },

            zoomIn() {
                if (this.scale >= 2.0) return;
                this.scale += 0.25;
                this.renderAllPages();
            },

            zoomOut() {
                if (this.scale <= 0.5) return;
                this.scale -= 0.25;
                this.renderAllPages();
            },

            async saveProgress() {
                try {
                    await fetch('{{ route("user.library.progress") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            book_id: {{ $book->id }},
                            last_page: this.pageNum
                        })
                    });
                } catch (err) {
                    console.error('Failed to save progress');
                }
            },

            toggleFullscreen() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen();
                    this.isFullscreen = true;
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                        this.isFullscreen = false;
                    }
                }
            }
        }
    }
</script>
@endpush
@endsection
