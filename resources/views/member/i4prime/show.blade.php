@extends('layouts.member')

@section('page-title', 'Detail Artikel')

@section('content')
<a href="{{ route('member.i4prime.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 mb-6">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
    Kembali ke Daftar Artikel
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $submission->title }}</h1>
                <div class="flex flex-wrap items-center gap-4 mt-2">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Submitted: {{ $submission->date_submit }} | Klaster: {{ $submission->klaster_submit }}
                    </p>
                    @if($submission->file_path)
                        <a href="{{ route('secure.i4prime', $submission->file_path) }}" target="_blank" class="inline-flex items-center px-3 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-sm hover:bg-gray-200 dark:hover:bg-gray-600 transition">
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
    </div>

    <!-- Sidebar - Status -->
    <div class="lg:col-span-1">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Status Review</h3>
            
            <div class="space-y-4">
                <!-- Step 1 -->
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        @if($submission->decision_1)
                            <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $submission->decision_1 === 'approved' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                @if($submission->decision_1 === 'approved')
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @else
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                @endif
                            </div>
                        @else
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">1</div>
                        @endif
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Review Tahap 1</p>
                        <p class="text-xs text-gray-500">{{ $submission->date_decision_1 ?? 'Menunggu' }}</p>
                        @if($submission->catatan_1)
                            <p class="text-xs text-gray-400 mt-1">{{ $submission->catatan_1 }}</p>
                        @endif
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        @if($submission->decision_2)
                            <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $submission->decision_2 === 'approved' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                @if($submission->decision_2 === 'approved')
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @else
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                @endif
                            </div>
                        @else
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">2</div>
                        @endif
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Review Tahap 2</p>
                        <p class="text-xs text-gray-500">{{ $submission->date_decision_2 ?? 'Menunggu' }}</p>
                    </div>
                </div>

                <!-- Step 3 - Final -->
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        @if($submission->decision_3)
                            <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $submission->decision_3 === 'accepted' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                @if($submission->decision_3 === 'accepted')
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @else
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                                @endif
                            </div>
                        @else
                            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-400">3</div>
                        @endif
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Keputusan Final</p>
                        <p class="text-xs text-gray-500">{{ $submission->date_decision_4 ?? 'Menunggu' }}</p>
                    </div>
                </div>
            </div>

            @if($submission->collaborator_name)
            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <p class="text-sm text-gray-500">Collaborator:</p>
                <p class="font-medium text-gray-900 dark:text-white">{{ $submission->collaborator_name }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
