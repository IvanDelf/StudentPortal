<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Dashboard</h2>
                <p class="mt-1 text-sm text-slate-600">Welcome back, {{ Auth::user()->name }}. Your student portal is ready.</p>
            </div>
            <div class="inline-flex items-center rounded-full bg-indigo-100 px-4 py-2 text-sm font-medium text-indigo-700">
                {{ now()->format('F j, Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
                <div class="rounded-3xl bg-gradient-to-br from-indigo-600 via-violet-600 to-sky-500 p-8 text-white shadow-xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-indigo-100">Student Portal</p>
                    <h3 class="mt-4 text-3xl font-semibold">Everything you need for student administration</h3>
                    <p class="mt-4 max-w-2xl text-sm text-indigo-50">Track student records, manage academic details, and keep your portal organized from one modern dashboard.</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('students.index') }}" class="rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-indigo-700 transition hover:bg-slate-100">Manage Students</a>
                        <a href="{{ route('students.create') }}" class="rounded-full border border-white/40 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10">Add Student</a>
                    </div>
                </div>

                <div class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Portal Status</p>
                            <h3 class="mt-1 text-xl font-semibold text-slate-900">Online and ready</h3>
                        </div>
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-medium text-emerald-700">Active</span>
                    </div>
                    <ul class="mt-6 space-y-3 text-sm text-slate-600">
                        <li class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Authenticated access enforced</li>
                        <li class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Student CRUD management enabled</li>
                        <li class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span> Search, pagination, and validation included</li>
                    </ul>
                </div>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
                    <p class="text-sm font-medium text-slate-500">Total Students</p>
                    <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $studentCount }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
                    <p class="text-sm font-medium text-slate-500">User</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ Auth::user()->name }}</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-100">
                    <p class="text-sm font-medium text-slate-500">Quick Actions</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <a href="{{ route('students.index') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">Students</a>
                        <a href="{{ route('students.create') }}" class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Add Student</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                            @csrf
                            <button type="submit" class="rounded-full border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
