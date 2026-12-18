@if (session('status') || session('error'))
    <div
        class="pointer-events-none fixed right-4 top-4 z-50 flex w-[calc(100%-2rem)] max-w-sm flex-col gap-3 sm:right-6 sm:top-6"
        aria-live="polite"
    >
        @if (session('status'))
            <x-ui.toast
                :message="session('status')"
                tone="success"
                floating
                dismissible
                :duration="5000"
            />
        @endif

        @if (session('error'))
            <x-ui.toast
                :message="session('error')"
                tone="danger"
                floating
                dismissible
                :duration="5000"
            />
        @endif
    </div>
@endif
