<div
    id="staff-pwa-install"
    hidden
    class="fixed bottom-4 left-4 right-4 z-[100] mx-auto max-w-md
           rounded-2xl border border-pink-100 bg-white p-4 shadow-xl"
>
    <div class="flex items-center gap-3">
        <img
            src="{{ asset('icons/icon-192.png') }}"
            alt="SoftLocks Staff"
            class="h-12 w-12 rounded-xl"
        >

        <div class="min-w-0 flex-1">
            <p class="font-semibold text-gray-800">
                Install SoftLocks Staff
            </p>

            <p id="staff-pwa-message" class="text-xs text-gray-500">
                Install the staff application for quick access.
            </p>
        </div>

        <button
            type="button"
            id="staff-pwa-install-button"
            hidden
            class="rounded-xl bg-[#E83E78] px-4 py-2 text-sm
                   font-semibold text-white hover:bg-[#D82F70]"
        >
            Install
        </button>

        <button
            type="button"
            id="staff-pwa-close"
            class="rounded-lg px-2 py-1 text-gray-400 hover:bg-pink-50"
            aria-label="Close installation message"
        >
            &times;
        </button>
    </div>
</div>

<script src="{{ asset('staff-pwa.js') }}" defer></script>