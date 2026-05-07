@extends('layouts.app')

@section('content')
<div class="min-h-screen" style="background: #1a120b;">
    <div class="container mx-auto px-6 py-12">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-4xl font-bold gold-text">Dashboard Admin</h1>
                <p class="text-gray-400">Kelola konten museum digital</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('admin.create') }}" 
                   class="btn-gold text-dark-bg px-6 py-2 rounded-lg font-semibold transition">
                    <i class="fas fa-plus mr-2"></i> Tambah Konten
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn-maroon text-white px-6 py-2 rounded-lg font-semibold transition">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
        <div class="bg-green-900 border border-green-700 text-green-300 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
        @endif

        <div class="card-bg rounded-xl shadow-2xl overflow-hidden border border-gold-border" style="border-color: #c9a03d30;">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead style="background: #0a0604;">
                        <tr>
                            <th class="px-6 py-3 text-left text-gold-text">ID</th>
                            <th class="px-6 py-3 text-left text-gold-text">Kategori</th>
                            <th class="px-6 py-3 text-left text-gold-text">Judul</th>
                            <th class="px-6 py-3 text-left text-gold-text">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y" style="border-color: #c9a03d30;">
                        @forelse($artifacts as $artifact)
                        <tr class="hover:bg-gold-bg hover:bg-opacity-5 transition">
                            <td class="px-6 py-4 text-gray-300">{{ $artifact->id }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-sm" style="background: #c9a03d20; color: #c9a03d;">
                                    {{ $artifact->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-300">{{ $artifact->title }}</td>
                            <td class="px-6 py-4">
                                <div class="flex space-x-3">
                                    <a href="{{ route('admin.edit', $artifact->id) }}" 
                                       class="gold-text hover:gold-text">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.delete', $artifact->id) }}" 
                                          onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-gray-400">
                                Belum ada konten. Silakan tambah konten baru.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection