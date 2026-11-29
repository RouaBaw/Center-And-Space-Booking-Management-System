<x-app-layout>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white
                        rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-8">

                {{-- Header --}}
                <div class="mb-8">

                    <h1 class="text-3xl font-bold text-[#0B2F46]">
                        Create Employee
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Add a new employee to SpaceFlow
                    </p>

                </div>


                <form
                    action="{{ route('employee.store') }}"
                    method="POST"
                    class="space-y-5"
                >

                    @csrf


                    {{-- Name --}}
                    <div>
                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            class="w-full
                                   rounded-xl
                                   border-gray-200
                                   bg-white
                                   text-gray-700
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

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="w-full
                                   rounded-xl
                                   border-gray-200
                                   bg-white
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Password --}}
                    <div>
                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="w-full
                                   rounded-xl
                                   border-gray-200
                                   bg-white
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('password')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Phone --}}
                    <div>
                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone_number"
                            value="{{ old('phone_number') }}"
                            class="w-full
                                   rounded-xl
                                   border-gray-200
                                   bg-white
                                   text-gray-700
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
                            value="{{ old('address') }}"
                            class="w-full
                                   rounded-xl
                                   border-gray-200
                                   bg-white
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('address')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Job Title --}}
                    <div>
                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Job Title
                        </label>

                        <input
                            type="text"
                            name="job_title"
                            value="{{ old('job_title') }}"
                            class="w-full
                                   rounded-xl
                                   border-gray-200
                                   bg-white
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('job_title')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Hire Date --}}
                    <div>
                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Hire Date
                        </label>

                        <input
                            type="date"
                            name="hire_date"
                            value="{{ old('hire_date') }}"
                            class="w-full
                                   rounded-xl
                                   border-gray-200
                                   bg-white
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('hire_date')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>


                    {{-- Buttons --}}
                    <div class="flex justify-end gap-3 pt-5">

                        <a
                            href="{{ route('employee.index') }}"
                            class="px-5 py-2.5
                                   rounded-xl
                                   border border-gray-200
                                   bg-white
                                   text-gray-600
                                   hover:bg-gray-50
                                   hover:text-[#0B2F46]
                                   transition"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="px-5 py-2.5
                                   rounded-xl
                                   bg-[#0A8F94]
                                   text-white
                                   font-medium
                                   hover:bg-[#0B2F46]
                                   shadow-sm
                                   transition"
                        >
                            Create Employee
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
