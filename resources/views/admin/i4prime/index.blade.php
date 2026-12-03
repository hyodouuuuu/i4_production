@extends('layouts.admin')

@section('page-title', 'I4 Prime - Semua Artikel')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Manajemen I4 Prime</h2>
    <a href="{{ route('admin.i4prime.pending') }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition">
        Lihat Pending Review
    </a>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
        <p class="text-gray-500 dark:text-gray-400 text-sm">Total Submission</p>
        <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $submissions->count() }}</p>
    </div>
</div>

<!-- Submissions Table -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm">
    <div class="overflow-x-auto p-4 md:p-6">
        <table class="w-full datatable stripe hover">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Author</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Klaster</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($submissions as $sub)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $sub->id_submission }}</td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900 dark:text-white max-w-xs truncate">{{ $sub->title }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $sub->username }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ Str::limit($sub->klaster_submit, 20) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($sub->decision_3 === 'accepted')
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Diterima</span>
                        @elseif($sub->decision_3 === 'rejected' || $sub->decision_4 === 'rejected')
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">Ditolak</span>
                        @elseif($sub->decision_1 === 'approved')
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded-full">Review</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">Pending</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $sub->date_submit }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.i4prime.show', $sub->id_submission) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Review</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada submission</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
