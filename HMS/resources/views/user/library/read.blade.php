@extends('layouts.user')

@section('title', 'Read: ' . $book->title . ' - HMS Platform')

@section('content')
<div class="fixed inset-0 z-50 bg-charcoal flex flex-col overflow-hidden" x-data="pdfReader()" x-init="initData()">
    <!-- Reader Header -->
    <div class="h-16 px-6 bg-charcoal border-b border-white/10 flex items-center justify-between relative z-10 shadow-2xl">
        <div class="flex items-center gap-4">
            <a href="{{ route('user.library.my-books') }}" class="p-2 text-gray-400 hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div class="hidden md:block">
                <h1 class="text-sm font-black text-white tracking-widest uppercase truncate max-w-[300px]">{{ $book->title }}</h1>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight">{{ $book->author }}</p>
            </div>
        </div>

        <!-- Controls -->
        <div class="flex items-center gap-2 md:gap-6">
            <div class="flex items-center bg-white/5 rounded-xl px-2 py-1 border border-white/5">
                <button @click="prevPage()" :disabled="pageNum <= 1" class="p-2 text-gray-400 hover:text-white disabled:opacity-30 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <div class="flex items-center gap-1 px-2">
                    <input type="number" x-model.number="pageNum" @change="queueRenderPage(pageNum)" 
                           class="w-12 bg-transparent text-center text-white font-black text-xs border-none focus:ring-0 p-0">
                    <span class="text-gray-500 font-bold text-[10px] uppercase">/ <span x-text="pageCount"></span></span>
                </div>
                <button @click="nextPage()" :disabled="pageNum >= pageCount" class="p-2 text-gray-400 hover:text-white disabled:opacity-30 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                </button>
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
    <div class="flex-1 overflow-auto bg-charcoal/50 p-4 md:p-8 flex justify-center custom-scrollbar" 
         id="viewer-container" 
         @contextmenu.prevent=""
         @keydown.window.ctrl.p.prevent=""
         @keydown.window.meta.p.prevent="">
        <div class="relative shadow-2xl bg-white rounded-sm overflow-hidden transition-all duration-300" 
             :style="'transform: scale(' + (isMobile ? scale : 1) + '); transform-origin: top center;'">
            <canvas id="pdf-canvas" class="block"></canvas>
            
            <!-- Loading Overlay -->
            <div x-show="loading" class="absolute inset-0 bg-charcoal flex flex-col items-center justify-center z-20">
                <div class="w-12 h-12 border-4 border-amber border-t-transparent rounded-full animate-spin mb-4"></div>
                <p class="text-[10px] font-black text-white uppercase tracking-[0.2em]">Acquiring Content...</p>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Overlay (Visible on small screens) -->
    <div class="md:hidden fixed bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-4 bg-charcoal/90 backdrop-blur-xl border border-white/10 p-2 rounded-2xl shadow-2xl">
        <button @click="prevPage()" :disabled="pageNum <= 1" class="p-4 text-white hover:text-amber disabled:opacity-20 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
        </button>
        <div class="w-px h-6 bg-white/10"></div>
        <button @click="nextPage()" :disabled="pageNum >= pageCount" class="p-4 text-white hover:text-amber disabled:opacity-20 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
        </button>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 8px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }
    canvas { max-width: 100%; height: auto !important; }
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
            pageRendering: false,
            pageNumPending: null,
            scale: 1.5,
            canvas: null,
            ctx: null,
            pageCount: 0,
            loading: true,
            isFullscreen: false,
            isMobile: window.innerWidth < 768,

            initData() {
                if (this.isMobile) this.scale = 1.0;

                this.loadDocument();

                window.addEventListener('resize', () => {
                    this.isMobile = window.innerWidth < 768;
                });
            },

            async loadDocument() {
                try {
                    const loadingTask = pdfjsLib.getDocument('{{ route('user.library.pdf', $book) }}');
                    _pdfDoc = await loadingTask.promise;
                    this.pageCount = _pdfDoc.numPages;
                    this.renderPage(this.pageNum);
                } catch (err) {
                    console.error('PDF.js Error:', err);
                    this.loading = false;
                    const errorMsg = err.message || 'Unknown error';
                    alert(`Technical error: ${errorMsg}. Please ensure you are logged in and the document is valid.`);
                }
            },

            async renderPage(num) {
                this.pageRendering = true;
                this.loading = true;

                try {
                    if (!_pdfDoc) return;
                    const page = await _pdfDoc.getPage(num);
                    const canvas = document.getElementById('pdf-canvas');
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
                    this.pageRendering = false;
                    this.loading = false;

                    if (this.pageNumPending !== null) {
                        this.renderPage(this.pageNumPending);
                        this.pageNumPending = null;
                    }

                    this.saveProgress();
                } catch (err) {
                    console.error('Error rendering page:', err);
                    this.loading = false;
                    alert(`Rendering error: ${err.message}. Please refresh or try another browser.`);
                }
            },

            queueRenderPage(num) {
                if (num < 1 || num > this.pageCount) return;
                this.pageNum = num;
                
                if (this.pageRendering) {
                    this.pageNumPending = num;
                } else {
                    this.renderPage(num);
                }
            },

            prevPage() {
                if (this.pageNum <= 1) return;
                this.queueRenderPage(this.pageNum - 1);
            },

            nextPage() {
                if (this.pageNum >= this.pageCount) return;
                this.queueRenderPage(this.pageNum + 1);
            },

            zoomIn() {
                this.scale += 0.25;
                this.renderPage(this.pageNum);
            },

            zoomOut() {
                if (this.scale <= 0.5) return;
                this.scale -= 0.25;
                this.renderPage(this.pageNum);
            },

            async saveProgress() {
                try {
                    await fetch('{{ route('user.library.progress') }}', {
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
