@extends('layouts.admin')

@section('header', 'Detail Aduan')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold">Detail Aduan</h2>
            <a href="{{ route('admin.aduan.index') }}" class="text-gray-600 hover:text-gray-900 border rounded px-4 py-2">&larr; Kembali</a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 border-b pb-6">
                <div>
                    <h3 class="text-gray-500 text-sm font-bold uppercase">Nama Pengirim</h3>
                    <p class="text-lg">{{ $aduan->nama }}</p>
                </div>
                <div>
                    <h3 class="text-gray-500 text-sm font-bold uppercase">Email</h3>
                    <p class="text-lg"><a href="mailto:{{ $aduan->email }}" class="text-blue-600">{{ $aduan->email }}</a></p>
                </div>
                <div>
                    <h3 class="text-gray-500 text-sm font-bold uppercase">Tanggal Kirim</h3>
                    <p class="text-lg">{{ $aduan->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <h3 class="text-gray-500 text-sm font-bold uppercase">Status Saat Ini</h3>
                    <p class="text-lg mt-1">
                        @if ($aduan->status == 'baru')
                            <span class="px-3 py-1 bg-red-100 text-red-800 rounded font-semibold text-sm">Baru</span>
                        @elseif ($aduan->status == 'diproses')
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded font-semibold text-sm">Diproses</span>
                        @else
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded font-semibold text-sm">Selesai</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="mb-8">
                <h3 class="text-gray-500 text-sm font-bold uppercase mb-2">Subjek Aduan</h3>
                <p class="text-xl font-bold">{{ $aduan->subjek }}</p>
            </div>

            <div class="mb-8">
                <h3 class="text-gray-500 text-sm font-bold uppercase mb-2">Isi Pesan</h3>
                <div class="bg-gray-50 p-4 rounded text-gray-800 whitespace-pre-wrap">{{ $aduan->pesan }}</div>
            </div>

            <hr class="my-6">
            
            <div class="flex gap-4 items-center">
                <form action="{{ route('admin.aduan.update-status', $aduan) }}" method="POST" class="flex gap-4 w-full">
                    @csrf
                    @method('PATCH')
                    
                    <div class="flex-grow">
                        <label class="block text-gray-700 font-bold mb-2 text-sm">Ubah Status:</label>
                        <select name="status" class="border rounded px-3 py-2 w-full">
                            <option value="baru" {{ $aduan->status == 'baru' ? 'selected' : '' }}>Baru</option>
                            <option value="diproses" {{ $aduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="selesai" {{ $aduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    
                    <div class="flex items-end">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded">Simpan Status</button>
                    </div>
                </form>

                <div class="flex items-end">
                    <form action="{{ route('admin.aduan.destroy', $aduan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus aduan ini secara permanen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
