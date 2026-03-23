<div x-data="{ 
        show: false, 
        booking: null,
        fineAmount: 0,
        isPardoned: false,
        pardonReason: '',
        url: '',

        open(detail) {
            this.booking = detail.booking;
            this.fineAmount = detail.fineAmount || 0;
            this.url = detail.url;
            this.isPardoned = false;
            this.pardonReason = '';
            this.show = true;
        },

        confirm() {
            window.submitAjax({
                url: this.url,
                data: {
                    fine_amount: this.fineAmount,
                    is_pardoned: this.isPardoned ? 1 : 0,
                    pardon_reason: this.pardonReason
                },
                onSuccess: (res) => {
                    this.show = false;
                    window.dispatchEvent(new CustomEvent('return-success', { detail: { bookingId: this.booking.id } }));
                }
            });
        },

        cancel() {
            this.show = false;
        }
     }"
     x-on:open-return-modal.window="open($event.detail)"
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
         class="fixed inset-0 z-[9998] bg-charcoal/40 backdrop-blur-md transition-opacity"></div>

    <!-- Modal Container -->
    <div class="fixed inset-0 z-9999 overflow-y-auto">
        <div class="flex min-h-full items-end justify-center p-6 text-center sm:items-center sm:p-0">
            <div x-show="show"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-90"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-8 sm:translate-y-0 sm:scale-90"
                 @click.away="cancel()"
                 class="relative transform overflow-hidden rounded-[2.5rem] bg-theme-surface p-10 text-left shadow-2xl border border-theme-border/50 transition-all sm:my-8 sm:w-full sm:max-w-lg">
                
                <div class="sm:flex sm:items-start gap-8">
                    <div class="bg-amber/10 text-amber-600 border border-amber/20 mx-auto flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl sm:mx-0 shadow-sm">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    
                    <div class="mt-4 text-center sm:mt-0 sm:text-left w-full">
                        <h3 class="font-display text-3xl font-bold text-theme-text-primary leading-tight tracking-tight">Confirm Asset Return</h3>
                        <div class="mt-4 space-y-6">
                            <p class="text-sm font-medium text-theme-text-muted leading-relaxed">
                                Please confirm the return for <span class="text-theme-text-primary font-bold" x-text="booking?.bookable?.title"></span> borrowed by <span class="text-theme-text-primary font-bold" x-text="booking?.user?.name"></span>.
                            </p>

                            <!-- Fine Input -->
                            <div class="flex flex-col gap-2" x-show="!isPardoned">
                                <label class="text-xs font-bold text-theme-text-muted uppercase tracking-widest">Fine Amount (NPR)</label>
                                <input type="number" x-model="fineAmount" 
                                       class="w-full bg-theme-bg border border-theme-border rounded-xl px-4 py-3 text-theme-text-primary font-bold focus:ring-amber focus:border-amber transition shadow-sm">
                            </div>

                            <!-- Pardon Checkbox -->
                            <div class="flex items-center gap-3 p-4 bg-theme-bg border border-theme-border rounded-2xl cursor-pointer hover:bg-theme-accent-subtle transition shadow-sm">
                                <input type="checkbox" x-model="isPardoned" id="isPardonedModal"
                                       class="w-5 h-5 rounded-md border-theme-border text-amber focus:ring-amber transition">
                                <label for="isPardonedModal" class="text-sm font-bold text-theme-text-primary cursor-pointer">Pardon this fine</label>
                            </div>

                            <!-- Pardon Reason -->
                            <div class="flex flex-col gap-2" x-show="isPardoned" x-transition>
                                <label class="text-xs font-bold text-theme-text-muted uppercase tracking-widest">Reason for Pardon</label>
                                <textarea x-model="pardonReason" rows="3" placeholder="Enter valid reason for pardon..."
                                          class="w-full bg-theme-bg border border-theme-border rounded-xl px-4 py-3 text-sm text-theme-text-primary focus:ring-amber focus:border-amber transition shadow-sm"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-10 flex flex-col sm:flex-row-reverse gap-4">
                    <button @click="confirm()" 
                            type="button" 
                            class="inline-flex w-full justify-center rounded-full bg-accent-gradient text-white border-[1.5px] border-amber shadow-btn-primary hover:shadow-btn-primary-hover px-10 py-4 text-[10px] font-black uppercase tracking-[0.2em] transition-all hover:-translate-y-1 active:scale-95 sm:w-auto">
                        Confirm Return
                    </button>
                    
                    <button @click="cancel()" 
                            type="button" 
                            class="inline-flex w-full justify-center rounded-full bg-theme-bg px-10 py-4 text-[10px] font-black uppercase tracking-[0.2em] text-theme-text-muted border border-theme-border hover:bg-gray-50 transition-all hover:-translate-y-1 active:scale-95 sm:w-auto">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
