@extends('layouts.admin')

@section('page-title', 'Review Artikel')

@section('content')
<a href="{{ route('admin.i4prime.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 mb-6">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    Kembali ke Daftar
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Article -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $submission->title }}</h1>
                <div class="flex flex-wrap items-center gap-4 mt-2">
                    <p class="text-sm text-gray-500">ID: {{ $submission->id_submission }} | Klaster: {{ $submission->klaster_submit }}</p>
                    @if($submission->file_path)
                        <a href="{{ route('secure.i4prime', $submission->file_path) }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm hover:bg-indigo-200 transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Download PDF
                        </a>
                    @endif
                </div>
            </div>
            
            <div class="p-6 space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Objective</h3>
                    <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $submission->objective }}</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Methodology</h3>
                    <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $submission->methodology }}</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Findings</h3>
                    <p class="text-gray-600 dark:text-gray-400 whitespace-pre-line">{{ $submission->findings }}</p>
                </div>
            </div>
        </div>

        <!-- Author Info -->
        @if($member)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Informasi Author</h3>
            <div class="flex items-center">
                <div class="w-12 h-12 bg-indigo-500 rounded-full flex items-center justify-center text-white font-bold mr-4">
                    {{ strtoupper(substr($member->nama_depan ?? 'U', 0, 1)) }}
                </div>
                <div>
                    <p class="font-medium text-gray-900 dark:text-white">{{ $member->nama_depan }}</p>
                    <p class="text-sm text-gray-500">{{ $member->institusi ?? '-' }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1 space-y-6">
        <!-- Review Form -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Berikan Keputusan</h3>
            
            <form action="{{ route('admin.i4prime.review', $submission->id_submission) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keputusan</label>
                        <select name="decision" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <option value="">Pilih...</option>
                            <option value="approved">Approve</option>
                            <option value="rejected">Reject</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Catatan</label>
                        <textarea name="catatan" rows="3" class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Catatan untuk author"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                        Submit Review
                    </button>
                </div>
            </form>
        </div>

        <!-- Assign Collaborator -->
        @if($submission->decision_2 === 'approved' && !$submission->collaborator_name)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Assign Collaborator</h3>
            <form action="{{ route('admin.i4prime.collaborator', $submission->id_submission) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <input type="text" name="collaborator_name" required class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" placeholder="Nama Collaborator">
                    </div>
                    <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        Assign
                    </button>
                </div>
            </form>
        </div>
        @endif

        <!-- Status -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Status Saat Ini</h3>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-500">Submit Date</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $submission->date_submit }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Review 1</dt>
                    <dd class="{{ $submission->decision_1 === 'approved' ? 'text-green-600' : ($submission->decision_1 === 'rejected' ? 'text-red-600' : 'text-gray-400') }}">
                        {{ $submission->decision_1 ?: 'Pending' }}
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Review 2</dt>
                    <dd class="{{ $submission->decision_2 === 'approved' ? 'text-green-600' : ($submission->decision_2 === 'rejected' ? 'text-red-600' : 'text-gray-400') }}">
                        {{ $submission->decision_2 ?: 'Pending' }}
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500">Final</dt>
                    <dd class="{{ $submission->decision_3 === 'accepted' ? 'text-green-600' : ($submission->decision_3 === 'rejected' ? 'text-red-600' : 'text-gray-400') }}">
                        {{ $submission->decision_3 ?: 'Pending' }}
                    </dd>
                </div>
                @if($submission->collaborator_name)
                <div class="flex justify-between">
                    <dt class="text-gray-500">Collaborator</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $submission->collaborator_name }}</dd>
                </div>
                @endif
            </dl>
        </div>
    </div>
</div>
@endsection
