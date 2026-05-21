{{-- @extends('layouts.app')

@section('content')
    
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Data Karyawan</h1>
        <p class="text-gray-500">Kelola informasi karyawan dan data lengkap mereka</p>
    </div>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
    @endif

    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
     
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-700">Daftar Karyawan</h2>
            <a href="{{ route('karyawan.create') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Karyawan
            </a>
        </div>

        <div class="px-6 py-4 border-b border-gray-100 flex gap-3">
            <div class="flex-1">
                <input type="text" placeholder="Cari nama atau NIK karyawan..."
                class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <button class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
            </button>
        </div>


        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 text-left font-semibold">No</th>
                        <th class="px-6 py-3 text-left font-semibold">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold">NIP</th>
                        <th class="px-6 py-3 text-left font-semibold">Jabatan</th>
                        <th class="px-6 py-3 text-left font-semibold">Gaji Pokok</th>
                        <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($employees as $employee)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4 font-medium text-gray-800">{{ $employee->name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $employee->nip }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $employee->position }}</td>
                            <td class="px-6 py-4 text-gray-600">Rp {{ number_format($employee->salary, 0,'.','.') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                           
                                    <a href="{{ route('gaji.create', $employee->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-green-600 bg-green-50 rounded-lg hover:bg-green-100 transition text-xs font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                           
                                    <a href="{{ route('karyawan.edit', $employee->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-yellow-600 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition text-xs font-medium">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                        
                                    <form action="{{ route('karyawan.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition text-xs font-medium">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        
                    @endforelse
                    
                </tbody>
            </table>
        </div>
    </div>
@endsection --}}


@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        
        {{-- HERO CARD --}}
        <div class="relative overflow-hidden rounded-[2rem] bg-[#3461ff] p-8 text-white">
            <div class="relative z-10 flex justify-between items-start">
                <div>
                    <p class="uppercase tracking-[0.2em] text-white/60 text-sm">Employee Management</p>
                    <h1 class="text-4xl font-bold mt-3">Data Karyawan</h1>
                    <p class="text-white/70 mt-2">Kelola informasi dan data seluruh karyawan perusahaan</p>
                </div>
                <a href="{{ route('karyawan.create') }}" class="px-5 py-3 rounded-2xl bg-white text-[#3461ff] font-medium">+ Tambah Data</a>
            </div>
            <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10"></div>
        </div>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
        @endif

        {{-- CONTENT --}}
        <div class="bg-white rounded-[2rem] overflow-hidden border border-black/5">

            {{-- TOP --}}
            <div class="p-6 flex flex-col lg:flex-row gap-4 lg:items-center lg:justify-between border-b border-black/5">
                <div>
                    <h2 class="font-semibold text-lg">Daftar Karyawan</h2>
                    <p class="text-black/40 text-sm mt-1">{{ $employees->count() }} data tersedia</p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="relative w-[340px]">
                        <svg class="absolute left-5 top-1/2 -translate-y-1/2 w-4 h-4 text-black/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" placeholder="Cari nama atau NIP..." class="w-full pl-12 pr-5 py-3.5  text-sm rounded-2xl bg-[#f7f7f4] border border-transparent focus:outline-none focus:border-[#3461ff]/30">
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="w-full text-[14px]">

                    <thead>
                        <tr class="border-b border-black/5 text-[13px] text-black/40">
                            <th class="px-7 py-5 text-left font-medium">No</th>
                            <th class="px-7 py-5 text-left font-medium">Nama Karyawan</th>
                            <th class="px-7 py-5 text-left font-medium">NIP</th>
                            <th class="px-7 py-5 text-left font-medium">Jabatan</th>
                            <th class="px-7 py-5 text-left font-medium">Gaji Pokok</th>
                            <th class="px-7 py-5 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($employees as $employee)
                        <tr class="border-b border-black/5 hover:bg-[#fafafa] transition">
                            <td class="px-7 py-5 text-black/50">{{ $loop->iteration }}</td>
                            <td class="px-7 py-5"><p class="font-semibold">{{ $employee->name }}</p></td>
                            <td class="px-7 py-5 text-black/50">{{ $employee->nip }}</td>
                            <td class="px-7 py-5"><span class="px-4 py-2 rounded-full bg-black/5 text-[13px]">{{ $employee->position }}</span></td>
                            <td class="px-7 py-5 font-semibold">Rp{{ number_format($employee->salary,0,'.','.') }}</td>
                            <td class="px-7 py-5">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('gaji.create',$employee->id) }}" class="w-10 h-10 rounded-xl bg-green-50 text-green-600 hover:bg-green-100 flex items-center justify-center text-xl transition">+</a>
                                    <a href="{{ route('karyawan.edit',$employee->id) }}" class="w-10 h-10 rounded-xl bg-yellow-50 text-yellow-600 hover:bg-yellow-100 flex items-center justify-center transition">✎</a>
                                    <form action="{{ route('karyawan.destroy',$employee->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="w-10 h-10 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 transition">🗑</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection