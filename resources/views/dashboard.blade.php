{{-- @extends('layouts.app')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border border-gray-100">
            <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-400 font-medium">Total Karyawan</p>
                <p class="text-2xl font-bold text-gray-800">24</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border border-gray-100">
            <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-400 font-medium">Digaji Bulan Ini</p>
                <p class="text-2xl font-bold text-gray-800">20</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border border-gray-100">
            <div class="w-12 h-12 rounded-xl bg-yellow-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-400 font-medium">Total Gaji Bulan Ini</p>
                <p class="text-2xl font-bold text-gray-800">Rp 98.500.000</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5 flex items-center gap-4 border border-gray-100">
            <div class="w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <p class="text-sm text-gray-400 font-medium">Periode</p>
                <p class="text-2xl font-bold text-gray-800">Mei 2025</p>
            </div>
        </div>
    </div>
   
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-700">Daftar Karyawan</h2>
            <a href="#"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Karyawan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 text-left font-semibold">No</th>
                        <th class="px-6 py-3 text-left font-semibold">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold">Jabatan</th>
                        <th class="px-6 py-3 text-left font-semibold">Gaji Pokok</th>
                        <th class="px-6 py-3 text-left font-semibold">Tanggal Bergabung</th>
                        <th class="px-6 py-3 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-400">1</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-semibold text-xs shrink-0">B</div>
                                <span class="font-medium text-gray-800">Budi Santoso</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600">Programmer</td>
                        <td class="px-6 py-4 font-medium text-gray-800">Rp 5.000.000</td>
                        <td class="px-6 py-4 text-gray-500">01 Mar 2022</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="#" class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition">Edit</a>
                                <button class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition">Hapus</button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
  
@endsection --}}

@extends('layouts.app')

@section('content')

    <div class="space-y-6">
        <div class="relative overflow-hidden rounded-[2rem] bg-[#3461ff] p-8 text-white">
            <div class="relative z-10">
                <p class="uppercase tracking-[0.2em] text-white/60 text-sm">Payroll Overview</p>
                <h1 class="text-4xl font-bold mt-3">
                    @php
                    \Carbon\Carbon::setLocale('id');
                    @endphp
                    {{ now()->translatedFormat('l, d F Y') }}
                </h1>
                <p class="text-white/70 mt-2 max-w-lg">Pantau seluruh proses payroll dan kelola slip gaji karyawan dalam satu tempat.</p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-10 relative z-10">
                <div class="bg-white/10 rounded-2xl p-5">
                    <p class="text-white/60 text-sm">Total Karyawan</p>
                    <h2 class="text-3xl font-bold mt-2">{{ $employees }}</h2>
                </div>
                <div class="bg-white/10 rounded-2xl p-5">
                    <p class="text-white/60 text-sm">Digaji Bulan Ini</p>
                    <h2 class="text-3xl font-bold mt-2">{{ $paid }}</h2>
                </div>
                <div class="bg-white/10 rounded-2xl p-5">
                    <p class="text-white/60 text-sm">Belum Digaji</p>
                    <h2 class="text-3xl font-bold mt-2">{{ $pending }}</h2>
                </div>
                <div class="bg-white/10 rounded-2xl p-5">
                    <p class="text-white/60 text-sm">Total Gaji Bulan Ini</p>
                    <h2 class="text-3xl font-bold mt-2">Rp{{ number_format($totalPayroll,0,'.','.') }}</h2>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-20 w-60 h-60 rounded-full bg-white/10"></div>
            <div class="absolute -left-20 -top-20 w-40 h-40 rounded-full bg-white/10"></div>
        </div>

        <div class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-[2rem] border border-black/5">
                <div class="p-6 border-b border-black/5">
                    <h2 class="font-semibold text-lg">Penggajian Terbaru</h2>
                </div>

                <div class="p-6 space-y-4">
                    @forelse($recentPayroll as $salary)
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-[#f8f8f8]">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-[#3461ff]/10 text-[#3461ff] flex items-center justify-center font-semibold">{{ strtoupper(substr($salary->employee->name,0,1)) }}</div>
                            <div>
                                <p class="font-semibold">{{ $salary->employee->name }}</p>
                                <p class="text-sm text-black/40">{{ $salary->employee->position }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">Rp{{ number_format($salary->gaji_bersih,0,'.','.') }}</p>
                            <span class="text-xs px-3 py-1 rounded-full bg-green-100 text-green-600">Sudah Digaji</span>
                        </div>
                    </div>
                    @empty
                    <p class="text-black/40">Belum ada data payroll</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-[2rem] border border-black/5 p-6">
                <h2 class="font-semibold text-lg mb-6">Menunggu Penggajian</h2>
                <div class="space-y-3">
                    @forelse($pendingPayroll as $employee)
                    <div class="p-4 rounded-2xl bg-red-50">
                        <p class="font-semibold">{{ $employee->name }}</p>
                        <span class="text-sm text-red-500">Belum Digaji</span>
                    </div>
                    @empty
                    <p class="text-black/40">Semua sudah digaji</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] border border-black/5 p-6">
            <h2 class="font-semibold text-lg mb-6">Aktivitas Penggajian</h2>
            <div class="space-y-1">
                @foreach($activities as $activity)
                <a href="{{ route('gaji.show',$activity->id) }}" class="block p-4 rounded-2xl hover:bg-[#f7f7f7] transition duration-200">
                    <div class="flex gap-4">
                        <div class="w-3 h-3 rounded-full bg-green-500 mt-2"></div>
                        <div>
                            <p class="font-medium">Gaji {{ $activity->employee->name }} berhasil dibuat</p>
                            <span class="text-sm text-black/40">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>

@endsection