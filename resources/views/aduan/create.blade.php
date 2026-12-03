@extends('layouts.frontend')

@section('title', 'Kirim Aduan')

@section('content')
<div class="container mx-auto px-4 py-10">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h1 class="text-3xl font-bold text-center mb-4">Kirim Aduan</h1>
        <p class="text-center text-gray-600 mb-8">Sampaikan aduan, kritik, atau saran tanpa login.</p>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('aduan.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="nama">Nama Lengkap</label>
                <input class="w-full border rounded px-3 py-2 @error('nama') border-red-500 @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                @error('nama')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="email">Email</label>
                <input class="w-full border rounded px-3 py-2 @error('email') border-red-500 @enderror" id="email" name="email" type="email" value="{{ old('email') }}" required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2" for="subjek">Subjek</label>
                <input class="w-full border rounded px-3 py-2 @error('subjek') border-red-500 @enderror" id="subjek" name="subjek" value="{{ old('subjek') }}" required>
                @error('subjek')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2" for="pesan">Pesan Aduan</label>
                <textarea class="w-full border rounded px-3 py-2 @error('pesan') border-red-500 @enderror" id="pesan" name="pesan" rows="6" required>{{ old('pesan') }}</textarea>
                @error('pesan')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-8 rounded">
                    Kirim Aduan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
