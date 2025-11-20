@extends('layout.app')

@section('title', 'Edit Member')
@section('page-title', 'Edit Member')

@section('content')
<div class="p-6">
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Edit Member</h1>
            <p class="text-gray-600 text-sm mt-2">Perbarui data member</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8">
            <form action="{{ route('admin.members.update', $member) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nomor_member" class="block text-sm font-bold text-gray-800 mb-3">Member ID</label>
                        <input type="text" id="nomor_member" value="{{ $member->nomor_member }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl bg-gray-100 text-gray-800 font-semibold cursor-not-allowed" disabled readonly>
                        <p class="text-xs text-gray-500 mt-1">Nomor member tidak dapat diubah</p>
                    </div>

                    <div>
                        <label for="created_at" class="block text-sm font-bold text-gray-800 mb-3">Tanggal Pembuatan</label>
                        <input type="text" id="created_at" value="{{ $member->created_at->format('d/m/Y H:i:s') }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl bg-gray-100 text-gray-800 font-semibold cursor-not-allowed" disabled readonly>
                        <p class="text-xs text-gray-500 mt-1">Tanggal pembuatan tidak dapat diubah</p>
                    </div>
                </div>

                <div>
                    <label for="nama_member" class="block text-sm font-bold text-gray-800 mb-3">Nama Member <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_member" name="nama_member" value="{{ old('nama_member', $member->nama_member) }}" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition text-gray-800 @error('nama_member') border-red-500 @enderror" required>
                    @error('nama_member')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_telepon" class="block text-sm font-bold text-gray-800 mb-3">Nomor Telepon</label>
                    <input type="text" id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $member->no_telepon) }}" placeholder="Contoh: 081234567890" class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 transition text-gray-800 @error('no_telepon') border-red-500 @enderror">
                    @error('no_telepon')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all shadow-lg font-bold">Simpan Perubahan</button>
                    <a href="{{ route('admin.members.index') }}" class="flex-1 px-6 py-3 bg-gray-200 text-gray-800 rounded-xl hover:bg-gray-300 transition font-bold">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection