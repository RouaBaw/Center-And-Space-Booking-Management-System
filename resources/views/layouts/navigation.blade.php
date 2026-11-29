<nav
    x-data="{ open: false }"
    class="bg-white border-b border-gray-100"
>

    {{-- Primary Navigation --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            {{-- Left Side --}}
            <div class="flex">

                {{-- Logo --}}
                <div class="shrink-0 flex items-center">

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center">

                        <x-application-logo
                            class="block h-12 w-auto"
                        />

                    </a>

                </div>


                {{-- Navigation Links --}}
                <div class="hidden sm:flex sm:items-center sm:ms-10 sm:gap-8">


                    {{-- Dashboard --}}
                    <a
                        href="{{ route('dashboard') }}"
                        class="h-16 flex items-center
                               text-sm font-medium
                               border-b-2
                               transition
                               {{ request()->routeIs('dashboard')
                                    ? 'text-[#0A8F94] border-[#0A8F94]'
                                    : 'text-gray-600 border-transparent hover:text-[#0B2F46] hover:border-gray-200'
                               }}"
                    >
                        Dashboard
                    </a>


                    {{-- Employee - Super Admin Only --}}
                    @if (auth()->user()->type === 'super_admin')

                        <a
                            href="{{ route('employee.index') }}"
                            class="h-16 flex items-center
                                   text-sm font-medium
                                   border-b-2
                                   transition
                                   {{ request()->routeIs('employee.*')
                                        ? 'text-[#0A8F94] border-[#0A8F94]'
                                        : 'text-gray-600 border-transparent hover:text-[#0B2F46] hover:border-gray-200'
                                   }}"
                        >
                            Employee
                        </a>

                    @endif


                    {{-- Center - Super Admin + Employee --}}
                    @if (in_array(auth()->user()->type, ['super_admin', 'employee']))

                        <a
                            href="{{ route('center.index') }}"
                            class="h-16 flex items-center
                                   text-sm font-medium
                                   border-b-2
                                   transition
                                   {{ request()->routeIs('center.*')
                                        ? 'text-[#0A8F94] border-[#0A8F94]'
                                        : 'text-gray-600 border-transparent hover:text-[#0B2F46] hover:border-gray-200'
                                   }}"
                        >
                            Center
                        </a>
                        <a
                            href="{{ route('booking.index') }}"
                            class="h-16 flex items-center
                                   text-sm font-medium
                                   border-b-2
                                   transition
                                   {{ request()->routeIs('booking.*')
                                        ? 'text-[#0A8F94] border-[#0A8F94]'
                                        : 'text-gray-600 border-transparent hover:text-[#0B2F46] hover:border-gray-200'
                                   }}"
                        >
                            Booking
                        </a>


                    @endif

                </div>

            </div>

            {{-- Profile + Logout --}}
            <div class="hidden sm:flex sm:items-center sm:gap-3 sm:ms-6">

                {{-- Profile --}}
                <a
                    href="{{ route('profile.edit') }}"
                    class="px-4 py-2
                        text-sm font-medium
                        text-[#0B2F46]
                        hover:text-[#0A8F94]
                        hover:bg-[#F7FAFC]
                        rounded-lg
                        transition"
                >
                    Profile
                </a>


                {{-- Logout --}}
                <form
                    method="POST"
                    action="{{ route('logout') }}"
                    onsubmit="return confirm('Are you sure you want to log out?')"
                >

                    @csrf

                    <button
                        type="submit"
                        class="px-4 py-2
                            text-sm font-medium
                            text-red-600
                            bg-red-50
                            hover:bg-red-100
                            rounded-lg
                            transition"
                    >
                        Log Out
                    </button>

                </form>

            </div>


            {{-- Mobile Hamburger --}}
            <div class="-me-2 flex items-center sm:hidden">

                <button
                    @click="open = ! open"
                    class="inline-flex items-center
                           justify-center
                           p-2
                           rounded-lg
                           text-gray-500
                           hover:text-[#0A8F94]
                           hover:bg-[#F7FAFC]
                           focus:outline-none
                           transition"
                >

                    <svg
                        class="h-6 w-6"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 24 24"
                    >

                        {{-- Open --}}
                        <path
                            :class="{'hidden': open, 'inline-flex': ! open}"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />


                        {{-- Close --}}
                        <path
                            :class="{'hidden': ! open, 'inline-flex': open}"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />

                    </svg>

                </button>

            </div>

        </div>

    </div>


    {{-- Mobile Navigation --}}
    <div
        :class="{'block': open, 'hidden': ! open}"
        class="hidden sm:hidden
               bg-white
               border-t border-gray-100"
    >

        <div class="px-4 pt-3 pb-4 space-y-1">


            {{-- Dashboard --}}
            <a
                href="{{ route('dashboard') }}"
                class="block px-4 py-2.5
                       rounded-lg
                       text-sm font-medium
                       {{ request()->routeIs('dashboard')
                            ? 'bg-[#EAF8F8] text-[#0A8F94]'
                            : 'text-gray-600 hover:bg-[#F7FAFC] hover:text-[#0B2F46]'
                       }}"
            >
                Dashboard
            </a>


            {{-- Employee --}}
            @if (auth()->user()->type === 'super_admin')

                <a
                    href="{{ route('employee.index') }}"
                    class="block px-4 py-2.5
                           rounded-lg
                           text-sm font-medium
                           {{ request()->routeIs('employee.*')
                                ? 'bg-[#EAF8F8] text-[#0A8F94]'
                                : 'text-gray-600 hover:bg-[#F7FAFC] hover:text-[#0B2F46]'
                           }}"
                >
                    Employee
                </a>

            @endif


            {{-- Center --}}
            @if (in_array(auth()->user()->type, ['super_admin', 'employee']))

                <a
                    href="{{ route('center.index') }}"
                    class="block px-4 py-2.5
                           rounded-lg
                           text-sm font-medium
                           {{ request()->routeIs('center.*')
                                ? 'bg-[#EAF8F8] text-[#0A8F94]'
                                : 'text-gray-600 hover:bg-[#F7FAFC] hover:text-[#0B2F46]'
                           }}"
                >
                    Center
                </a>

            @endif

        </div>


        {{-- Mobile User Information --}}
        <div class="pt-4 pb-4
                    border-t border-gray-100">

            <div class="px-4">

                <div class="font-semibold text-base text-[#0B2F46]">
                    {{ Auth::user()->name }}
                </div>

                <div class="text-sm text-gray-500 mt-1">
                    {{ Auth::user()->email }}
                </div>

            </div>


            <div class="mt-3 px-3 space-y-1">

                {{-- Profile --}}
                <a
                    href="{{ route('profile.edit') }}"
                    class="block px-4 py-2.5
                           rounded-lg
                           text-sm text-gray-600
                           hover:bg-[#F7FAFC]
                           hover:text-[#0A8F94]
                           transition"
                >
                    Profile
                </a>


                {{-- Logout --}}
                <form
                    method="POST"
                    action="{{ route('logout') }}"
                >

                    @csrf

                    <button
                        type="submit"
                        class="w-full text-left
                               px-4 py-2.5
                               rounded-lg
                               text-sm text-red-600
                               hover:bg-red-50
                               transition"
                    >
                        Log Out
                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>
