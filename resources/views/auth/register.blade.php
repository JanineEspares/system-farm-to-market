@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-primary-50 to-accent-50">
    <div class="max-w-md w-full">
        
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl shadow-lg mb-4">
                <i class="fas fa-seedling text-white text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Join FarmMarket</h2>
            <p class="text-gray-600">Create your account and start today</p>
        </div>

        <!-- Register Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8">
            
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Username -->
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user text-gray-400 mr-2"></i>Username
                    </label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           value="{{ old('username') }}"
                           class="input-modern @error('username') border-red-500 @enderror"
                           placeholder="Choose a username"
                           required 
                           autofocus>
                    @error('username')
                        <p class="text-red-500 text-xs mt-2">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope text-gray-400 mr-2"></i>Email Address
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           class="input-modern @error('email') border-red-500 @enderror"
                           placeholder="your@email.com"
                           required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-2">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock text-gray-400 mr-2"></i>Password
                    </label>
                    <input type="password" 
                           id="password" 
                           name="password"
                           class="input-modern @error('password') border-red-500 @enderror"
                           placeholder="Create a strong password"
                           required>
                    @error('password')
                        <p class="text-red-500 text-xs mt-2">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock text-gray-400 mr-2"></i>Confirm Password
                    </label>
                    <input type="password" 
                           id="password_confirmation" 
                           name="password_confirmation"
                           class="input-modern"
                           placeholder="Re-enter your password"
                           required>
                </div>

                <!-- Role Selection -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-users text-gray-400 mr-2"></i>I am a
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        
                        <!-- Farmer Option -->
                        <label class="relative flex flex-col items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-primary-500 transition group {{ old('role_id') == '2' ? 'border-primary-500 bg-primary-50' : '' }}">
                            <input type="radio" 
                                   name="role_id" 
                                   value="2" 
                                   class="sr-only" 
                                   {{ old('role_id') == '2' ? 'checked' : '' }}
                                   required>
                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-2 group-hover:bg-green-200 transition">
                                <i class="fas fa-tractor text-green-600 text-xl"></i>
                            </div>
                            <span class="font-semibold text-gray-700">Farmer</span>
                            <span class="text-xs text-gray-500 mt-1 text-center">Sell your produce</span>
                        </label>

                        <!-- Buyer Option -->
                        <label class="relative flex flex-col items-center p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-accent-500 transition group {{ old('role_id') == '3' ? 'border-accent-500 bg-accent-50' : '' }}">
                            <input type="radio" 
                                   name="role_id" 
                                   value="3" 
                                   class="sr-only" 
                                   {{ old('role_id') == '3' ? 'checked' : '' }}
                                   required>
                            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mb-2 group-hover:bg-orange-200 transition">
                                <i class="fas fa-shopping-basket text-orange-600 text-xl"></i>
                            </div>
                            <span class="font-semibold text-gray-700">Buyer</span>
                            <span class="text-xs text-gray-500 mt-1 text-center">Buy fresh produce</span>
                        </label>

                    </div>
                    @error('role_id')
                        <p class="text-red-500 text-xs mt-2">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full btn-primary text-lg mt-6">
                    <i class="fas fa-user-plus mr-2"></i> Create Account
                </button>

            </form>

            <!-- Divider -->
            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-gray-500">Already have an account?</span>
                </div>
            </div>

            <!-- Login Link -->
            <a href="{{ route('login') }}" class="block w-full btn-secondary text-center">
                <i class="fas fa-sign-in-alt mr-2"></i> Sign In Instead
            </a>

        </div>

        <!-- Footer Links -->
        <div class="text-center mt-6 text-sm text-gray-600">
            <a href="/" class="hover:text-primary-600 transition">
                <i class="fas fa-arrow-left mr-1"></i> Back to Home
            </a>
        </div>

    </div>
</div>

@endsection