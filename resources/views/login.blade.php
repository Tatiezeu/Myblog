@extends('Layout')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6 py-12">
    <div class="w-full max-w-md">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-serif font-bold text-white mb-2">Welcome Back</h1>
            <p class="text-gray-400">Login to your account</p>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Field -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-2">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full px-4 py-2 bg-[#1a1a1a] border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-rose-500 transition-colors"
                    placeholder="your@email.com"
                    required
                >
                @error('email')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-2">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password"
                    class="w-full px-4 py-2 bg-[#1a1a1a] border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:border-rose-500 transition-colors"
                    placeholder="Your password"
                    required
                >
                @error('password')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input 
                    type="checkbox" 
                    id="remember" 
                    name="remember"
                    class="w-4 h-4 bg-[#1a1a1a] border border-gray-700 rounded accent-rose-500 cursor-pointer"
                >
                <label for="remember" class="ml-2 text-sm text-gray-400 cursor-pointer">Remember me</label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit"
                class="w-full bg-rose-500 hover:bg-rose-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200"
            >
                Login
            </button>
        </form>

        <!-- Register Link -->
        <div class="mt-6 text-center">
            <p class="text-gray-400">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-rose-500 hover:text-rose-400 font-medium transition-colors">Register here</a>
            </p>
        </div>
    </div>
</div>
@endsection
