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
                        Edit Center
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Update center information
                    </p>

                </div>


                <form
                    action="{{ route('center.update', $center->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="space-y-5"
                >

                    @csrf
                    @method('PUT')


                    {{-- Name --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $center->name) }}"
                            class="w-full rounded-xl
                                   border-gray-200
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


                    {{-- Description --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Description
                        </label>

                        <textarea
                            name="description"
                            rows="4"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >{{ old('description', $center->description) }}</textarea>

                        @error('description')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Image --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Image
                        </label>

                        @if ($center->image)

                            <div class="mb-4">

                                <img
                                    src="{{ asset('storage/' . $center->image) }}"
                                    alt="{{ $center->name }}"
                                    class="w-44 h-28
                                           object-cover
                                           rounded-xl
                                           border border-gray-100"
                                >

                            </div>

                        @endif


                        <input
                            type="file"
                            name="image"
                            accept="image/*"
                            class="w-full
                                   rounded-xl
                                   border border-gray-200
                                   text-gray-600
                                   file:mr-4
                                   file:py-2
                                   file:px-4
                                   file:rounded-lg
                                   file:border-0
                                   file:bg-[#EAF8F8]
                                   file:text-[#0A8F94]
                                   file:font-medium
                                   hover:file:bg-[#D6F0F1]"
                        >

                        <p class="mt-2 text-xs text-gray-400">
                            Leave empty to keep the current image.
                        </p>

                        @error('image')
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
                            value="{{ old('address', $center->address) }}"
                            class="w-full rounded-xl
                                   border-gray-200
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


                    {{-- City --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            City
                        </label>

                        <input
                            type="text"
                            name="city"
                            value="{{ old('city', $center->city) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('city')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Country --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Country
                        </label>

                        <input
                            type="text"
                            name="country"
                            value="{{ old('country', $center->country) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('country')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Contact Number --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Contact Number
                        </label>

                        <input
                            type="text"
                            name="contact_number"
                            value="{{ old('contact_number', $center->contact_number) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('contact_number')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Latitude --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Latitude
                        </label>

                        <input
                            type="text"
                            name="latitude"
                            value="{{ old('latitude', $center->latitude) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('latitude')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Longitude --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Longitude
                        </label>

                        <input
                            type="text"
                            name="longitude"
                            value="{{ old('longitude', $center->longitude) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('longitude')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Status --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Status
                        </label>

                        <select
                            name="status"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                            <option
                                value="active"
                                {{ old('status', $center->status) === 'active' ? 'selected' : '' }}
                            >
                                Active
                            </option>

                            <option
                                value="inactive"
                                {{ old('status', $center->status) === 'inactive' ? 'selected' : '' }}
                            >
                                Inactive
                            </option>

                        </select>

                        @error('status')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Buttons --}}
                    <div class="flex justify-end gap-3 pt-5">

                        <a
                            href="{{ route('center.index') }}"
                            class="px-5 py-2.5
                                   rounded-xl
                                   border border-gray-200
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
                            Update Center
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
