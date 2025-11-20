@extends('layout.app')

@section('title', 'Manajemen Member')
@section('page-title', 'Manajemen Member')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Member</h2>
            <p class="text-gray-600 text-sm mt-1">Kelola data member dan loyalitas pelanggan</p>
        </div>
        <a href="{{ route('admin.members.create') }}" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-xl hover:from-purple-700 hover:to-pink-700 transition-all shadow-md hover:shadow-lg font-medium flex items-center gap-2 transform hover:scale-105 duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Tambah Member
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-purple-50 to-pink-50 border-b-2 border-purple-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-800">Nama Member</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-800">Member ID</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-800">Tanggal Daftar</th>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-800">Telepon</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-800">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($members as $member)
                        <tr class="hover:bg-purple-50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-400 to-pink-400 flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($member->nama_member, 0, 1)) }}
                                    </div>
                                    <p class="font-semibold text-gray-900">{{ $member->nama_member }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 bg-purple-100 text-purple-700 rounded-lg font-mono text-sm font-semibold">{{ $member->nomor_member }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <span class="text-sm">{{ $member->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-600 font-medium">{{ $member->no_telepon ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.members.edit', $member) }}" class="px-4 py-2 rounded-lg bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition text-sm font-semibold transform hover:scale-105 duration-150">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.members.destroy', $member) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-4 py-2 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition text-sm font-semibold transform hover:scale-105 duration-150">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                    <p class="text-gray-500 font-bold text-lg">Belum ada member</p>
                                    <p class="text-gray-400 text-sm">Mulai dengan menambah member baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($members->hasPages())
        <div class="flex justify-center">
            {{ $members->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
