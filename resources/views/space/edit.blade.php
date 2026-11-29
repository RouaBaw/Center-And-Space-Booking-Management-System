<x-app-layout>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-white
                        rounded-2xl
                        border border-gray-100
                        shadow-sm
                        p-8">

                <div class="mb-8">

                    <h1 class="text-3xl font-bold text-[#0B2F46]">
                        Edit Space
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Update space information
                    </p>

                </div>


                <form
                    action="{{ route('space.update', [$center->id, $space->id]) }}"
                    method="POST"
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
                            value="{{ old('name', $space->name) }}"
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
                        >{{ old('description', $space->description) }}</textarea>

                        @error('description')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Type --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Type
                        </label>

                        <select
                            name="type"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                            <option
                                value="meeting_room"
                                {{ old('type', $space->type) === 'meeting_room' ? 'selected' : '' }}
                            >
                                Meeting Room
                            </option>

                            <option
                                value="office"
                                {{ old('type', $space->type) === 'office' ? 'selected' : '' }}
                            >
                                Office
                            </option>

                            <option
                                value="hall"
                                {{ old('type', $space->type) === 'hall' ? 'selected' : '' }}
                            >
                                Hall
                            </option>

                            <option
                                value="desk"
                                {{ old('type', $space->type) === 'desk' ? 'selected' : '' }}
                            >
                                Desk
                            </option>

                        </select>

                        @error('type')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Maximum Capacity --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Maximum Capacity
                        </label>

                        <input
                            type="number"
                            name="maximum_capacity"
                            value="{{ old('maximum_capacity', $space->maximum_capacity) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('maximum_capacity')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    {{-- Hourly Price --}}
                    <div>

                        <label class="block text-sm font-medium text-[#0B2F46] mb-1.5">
                            Hourly Price
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="hourly_price"
                            value="{{ old('hourly_price', $space->hourly_price) }}"
                            class="w-full rounded-xl
                                   border-gray-200
                                   text-gray-700
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        @error('hourly_price')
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
                                value="available"
                                {{ old('status', $space->status) === 'available' ? 'selected' : '' }}
                            >
                                Available
                            </option>

                            <option
                                value="maintenance"
                                {{ old('status', $space->status) === 'maintenance' ? 'selected' : '' }}
                            >
                                Maintenance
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
                            href="{{ route('space.index', $center->id) }}"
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
                            Update Space
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>
