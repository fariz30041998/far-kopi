<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FAR KOPI</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Font Inter & Playfair/Caveat -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Sacramento&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-quote { font-family: 'Sacramento', cursive; }
    </style>
</head>
<body class="bg-[#0e2a80] min-h-screen flex flex-col justify-between items-center p-4 md:p-8 relative overflow-x-hidden">

    <!-- Background Watermark (Optional Overlay) -->
    <div class="absolute right-0 bottom-0 opacity-10 text-white font-bold text-9xl pointer-events-none select-none translate-x-12 translate-y-12">
        FAR KOPI
    </div>

    <!-- Main Container -->
    <div class="w-full max-w-5xl my-auto flex flex-col lg:flex-row gap-6 items-stretch justify-center z-10">
        
        <!-- Left Banner Card -->
        <div class="lg:w-1/2 rounded-3xl overflow-hidden relative flex flex-col justify-between p-8 text-white min-h-[550px] shadow-2xl bg-cover bg-center" 
             style="background-image: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.85)), url('{{ asset('img/far-kopi.jpg') }}');">
            
            <!-- Logo Header -->
            <div>
                <div class="border-2 border-white rounded-lg p-3 inline-block font-bold tracking-wider text-center leading-tight">
                    FAR<br>KOPI
                </div>
            </div>

            <!-- Content Footer -->
            <div class="space-y-6">
                <div>
                    <h2 class="text-3xl font-bold mb-2">FAR KOPI</h2>
                    <p class="text-gray-200 text-sm leading-relaxed">
                        Kopi Berkualitas, Momen Bermakna.<br>
                        Setiap tegukan, cerita baru dimulai.
                    </p>
                </div>

                <!-- Features/Icons -->
                <div class="grid grid-cols-3 gap-2 pt-4 border-t border-white/20 text-center">
                    <div class="flex flex-col items-center">
                        <i data-lucide="coffee" class="w-6 h-6 mb-2"></i>
                        <span class="text-[11px] text-gray-300">Kopi Berkualitas</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <i data-lucide="heart" class="w-6 h-6 mb-2"></i>
                        <span class="text-[11px] text-gray-300">Pelayanan Ramah</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <i data-lucide="star" class="w-6 h-6 mb-2"></i>
                        <span class="text-[11px] text-gray-300">Pengalaman Berkesan</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Form Card -->
        <div class="lg:w-1/2 bg-white rounded-3xl p-8 md:p-10 shadow-2xl flex flex-col justify-between">
            
            <div>
                <!-- Brand Logo Center -->
              
                <div class="flex justify-center mb-4">
                    <img src="{{ asset('img/far-kopi-logo.png') }}" alt="FAR KOPI Logo" class="h-24 w-auto object-contain">
                </div>

                <!-- Title Header -->
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">Selamat Datang Kembali!</h1>
                    <p class="text-sm text-gray-500 mt-1">Silakan login untuk melanjutkan ke sistem FAR KOPI</p>
                </div>

                <!-- Laravel Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <!-- Email / Username Input -->
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </span>
                        <input type="text" name="login" id="login" value="{{ old('login') }}" required autofocus
                            class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                            placeholder="Email atau Username">
                    </div>
                    @error('login')
                        <span class="text-xs text-red-500">{{ $message }}</span>
                    @enderror

                    <!-- Password Input -->
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-gray-400">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </span>
                        <input type="password" name="password" id="password" required
                            class="w-full pl-11 pr-11 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition"
                            placeholder="Password">
                        <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-xs text-red-500">{{ $message }}</span>
                    @enderror

                    <!-- Remember & Forgot Password -->
                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center text-gray-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                            <span class="ml-2">Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-blue-600 font-semibold hover:underline">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                        class="w-full bg-[#2563eb] hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-xl shadow-md transition flex items-center justify-center gap-2 mt-2">
                        <i data-lucide="lock" class="w-4 h-4"></i>
                        <span>Login</span>
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-5 text-center">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                    <span class="relative bg-white px-3 text-xs text-gray-400">atau masuk dengan</span>
                </div>

                <!-- Social & Admin Login -->
                <div class="space-y-2.5">
                    <a href="#" class="w-full border border-gray-200 hover:bg-gray-50 text-gray-700 font-medium py-2.5 px-4 rounded-xl text-sm transition flex items-center justify-center gap-2">
                        <!-- Google SVG Icon -->
                        <svg class="w-4 h-4" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                        </svg>
                        <span>Lanjutkan dengan Google</span>
                    </a>

                    <a href="#" class="w-full border border-gray-200 hover:bg-gray-50 text-gray-700 font-medium py-2.5 px-4 rounded-xl text-sm transition flex items-center justify-center gap-2">
                        <i data-lucide="user" class="w-4 h-4 text-gray-700"></i>
                        <span>Login sebagai Admin</span>
                    </a>
                </div>
            </div>

            <!-- Quote Footer Card -->
            <div class="mt-6 bg-slate-50 border border-slate-100 rounded-2xl p-4 flex items-center gap-4">
                <div class="p-2.5 bg-white border border-gray-100 rounded-xl shadow-sm text-gray-700">
                    <i data-lucide="coffee" class="w-6 h-6"></i>
                </div>
                <div>
                    <p class="font-quote text-lg font-semibold text-gray-800 leading-none">Nikmati hari, nikmati kopi</p>
                    <p class="text-[11px] text-gray-400 mt-1">FAR KOPI selalu ada untukmu.</p>
                </div>
            </div>

        </div>
    </div>

    <!-- Page Footer -->
    <footer class="text-center text-xs text-white/80 mt-6 z-10">
        &copy; {{ date('Y') }} FAR KOPI. Semua Hak Dilindungi.
    </footer>

    <!-- Initialize Lucide Icons & Toggle Password JS -->
    <script>
        lucide.createIcons();

        // Toggle Password Visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle Icon
            this.innerHTML = type === 'password' 
                ? '<i data-lucide="eye" class="w-5 h-5"></i>' 
                : '<i data-lucide="eye-off" class="w-5 h-5"></i>';
            lucide.createIcons();
        });
    </script>
</body>
</html>