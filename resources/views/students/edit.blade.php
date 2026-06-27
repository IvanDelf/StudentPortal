<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Edit Student</h2>
                <p class="mt-1 text-sm text-slate-600">Update the selected student record.</p>
            </div>
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Cancel</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
                <form method="POST" action="{{ route('students.update', $student) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-6 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700" for="student_number">Student Number</label>
                            <input id="student_number" name="student_number" type="text" value="{{ old('student_number', $student->student_number) }}" required class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700" for="email">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" required class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700" for="first_name">First Name</label>
                            <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $student->first_name) }}" required class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700" for="last_name">Last Name</label>
                            <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $student->last_name) }}" required class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700" for="course">Course</label>
                            <input id="course" name="course" type="text" value="{{ old('course', $student->course) }}" required class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700" for="year_level">Year Level</label>
                            <input id="year_level" name="year_level" type="number" min="1" max="6" value="{{ old('year_level', $student->year_level) }}" required class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                        <button type="submit" class="rounded-full bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-500">Update</button>
                        <a href="{{ route('students.index') }}" class="rounded-full border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
