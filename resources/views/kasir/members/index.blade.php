@extends('layout.app')

@section('title', 'Daftar Member')
@section('page-title', 'Daftar Member')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header with Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Kelola Member</h2>
            <p class="text-gray-600 text-sm mt-1">Lihat dan kelola semua anggota yang terdaftar</p>
        </div>
        <a href="{{ route('kasir.member.create') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg hover:from-purple-700 hover:to-pink-700 transition-all shadow-lg hover:shadow-xl font-semibold">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4a1 1 0 0 1 1 1v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6V5a1 1 0 0 1 1-1z"/></svg>
            Tambah Member
        </a>
    </div>

    <!-- Members Table -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gradient-to-r from-purple-50 to-pink-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Nama Member</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Member ID</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">Tanggal Daftar</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-700">No Telepon</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($members as $member)
                        <tr class="hover:bg-purple-50 transition-colors">
                            <td class="px-6 py-4">
                                <span class="font-semibold text-gray-900">{{ $member->nama_member }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-lg font-mono text-xs font-semibold">{{ $member->nomor_member }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <span class="text-sm">{{ $member->created_at->format('d/m/Y H:i') }}</span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $member->no_telepon ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <!-- Changed button from selecting to viewing details -->
                                <a href="{{ route('kasir.member.show', $member) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-lg hover:from-blue-600 hover:to-indigo-700 transition font-semibold text-sm">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.196A6 6 0 003 19v1z" /></svg>
                                <p class="text-gray-500 font-medium text-lg">Belum ada member</p>
                                <a href="{{ route('kasir.member.create') }}" class="inline-block mt-4 px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition font-semibold">
                                    Buat Member Pertama
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($members->hasPages())
        <div class="flex justify-center">
            {{ $members->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
