<x-guest-layout>

    <div class="min-h-screen flex">

        {{-- Left Side --}}
        <div class="hidden lg:flex
                    lg:w-1/2
                    relative
                    overflow-hidden
                    bg-gradient-to-br
                    from-[#0B2F46]
                    via-[#123F5F]
                    to-[#0A8F94]
                    items-center
                    justify-center">

            <div class="absolute inset-0 opacity-20">

                <div class="absolute
                            w-96 h-96
                            bg-[#3BBAC3]
                            rounded-full
                            blur-3xl
                            -top-20 -left-20">
                </div>

                <div class="absolute
                            w-80 h-80
                            bg-white
                            rounded-full
                            blur-3xl
                            bottom-0 right-0
                            opacity-20">
                </div>

            </div>


            <div class="relative text-center px-12">

                <img
                    src="{{ asset('images/SpaceFlow.png') }}"
                    alt="SpaceFlow"
                    class="w-72 mx-auto mb-8"
                >

                <h1 class="text-4xl font-bold text-white mb-4">
                    Welcome Back
                </h1>

                <p class="text-white/70 text-lg">
                    Manage centers, spaces and bookings easily with SpaceFlow.
                </p>

            </div>

        </div>


        {{-- Right Side --}}
        <div class="w-full lg:w-1/2
                    flex items-center justify-center
                    bg-[#F7FAFC]">

            <div class="w-full max-w-md px-8">

                {{-- Mobile Logo --}}
                <div class="lg:hidden text-center mb-8">

                    <img
                        src="{{ asset('images/SpaceFlow.png') }}"
                        alt="SpaceFlow"
                        class="w-48 mx-auto"
                    >

                </div>


                <div class="mb-8">

                    <h2 class="text-3xl font-bold text-[#0B2F46]">
                        Sign In
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Enter your account information to continue
                    </p>

                </div>


                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />


                <form method="POST" action="{{ route('login') }}">

                    @csrf


                    {{-- Email --}}
                    <div class="mb-5">

                        <label
                            for="email"
                            class="block text-sm font-medium text-[#0B2F46] mb-2"
                        >
                            Email Address
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="example@email.com"
                            class="w-full
                                   rounded-xl
                                   border-gray-200
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />

                    </div>


                    {{-- Password --}}
                    <div class="mb-5">

                        <label
                            for="password"
                            class="block text-sm font-medium text-[#0B2F46] mb-2"
                        >
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                            class="w-full
                                   rounded-xl
                                   border-gray-200
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />

                    </div>


                    {{-- Remember + Forgot --}}
                    <div class="flex items-center justify-between mb-6">

                        <label class="flex items-center">

                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded
                                       border-gray-300
                                       text-[#0A8F94]
                                       focus:ring-[#0A8F94]"
                            >

                            <span class="ml-2 text-sm text-gray-600">
                                Remember me
                            </span>

                        </label>


                        @if (Route::has('password.request'))

                            <a
                                href="{{ route('password.request') }}"
                                class="text-sm
                                       font-medium
                                       text-[#0A8F94]
                                       hover:text-[#0B2F46]
                                       transition"
                            >
                                Forgot password?
                            </a>

                        @endif

                    </div>


                    {{-- Login --}}
                    <button
                        type="submit"
                        class="w-full
                               bg-[#0A8F94]
                               hover:bg-[#0B2F46]
                               text-white
                               font-semibold
                               py-3
                               rounded-xl
                               shadow-sm
                               transition duration-200"
                    >
                        Log In
                    </button>

                </form>

            </div>

        </div>

    </div>

</x-guest-layout>
