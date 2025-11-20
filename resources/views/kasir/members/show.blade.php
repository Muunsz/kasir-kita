@extends('layout.app')

@section('title', 'Detail Member')
@section('page-title', 'Detail Member')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header with Back Button -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="{{ route('kasir.member.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">{{ $member->nama_member }}</h2>
            <p class="text-gray-600 text-sm mt-1">Lihat informasi detail member</p>
        </div>
        <a href="{{ route('kasir.member.index') }}" class="px-6 py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition font-semibold">
            Kembali
        </a>
    </div>

    <!-- Member Details Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-200 p-8">
            <h3 class="text-xl font-bold text-gray-900 mb-6 pb-4 border-b-2 border-purple-200">Informasi Member</h3>
            
            <div class="space-y-6">
                <!-- Nama Member -->
                <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-4 rounded-xl border border-purple-100">
                    <p class="text-sm text-gray-600 font-semibold">Nama Member</p>
                    <p class="text-2xl font-bold text-gray-900 mt-2">{{ $member->nama_member }}</p>
                </div>

                <!-- Nomor Member -->
                <div>
                    <p class="text-sm text-gray-600 font-semibold mb-2">Nomor Member</p>
                    <div class="flex items-center gap-2">
                        <span class="px-4 py-2 bg-purple-100 text-purple-700 rounded-lg font-mono font-bold">{{ $member->nomor_member }}</span>
                        <button onclick="copyToClipboard('{{ $member->nomor_member }}')" class="p-2 hover:bg-gray-100 rounded-lg transition">
                            <svg class="w-5 h-5 text-gray-600" fill="currentColor" viewBox="0 0 24 24"><path d="M16 1H4c-1.1 0-2 .9-2 2v14h2V3h12V1zm3 4H8c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/></svg>
                        </button>
                    </div>
                </div>

                <!-- No Telepon -->
                <div>
                    <p class="text-sm text-gray-600 font-semibold mb-2">Nomor Telepon</p>
                    <p class="text-lg text-gray-900 font-medium">{{ $member->no_telepon ?? 'Tidak ada' }}</p>
                </div>

                <!-- Action Buttons -->
                <div>
                    <p class="text-sm text-gray-600 font-semibold mb-2">Tanggal Terdaftar</p>
                    <p class="text-gray-800">{{ $member->created_at->format('d F Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Statistics Sidebar -->
        <div class="lg:col-span-1 space-y-4">
            <!-- Status Card -->
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl shadow-lg border border-green-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Status</h3>
                    <svg class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                </div>
                <p class="text-sm text-green-700 font-semibold">Aktif</p>
            </div>

            <!-- Info Card -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl shadow-lg border border-blue-200 p-6">
                <p class="text-xs text-gray-600 font-semibold mb-3">ID MEMBER</p>
                <p class="text-2xl font-bold text-gray-900">#{{ $member->id }}</p>
            </div>

            <!-- Action Button -->
            <div class="pt-4">
                <a href="{{ route('kasir.member.index') }}" class="w-full px-4 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all shadow-lg hover:shadow-xl font-semibold text-center block">
                    Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text);
        alert('Nomor member berhasil disalin!');
    }
</script>
@endsection
