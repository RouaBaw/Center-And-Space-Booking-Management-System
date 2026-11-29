<form
    method="POST"
    action="{{ route('password.update') }}"
    class="space-y-5"
>

    @csrf
    @method('PUT')


    {{-- Current Password --}}
    <div>

        <label
            for="update_password_current_password"
            class="block text-sm font-medium text-[#0B2F46] mb-1.5"
        >
            Current Password
        </label>

        <input
            id="update_password_current_password"
            name="current_password"
            type="password"
            autocomplete="current-password"
            class="w-full
                   rounded-xl
                   border-gray-200
                   text-gray-700
                   focus:border-[#0A8F94]
                   focus:ring-[#0A8F94]"
        >

        <x-input-error
            :messages="$errors->updatePassword->get('current_password')"
            class="mt-2"
        />

    </div>


    {{-- New Password --}}
    <div>

        <label
            for="update_password_password"
            class="block text-sm font-medium text-[#0B2F46] mb-1.5"
        >
            New Password
        </label>

        <input
            id="update_password_password"
            name="password"
            type="password"
            autocomplete="new-password"
            class="w-full
                   rounded-xl
                   border-gray-200
                   text-gray-700
                   focus:border-[#0A8F94]
                   focus:ring-[#0A8F94]"
        >

        <x-input-error
            :messages="$errors->updatePassword->get('password')"
            class="mt-2"
        />

    </div>


    {{-- Confirm Password --}}
    <div>

        <label
            for="update_password_password_confirmation"
            class="block text-sm font-medium text-[#0B2F46] mb-1.5"
        >
            Confirm Password
        </label>

        <input
            id="update_password_password_confirmation"
            name="password_confirmation"
            type="password"
            autocomplete="new-password"
            class="w-full
                   rounded-xl
                   border-gray-200
                   text-gray-700
                   focus:border-[#0A8F94]
                   focus:ring-[#0A8F94]"
        >

        <x-input-error
            :messages="$errors->updatePassword->get('password_confirmation')"
            class="mt-2"
        />

    </div>


    {{-- Actions --}}
    <div class="flex items-center justify-end gap-4 pt-3">

        {{-- Success Message --}}
        @if (session('status') === 'password-updated')

            <span
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 3000)"
                x-transition
                class="text-sm font-medium text-[#0A8F94]"
            >
                Password updated successfully.
            </span>

        @endif


        {{-- Update Button --}}
        <button
            type="submit"
            class="px-6 py-2.5
                   bg-[#0A8F94]
                   hover:bg-[#0B2F46]
                   text-white
                   rounded-xl
                   font-medium
                   shadow-sm
                   transition duration-200"
        >
            Update Password
        </button>

    </div>

</form>
