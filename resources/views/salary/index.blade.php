{{-- @extends('layouts.app')

@section('content')
   
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-800">Data Penggajian</h1>
            <p class="text-sm text-gray-400 mt-0.5">Kelola slip gaji seluruh karyawan</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-500 font-medium">Bulan</label>
            <select class="text-sm border border-gray-200 rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option>Januari</option>
                <option>Februari</option>
                <option>Maret</option>
                <option>April</option>
                <option selected>Mei</option>
                <option>Juni</option>
                <option>Juli</option>
                <option>Agustus</option>
                <option>September</option>
                <option>Oktober</option>
                <option>November</option>
                <option>Desember</option>
            </select>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-500 font-medium">Tahun</label>
            <select class="text-sm border border-gray-200 rounded-lg py-2 px-7 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option selected>2026</option>
                <option>2027</option>
                <option>2028</option>
            </select>
        </div>
        <button class="px-4 py-2 bg-gray-700 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition">
            Tampilkan
        </button>
    </div>


    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">


        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-700">Data Penggajian</h2>
        </div>


        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 text-left font-semibold">No</th>
                        <th class="px-6 py-3 text-left font-semibold">Nama Karyawan</th>
                        <th class="px-6 py-3 text-left font-semibold">Jabatan</th>
                        <th class="px-6 py-3 text-right font-semibold">Gaji Pokok</th>
                        <th class="px-6 py-3 text-right font-semibold">Tunjangan</th>
                        <th class="px-6 py-3 text-right font-semibold">Potongan</th>
                        <th class="px-6 py-3 text-right font-semibold">Gaji Bersih</th>
                        <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($salaries as $salary)
                        <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span class="font-medium text-gray-800">{{ $salary->employee->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $salary->employee->position }}</td>
                        <td class="px-6 py-4 text-right text-gray-700">Rp. {{ number_format($salary->gaji_pokok, 0,'.','.') }}</td> 
                        <td class="px-6 py-4 text-right text-green-600 font-medium">+ Rp. {{ number_format($salary->tunjangan_makan + $salary->tunjangan_transportasi, 0,'.','.') }}</td>
                        <td class="px-6 py-4 text-right text-red-500 font-medium">- Rp. {{ number_format($salary->potongan, 0,'.','.') }}</td>
                        <td class="px-6 py-4 text-right font-bold text-gray-800">Rp. {{ number_format($salary->gaji_bersih, 0,'.','.') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('gaji.show', $salary->id) }}" class="px-3 py-1.5 text-xs font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition">Detail</a>
                                <form action="{{  route('gaji.destroy', $salary->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr><td>Belum ada data gaji</td></tr>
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
                    <h1 class="text-4xl font-bold mt-3">Data Penggajian</h1>
                    <p class="text-white/70 mt-2">Kelola penggajian dan slip gaji seluruh karyawan</p>
                </div>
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
                    <h2 class="font-semibold text-lg">Daftar Penggajian</h2>
                    <p class="text-black/40 text-sm mt-1">{{ $salaries->count() }} data tersedia</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <select class="px-4 text-sm py-3.5 rounded-2xl bg-[#f7f7f4] border border-transparent focus:outline-none focus:border-[#3461ff]/30">
                        <option>Januari</option>
                        <option>Februari</option>
                        <option>Maret</option>
                        <option>April</option>
                        <option selected>Mei</option>
                        <option>Juni</option>
                        <option>Juli</option>
                        <option>Agustus</option>
                        <option>September</option>
                        <option>Oktober</option>
                        <option>November</option>
                        <option>Desember</option>
                    </select>

                    <select
                        class="pl-4 pr-14 text-sm py-3.5 rounded-2xl bg-[#f7f7f4] border border-transparent focus:outline-none focus:border-[#3461ff]/30">
                        <option selected>2026</option>
                        <option >2027</option>
                        <option >2028</option>
                    </select>

                    <button class="px-5 py-3 rounded-2xl bg-[#3461ff] text-white text-sm">Tampilkan</button>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">
                <table class="w-full text-[14px]">
                    <thead>
                        <tr class="border-b border-black/5 text-[13px] text-black/40">
                            <th class="px-7 py-5 text-center font-medium">No</th>
                            <th class="px-7 py-5 text-center font-medium">Nama Karyawan</th>
                            <th class="px-7 py-5 text-center font-medium">Jabatan</th>
                            <th class="px-7 py-5 text-center font-medium">Gaji Pokok</th>
                            <th class="px-7 py-5 text-center font-medium">Tunjangan</th>
                            <th class="px-7 py-5 text-center font-medium">Potongan</th>
                            <th class="px-7 py-5 text-center font-medium">Gaji Bersih</th>
                            <th class="px-7 py-5 text-center font-medium">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($salaries as $salary)
                        <tr class="border-b border-black/5 hover:bg-[#fafafa] transition">
                            <td class="px-7 py-5 text-black/50">{{ $loop->iteration }}</td>
                            <td class="px-7 py-5"><p class="font-semibold">{{ $salary->employee->name }}</p></td>
                            <td class="px-7 py-5"><span class="px-4 py-1.5 rounded-full bg-black/5 text-[13px]">{{ $salary->employee->position }}</span></td>
                            <td class="px-7 py-5 text-right font-semibold">Rp {{ number_format($salary->gaji_pokok,0,'.','.') }}</td>
                            <td class="px-7 py-5 text-right text-green-600 font-medium">+ Rp {{ number_format($salary->tunjangan_makan + $salary->tunjangan_transportasi,0,'.','.') }}</td>
                            <td class="px-7 py-5 text-right text-red-500 font-medium">- Rp {{ number_format($salary->potongan,0,'.','.') }}</td>
                            <td class="px-7 py-5 text-right font-semibold">Rp {{ number_format($salary->gaji_bersih,0,'.','.') }}</td>
                            <td class="px-7 py-5">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('gaji.show',$salary->id) }}"class="px-4 rounded-xl text-sm bg-blue-50 text-blue-600 hover:bg-blue-100 flex items-center justify-center transition">Detail</a>
                                    <form action="{{ route('gaji.destroy',$salary->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="w-10 h-10 rounded-xl bg-red-50 text-red-600 hover:bg-red-100">🗑</button>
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