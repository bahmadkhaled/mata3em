<div
    x-data="{
        show: false,
        message: '',
        type: 'success',
        timeout: null,
        showToast(detail) {
            this.message = detail.message ?? '';
            this.type = detail.type ?? 'success';
            this.show = true;
            clearTimeout(this.timeout);
            this.timeout = setTimeout(() => this.show = false, 3000);
        }
    }"
    @toast.window="showToast($event.detail)"
    class="pointer-events-none fixed bottom-4 end-4 z-50 flex flex-col gap-2"
>
    <div
        x-show="show"
        x-transition
        x-cloak
        class="pointer-events-auto min-w-[240px] max-w-sm rounded-lg px-4 py-3 text-sm font-medium text-white shadow-lg"
        :class="{
            'bg-green-600': type === 'success',
            'bg-red-600': type === 'error',
            'bg-blue-600': type === 'info',
        }"
        x-text="message"
    ></div>
</div>

