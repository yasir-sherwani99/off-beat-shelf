<div
    x-data="{
        show: false,
        message: '',
        timeout: null,

        notify(event) {
            this.message = event.detail.message;
            this.show = true;

            clearTimeout(this.timeout);

            this.timeout = setTimeout(() => {
                this.show = false;
            }, 3000);
        }
    }"
    x-on:cart-updated.window="notify($event)"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0 translate-y-4"
    class="fixed bottom-6 right-6 z-[9999]"
    style="display: none;"
>
    <div 
        class="flex items-center gap-3 bg-[#323232] text-white px-5 py-4 rounded-lg shadow-xl min-w-[320px]"
        :class="show ? 'animate__animated animate__fadeInUp' : ''"
    >
        {{-- Success icon --}}
        <div class="flex-shrink-0">
            <svg class="w-6 h-6 text-green-400"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        {{-- Message --}}
        <p class="text-sm font-medium flex-1" x-text="message"></p>

        {{-- Close button --}}
        <button
            type="button"
            @click="show = false"
            class="text-gray-300 hover:text-white"
        >
            <svg class="w-5 h-5"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>