@extends('layouts.app')

@section('content')
<div style="background: #1a120b; min-height: 100vh;">
    <div class="container mx-auto px-6 py-12">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold mb-6" style="color: #c9a03d;">Tambah Konten Baru</h1>
            
            <form method="POST" action="{{ route('admin.store') }}" enctype="multipart/form-data" class="p-6 rounded-xl" style="background: #1a120b; border: 1px solid #c9a03d30;">
                @csrf
                
                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Kategori</label>
                    <select name="category" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2" 
                            style="background: #0a0604; border-color: #c9a03d50; color: white;">
                        <option value="Upacara Spiritual">Upacara Spiritual</option>
                        <option value="Kirab Pusaka">Kirab Pusaka</option>
                        <option value="Kirab Kebo Bule">Kirab Kebo Bule</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Judul</label>
                    <input type="text" name="title" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                           style="background: #0a0604; border-color: #c9a03d50; color: white;">
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Deskripsi</label>
                    <textarea name="description" rows="5" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                              style="background: #0a0604; border-color: #c9a03d50; color: white;"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Filosofi Nilai</label>
                    <textarea name="philosophy" rows="3" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                              style="background: #0a0604; border-color: #c9a03d50; color: white;"></textarea>
                    <p class="text-xs text-gray-500 mt-1">Opsional - jelaskan makna dan filosofi dari tradisi ini</p>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Upload Gambar</label>
                    <input type="file" name="image" accept="image/*" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                           style="background: #0a0604; border-color: #c9a03d50; color: white;">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF (Max 2MB)</p>
                </div>

                <div class="mb-4">
                    <label class="block font-bold mb-2" style="color: #c9a03d;">Upload Video</label>
                    <input type="file" name="video" accept="video/*" 
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2"
                           style="background: #0a0604; border-color: #c9a03d50; color: white;">
                    <p class="text-xs text-gray-500 mt-1">Format: MP4, MOV, AVI (Max 100MB)</p>
                </div>

                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.dashboard') }}" class="px-6 py-2 rounded-lg transition" style="background: #8b1e1e; color: white;">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2 rounded-lg font-semibold transition" style="background: #c9a03d; color: #0a0604;">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection