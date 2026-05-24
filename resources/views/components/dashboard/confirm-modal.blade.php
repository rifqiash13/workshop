<div x-data="{
        isOpen: false,
        message: '',
        formToSubmit: null,
        actionEvent: null,
        actionData: null,
        confirmAction(e) {
            this.message = e.detail.message;
            this.formToSubmit = e.detail.form || null;
            this.actionEvent = e.detail.actionEvent || null;
            this.actionData = e.detail.actionData || null;
            this.isOpen = true;
        },
        proceed() {
            if (this.formToSubmit) {
                this.formToSubmit.submit();
            } else if (this.actionEvent) {
                window.dispatchEvent(new CustomEvent(this.actionEvent, { detail: this.actionData }));
            }
            this.isOpen = false;
        },
        cancel() {
            this.isOpen = false;
        }
    }"
    @open-confirm.window="confirmAction($event)"
>
    <template x-teleport="body">
        <div x-show="isOpen" 
             style="display: none;" 
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-0">
            
            {{-- Backdrop --}}
            <div x-show="isOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-black/60 backdrop-blur-sm"
                 @click="cancel()">
            </div>

            {{-- Modal Panel --}}
            <div x-show="isOpen"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-[#111520] border border-zinc-200 dark:border-zinc-800 p-6 sm:p-8 text-left shadow-2xl transition-all w-full max-w-sm sm:max-w-md m-auto">
                
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-50 dark:bg-red-950/30 text-red-600 dark:text-red-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="mt-1">
                        <h3 class="text-base sm:text-lg font-black tracking-tight text-zinc-900 dark:text-white" id="modal-title">
                            Konfirmasi Aksi
                        </h3>
                        <div class="mt-1.5">
                            <p class="text-xs sm:text-sm text-zinc-500 dark:text-zinc-400" x-text="message"></p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-8 flex flex-col sm:flex-row-reverse gap-3">
                    <button type="button" @click="proceed()" class="inline-flex w-full justify-center rounded-xl bg-red-600 px-4 py-3 text-sm font-bold text-white hover:bg-red-500 sm:w-auto transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-zinc-900">
                        Ya, Lanjutkan
                    </button>
                    <button type="button" @click="cancel()" class="inline-flex w-full justify-center rounded-xl bg-white dark:bg-zinc-800 px-4 py-3 text-sm font-bold text-zinc-900 dark:text-white ring-1 ring-inset ring-zinc-300 dark:ring-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-700 sm:w-auto transition-colors focus:outline-none">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
