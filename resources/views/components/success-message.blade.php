@if (session('success'))

    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 3000)"
        x-transition
        class="mb-6
               flex items-center gap-3
               bg-green-50
               border border-green-200
               text-green-700
               px-5 py-4
               rounded-xl
               shadow-sm"
    >

        <div class="flex items-center justify-center
                    w-9 h-9
                    bg-green-100
                    rounded-full
                    font-bold">
            ✓
        </div>

        <div>
            <p class="font-semibold">
                Success
            </p>

            <p class="text-sm">
                {{ session('success') }}
            </p>
        </div>

    </div>

@endif
