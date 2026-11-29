<x-app-layout>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-7">

                <div>
                    <h1 class="text-3xl font-bold text-[#0B2F46]">
                        Employees
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage all employees in SpaceFlow
                    </p>
                </div>

                <a href="{{ route('employee.create') }}"
                   class="bg-[#0A8F94]
                          hover:bg-[#0B2F46]
                          text-white
                          px-5 py-2.5
                          rounded-xl
                          font-medium
                          shadow-sm
                          transition duration-200">
                    + Add Employee
                </a>

            </div>


            {{-- Success Message --}}
            <x-success-message />


            {{-- Employees Table --}}
            <div class="bg-white
                        border border-gray-100
                        shadow-sm
                        rounded-2xl
                        overflow-hidden">

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-[#F7FAFC] border-b border-gray-100">

                            <tr class="text-sm text-[#0B2F46]">

                                <th class="px-6 py-4 font-semibold">ID</th>

                                <th class="px-6 py-4 font-semibold">Name</th>

                                <th class="px-6 py-4 font-semibold">Email</th>

                                <th class="px-6 py-4 font-semibold">Phone</th>

                                <th class="px-6 py-4 font-semibold">Address</th>

                                <th class="px-6 py-4 font-semibold">Job Title</th>

                                <th class="px-6 py-4 font-semibold">Hire Date</th>

                                <th class="px-6 py-4 font-semibold">Actions</th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-gray-100">

                            @foreach ($employees as $employee)

                                <tr class="hover:bg-[#F8FCFC] transition">

                                    {{-- ID --}}
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $employee->id }}
                                    </td>


                                    {{-- Name --}}
                                    <td class="px-6 py-4">

                                        <span class="font-semibold text-[#0B2F46]">
                                            {{ $employee->user->name }}
                                        </span>

                                    </td>


                                    {{-- Email --}}
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $employee->user->email }}
                                    </td>


                                    {{-- Phone --}}
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $employee->user->phone_number }}
                                    </td>


                                    {{-- Address --}}
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $employee->user->address }}
                                    </td>


                                    {{-- Job Title --}}
                                    <td class="px-6 py-4">

                                        <span class="inline-flex
                                                     px-3 py-1
                                                     text-xs font-medium
                                                     rounded-full
                                                     bg-[#EAF8F8]
                                                     text-[#0A7377]">

                                            {{ $employee->job_title }}

                                        </span>

                                    </td>


                                    {{-- Hire Date --}}
                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $employee->hire_date }}
                                    </td>


                                    {{-- Actions --}}
                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-2">

                                            {{-- Edit --}}
                                            <a href="{{ route('employee.edit', $employee->id) }}"
                                               class="px-3.5 py-2
                                                      text-sm font-medium
                                                      bg-[#EAF8F8]
                                                      text-[#0A8F94]
                                                      hover:bg-[#D6F0F1]
                                                      rounded-lg
                                                      transition">
                                                Edit
                                            </a>


                                            {{-- Delete --}}
                                            <form
                                                action="{{ route('employee.delete', $employee->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this employee?')"
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="px-3.5 py-2
                                                           text-sm font-medium
                                                           bg-red-50
                                                           text-red-600
                                                           hover:bg-red-100
                                                           rounded-lg
                                                           transition"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
