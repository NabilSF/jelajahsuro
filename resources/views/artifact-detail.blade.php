@extends('layouts.app')

@section('content')
<div style="background: #1a120b; min-height: 100vh;">
    <div class="container mx-auto px-6 py-12">
        <div class="max-w-4xl mx-auto">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ url('/arsip/' . urlencode($artifact->category)) }}" class="inline-flex items-center gold-text hover:underline transition">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke {{ $artifact->category }}
                </a>
            </div>

            <div class="rounded-2xl shadow-2xl overflow-hidden" style="background: #1a120b; border: 1px solid #c9a03d30;">
                <!-- Gambar menggunakan image_path -->
                @if($artifact->image_path)
                <img src="{{ asset('storage/' . $artifact->image_path) }}" alt="{{ $artifact->title }}" class="w-full h-96 object-cover">
                @else
                <div class="w-full h-96 bg-gradient-to-br from-gold-bg to-maroon-bg flex items-center justify-center" style="background: linear-gradient(135deg, #c9a03d 0%, #8b1e1e 100%);">
                    <i class="fas fa-images text-8xl text-white opacity-50"></i>
                </div>
                @endif

                <div class="p-8 md:p-10">
                    <!-- Category Badge -->
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-3 py-1 rounded-full text-sm font-medium" style="background: #c9a03d20; color: #c9a03d;">
                            <i class="fas fa-tag mr-1"></i> {{ $artifact->category }}
                        </span>
                        <!-- Video Tersedia menggunakan video_path -->
                        @if($artifact->video_path)
                        <span class="px-3 py-1 rounded-full text-sm font-medium" style="background: #8b1e1e20; color: #ef4444;">
                            <i class="fas fa-video mr-1"></i> Video Tersedia
                        </span>
                        @endif
                        @if($artifact->philosophy)
                        <span class="px-3 py-1 rounded-full text-sm font-medium" style="background: #c9a03d20; color: #c9a03d;">
                            <i class="fas fa-leaf mr-1"></i> Memiliki Filosofi
                        </span>
                        @endif
                    </div>

                    <!-- Title -->
                    <h1 class="text-3xl md:text-4xl font-bold gold-text mb-6">{{ $artifact->title }}</h1>

                    <!-- Description Section -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold gold-text mb-4 border-b pb-2" style="border-bottom: 2px solid #c9a03d30;">
                            <i class="fas fa-align-left mr-2"></i> Deskripsi
                        </h2>
                        <div class="text-gray-300 leading-relaxed text-lg">
                            {{ $artifact->description }}
                        </div>
                    </div>

                    <!-- Philosophy Section -->
                    @if($artifact->philosophy)
                    <div class="mb-8 p-6 md:p-8 rounded-xl" style="background: #c9a03d10; border-left: 4px solid #c9a03d;">
                        <h2 class="text-2xl font-bold gold-text mb-4">
                            <i class="fas fa-leaf mr-2"></i> Filosofi Nilai
                        </h2>
                        <div class="text-gray-300 leading-relaxed text-lg">
                            {{ $artifact->philosophy }}
                        </div>
                    </div>
                    @endif

                    <!-- Video Section menggunakan video_path -->
                    @if($artifact->video_path)
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold gold-text mb-4 border-b pb-2" style="border-bottom: 2px solid #c9a03d30;">
                            <i class="fas fa-video mr-2"></i> Video Dokumentasi
                        </h2>
                        <div class="rounded-xl overflow-hidden shadow-2xl">
                            <video controls class="w-full" style="background: #0a0604;">
                                <source src="{{ asset('storage/' . $artifact->video_path) }}" type="video/mp4">
                                <p class="text-gray-400 p-4 text-center">Browser Anda tidak mendukung video tag.</p>
                            </video>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection