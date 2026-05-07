@extends('layouts.app')

@section('content')
<div class="min-h-screen" style="background: #1a120b;">
    <div class="container mx-auto px-6 py-12">
        <!-- Breadcrumb -->
        <div class="text-sm text-gray-400 mb-6">
            <a href="{{ url('/home') }}" class="gold-text hover:underline">Beranda</a> / 
            <a href="#" class="gold-text hover:underline">Arsip Digital</a> / 
            <span class="text-gray-300">{{ $category }}</span>
        </div>
        
        <div class="mb-8">
            <div class="flex items-center space-x-3 mb-2">
                @if($category == 'Upacara Spiritual')
                    <i class="fas fa-mosque text-4xl gold-text"></i>
                @elseif($category == 'Kirab Pusaka')
                    <i class="fas fa-crown text-4xl gold-text"></i>
                @else
                    <i class="fas fa-bull text-4xl gold-text"></i>
                @endif
                <h1 class="text-4xl font-bold gold-text">{{ $category }}</h1>
            </div>
            <div class="w-24 h-1 gold-bg rounded"></div>
        </div>

        @if(isset($artifacts) && $artifacts->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($artifacts as $artifact)
            <div class="card-bg rounded-xl shadow-2xl overflow-hidden card-hover border border-gold-border transition" style="border-color: #c9a03d30;">
                @if($artifact->image_path)
                <img src="{{ asset('storage/' . $artifact->image_path) }}" alt="{{ $artifact->title }}" class="w-full h-56 object-cover">
                @else
                <div class="w-full h-56 bg-gradient-to-br from-gold-bg to-maroon-bg flex items-center justify-center opacity-50">
                    <i class="fas fa-images text-5xl text-white"></i>
                </div>
                @endif
                
                <div class="p-6">
                    <div class="flex gap-2 mb-3">
                        @if($artifact->video_path)
                        <span class="px-2 py-1 bg-red-900 text-red-300 text-xs rounded-full flex items-center gap-1">
                            <i class="fas fa-video text-xs"></i> Video
                        </span>
                        @endif
                        @if($artifact->philosophy)
                        <span class="px-2 py-1 bg-gold-bg bg-opacity-20 gold-text text-xs rounded-full flex items-center gap-1">
                            <i class="fas fa-leaf text-xs"></i> Filosofi
                        </span>
                        @endif
                    </div>
                    
                    <h3 class="text-xl font-bold gold-text mb-2 line-clamp-2">{{ $artifact->title }}</h3>
                    <p class="text-gray-400 mb-4 line-clamp-3">{{ Str::limit($artifact->description, 100) }}</p>
                    
                    <a href="{{ url('/artifact/' . $artifact->id) }}" class="inline-flex items-center gold-text hover:gold-text font-semibold group">
                        Selengkapnya 
                        <i class="fas fa-arrow-right ml-2 group-hover:translate-x-1 transition"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="card-bg rounded-xl shadow-2xl p-12 text-center border border-gold-border" style="border-color: #c9a03d30;">
            <i class="fas fa-archive text-6xl text-gray-500 mb-4"></i>
            <h3 class="text-2xl font-bold gold-text mb-2">Belum Ada Konten</h3>
            <p class="text-gray-400 mb-6">Konten untuk kategori {{ $category }} sedang dalam persiapan</p>
            @auth
                @if(Auth::user()->isAdmin())
                <a href="{{ route('admin.create') }}" class="inline-block btn-gold text-dark-bg px-6 py-3 rounded-lg font-semibold transition">
                    <i class="fas fa-plus mr-2"></i> Tambah Konten Sekarang
                </a>
                @endif
            @endauth
        </div>
        @endif
    </div>
</div>
@endsection