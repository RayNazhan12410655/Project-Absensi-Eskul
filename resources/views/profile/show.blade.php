<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Profile Header -->
                    <div class="flex items-center mb-8">
                        <div class="relative">
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Photo" class="h-20 w-20 rounded-full object-cover">
                            @else
                                <div class="h-20 w-20 rounded-full bg-indigo-500 flex items-center justify-center">
                                    <span class="text-2xl font-medium leading-none text-white">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h3>
                            <p class="text-gray-600">{{ $user->email }}</p>
                            @if($user->is_admin ?? false)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 mt-1">
                                    <i class="fas fa-crown mr-1"></i>Nama Pengguna
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-1">
                                    <i class="fas fa-user mr-1"></i>User
                                </span>
                            @endif
                        </div>
                        <div class="ml-auto">
                            <a href="{{ route('profile.edit') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 ease-in-out">
                                <i class="fas fa-edit mr-2"></i>Edit Profile
                            </a>
                        </div>
                    </div>

                    <!-- Profile Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Personal Information -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">
                                <i class="fas fa-user-circle mr-2 text-indigo-600"></i>Personal Information
                            </h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->email }}</p>
                                </div>
                                @if($user->employee_id)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Employee ID</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->employee_id }}</p>
                                </div>
                                @endif
                                @if($user->phone)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->phone }}</p>
                                </div>
                                @endif
                                @if($user->department)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Department</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->department }}</p>
                                </div>
                                @endif
                                @if($user->position)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Position</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->position }}</p>
                                </div>
                                @endif
                                @if($user->address)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Address</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->address }}</p>
                                </div>
                                @endif
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Account Type</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">
                                        @if($user->is_admin ?? false)
                                            Nama Pengguna
                                        @else
                                            Regular User
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Account Information -->
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">
                                <i class="fas fa-shield-alt mr-2 text-indigo-600"></i>Account Information
                            </h4>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">User ID</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->id }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Member Since</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->created_at->format('F j, Y') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Last Updated</label>
                                    <p class="mt-1 text-sm text-gray-900 bg-gray-50 px-3 py-2 rounded-md">{{ $user->updated_at->format('F j, Y \a\t g:i A') }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Email Verified</label>
                                    <p class="mt-1 text-sm bg-gray-50 px-3 py-2 rounded-md">
                                        @if($user->email_verified_at)
                                            <span class="text-green-600">
                                                <i class="fas fa-check-circle mr-1"></i>Verified on {{ $user->email_verified_at->format('F j, Y') }}
                                            </span>
                                        @else
                                            <span class="text-yellow-600">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>Not Verified
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Section -->
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">
                            <i class="fas fa-lock mr-2 text-indigo-600"></i>Security
                        </h4>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-yellow-400"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-yellow-800">
                                        Password Security
                                    </h3>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <p>Your password was last changed on {{ $user->updated_at->format('F j, Y') }}. For security, consider changing your password regularly.</p>
                                    </div>
                                    <div class="mt-4">
                                        <a href="{{ route('profile.edit') }}" class="text-sm font-medium text-yellow-800 hover:text-yellow-900">
                                            Change Password <i class="fas fa-arrow-right ml-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
