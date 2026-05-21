{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans tracking-wide">

    <section class="h-screen flex items-center justify-center px-4 py-6">

        <div class="w-full max-w-6xl h-[650px] bg-white rounded-[2rem] shadow-2xl overflow-hidden flex flex-col lg:flex-row">

            <div class="lg:w-1/2 relative overflow-hidden p-10 lg:p-14 flex flex-col justify-between bg-gradient-to-br from-indigo-700 via-blue-700 to-purple-800 min-h-[350px]">
                <div class="relative z-10">
                    <h1 class="font-black text-2xl text-white">PayRoll<span class="text-white/70">.</span></h1>
                </div>

                <div class="relative z-10">
                    <div class="text-8xl text-white font-bold">*</div>
                    <h2 class="text-5xl font-bold text-white leading-tight mb-4">Welcome to,<br>Payroll System</h2>
                    <p class="text-white/80 text-sm leading-relaxed max-w-md">Manage employee payroll, salaries, attendance, and company data more efficiently in one modern payroll system.</p>
                </div>
                <p class="relative z-10 text-white/50 text-sm mt-10">© 2026 All rights reserved.</p>
            </div>

            <div class="lg:w-1/2 p-8 lg:p-14 flex flex-col justify-center">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold mt-2 text-gray-900">Create account</h2>
                    <p class="text-sm text-gray-500 mt-1">Smart payroll management for your company.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-3">
                    @csrf

                    <div>
                        <div class="h-12 flex items-center bg-gray-50 border border-gray-200 rounded-xl px-4 transition-all duration-200 focus-within:border-indigo-500 focus-within:bg-white">
                            <input type="text"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Full name"
                                required
                                autofocus
                                class="w-full bg-transparent border-none outline-none ring-0 focus:ring-0 text-sm text-gray-700 placeholder:text-gray-400">
                        </div>
                        @error('name')
                            <p class="text-red-500 text-[11px] mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="h-12 flex items-center bg-gray-50 border border-gray-200 rounded-xl px-4 transition-all duration-200 focus-within:border-indigo-500 focus-within:bg-white">
                            <input type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Email address"
                                required
                                class="w-full bg-transparent border-none outline-none ring-0 focus:ring-0 text-sm text-gray-700 placeholder:text-gray-400">
                        </div>
                        @error('email')
                            <p class="text-red-500 text-[11px] mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="h-12 flex items-center bg-gray-50 border border-gray-200 rounded-xl px-4 transition-all duration-200 focus-within:border-indigo-500 focus-within:bg-white">
                            <input type="password"
                                name="password"
                                placeholder="Password"
                                required
                                class="w-full bg-transparent border-none outline-none ring-0 focus:ring-0 text-sm text-gray-700 placeholder:text-gray-400">
                        </div>
                        @error('password')
                            <p class="text-red-500 text-[11px] mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="h-12 flex items-center bg-gray-50 border border-gray-200 rounded-xl px-4 transition-all duration-200 focus-within:border-indigo-500 focus-within:bg-white">
                            <input type="password"
                                name="password_confirmation"
                                placeholder="Confirm password"
                                required
                                class="w-full bg-transparent border-none outline-none ring-0 focus:ring-0 text-sm text-gray-700 placeholder:text-gray-400">
                        </div>
                        @error('password_confirmation')
                            <p class="text-red-500 text-[11px] mt-1 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="h-12 mt-2 bg-indigo-600 hover:bg-indigo-700 rounded-xl text-white text-sm font-medium transition-all duration-300 hover:shadow-lg">
                        Create Account
                    </button>
                </form>

                <p class="text-sm text-gray-500 text-center mt-8">Already have an account?
                    <a href="{{ route('login') }}" class="text-black font-semibold underline hover:text-indigo-600 transition">Login here</a>
                </p>
            </div>
        </div>
    </section>
</body>

</html> --}}


<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Space+Grotesk:wght@400;500;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#dfe8f7] font-['Space_Grotesk'] overflow-x-hidden">

    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-blue-300/20 blur-3xl rounded-full"></div>

        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-indigo-300/20 blur-3xl rounded-full"></div>
    </div>

    <section class="min-h-screen p-4 lg:p-5 flex items-center justify-center">
        <div class="h-[92vh] bg-[#ffffff] rounded-[2rem] overflow-hidden grid lg:grid-cols-[1fr_460px]">
            <div class="relative px-6 lg:px-10 py-7 flex flex-col justify-between overflow-hidden">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-[#3461ff] text-white flex items-center justify-center text-xl font-bold">S</div>
                    <div>
                        <h2 class="font-bold text-xl leading-none">SlipSip</h2>
                        <p class="text-xs text-black/50 mt-1">Sistem Payroll Modern</p>
                    </div>
                </div>

                <div class="py-6">
                    <p class="uppercase tracking-[0.3em] text-xs text-black/40 mb-6">Buat Akun Baru</p>
                    <h1 class="font-['Anton'] uppercase leading-[0.9] text-[3.8rem] lg:text-[6rem] max-w-3xl">MULAI SISTEM PAYROLL MODERN.</h1>
                    <p class="max-w-lg text-[15px] text-black/50 mt-6 leading-relaxed">Kelola data karyawan, penggajian, absensi, dan slip gaji lebih mudah dalam satu sistem payroll modern.</p>
                </div>

                <div class="flex flex-wrap items-center gap-4 text-xs text-black/40">
                    <p>© 2026 SlipSip</p>
                    <span class="w-1 h-1 rounded-full bg-black/20"></span>
                    <p>Sistem Payroll Indonesia</p>
                </div>
            </div>

            <div class="bg-black text-white/70 p-6 lg:p-9 flex flex-col justify-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-[260px] h-[260px] bg-[#3461ff]/30 blur-3xl rounded-full"></div>
                <div class="relative z-10 max-w-sm w-full mx-auto">
                    <div class="mb-8">
                        <p class="uppercase tracking-[0.3em] text-xs mb-4">Register</p>
                        <h2 class="font-['Anton'] uppercase text-4xl leading-[0.9] text-white">BUAT AKUN</h2>
                        <p class="leading-relaxed mt-4 text-sm">Daftarkan akun untuk mulai menggunakan sistem payroll.</p>
                    </div>

                    <x-auth-session-status class="mb-4" :status="session('status')" />
                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label class="text-xs block mb-2">Nama Lengkap</label>
                            <div class="h-12 bg-white/5 border border-white/10 rounded-xl px-4 flex items-center focus-within:border-[#3461ff]">
                                <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama"
                                class="w-full bg-transparent border-none outline-none text-sm text-white placeholder:text-white/30">
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2 text-xs text-red-400" />
                        </div>

                        <div>
                            <label class="text-xs block mb-2">Email</label>
                            <div class="h-12 bg-white/5 border border-white/10 rounded-xl px-4 flex items-center focus-within:border-[#3461ff] transition">
                                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Masukkan email"
                                class="w-full bg-transparent border-none outline-none ring-0 focus:ring-0 text-sm text-white placeholder:text-white/30">
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-xs text-red-400" />
                        </div>

                        <div>
                            <label class="text-xs text-white/50 block mb-2">Password</label>
                            <div class="h-12 bg-white/5 border border-white/10 rounded-xl px-4 flex items-center focus-within:border-[#3461ff] transition">
                                <input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password"
                                class="w-full bg-transparent border-none outline-none ring-0 focus:ring-0 text-sm text-white placeholder:text-white/30">
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-xs text-red-400" />
                        </div>

                        <div>
                            <label class="text-xs block mb-2">Konfirmasi Password</label>
                            <div class="h-12 bg-white/5 border border-white/10 rounded-xl px-4 flex items-center focus-within:border-[#3461ff]">
                                <input type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password"
                                class="w-full bg-transparent border-none outline-none text-sm text-white placeholder:text-white/30">
                            </div>
                        </div>

                        <button type="submit" class="w-full h-12 rounded-xl bg-[#3461ff] hover:scale-[1.01] transition-all duration-300 text-sm font-medium">Buat Akun</button>
                    </form>

                    <p class="text-white/40 text-xs text-center mt-8">Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-white font-medium hover:text-[#3461ff] transition">
                            Login di sini
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <style>
        input,
        textarea,
        select {
            outline: none !important;
            box-shadow: none !important;
            border: none !important;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none !important;
            box-shadow: none !important;
            border: none !important;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        textarea:-webkit-autofill,
        select:-webkit-autofill {

            -webkit-text-fill-color: white !important;

            -webkit-box-shadow:
                0 0 0 1000px #0a0a0a inset !important;

            box-shadow:
                0 0 0 1000px #0a0a0a inset !important;

            border: none !important;
            outline: none !important;

            -webkit-appearance: none;

            transition:
                background-color 999999s ease-in-out 0s;

            caret-color: white;
        }
    </style>
</body>
</html>