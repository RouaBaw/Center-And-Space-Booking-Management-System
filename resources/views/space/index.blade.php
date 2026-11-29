<x-app-layout>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-8">

                <div>

                    <h1 class="text-3xl font-bold text-[#0B2F46]">
                        Spaces
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage all spaces in SpaceFlow
                    </p>

                </div>

                <a
                    href="{{ route('space.create', $center->id) }}"
                    class="bg-[#0A8F94]
                           hover:bg-[#0B2F46]
                           text-white
                           px-5 py-2.5
                           rounded-xl
                           font-medium
                           shadow-sm
                           transition"
                >
                    + Add Space
                </a>

            </div>


            <x-success-message />


            @if ($spaces->isEmpty())

                <div class="bg-white
                            border border-gray-100
                            rounded-2xl
                            shadow-sm
                            py-20
                            text-center">

                    <h2 class="text-xl font-semibold text-[#0B2F46]">
                        No Spaces Found
                    </h2>

                    <p class="text-gray-500 text-sm mt-2">
                        Start by adding your first space.
                    </p>

                </div>

            @else

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

                    @foreach ($spaces as $space)

                        <div class="bg-white
                                    rounded-2xl
                                    border border-gray-100
                                    shadow-sm
                                    hover:shadow-md
                                    hover:-translate-y-1
                                    transition-all duration-300
                                    overflow-hidden">


                            {{-- Content --}}
                            <div class="p-6">

                                {{-- Name --}}
                                <h2 class="text-xl font-bold text-[#0B2F46] mb-4">
                                    {{ $space->name }}
                                </h2>


                                {{-- Status + Type --}}
                                <div class="flex flex-wrap gap-2 mb-5">

                                    {{-- Status --}}
                                    @if ($space->status === 'available')

                                        <span class="px-3 py-1
                                                     text-xs font-semibold
                                                     bg-green-100
                                                     text-green-700
                                                     rounded-full">
                                            Available
                                        </span>

                                    @else

                                        <span class="px-3 py-1
                                                     text-xs font-semibold
                                                     bg-red-100
                                                     text-red-700
                                                     rounded-full">
                                            Maintenance
                                        </span>

                                    @endif


                                    {{-- Type --}}
                                    <span class="px-3 py-1
                                                 text-xs font-semibold
                                                 bg-[#EAF8F8]
                                                 text-[#0A7377]
                                                 rounded-full">

                                        @if ($space->type === 'meeting_room')
                                            Meeting Room

                                        @elseif ($space->type === 'office')
                                            Office

                                        @elseif ($space->type === 'hall')
                                            Hall

                                        @elseif ($space->type === 'desk')
                                            Desk
                                        @endif

                                    </span>

                                </div>


                                {{-- Description --}}
                                <p class="text-sm
                                          text-gray-500
                                          leading-6
                                          mb-6">

                                    {{ \Illuminate\Support\Str::limit($space->description, 120) }}

                                </p>


                                {{-- Details --}}
                                <div class="space-y-3">

                                    <div class="flex items-center justify-between
                                                py-3
                                                border-b border-gray-100">

                                        <span class="text-sm text-gray-500">
                                            Maximum Capacity
                                        </span>

                                        <span class="text-sm font-semibold text-[#0B2F46]">
                                            {{ $space->maximum_capacity }}
                                        </span>

                                    </div>


                                    <div class="flex items-center justify-between py-3">

                                        <span class="text-sm text-gray-500">
                                            Hourly Price
                                        </span>

                                        <span class="text-lg font-bold text-[#0A8F94]">
                                            {{ $space->hourly_price }}
                                        </span>

                                    </div>

                                </div>

                            </div>


                            {{-- Actions --}}
                            <div class="px-6 py-4
                                        bg-[#FAFCFC]
                                        border-t border-gray-100
                                        flex items-center
                                        justify-between">

                                {{-- Edit --}}
                                <a
                                    href="{{ route('space.edit', [$center->id, $space->id]) }}"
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


                                {{-- Delete --}}
                                <form
                                    action="{{ route('space.delete', [$center->id, $space->id]) }}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this space?')"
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
