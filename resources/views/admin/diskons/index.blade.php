@extends('layout.app')

@section('title', 'Manajemen Diskon')
@section('page-title', 'Manajemen Diskon')

@section('content')
<div class="p-6 space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Diskon</h2>
            <p class="text-gray-600 text-sm mt-1">Kelola diskon dan promosi untuk member</p>
        </div>
        <a href="{{ route('admin.diskons.create') }}" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl hover:from-blue-700 hover:to-indigo-700 transition-all shadow-md hover:shadow-lg font-medium flex items-center gap-2 transform hover:scale-105 duration-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Tambah Diskon
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 border-b-2 border-blue-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-bold text-gray-800">Nama Diskon</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-800">Persentase</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-800">Min. Belanja</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-800">Tanggal Mulai</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-800">Tanggal Berakhir</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-800">Status</th>
                        <th class="px-6 py-4 text-center text-sm font-bold text-gray-800">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($diskons as $diskon)
                        <tr class="hover:bg-blue-50 transition-colors duration-150">
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $diskon->nama_diskon }}</p>
                                    <p class="text-xs text-gray-500">ID: {{ $diskon->id }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-100 to-blue-200 text-blue-800 rounded-full font-bold text-sm shadow-sm">{{ $diskon->persentase_diskon }}%</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <p class="font-semibold text-gray-900">Rp{{ number_format($diskon->minimum_belanja, 0, ',', '.') }}</p>
                            </td>
                            <td class="px-6 py-4 text-center text-sm">
                                <p class="font-semibold text-gray-900">{{ $diskon->tanggal_mulai ? $diskon->tanggal_mulai->format('d M Y') : '-' }}</p>
                            </td>
                            <td class="px-6 py-4 text-center text-sm">
                                <p class="font-semibold text-gray-900">{{ $diskon->tanggal_berakhir->format('d M Y') }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($diskon->isActive())
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold bg-green-100 text-green-700 shadow-sm">
                                        <span class="w-2.5 h-2.5 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold bg-gray-100 text-gray-700 shadow-sm">
                                        <span class="w-2.5 h-2.5 bg-gray-400 rounded-full mr-2"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.diskons.edit', $diskon) }}" class="px-4 py-2 rounded-lg bg-yellow-100 text-yellow-700 hover:bg-yellow-200 transition text-sm font-semibold transform hover:scale-105 duration-150">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.diskons.destroy', $diskon) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus?')">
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
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                                    <p class="text-gray-500 font-bold text-lg">Belum ada diskon</p>
                                    <p class="text-gray-400 text-sm">Mulai dengan membuat diskon baru</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($diskons->hasPages())
        <div class="flex justify-center">
            {{ $diskons->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection
