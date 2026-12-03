@extends('layouts.member')

@section('page-title', 'I4 Prime - Artikel Saya')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Artikel I4 Prime Saya</h2>
    <a href="{{ route('member.i4prime.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
        + Submit Artikel Baru
    </a>
</div>

<!-- Info Card -->
<div class="bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl p-6 text-white mb-8">
    <h3 class="text-xl font-bold mb-2">Tentang I4 Prime</h3>
    <p class="text-white/80">I4 Prime adalah platform untuk anggota untuk menerbitkan artikel ilmiah dan berkontribusi dalam pengembangan ilmu pengetahuan.</p>
</div>

<!-- Submissions List -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Submission ({{ count($submissions) }})</h3>
    </div>
    
    @if(count($submissions) > 0)
    <div class="divide-y divide-gray-200 dark:divide-gray-700">
        @foreach($submissions as $sub)
        <div class="p-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
            <div class="flex justify-between items-start">
                <div class="flex-1">
                    <a href="{{ route('member.i4prime.show', $sub->id_submission) }}" class="text-lg font-medium text-gray-900 dark:text-white hover:text-indigo-600">
                        {{ $sub->title }}
                    </a>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Klaster: {{ $sub->klaster_submit }} | Submitted: {{ $sub->date_submit }}
                    </p>
                </div>
                <div class="ml-4">
                    @if($sub->decision_3 === 'accepted')
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Diterima</span>
                    @elseif($sub->decision_3 === 'rejected' || $sub->decision_4 === 'rejected')
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">Ditolak</span>
                    @elseif($sub->collaborator_name)
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">Dalam Review</span>
                    @elseif($sub->decision_1 === 'approved')
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Review Tahap 2</span>
                    @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm">Menunggu Review</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="p-12 text-center">
        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        <h3 class="text-lg font-medium text-gray-600 dark:text-gray-400">Belum ada artikel</h3>
        <p class="text-gray-500 mt-2">Mulai submit artikel pertama Anda!</p>
        <a href="{{ route('member.i4prime.create') }}" class="inline-block mt-4 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition">
            Submit Artikel
        </a>
    </div>
    @endif
</div>
@endsection
