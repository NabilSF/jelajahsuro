<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - JELAJAHSURO Museum Digital</title>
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
                    <i class="fas fa-landmark text-3xl" style="color: #0a0604;"></i>
                </div>
                <h2 class="text-3xl font-bold gold-text">JELAJAHSURO</h2>
                <p class="text-gray-400 mt-2">Museum Digital Tradisi 1 Suro</p>
            </div>

            @if(session('success'))
            <div class="bg-green-900 border border-green-700 text-green-300 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            @if($errors->any())
            <div class="bg-red-900 border border-red-700 text-red-300 px-4 py-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="mb-4">
                    <label class="block gold-text text-sm font-bold mb-2">Email Address</label>
                    <input type="email" name="email" required value="{{ old('email') }}"
                           class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold-text"
                           style="background: #0a0604; border: 1px solid #c9a03d50; color: white;"
                           placeholder="Masukkan email">
                </div>

                <div class="mb-6">
                    <label class="block gold-text text-sm font-bold mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-gold-text"
                           style="background: #0a0604; border: 1px solid #c9a03d50; color: white;"
                           placeholder="Masukkan password">
                </div>

                <button type="submit" class="w-full btn-gold font-bold py-2 px-4 rounded-lg transition">
                    Login
                </button>
            </form>
            
            <div class="mt-6 text-center">
                <p class="text-gray-400">Belum punya akun? 
                    <a href="{{ url('/register') }}" class="gold-text hover:underline">Daftar disini</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>