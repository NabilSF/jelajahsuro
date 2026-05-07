@extends('layouts.app')

@section('content')
<div>
    <!-- Hero Section -->
    <div class="relative min-h-screen flex items-center justify-center" 
         style="background: linear-gradient(135deg, #0a0604 0%, #1a0f0a 50%, #2d1810 100%);">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-20 left-10 w-64 h-64 rounded-full gold-bg filter blur-3xl"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 rounded-full maroon-bg filter blur-3xl"></div>
        </div>
        
        <div class="container mx-auto px-6 py-24 text-center relative z-10">
            <div class="animate-bounce mb-8">
                <div class="w-24 h-24 rounded-full gold-bg flex items-center justify-center mx-auto shadow-2xl">
                    <i class="fas fa-landmark text-5xl text-dark-bg"></i>
                </div>
            </div>
            <h1 class="text-5xl md:text-7xl font-bold mb-6 gold-text">Jelajahi Warisan Budaya</h1>
            <p class="text-xl md:text-2xl mb-8 text-gray-300 max-w-2xl mx-auto">
                Museum Digital Tradisi 1 Suro Keraton Surakarta
            </p>
            <div class="flex justify-center space-x-4">
                <a href="{{ url('/deskripsi-umum') }}" class="btn-gold text-dark-bg px-8 py-3 rounded-full font-semibold hover:shadow-lg transition transform hover:scale-105 inline-block">
                    Mulai Jelajah <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="container mx-auto px-6 py-20">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold gold-text mb-4">Koleksi Museum Digital</h2>
            <div class="w-24 h-1 gold-bg mx-auto rounded"></div>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="card-bg rounded-xl shadow-2xl p-8 text-center card-hover border border-gold-border" style="border-color: #c9a03d30;">
                <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4" style="background: #c9a03d20;">
                    <i class="fas fa-scroll text-3xl gold-text"></i>
                </div>
                <h3 class="text-xl font-bold gold-text mb-3">Arsip Digital</h3>
                <p class="text-gray-400">Dokumentasi lengkap sejarah dan budaya tradisi 1 Suro</p>
            </div>
            
            <div class="card-bg rounded-xl shadow-2xl p-8 text-center card-hover border border-gold-border" style="border-color: #c9a03d30;">
                <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4" style="background: #c9a03d20;">
                    <i class="fas fa-video text-3xl gold-text"></i>
                </div>
                <h3 class="text-xl font-bold gold-text mb-3">Video & Foto</h3>
                <p class="text-gray-400">Dokumentasi visual prosesi adat dan tradisi</p>
            </div>
            
            <div class="card-bg rounded-xl shadow-2xl p-8 text-center card-hover border border-gold-border" style="border-color: #c9a03d30;">
                <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4" style="background: #c9a03d20;">
                    <i class="fas fa-leaf text-3xl gold-text"></i>
                </div>
                <h3 class="text-xl font-bold gold-text mb-3">Filosofi Nilai</h3>
                <p class="text-gray-400">Makna mendalam di balik setiap tradisi</p>
            </div>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="py-16" style="background: #0a0604;">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <div>
                    <i class="fas fa-archive text-4xl gold-text mb-3"></i>
                    <div class="text-3xl font-bold gold-text">3+</div>
                    <div class="text-gray-400">Kategori Arsip</div>
                </div>
                <div>
                    <i class="fas fa-images text-4xl gold-text mb-3"></i>
                    <div class="text-3xl font-bold gold-text">∞</div>
                    <div class="text-gray-400">Koleksi Digital</div>
                </div>
                <div>
                    <i class="fas fa-users text-4xl gold-text mb-3"></i>
                    <div class="text-3xl font-bold gold-text">Selalu</div>
                    <div class="text-gray-400">Tersedia 24/7</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection