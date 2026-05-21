{{-- @extends('layouts.app')
@section('title', 'Tambah Data Karyawan')
@section('content')

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Edit Data Karyawan</h1>
        <p class="text-gray-500">Kelola informasi karyawan dan data lengkap mereka</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('karyawan.update', $employee->id) }}" method="POST" class="space-y-6">
            @method('PUT')
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input name="name" type="text" id="name" value="{{ old('name', $employee->name) }}"
                        class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="nip" class="block text-sm font-medium text-gray-700">NIP</label>
                    <input name="nip" type="text" id="nip" value="{{ old('nip',  $employee->nip) }}"
                        class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('nip')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="position" class="block text-sm font-medium text-gray-700">Jabatan</label>
                    <input name="position" type="text" id="position" value="{{ old('position', $employee->position) }}" 
                        class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('position')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="salary" class="block text-sm font-medium text-gray-700">Gaji Pokok</label>
                    <input name="salary" type="number" id="salary" value="{{ old('salary',  $employee->salary) }}"
                        class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('salary')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
               </div>
                <div>
                    <label for="join_date" class="block text-sm font-medium text-gray-700">Tanggal Bergabung</label>
                    <input name="join_date" type="date" id="join_date" value="{{ old('join_date',  $employee->join_date) }}"
                        class="mt-1 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('join_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="pt-4">
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection --}}

@extends('layouts.app')

@section('content')

    {{-- HEADER --}}
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('karyawan.index') }}" class="w-12 h-12 rounded-2xl bg-white border border-black/5 flex items-center justify-center hover:bg-[#f7f7f4] transition">
            <svg class="w-5 h-5 text-black/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </a>

        <div>
            <h1 class="text-3xl font-bold">Edit Data Karyawan</h1>
            <p class="text-black/40 mt-1">Ubah informasi data karyawan</p>
        </div>
    </div>

    {{-- FORM CARD --}}
    <div class="bg-white rounded-[1.5rem] border border-black/5 overflow-hidden">
        <div class="px-5 py-4 border-b border-black/5">
            <h2 class="font-semibold">Informasi Karyawan</h2>
            <p class="text-sm text-black/40 mt-1">Perbarui data berikut</p>
        </div>

        <form action="{{ route('karyawan.update', $employee->id) }}" method="POST" class="p-5">
            @method('PUT')
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- INPUT --}}
                <div>
                    <label class="block mb-2 text-sm font-medium">Nama Lengkap</label>
                    <input value="{{ old('name', $employee->name) }}" name="name" type="text" class="w-full px-4 py-3 rounded-xl bg-[#f7f7f4] text-sm border border-transparent focus:outline-none focus:border-[#3461ff]/30">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>  
                    @enderror 
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">NIP</label>
                    <input value="{{ old('nip', $employee->nip) }}" name="nip" type="text" class="w-full px-4 py-3 rounded-xl bg-[#f7f7f4] text-sm border border-transparent focus:outline-none focus:border-[#3461ff]/30">
                    @error('nip')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>  
                    @enderror 
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">Jabatan</label>
                    <input value="{{ old('position', $employee->position) }}" name="position" type="text" class="w-full px-4 py-3 rounded-xl bg-[#f7f7f4] text-sm border border-transparent focus:outline-none focus:border-[#3461ff]/30">
                    @error('position')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>  
                    @enderror 
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">Gaji Pokok</label>
                    <input value="{{ old('salary', $employee->salary) }}" name="salary" type="number" class="w-full px-4 py-3 rounded-xl bg-[#f7f7f4] text-sm border border-transparent focus:outline-none focus:border-[#3461ff]/30">
                    @error('salary')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>  
                    @enderror 
                </div>
                <div class="md:col-span-2">
                    <label class="block mb-2 text-sm font-medium">Tanggal Bergabung</label>
                    <input value="{{ old('join_date', $employee->join_date) }}" name="join_date" type="date" class="w-full px-4 py-3 rounded-xl bg-[#f7f7f4] text-sm border border-transparent focus:outline-none focus:border-[#3461ff]/30">
                    @error('join_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>  
                    @enderror 
                </div>
            </div>

            {{-- BUTTON --}}
            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('karyawan.index') }}" class="px-5 py-2.5 rounded-xl bg-black/5 text-sm">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#3461ff] text-white text-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>

@endsection