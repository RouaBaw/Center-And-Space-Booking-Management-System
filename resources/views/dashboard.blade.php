<x-app-layout>

    <div class="min-h-screen bg-[#F7FAFC]">

        <div class="mx-auto max-w-7xl px-4 py-7 sm:px-6 lg:px-8">


            {{-- Header --}}
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#0A8F94]">
                        SpaceFlow
                    </p>

                    <h1 class="mt-1 text-2xl font-bold text-[#0B2F46]">
                        Dashboard
                    </h1>

                    <p class="mt-1 text-sm text-gray-500">
                        Overview of your workspace and booking activity.
                    </p>
                </div>


                <div class="flex items-center gap-3">

                    <div class="text-right">
                        <p class="text-xs text-gray-400">
                            Welcome back
                        </p>

                        <p class="text-sm font-semibold text-[#0B2F46]">
                            {{ auth()->user()->name }}
                        </p>
                    </div>

                    <div class="flex h-10 w-10 items-center justify-center
                                rounded-xl bg-[#EAF8F8]
                                text-sm font-bold text-[#0A8F94]">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                </div>

            </div>


            {{-- Main Statistics --}}
            <div class="grid grid-cols-2 overflow-hidden rounded-2xl
                        border border-gray-100 bg-white shadow-sm
                        lg:grid-cols-4">


                {{-- Centers --}}
                <a href="{{ route('center.index') }}"
                   class="group border-b border-r border-gray-100
                          p-5 transition hover:bg-[#F8FCFC]
                          lg:border-b-0">

                    <div class="flex items-center justify-between">

                        <span class="text-sm font-medium text-gray-500">
                            Centers
                        </span>

                        <div class="flex h-9 w-9 items-center justify-center
                                    rounded-lg bg-[#EAF8F8]">

                            <svg class="h-5 w-5 text-[#0A8F94]"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M3 21h18M5 21V7l7-4 7 4v14M9 9h1m4 0h1M9 13h1m4 0h1" />
                            </svg>

                        </div>

                    </div>

                    <div class="mt-4 flex items-end justify-between">

                        <span class="text-3xl font-bold text-[#0B2F46]">
                            {{ $centersCount }}
                        </span>

                        <span class="text-xs font-medium text-[#0A8F94]
                                     opacity-0 transition group-hover:opacity-100">
                            View →
                        </span>

                    </div>

                </a>


                {{-- Spaces --}}
                <a href="{{ route('center.index') }}"
                   class="group border-b border-gray-100
                          p-5 transition hover:bg-[#F8FCFC]
                          lg:border-b-0 lg:border-r">

                    <div class="flex items-center justify-between">

                        <span class="text-sm font-medium text-gray-500">
                            Spaces
                        </span>

                        <div class="flex h-9 w-9 items-center justify-center
                                    rounded-lg bg-[#EAF8F8]">

                            <svg class="h-5 w-5 text-[#0A8F94]"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M4 6h16v12H4zM8 6V4h8v2" />
                            </svg>

                        </div>

                    </div>

                    <div class="mt-4 flex items-end justify-between">

                        <span class="text-3xl font-bold text-[#0B2F46]">
                            {{ $spacesCount }}
                        </span>

                        <span class="text-xs font-medium text-[#0A8F94]
                                     opacity-0 transition group-hover:opacity-100">
                            View →
                        </span>

                    </div>

                </a>


                {{-- Employees --}}
                @if(auth()->user()->type === 'super_admin')

                    <a href="{{ route('employee.index') }}"
                       class="group border-r border-gray-100
                              p-5 transition hover:bg-[#F8FCFC]">

                        <div class="flex items-center justify-between">

                            <span class="text-sm font-medium text-gray-500">
                                Employees
                            </span>

                            <div class="flex h-9 w-9 items-center justify-center
                                        rounded-lg bg-[#EDF4F8]">

                                <svg class="h-5 w-5 text-[#123F5F]"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z" />
                                </svg>

                            </div>

                        </div>

                        <div class="mt-4 flex items-end justify-between">

                            <span class="text-3xl font-bold text-[#0B2F46]">
                                {{ $employeesCount }}
                            </span>

                            <span class="text-xs font-medium text-[#0A8F94]
                                         opacity-0 transition group-hover:opacity-100">
                                View →
                            </span>

                        </div>

                    </a>

                @else

                    <div class="border-r border-gray-100 p-5">

                        <div class="flex items-center justify-between">

                            <span class="text-sm font-medium text-gray-500">
                                Employees
                            </span>

                            <div class="flex h-9 w-9 items-center justify-center
                                        rounded-lg bg-[#EDF4F8]">

                                <svg class="h-5 w-5 text-[#123F5F]"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="1.8"
                                          d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8z" />
                                </svg>

                            </div>

                        </div>

                        <div class="mt-4">

                            <span class="text-3xl font-bold text-[#0B2F46]">
                                {{ $employeesCount }}
                            </span>

                        </div>

                    </div>

                @endif


                {{-- Customers --}}
                <div class="p-5">

                    <div class="flex items-center justify-between">

                        <span class="text-sm font-medium text-gray-500">
                            Customers
                        </span>

                        <div class="flex h-9 w-9 items-center justify-center
                                    rounded-lg bg-[#EAF8F8]">

                            <svg class="h-5 w-5 text-[#0A8F94]"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 9a7 7 0 0114 0" />
                            </svg>

                        </div>

                    </div>

                    <div class="mt-4">

                        <span class="text-3xl font-bold text-[#0B2F46]">
                            {{ $customersCount }}
                        </span>

                    </div>

                </div>

            </div>


            {{-- Booking Overview --}}
            <div class="mt-6 overflow-hidden rounded-2xl
                        border border-gray-100 bg-white shadow-sm">

                <div class="flex items-center justify-between
                            border-b border-gray-100 px-6 py-5">

                    <div>

                        <h2 class="text-base font-bold text-[#0B2F46]">
                            Booking Overview
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Current booking distribution
                        </p>

                    </div>


                    <div class="rounded-xl bg-[#0B2F46]
                                px-4 py-2 text-white">

                        <span class="text-xs text-white/60">
                            Total
                        </span>

                        <span class="ml-2 text-lg font-bold">
                            {{ $bookingsCount }}
                        </span>

                    </div>

                </div>


                <div class="grid grid-cols-2 md:grid-cols-4">


                    {{-- Pending --}}
                    <a href="{{ route('booking.index', ['status' => 'pending']) }}"
                       class="group border-b border-r border-gray-100
                              px-6 py-5 transition hover:bg-[#FFFDF6]
                              md:border-b-0">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Pending
                                </p>

                                <p class="mt-2 text-3xl font-bold text-[#0B2F46]">
                                    {{ $pendingBookingsCount }}
                                </p>

                            </div>

                            <div class="flex h-10 w-10 items-center justify-center
                                        rounded-xl bg-amber-50">

                                <span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span>

                            </div>

                        </div>

                        <p class="mt-3 text-xs text-gray-400">
                            Waiting for review
                        </p>

                    </a>


                    {{-- Confirmed --}}
                    <a href="{{ route('booking.index', ['status' => 'confirmed']) }}"
                       class="group border-b border-gray-100
                              px-6 py-5 transition hover:bg-emerald-50/30
                              md:border-b-0 md:border-r">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Confirmed
                                </p>

                                <p class="mt-2 text-3xl font-bold text-[#0B2F46]">
                                    {{ $confirmedBookingsCount }}
                                </p>

                            </div>

                            <div class="flex h-10 w-10 items-center justify-center
                                        rounded-xl bg-emerald-50">

                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>

                            </div>

                        </div>

                        <p class="mt-3 text-xs text-gray-400">
                            Approved bookings
                        </p>

                    </a>


                    {{-- Cancelled --}}
                    <a href="{{ route('booking.index', ['status' => 'cancelled']) }}"
                       class="group border-r border-gray-100
                              px-6 py-5 transition hover:bg-gray-50">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Cancelled
                                </p>

                                <p class="mt-2 text-3xl font-bold text-[#0B2F46]">
                                    {{ $cancelledBookingsCount }}
                                </p>

                            </div>

                            <div class="flex h-10 w-10 items-center justify-center
                                        rounded-xl bg-gray-100">

                                <span class="h-2.5 w-2.5 rounded-full bg-gray-400"></span>

                            </div>

                        </div>

                        <p class="mt-3 text-xs text-gray-400">
                            Cancelled bookings
                        </p>

                    </a>


                    {{-- Rejected --}}
                    <a href="{{ route('booking.index', ['status' => 'rejected']) }}"
                       class="group px-6 py-5 transition hover:bg-red-50/30">

                        <div class="flex items-center justify-between">

                            <div>

                                <p class="text-sm font-medium text-gray-500">
                                    Rejected
                                </p>

                                <p class="mt-2 text-3xl font-bold text-[#0B2F46]">
                                    {{ $rejectedBookingsCount }}
                                </p>

                            </div>

                            <div class="flex h-10 w-10 items-center justify-center
                                        rounded-xl bg-red-50">

                                <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>

                            </div>

                        </div>

                        <p class="mt-3 text-xs text-gray-400">
                            Rejected requests
                        </p>

                    </a>

                </div>

            </div>


            {{-- Bottom Section --}}
            <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-3">


                {{-- Spaces by Center --}}
                <div class="overflow-hidden rounded-2xl
                            border border-gray-100 bg-white shadow-sm
                            lg:col-span-2">

                    <div class="flex items-center justify-between
                                border-b border-gray-100 px-6 py-5">

                        <div>

                            <h2 class="text-base font-bold text-[#0B2F46]">
                                Spaces by Center
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Space distribution across your centers
                            </p>

                        </div>

                        <a href="{{ route('center.index') }}"
                           class="text-sm font-semibold text-[#0A8F94]
                                  transition hover:text-[#0B2F46]">
                            View All
                        </a>

                    </div>


                    <div>

                        @forelse ($centers as $center)

                            <div class="flex items-center justify-between
                                        border-b border-gray-100
                                        px-6 py-4 last:border-0
                                        transition hover:bg-[#F9FCFC]">

                                <div class="flex items-center gap-4">

                                    <div class="flex h-10 w-10 items-center justify-center
                                                rounded-xl bg-[#EAF8F8]">

                                        <svg class="h-5 w-5 text-[#0A8F94]"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="1.8"
                                                  d="M3 21h18M5 21V7l7-4 7 4v14" />
                                        </svg>

                                    </div>


                                    <div>

                                        <p class="font-semibold text-[#0B2F46]">
                                            {{ $center->name }}
                                        </p>

                                        <p class="mt-0.5 text-xs text-gray-400">

                                            {{ $center->city }}

                                            @if($center->country)
                                                · {{ $center->country }}
                                            @endif

                                        </p>

                                    </div>

                                </div>


                                <div class="flex items-center gap-4">

                                    <span class="rounded-lg bg-[#EAF8F8]
                                                 px-3 py-1.5
                                                 text-xs font-semibold text-[#0A8F94]">

                                        {{ $center->spaces_count }}

                                        {{ $center->spaces_count == 1 ? 'Space' : 'Spaces' }}

                                    </span>


                                    <a href="{{ route('space.index', ['center_id' => $center->id]) }}"
                                       class="text-sm font-medium text-gray-400
                                              hover:text-[#0A8F94]">

                                        →

                                    </a>

                                </div>

                            </div>

                        @empty

                            <div class="px-6 py-8 text-center">

                                <p class="text-sm text-gray-500">
                                    No centers found.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </div>


                {{-- Quick Actions --}}
                <div class="rounded-2xl border border-gray-100
                            bg-white p-5 shadow-sm">

                    <div>

                        <h2 class="text-base font-bold text-[#0B2F46]">
                            Quick Actions
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Common management tasks
                        </p>

                    </div>


                    <div class="mt-5 space-y-3">


                        {{-- Add Center --}}
                        <a href="{{ route('center.create') }}"
                           class="group flex items-center justify-between
                                  rounded-xl border border-gray-100
                                  px-4 py-3.5
                                  transition
                                  hover:border-[#BDE2E3]
                                  hover:bg-[#F5FBFB]">

                            <div class="flex items-center gap-3">

                                <div class="flex h-8 w-8 items-center justify-center
                                            rounded-lg bg-[#EAF8F8]
                                            text-lg font-medium text-[#0A8F94]">

                                    +

                                </div>

                                <span class="text-sm font-semibold text-[#0B2F46]">
                                    Add Center
                                </span>

                            </div>

                            <span class="text-gray-300 transition
                                         group-hover:translate-x-1
                                         group-hover:text-[#0A8F94]">

                                →

                            </span>

                        </a>


                        {{-- Add Employee --}}
                        @if(auth()->user()->type === 'super_admin')

                            <a href="{{ route('employee.create') }}"
                               class="group flex items-center justify-between
                                      rounded-xl border border-gray-100
                                      px-4 py-3.5
                                      transition
                                      hover:border-[#BDE2E3]
                                      hover:bg-[#F5FBFB]">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-8 w-8 items-center justify-center
                                                rounded-lg bg-[#EAF8F8]
                                                text-lg font-medium text-[#0A8F94]">

                                        +

                                    </div>

                                    <span class="text-sm font-semibold text-[#0B2F46]">
                                        Add Employee
                                    </span>

                                </div>

                                <span class="text-gray-300 transition
                                             group-hover:translate-x-1
                                             group-hover:text-[#0A8F94]">

                                    →

                                </span>

                            </a>

                        @endif


                        {{-- Review Bookings --}}
                        <a href="{{ route('booking.index', ['status' => 'pending']) }}"
                           class="group flex items-center justify-between
                                  rounded-xl border border-gray-100
                                  px-4 py-3.5
                                  transition
                                  hover:border-[#BDE2E3]
                                  hover:bg-[#F5FBFB]">

                            <div class="flex items-center gap-3">

                                <div class="flex h-8 w-8 items-center justify-center
                                            rounded-lg bg-[#EAF8F8]">

                                    <svg class="h-4 w-4 text-[#0A8F94]"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M5 13l4 4L19 7" />
                                    </svg>

                                </div>

                                <div>

                                    <span class="text-sm font-semibold text-[#0B2F46]">
                                        Review Bookings
                                    </span>

                                    @if($pendingBookingsCount > 0)

                                        <p class="mt-0.5 text-xs text-amber-500">

                                            {{ $pendingBookingsCount }}
                                            waiting

                                        </p>

                                    @endif

                                </div>

                            </div>

                            <span class="text-gray-300 transition
                                         group-hover:translate-x-1
                                         group-hover:text-[#0A8F94]">

                                →

                            </span>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
