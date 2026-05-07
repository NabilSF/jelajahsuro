<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - JELAJAHSURO Museum Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;600&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0a0604 0%, #1a0f0a 100%);
        }
        
        .gold-text { color: #c9a03d; }
        .btn-gold { background-color: #c9a03d; transition: all 0.3s ease; }
        .btn-gold:hover { background-color: #b88a2a; transform: translateY(-2px); }
        .card-bg { background: #1a120b; border: 1px solid #c9a03d30; }
    </style>
</head>
<body>
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="card-bg rounded-2xl shadow-2xl w-full max-w-md p-8">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="w-20 h-20 rounded-full btn-gold flex items-center justify-center mx-auto mb-4 shadow-xl">
                    <i class="fas fa-user-plus text-3xl" style="color: #0a0604;"></i>
                </div>
                <h2 class="text-3xl font-bold gold-text">Daftar Akun</h2>
                <p class="text-gray-400 mt-2">Bergabung dengan museum digital</p>
            </div>

            @if($errors->any())
            <div class="bg-red-900 border border-red-700 text-red-300 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ url('/register') }}">
                @csrf
                <div class="mb-4">
                    <label class="block gold-text text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="name" required value="{{ old('name') }}"
                           class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold-text"
                           style="background: #0a0604; border: 1px solid #c9a03d50; color: white;"
                           placeholder="Masukkan nama lengkap">
                </div>

                <div class="mb-4">
                    <label class="block gold-text text-sm font-bold mb-2">Email Address</label>
                    <input type="email" name="email" required value="{{ old('email') }}"
                           class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold-text"
                           style="background: #0a0604; border: 1px solid #c9a03d50; color: white;"
                           placeholder="contoh@email.com">
                    <p class="text-xs text-gray-500 mt-1">*Email admin: suro_admin@gmail.com akan otomatis menjadi admin</p>
                </div>

                <div class="mb-4">
                    <label class="block gold-text text-sm font-bold mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold-text"
                           style="background: #0a0604; border: 1px solid #c9a03d50; color: white;"
                           placeholder="Minimal 6 karakter">
                </div>

                <div class="mb-6">
                    <label class="block gold-text text-sm font-bold mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold-text"
                           style="background: #0a0604; border: 1px solid #c9a03d50; color: white;"
                           placeholder="Ulangi password">
                </div>

                <button type="submit" class="w-full btn-gold font-bold py-2 px-4 rounded-lg transition">
                    Daftar Sekarang
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-400">Sudah punya akun? 
                    <a href="{{ url('/login') }}" class="gold-text hover:underline">Login disini</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>