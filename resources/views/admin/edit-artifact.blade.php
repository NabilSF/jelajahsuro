@extends('layouts.app')

@section('content')
<div style="background: #1a120b; min-height: 100vh;">
    <div class="container mx-auto px-6 py-12">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold mb-6" style="color: #c9a03d;">Edit Konten</h1>
            
            <form method="POST" action="{{ route('admin.update', $artifact->id) }}" enctype="multipart/form-data" class="p-6 rounded-xl" style="background: #1a120b; border: 1px solid #c9a03d30;">
                @csrf
                @method('PUT')
                
                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Kategori</label>
                    <select name="category" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                            style="background: #0a0604; border-color: #c9a03d50; color: white;">
                        <option value="Upacara Spiritual" {{ $artifact->category == 'Upacara Spiritual' ? 'selected' : '' }}>Upacara Spiritual</option>
                        <option value="Kirab Pusaka" {{ $artifact->category == 'Kirab Pusaka' ? 'selected' : '' }}>Kirab Pusaka</option>
                        <option value="Kirab Kebo Bule" {{ $artifact->category == 'Kirab Kebo Bule' ? 'selected' : '' }}>Kirab Kebo Bule</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Judul</label>
                    <input type="text" name="title" value="{{ $artifact->title }}" required 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                           style="background: #0a0604; border-color: #c9a03d50; color: white;">
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Deskripsi</label>
                    <textarea name="description" rows="5" required 
                              class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                              style="background: #0a0604; border-color: #c9a03d50; color: white;">{{ $artifact->description }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Filosofi Nilai</label>
                    <textarea name="philosophy" rows="3" 
                              class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                              style="background: #0a0604; border-color: #c9a03d50; color: white;">{{ $artifact->philosophy }}</textarea>
                </div>

                @if($artifact->image_path)
                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Gambar Saat Ini</label>
                    <img src="{{ asset('storage/' . $artifact->image_path) }}" alt="Current Image" class="w-48 h-32 object-cover rounded-lg">
                    <p class="text-xs text-gray-500 mt-1">Upload gambar baru untuk mengganti</p>
                </div>
                @endif

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Upload Gambar Baru</label>
                    <input type="file" name="image" accept="image/*" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                           style="background: #0a0604; border-color: #c9a03d50; color: white;">
                </div>

                @if($artifact->video_path)
                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Video Saat Ini</label>
                    <video src="{{ asset('storage/' . $artifact->video_path) }}" controls class="w-full rounded-lg"></video>
                    <p class="text-xs text-gray-500 mt-1">Upload video baru untuk mengganti</p>
                </div>
                @endif

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Upload Video Baru</label>
                    <input type="file" name="video" accept="video/*" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                           style="background: #0a0604; border-color: #c9a03d50; color: white;">
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 rounded-lg transition" style="background: #8b1e1e; color: white;">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2 rounded-lg font-semibold transition" style="background: #c9a03d; color: #0a0604;">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection