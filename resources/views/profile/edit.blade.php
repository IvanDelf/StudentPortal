<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <!-- Profile Header Card -->
            <div class="mb-8 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="flex flex-col gap-6 px-6 py-8 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-6">
                        <div class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-2xl border-4 border-slate-200 bg-slate-100 shadow-lg sm:h-32 sm:w-32">
                            @if ($user->profile_photo_path)
                                <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-3xl font-semibold text-slate-600">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h2 class="text-2xl font-semibold text-slate-900">{{ $user->name }}</h2>
                            <p class="text-sm text-slate-500">{{ $user->email }}</p>
                            <div class="mt-4 flex gap-4 text-sm">
                                <div>
                                    <span class="text-slate-600">Status</span>
                                    <p class="font-medium text-slate-900">Active</p>
                                </div>
                                <div>
                                    <span class="text-slate-600">Member Since</span>
                                    <p class="font-medium text-slate-900">{{ $user->created_at->format('F Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <button class="rounded-full bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">
                            Send Message
                        </button>
                        <a href="{{ route('dashboard') }}" class="rounded-full border border-slate-300 bg-slate-50 px-6 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">
                            Back
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid gap-6 lg:grid-cols-[1fr_1fr]">
                <!-- Edit Profile Form -->
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="mb-6 text-lg font-semibold text-slate-900">Profile Information</h3>
                    
                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('patch')

                        @if (session('status') === 'profile-updated')
                            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                                Profile updated successfully.
                            </div>
                        @endif

                        <div class="grid gap-6 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-800">Full Name</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-800">Email Address</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-800">Profile Photo</label>
                            <input type="file" name="profile_photo" accept="image/*" class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-full file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-indigo-500">
                        </div>

                        <button type="submit" class="rounded-full bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">
                            Save Changes
                        </button>
                    </form>
                </div>

                <!-- Account Overview -->
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h3 class="mb-6 text-lg font-semibold text-slate-900">Account Overview</h3>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                            <span class="text-sm text-slate-600">Status</span>
                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Active</span>
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                            <span class="text-sm text-slate-600">Email Verified</span>
                            @if ($user->email_verified_at)
                                <span class="font-medium text-slate-900">Verified</span>
                            @else
                                <span class="font-medium text-amber-600">Pending</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between rounded-lg bg-slate-50 px-4 py-3">
                            <span class="text-sm text-slate-600">Member Since</span>
                            <span class="font-medium text-slate-900">{{ $user->created_at->format('F Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Password & Delete -->
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


