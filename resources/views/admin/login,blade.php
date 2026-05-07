@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4" style="background: linear-gradient(135deg, #0a0604 0%, #1a0f0a 100%);">
    <div class="rounded-2xl shadow-2xl w-full max-w-md p-8 border" style="background: #1a120b; border-color: #c9a03d30;">
        <div class="text-center mb-8">
            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4 shadow-xl" style="background: #c9a03d;">
                <i class="fas fa-user-shield text-3xl" style="color: #0a0604;"></i>
            </div>
            <h2 class="text-3xl font-bold" style="color: #c9a03d;">Admin Panel</h2>
            <p class="text-gray-400 mt-2">Login untuk mengelola konten museum</p>
        </div>

        @if($errors->any())
        <div class="bg-red-900 border border-red-700 text-red-300 px-4 py-3 rounded mb-4">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-bold mb-2" style="color: #c9a03d;">Email</label>
                <input type="email" name="email" required 
                       class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2"
                       style="background: #0a0604; border: 1px solid #c9a03d50; color: white; focus:ring-color: #c9a03d;">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold mb-2" style="color: #c9a03d;">Password</label>
                <input type="password" name="password" required 
                       class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2"
                       style="background: #0a0604; border: 1px solid #c9a03d50; color: white;">
            </div>

            <button type="submit" 
                    class="w-full font-bold py-2 px-4 rounded-lg transition"
                    style="background: #c9a03d; color: #0a0604;">
                Login
            </button>
        </form>
        
        <div class="mt-6 text-center text-sm text-gray-500">
            <p>Demo: <span style="color: #c9a03d;">admin@jelajahsuro.com</span> / <span style="color: #c9a03d;">password123</span></p>
        </div>
    </div>
</div>
@endsection