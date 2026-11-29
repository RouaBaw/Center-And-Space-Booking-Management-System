<x-app-layout>

    <div class="min-h-screen bg-[#F7FAFC]">

        <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">


            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-4
                        sm:flex-row sm:items-center sm:justify-between">

                <div>

                    <p class="text-xs font-semibold uppercase
                              tracking-[0.16em] text-[#0A8F94]">
                        SpaceFlow
                    </p>

                    <h1 class="mt-1 text-2xl font-bold text-[#0B2F46]">
                        Booking Details
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Complete information about this booking.
                    </p>

                </div>


                <a href="{{ url()->previous() }}"
                   class="inline-flex items-center gap-2
                          rounded-xl border border-gray-200
                          bg-white px-4 py-2.5
                          text-sm font-semibold text-gray-600
                          shadow-sm transition
                          hover:border-[#0A8F94]
                          hover:text-[#0A8F94]">

                    ← Back

                </a>

            </div>


            {{-- Main Card --}}
            <div class="overflow-hidden rounded-2xl
                        border border-gray-100
                        bg-white shadow-sm">


                {{-- Booking Header --}}
                <div class="flex flex-col gap-4
                            border-b border-gray-100
                            px-6 py-5
                            sm:flex-row sm:items-center sm:justify-between">

                    <div>

                        <p class="text-sm text-gray-400">
                            Booking
                        </p>

                        <h2 class="mt-1 text-xl font-bold text-[#0B2F46]">
                            #{{ $booking->id }}
                        </h2>

                    </div>


                    {{-- Status --}}
                    <div>

                        @if ($booking->status === 'pending')

                            <span class="inline-flex items-center gap-2
                                         rounded-full bg-amber-50
                                         px-4 py-2
                                         text-sm font-semibold text-amber-600">

                                <span class="h-2 w-2 rounded-full bg-amber-400"></span>

                                Pending

                            </span>

                        @elseif ($booking->status === 'confirmed')

                            <span class="inline-flex items-center gap-2
                                         rounded-full bg-emerald-50
                                         px-4 py-2
                                         text-sm font-semibold text-emerald-600">

                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>

                                Confirmed

                            </span>

                        @elseif ($booking->status === 'rejected')

                            <span class="inline-flex items-center gap-2
                                         rounded-full bg-red-50
                                         px-4 py-2
                                         text-sm font-semibold text-red-600">

                                <span class="h-2 w-2 rounded-full bg-red-500"></span>

                                Rejected

                            </span>

                        @else

                            <span class="inline-flex items-center gap-2
                                         rounded-full bg-gray-100
                                         px-4 py-2
                                         text-sm font-semibold text-gray-600">

                                <span class="h-2 w-2 rounded-full bg-gray-400"></span>

                                Cancelled

                            </span>

                        @endif

                    </div>

                </div>


                <div class="p-6">


                    {{-- Customer --}}
                    <div>

                        <h3 class="text-sm font-bold uppercase
                                   tracking-wide text-[#0A8F94]">
                            Customer Information
                        </h3>


                        <div class="mt-4 grid grid-cols-1 gap-5
                                    rounded-xl bg-[#F8FAFB]
                                    p-5 sm:grid-cols-2 lg:grid-cols-3">

                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Name
                                </p>

                                <p class="mt-1 font-semibold text-[#0B2F46]">
                                    {{ $booking->customer->user->name }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Email
                                </p>

                                <p class="mt-1 text-sm font-medium text-[#0B2F46]">
                                    {{ $booking->customer->user->email }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Phone Number
                                </p>

                                <p class="mt-1 text-sm font-medium text-[#0B2F46]">
                                    {{ $booking->customer->user->phone_number }}
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Space --}}
                    <div class="mt-8">

                        <h3 class="text-sm font-bold uppercase
                                   tracking-wide text-[#0A8F94]">
                            Space Information
                        </h3>


                        <div class="mt-4 grid grid-cols-1 gap-5
                                    rounded-xl bg-[#F8FAFB]
                                    p-5 sm:grid-cols-2 lg:grid-cols-3">

                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Space
                                </p>

                                <p class="mt-1 font-semibold text-[#0B2F46]">
                                    {{ $booking->space->name }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Center
                                </p>

                                <p class="mt-1 font-semibold text-[#0B2F46]">
                                    {{ $booking->space->center->name }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Type
                                </p>

                                <p class="mt-1 font-medium capitalize text-[#0B2F46]">
                                    {{ str_replace('_', ' ', $booking->space->type) }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Hourly Price
                                </p>

                                <p class="mt-1 font-semibold text-[#0A8F94]">
                                    {{ number_format($booking->space->hourly_price, 2) }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Maximum Capacity
                                </p>

                                <p class="mt-1 font-medium text-[#0B2F46]">
                                    {{ $booking->space->maximum_capacity }} people
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Location
                                </p>

                                <p class="mt-1 font-medium text-[#0B2F46]">
                                    {{ $booking->space->center->city }},
                                    {{ $booking->space->center->country }}
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Booking Information --}}
                    <div class="mt-8">

                        <h3 class="text-sm font-bold uppercase
                                   tracking-wide text-[#0A8F94]">
                            Booking Information
                        </h3>


                        <div class="mt-4 grid grid-cols-2 gap-5
                                    rounded-xl bg-[#F8FAFB]
                                    p-5 lg:grid-cols-5">

                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Date
                                </p>

                                <p class="mt-1 font-semibold text-[#0B2F46]">
                                    {{ $booking->booking_date }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Start Time
                                </p>

                                <p class="mt-1 font-semibold text-[#0B2F46]">
                                    {{ $booking->start_time }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    End Time
                                </p>

                                <p class="mt-1 font-semibold text-[#0B2F46]">
                                    {{ $booking->end_time }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    People
                                </p>

                                <p class="mt-1 font-semibold text-[#0B2F46]">
                                    {{ $booking->number_of_people }}
                                </p>

                            </div>


                            <div>

                                <p class="text-xs font-medium uppercase
                                          tracking-wide text-gray-400">
                                    Total Price
                                </p>

                                <p class="mt-1 text-lg font-bold text-[#0A8F94]">
                                    {{ number_format($booking->total_price, 2) }}
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Actions: Pending only --}}
                    @if ($booking->status === 'pending')

                        <div class="mt-8 flex items-center justify-end gap-3
                                    border-t border-gray-100 pt-6">


                            {{-- Reject --}}
                            <form action="{{ route('booking.reject', $booking->id) }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to reject this booking?')"
                                        class="rounded-xl bg-red-50
                                               px-5 py-2.5
                                               text-sm font-semibold text-red-600
                                               transition hover:bg-red-100">

                                    Reject Booking

                                </button>

                            </form>


                            {{-- Accept --}}
                            <form action="{{ route('booking.accept', $booking->id) }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to accept this booking?')"
                                        class="rounded-xl bg-[#0A8F94]
                                               px-5 py-2.5
                                               text-sm font-semibold text-white
                                               transition hover:bg-[#0B2F46]">

                                    Accept Booking

                                </button>

                            </form>

                        </div>

                    @endif


                </div>

            </div>

        </div>

    </div>

</x-app-layout>
