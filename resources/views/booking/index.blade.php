<x-app-layout>

    <div class="min-h-screen bg-[#F7FAFC]">

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-6">

                <h1 class="text-2xl font-bold text-[#0B2F46]">
                    Booking Management
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Review and manage customer booking requests.
                </p>

            </div>


            {{-- Tabs --}}
            <div class="mb-6 rounded-2xl border border-gray-100
                        bg-white p-2 shadow-sm">

                <div class="grid grid-cols-2 gap-2 md:grid-cols-4">

                    {{-- Pending --}}
                    <a href="{{ route('booking.index', ['status' => 'pending']) }}"
                       class="rounded-xl px-4 py-3 text-center text-sm font-semibold
                       transition
                       {{ $status === 'pending'
                            ? 'bg-[#0A8F94] text-white shadow-sm'
                            : 'text-gray-500 hover:bg-[#EAF8F8] hover:text-[#0A8F94]' }}">

                        Pending

                    </a>


                    {{-- Confirmed --}}
                    <a href="{{ route('booking.index', ['status' => 'confirmed']) }}"
                       class="rounded-xl px-4 py-3 text-center text-sm font-semibold
                       transition
                       {{ $status === 'confirmed'
                            ? 'bg-[#0A8F94] text-white shadow-sm'
                            : 'text-gray-500 hover:bg-[#EAF8F8] hover:text-[#0A8F94]' }}">

                        Confirmed

                    </a>


                    {{-- Rejected --}}
                    <a href="{{ route('booking.index', ['status' => 'rejected']) }}"
                       class="rounded-xl px-4 py-3 text-center text-sm font-semibold
                       transition
                       {{ $status === 'rejected'
                            ? 'bg-[#0A8F94] text-white shadow-sm'
                            : 'text-gray-500 hover:bg-[#EAF8F8] hover:text-[#0A8F94]' }}">

                        Rejected

                    </a>


                    {{-- Cancelled --}}
                    <a href="{{ route('booking.index', ['status' => 'cancelled']) }}"
                       class="rounded-xl px-4 py-3 text-center text-sm font-semibold
                       transition
                       {{ $status === 'cancelled'
                            ? 'bg-[#0A8F94] text-white shadow-sm'
                            : 'text-gray-500 hover:bg-[#EAF8F8] hover:text-[#0A8F94]' }}">

                        Cancelled

                    </a>

                </div>

            </div>


            {{-- Bookings --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100
                        bg-white shadow-sm">

                @forelse ($bookings as $booking)

                    <div class="border-b border-gray-100 p-6 last:border-0">

                        <div class="flex flex-col gap-5
                                    lg:flex-row lg:items-center lg:justify-between">


                            {{-- Booking Info --}}
                            <div class="grid flex-1 grid-cols-1 gap-4
                                        sm:grid-cols-2 lg:grid-cols-4">

                                {{-- Customer --}}
                                <div>
                                    <p class="text-xs font-medium uppercase
                                              tracking-wide text-gray-400">
                                        Customer
                                    </p>

                                    <p class="mt-1 font-semibold text-[#0B2F46]">
                                        {{ $booking->customer->user->name }}
                                    </p>
                                </div>


                                {{-- Center / Space --}}
                                <div>
                                    <p class="text-xs font-medium uppercase
                                              tracking-wide text-gray-400">
                                        Space
                                    </p>

                                    <p class="mt-1 font-semibold text-[#0B2F46]">
                                        {{ $booking->space->name }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $booking->space->center->name }}
                                    </p>
                                </div>


                                {{-- Date --}}
                                <div>
                                    <p class="text-xs font-medium uppercase
                                              tracking-wide text-gray-400">
                                        Date & Time
                                    </p>

                                    <p class="mt-1 font-semibold text-[#0B2F46]">
                                        {{ $booking->booking_date }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $booking->start_time }}
                                        -
                                        {{ $booking->end_time }}
                                    </p>
                                </div>


                                {{-- Price --}}
                                <div>
                                    <p class="text-xs font-medium uppercase
                                              tracking-wide text-gray-400">
                                        Total Price
                                    </p>

                                    <p class="mt-1 text-lg font-bold text-[#0A8F94]">
                                        {{ number_format($booking->total_price, 2) }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $booking->number_of_people }}
                                        people
                                    </p>
                                </div>

                            </div>


                            {{-- Actions --}}
                            <div class="flex items-center gap-2">

                                {{-- Pending only --}}
                                @if ($status === 'pending')

                                    <form method="POST"
                                          action="{{ route('booking.accept', $booking->id) }}">

                                        @csrf

                                        <button type="submit"
                                                onclick="return confirm('Accept this booking?')"
                                                class="rounded-xl bg-[#0A8F94]
                                                       px-4 py-2.5 text-sm font-semibold
                                                       text-white transition
                                                       hover:bg-[#0B2F46]">

                                            Accept

                                        </button>

                                    </form>


                                    <form method="POST"
                                          action="{{ route('booking.reject', $booking->id) }}">

                                        @csrf

                                        <button type="submit"
                                                onclick="return confirm('Reject this booking?')"
                                                class="rounded-xl bg-red-50
                                                       px-4 py-2.5 text-sm font-semibold
                                                       text-red-600 transition
                                                       hover:bg-red-100">

                                            Reject

                                        </button>

                                    </form>

                                @endif


                                <a href="{{ route('booking.show_details_booking', $booking->id) }}"
                                   class="rounded-xl border border-gray-200
                                          px-4 py-2.5 text-sm font-semibold
                                          text-gray-600 transition
                                          hover:border-[#0A8F94]
                                          hover:text-[#0A8F94]">

                                    Details

                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="px-6 py-16 text-center">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center
                                    rounded-2xl bg-[#EAF8F8]">

                            <svg class="h-6 w-6 text-[#0A8F94]"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />

                            </svg>

                        </div>

                        <h3 class="mt-4 font-semibold text-[#0B2F46]">
                            No {{ ucfirst($status) }} Bookings
                        </h3>

                        <p class="mt-1 text-sm text-gray-400">
                            There are currently no bookings with this status.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</x-app-layout>
