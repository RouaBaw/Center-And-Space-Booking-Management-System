<x-app-layout>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-8">

                <div>

                    <h1 class="text-3xl font-bold text-[#0B2F46]">
                        Centers
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage all centers in SpaceFlow
                    </p>

                </div>

                <a
                    href="{{ route('center.create') }}"
                    class="bg-[#0A8F94]
                           hover:bg-[#0B2F46]
                           text-white
                           px-5 py-2.5
                           rounded-xl
                           font-medium
                           shadow-sm
                           transition"
                >
                    + Add Center
                </a>

            </div>


            <x-success-message />


            @if ($centers->isEmpty())

                <div class="bg-white
                            border border-gray-100
                            rounded-2xl
                            shadow-sm
                            py-20
                            text-center">

                    <h2 class="text-xl font-semibold text-[#0B2F46]">
                        No Centers Found
                    </h2>

                    <p class="text-gray-500 text-sm mt-2">
                        Start by adding your first center.
                    </p>

                </div>

            @else

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                    @foreach ($centers as $center)

                        <div class="bg-white
                                    rounded-2xl
                                    border border-gray-100
                                    shadow-sm
                                    hover:shadow-md
                                    hover:-translate-y-1
                                    transition-all duration-300
                                    overflow-hidden">


                            {{-- Image --}}
                            <div class="relative">

                                @if ($center->image)

                                    <img
                                        src="{{ asset('storage/' . $center->image) }}"
                                        alt="{{ $center->name }}"
                                        class="w-full h-52 object-cover"
                                    >

                                @else

                                    <div class="w-full h-52
                                                bg-[#F7FAFC]
                                                flex items-center justify-center">

                                        <span class="text-sm text-gray-400">
                                            No Image
                                        </span>

                                    </div>

                                @endif


                                {{-- Status --}}
                                <div class="absolute top-4 right-4">

                                    @if ($center->status === 'active')

                                        <span class="px-3 py-1
                                                     text-xs font-semibold
                                                     bg-green-100
                                                     text-green-700
                                                     rounded-full">
                                            Active
                                        </span>

                                    @else

                                        <span class="px-3 py-1
                                                     text-xs font-semibold
                                                     bg-red-100
                                                     text-red-700
                                                     rounded-full">
                                            Inactive
                                        </span>

                                    @endif

                                </div>

                            </div>


                            {{-- Information --}}
                            <div class="p-6">

                                <div class="mb-4">

                                    <h2 class="text-xl font-bold text-[#0B2F46]">
                                        {{ $center->name }}
                                    </h2>

                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ $center->city }}, {{ $center->country }}
                                    </p>

                                </div>


                                <p class="text-sm
                                          text-gray-600
                                          leading-6
                                          mb-5">

                                    {{ \Illuminate\Support\Str::limit($center->description, 120) }}

                                </p>


                                <div class="space-y-3 text-sm">

                                    <div class="flex gap-2">

                                        <span class="font-semibold text-[#0B2F46]">
                                            Address:
                                        </span>

                                        <span class="text-gray-500">
                                            {{ $center->address }}
                                        </span>

                                    </div>


                                    <div class="flex gap-2">

                                        <span class="font-semibold text-[#0B2F46]">
                                            Contact:
                                        </span>

                                        <span class="text-gray-500">
                                            {{ $center->contact_number }}
                                        </span>

                                    </div>

                                </div>


                                {{-- Main Actions --}}
                                <div class="grid grid-cols-2 gap-3 mt-6">

                                    <a
                                        href="https://www.google.com/maps?q={{ $center->latitude }},{{ $center->longitude }}"
                                        target="_blank"
                                        class="text-center
                                               px-4 py-2.5
                                               bg-[#F1F6F8]
                                               text-[#0B2F46]
                                               hover:bg-[#E4EEF2]
                                               rounded-xl
                                               text-sm font-medium
                                               transition"
                                    >
                                        View Location
                                    </a>


                                    <a
                                        href="{{ route('space.index', $center->id) }}"
                                        class="text-center
                                               px-4 py-2.5
                                               bg-[#EAF8F8]
                                               text-[#0A8F94]
                                               hover:bg-[#D6F0F1]
                                               rounded-xl
                                               text-sm font-medium
                                               transition"
                                    >
                                        View Spaces
                                    </a>

                                </div>

                            </div>


                            {{-- Edit / Delete --}}
                            <div class="px-6 py-4
                                        bg-[#FAFCFC]
                                        border-t border-gray-100
                                        flex items-center
                                        justify-between">

                                <a
                                    href="{{ route('center.edit', $center->id) }}"
                                    class="px-4 py-2
                                           bg-[#EAF8F8]
                                           text-[#0A8F94]
                                           hover:bg-[#D6F0F1]
                                           rounded-lg
                                           text-sm font-medium
                                           transition"
                                >
                                    Edit
                                </a>


                                <form
                                    action="{{ route('center.delete', $center->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this center?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="px-4 py-2
                                               bg-red-50
                                               text-red-600
                                               hover:bg-red-100
                                               rounded-lg
                                               text-sm font-medium
                                               transition"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>
    </div>

</x-app-layout>
