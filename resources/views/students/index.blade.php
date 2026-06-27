<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Student Records</h2>
                <p class="mt-1 text-sm text-slate-600">Manage your student directory with a modern, search-friendly portal.</p>
            </div>
            <a href="{{ route('students.create') }}" class="inline-flex items-center justify-center rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                Add Student
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-100">
                <form method="GET" action="{{ route('students.index') }}" class="flex flex-col gap-3 md:flex-row">
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name, student number, email, or course" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                    <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">Search</button>
                    @if ($search)
                        <a href="{{ route('students.index') }}" class="rounded-2xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">Clear</a>
                    @endif
                </form>
            </div>

            <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-100">
                @if ($students->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Student Number</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Full Name</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Course</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Year Level</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Email</th>
                                    <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($students as $student)
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-900">{{ $student->student_number }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-700">{{ $student->first_name }} {{ $student->last_name }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-700">{{ $student->course }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-700">{{ $student->year_level }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-700">{{ $student->email }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('students.edit', $student) }}" class="rounded-full bg-amber-100 px-3 py-2 text-amber-700 transition hover:bg-amber-200">Edit</a>
                                                <form action="{{ route('students.destroy', $student) }}" method="POST" onsubmit="return confirm('Delete this student record?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-full bg-rose-100 px-3 py-2 text-rose-700 transition hover:bg-rose-200">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                        {{ $students->links() }}
                    </div>
                @else
                    <div class="px-8 py-16 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-2xl">📚</div>
                        <h3 class="mt-6 text-xl font-semibold text-slate-900">No students found</h3>
                        <p class="mt-2 text-sm text-slate-600">Start by adding your first student record and build your portal library.</p>
                        <a href="{{ route('students.create') }}" class="mt-6 inline-flex rounded-full bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-500">Create Student</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
