<div x-data="{ 
        show: false, 
        title: '', 
        message: '', 
        confirmCallback: null,
        cancelCallback: null,
        confirmText: 'Confirm',
        cancelText: 'Cancel',
        type: 'warning',

        open(options) {
            this.title = options.title || 'Are you sure?';
            this.message = options.message || '';
            this.confirmText = options.confirmText || 'Confirm';
            this.cancelText = options.cancelText || 'Cancel';
            this.confirmCallback = options.onConfirm || null;
            this.cancelCallback = options.onCancel || null;
            this.type = options.type || 'warning';
            this.show = true;
        },

        confirm() {
            if (this.confirmCallback) this.confirmCallback();
            this.show = false;
        },

        cancel() {
            if (this.cancelCallback) this.cancelCallback();
            this.show = false;
        }
     }"
     x-on:confirm.window="open($event.detail)"
     class="relative z-9999"
     x-show="show"
     x-on:keydown.escape.window="cancel()"
     x-cloak>
    
    <!-- Backdrop -->
    <div x-show="show" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-charcoal/40 backdrop-blur-md transition-opacity"></div>

    <!-- Modal Container -->
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-6 text-center sm:items-center sm:p-0">
             <div x-show="show"
                  x-transition:enter="transition ease-out duration-300"
                  x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-90"
                  x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                  x-transition:leave="transition ease-in duration-200"
                  x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                  x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-90"
                  @click.away="cancel()"
                  class="relative transform overflow-hidden rounded-3xl bg-theme-surface p-8 text-left shadow-2xl border border-theme-border transition-all sm:my-8 sm:w-full sm:max-w-md font-sans">
                 
                 <div class="text-center sm:text-left">
                     <h3 class="font-sans text-2xl font-semibold text-theme-text-primary leading-tight tracking-tight mb-4 capira" x-text="title"></h3>
                     <div class="border-b border-dashed border-theme-border/40 mb-6"></div>
                     
                     <div>
                         <p class="text-[0.875rem] px-1 text-theme-text-muted mb-8 leading-relaxed" x-text="message"></p>
                     </div>
                 </div>

                 <div class="flex gap-3">
                     <button @click="cancel()" 
                             type="button" 
                             class="flex-1 py-3 bg-white border border-theme-border rounded-xl font-medium text-[0.88rem] text-theme-text-muted hover:text-theme-text-primary transition-colors"
                             x-text="cancelText"></button>

                     <button @click="confirm()" 
                             type="button" 
                             :class="{
                                 'bg-amber text-white border-amber shadow-btn-primary': type === 'warning',
                                 'bg-crimson text-white border-crimson shadow-lg shadow-crimson/20': type === 'danger'
                             }"
                             class="inline-flex flex-1 justify-center rounded-xl p-3 text-[0.88rem] font-medium transition-all border-none hover:brightness-90"
        x-text="confirmText"></button>
                 </div>
             </div>
            </div>
        </div>
    </div>
</div>
