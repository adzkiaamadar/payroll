{{-- <!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>{{ $title ?? 'Payroll App' }}</title>
  
   @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-white shadow-md flex flex-col">

            <div class="h-16 flex items-center justify-center border-b border-gray-100">
                <span class="text-xl font-bold text-blue-600">💼 PayrollApp</span>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Menu Utama</p>

                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                            {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('karyawan.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                            {{ request()->routeIs('karyawan.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Data Karyawan
                </a>

                <a href="{{ route('gaji.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                            {{ request()->routeIs('gaji.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/>
                    </svg>
                    Penggajian
                </a>

                <a href="#"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium
                            {{ request()->routeIs('slip.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Cek Slip Gaji
                </a>

            </nav>

            <div class="border-t border-gray-100 px-4 py-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-semibold text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400">{{ auth()->user()->role_as == 0 ? 'HRD / Admin' : 'Karyawan' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-red-500 hover:bg-red-50 font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>

        </aside>


        <div class="flex-1 flex flex-col">

            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 border-b border-gray-100">
                <h1 class="text-lg font-semibold text-gray-800">{{ $title ?? 'Dashboard' }}</h1>
                <span class="text-sm text-gray-400">{{ now()->translatedFormat('l, d F Y') }}</span>
            </header>

            <main class="flex-1 p-6 overflow-auto">
                @yield('content')
            </main>

        </div>

    </div>
</body>
</html> --}}

<!DOCTYPE html>
<html lang="id">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>{{ $title ?? 'Payroll App' }}</title>

   {{-- FONT --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Space+Grotesk:wght@400;500;700&display=swap"
        rel="stylesheet">
  
   @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7f7f4] text-black font-['Space_Grotesk'] overflow-hidden">

    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
        <div class="absolute top-0 left-0 w-[500px] h-[500px] rounded-full bg-blue-300/20 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] rounded-full bg-indigo-300/20 blur-3xl"></div>
    </div>

    <div class="h-screen flex gap-5 p-5">
        {{-- SIDEBAR --}}
        <aside class="w-[280px] bg-white rounded-[2rem] border border-black/5 p-5 flex flex-col">
            <div class="flex items-center gap-4 mb-10">
                <div class="w-12 h-12 rounded-2xl bg-[#3461ff] text-white flex text-xl items-center justify-center font-bold">S</div>
                <div>
                    <h1 class="font-bold text-xl">SlipSip</h1>
                    <p class="text-sm text-black/50">Sistem Payroll Modern</p>
                </div>
            </div>

            <nav class="space-y-2 flex-1">
                <a href="{{ route('dashboard') }}" class="block px-5 py-4 rounded-2xl transition {{ request()->routeIs('dashboard') ? 'bg-[#3461ff] text-white' : 'text-black/60 hover:bg-black/5' }}">Dashboard</a>
                <a href="{{ route('karyawan.index') }}" class="block px-5 py-4 rounded-2xl transition {{ request()->routeIs('karyawan.*') ? 'bg-[#3461ff] text-white' : 'text-black/60 hover:bg-black/5' }}">Data Karyawan</a>
                <a href="{{ route('gaji.index') }}" class="block px-5 py-4 rounded-2xl transition {{ request()->routeIs('gaji.*') ? 'bg-[#3461ff] text-white' : 'text-black/60 hover:bg-black/5' }}">Penggajian</a>
                <a href="#" class="block px-5 py-4 rounded-2xl transition {{ request()->routeIs('slip.*') ? 'bg-[#3461ff] text-white' : 'text-black/60 hover:bg-black/5' }}">Slip Gaji</a>
            </nav>

            <div class="border border-black/5 rounded-[1.8rem] p-4">
                <div class="flex gap-3">
                    <div class="w-11 h-11 rounded-full bg-[#3461ff]/10 text-[#3461ff] flex items-center justify-center font-bold">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
                    <div>
                        <p class="font-semibold">{{ auth()->user()->name }}</p>
                        <p class="text-sm text-black/40">{{ auth()->user()->role_as == 0 ? 'Admin' : 'Karyawan' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-3.5 rounded-xl text-red-500 bg-red-50 hover:bg-red-1005 font-medium transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col gap-5">
            {{-- TOPBAR --}}
            {{-- <header class="bg-white rounded-[2rem] border border-black/5 px-8 py-6 flex items-center justify-between">
                <div>
                    <h1 class="font-bold text-2xl">{{ $title ?? 'Dashboard' }}</h1>
                    <p class="text-black/40 mt-1">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </header> --}}

            {{-- CONTENT --}}
            <main class="flex-4 bg-white rounded-[2rem] border border-black/5 p-8 overflow-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>