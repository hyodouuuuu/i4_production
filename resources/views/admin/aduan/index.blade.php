@extends('layouts.admin')

@section('header', 'Daftar Aduan')

@section('content')
<div class="container mx-auto px-4 sm:px-8">
    <div class="py-8">
        <h2 class="text-2xl font-semibold mb-6">Daftar Aduan Masuk</h2>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-lg shadow-md overflow-hidden admin-table-wrap">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subjek</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($aduans as $i => $aduan)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $i + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $aduan->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-6 py-4">{{ $aduan->nama }}</td>
                            <td class="px-6 py-4">{{ $aduan->email }}</td>
                            <td class="px-6 py-4">{{ $aduan->subjek }}</td>
                            <td class="px-6 py-4">
                                @if ($aduan->status == 'baru')
                                    <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-semibold">Baru</span>
                                @elseif ($aduan->status == 'diproses')
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">Diproses</span>
                                @else
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">Selesai</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('admin.aduan.show', $aduan) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">Belum ada aduan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

