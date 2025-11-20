@extends('layout.app')

@section('title', 'Tambah Member')
@section('page-title', 'Tambah Member Baru')

@section('content')
<div class="p-6">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Form Member Baru</h1>
            <p class="text-gray-600 text-sm mt-2">Isi data member dengan lengkap dan benar</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">
            <form action="{{ route('admin.members.store') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Member ID (Auto-generated) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nomor_member" class="block text-sm font-bold text-gray-800 mb-3">Member ID</label>
                        <input type="text" id="nomor_member" value="{{ 'MBR-' . str_pad((\App\Models\Member::count() + 1), 4, '0', STR_PAD_LEFT) }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl bg-gray-100 text-gray-800 font-semibold cursor-not-allowed" disabled readonly>
                        <p class="text-xs text-gray-500 mt-1">Nomor member otomatis terisi</p>
                    </div>

                    <!-- Tanggal Pembuatan (Auto-generated) -->
                    <div>
                        <label for="created_at" class="block text-sm font-bold text-gray-800 mb-3">Tanggal Pembuatan</label>
                        <input type="text" id="created_at" value="{{ now()->format('d/m/Y H:i:s') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl bg-gray-100 text-gray-800 font-semibold cursor-not-allowed" disabled readonly>
                        <p class="text-xs text-gray-500 mt-1">Terisi otomatis saat simpan</p>
                    </div>
                </div>

                <!-- Nama Member -->
                <div>
                    <label for="nama_member" class="block text-sm font-bold text-gray-800 mb-3">Nama Member <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_member" name="nama_member" placeholder="Masukkan nama lengkap member" value="{{ old('nama_member') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition text-gray-800 @error('nama_member') border-red-500 @enderror" required>
                    @error('nama_member')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nomor Telepon -->
                <div>
                    <label for="no_telepon" class="block text-sm font-bold text-gray-800 mb-3">Nomor Telepon</label>
                    <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="Contoh: 081234567890" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition text-gray-800 @error('no_telepon') border-red-500 @enderror">
                    @error('no_telepon')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all shadow-lg hover:shadow-xl font-bold transition-all duration-200 transform hover:scale-105">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/></svg>
                            Simpan Member
                        </span>
                    </button>
                    <a href="{{ route('admin.members.index') }}" class="flex-1 px-6 py-3 bg-gray-200 text-gray-800 rounded-xl hover:bg-gray-300 transition font-bold">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
