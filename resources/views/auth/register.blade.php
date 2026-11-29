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

            <div class="relative text-center px-12">

                <img
                    src="{{ asset('images/SpaceFlow.png') }}"
                    alt="SpaceFlow"
                    class="w-72 mx-auto mb-8"
                >

                <h1 class="text-4xl font-bold text-white mb-4">
                    Join SpaceFlow
                </h1>

                <p class="text-white/70 text-lg">
                    Create your account and start using SpaceFlow.
                </p>

            </div>

        </div>


        {{-- Right Side --}}
        <div class="w-full lg:w-1/2
                    flex items-center justify-center
                    bg-[#F7FAFC]
                    py-10">

            <div class="w-full max-w-md px-8">

                <div class="lg:hidden text-center mb-8">

                    <img
                        src="{{ asset('images/SpaceFlow.png') }}"
                        alt="SpaceFlow"
                        class="w-48 mx-auto"
                    >

                </div>


                <div class="mb-8">

                    <h2 class="text-3xl font-bold text-[#0B2F46]">
                        Create Account
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Enter your information to create your account
                    </p>

                </div>


                <form method="POST" action="{{ route('register') }}">

                    @csrf


                    {{-- Name --}}
                    <div class="mb-5">

                        <label
                            for="name"
                            class="block text-sm font-medium text-[#0B2F46] mb-2"
                        >
                            Name
                        </label>

                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            autocomplete="name"
                            class="w-full rounded-xl
                                   border-gray-200
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        <x-input-error
                            :messages="$errors->get('name')"
                            class="mt-2"
                        />

                    </div>


                    {{-- Email --}}
                    <div class="mb-5">

                        <label
                            for="email"
                            class="block text-sm font-medium text-[#0B2F46] mb-2"
                        >
                            Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="username"
                            class="w-full rounded-xl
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
                            autocomplete="new-password"
                            class="w-full rounded-xl
                                   border-gray-200
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />

                    </div>


                    {{-- Confirm Password --}}
                    <div class="mb-6">

                        <label
                            for="password_confirmation"
                            class="block text-sm font-medium text-[#0B2F46] mb-2"
                        >
                            Confirm Password
                        </label>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            class="w-full rounded-xl
                                   border-gray-200
                                   focus:border-[#0A8F94]
                                   focus:ring-[#0A8F94]"
                        >

                        <x-input-error
                            :messages="$errors->get('password_confirmation')"
                            class="mt-2"
                        />

                    </div>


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
                               transition"
                    >
                        Register
                    </button>


                    <div class="text-center mt-6">

                        <span class="text-sm text-gray-500">
                            Already registered?
                        </span>

                        <a
                            href="{{ route('login') }}"
                            class="text-sm
                                   font-medium
                                   text-[#0A8F94]
                                   hover:text-[#0B2F46]"
                        >
                            Sign in
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-guest-layout>
