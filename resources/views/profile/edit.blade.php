<x-app-layout>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">

                <h1 class="text-3xl font-bold text-[#0B2F46]">
                    Profile
                </h1>

                <p class="text-gray-500 mt-1">
                    Manage your personal information
                </p>

            </div>


            {{-- Personal Information --}}
            <div class="bg-white
                        rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-8">

                <div class="mb-7">

                    <h2 class="text-xl font-bold text-[#0B2F46]">
                        Personal Information
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Update your personal account information.
                    </p>

                </div>


                <form
                    action="{{ route('profile.update') }}"
                    method="POST"
                    class="space-y-5"
                >

                    @csrf
                    @method('PATCH')


                    {{-- Name --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('name')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>

{{-- Email --}}
<div>

    <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
        Email
    </label>


    @if ($user->type === 'super_admin')

        <input
            type="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            class="w-full rounded-xl
                   border-gray-200
                   focus:border-[#0A8F94]
                   focus:ring-[#0A8F94]"
        >

        @error('email')
            <p class="mt-1.5 text-sm text-red-600">
                {{ $message }}
            </p>
        @enderror


    @else

            <input
                type="email"
                value="{{ $user->email }}"
                disabled
                class="w-full rounded-xl
                    border-gray-200
                    bg-[#F7FAFC]
                    text-gray-500
                    cursor-not-allowed"
            >

            <p class="mt-1.5 text-xs text-gray-400">
                Email can only be changed by the administrator.
            </p>

        @endif

    </div>


                    {{-- Phone --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone_number"
                            value="{{ old('phone_number', $user->phone_number) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('phone_number')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Address --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Address
                        </label>

                        <input
                            type="text"
                            name="address"
                            value="{{ old('address', $user->address) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('address')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Role --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Role
                        </label>

                        <input
                            type="text"
                            value="{{ ucwords(str_replace('_', ' ', $user->type)) }}"
                            disabled
                            class="w-full rounded-xl
                                   border-gray-200
                                   bg-[#F7FAFC]
                                   text-gray-500
                                   cursor-not-allowed"
                        >

                    </div>


                    {{-- Employee Information --}}
                    @if ($user->type === 'employee' && $user->employee)

                        <div class="mt-7
                                    p-6
                                    rounded-xl
                                    bg-[#F7FAFC]
                                    border border-gray-100">

                            <div class="mb-5">

                                <h2 class="text-lg font-bold text-[#0B2F46]">
                                    Employee Information
                                </h2>

                                <p class="text-sm text-gray-500 mt-1">
                                    Employment information is managed by the administrator.
                                </p>

                            </div>


                            <div class="space-y-5">

                                {{-- Job Title --}}
                                <div>

                                    <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                                        Job Title
                                    </label>

                                    <input
                                        type="text"
                                        value="{{ $user->employee->job_title }}"
                                        disabled
                                        class="w-full rounded-xl
                                               border-gray-200
                                               bg-white
                                               text-gray-500
                                               cursor-not-allowed"
                                    >

                                </div>


                                {{-- Hire Date --}}
                                <div>

                                    <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                                        Hire Date
                                    </label>

                                    <input
                                        type="date"
                                        value="{{ $user->employee->hire_date }}"
                                        disabled
                                        class="w-full rounded-xl
                                               border-gray-200
                                               bg-white
                                               text-gray-500
                                               cursor-not-allowed"
                                    >

                                </div>

                            </div>

                        </div>

                    @endif


                    {{-- Save --}}
                    <div class="flex items-center justify-end gap-4 pt-5">

                        @if (session('status') === 'profile-updated')

                            <span
                                x-data="{ show: true }"
                                x-show="show"
                                x-init="setTimeout(() => show = false, 3000)"
                                x-transition
                                class="text-sm font-medium text-[#0A8F94]"
                            >
                                Profile updated successfully.
                            </span>

                        @endif


                        <button
                            type="submit"
                            class="px-6 py-2.5
                                   bg-[#0A8F94]
                                   hover:bg-[#0B2F46]
                                   text-white
                                   rounded-xl
                                   font-medium
                                   shadow-sm
                                   transition"
                        >
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>


            {{-- Change Password --}}
            <div class="bg-white
                        rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-8
                        mt-6">

                <div class="mb-7">

                    <h2 class="text-xl font-bold text-[#0B2F46]">
                        Change Password
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        Update your account password.
                    </p>

                </div>


                @include('profile.partials.update-password-form')

            </div>

        </div>
    </div>

</x-app-layout>
