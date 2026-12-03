@extends('layouts.member')

@section('page-title', 'Persetujuan Publikasi')

@section('content')
<div class="mb-5">
    <a href="{{ route('member.papers.show', $paperSubmission) }}" class="text-sm font-semibold text-red-700 hover:text-red-900 dark:text-red-300">← Kembali ke detail submission</a>
</div>

@if(session('success'))
    <div class="mb-5 rounded-lg border border-green-300 bg-green-50 p-4 text-sm text-green-800 dark:border-green-800 dark:bg-green-950/40 dark:text-green-200">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-5 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-200">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif

<section class="rounded-xl bg-white p-5 shadow-sm dark:bg-gray-800 sm:p-7">
    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ $paperSubmission->submission_code }}</p>
    <h1 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">Persetujuan publikasi paper</h1>
    <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">Pastikan informasi di bawah sudah benar. Informasi ini akan menjadi metadata publikasi. PDF tetap hanya dapat diakses melalui akun anggota yang login.</p>

    @if($latestConsent && ! $currentConsent)
        <div class="mt-5 rounded-lg border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-200">
            Informasi publikasi berubah sejak keputusan sebelumnya. Keputusan lama tidak berlaku; tinjau versi terbaru sebelum memilih kembali.
        </div>
    @endif

    <dl class="mt-6 grid gap-4 border-t border-gray-200 pt-5 text-sm dark:border-gray-700 sm:grid-cols-2">
        <div class="sm:col-span-2"><dt class="font-semibold text-gray-500 dark:text-gray-400">Judul</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $publicationSnapshot['title'] }}</dd></div>
        <div><dt class="font-semibold text-gray-500 dark:text-gray-400">Kategori</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $publicationSnapshot['research_category'] ?: '-' }}</dd></div>
        <div><dt class="font-semibold text-gray-500 dark:text-gray-400">Bahasa</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ strtoupper($publicationSnapshot['language'] ?: '-') }}</dd></div>
        <div class="sm:col-span-2"><dt class="font-semibold text-gray-500 dark:text-gray-400">Keywords</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ implode(', ', $publicationSnapshot['keywords'] ?: []) ?: '-' }}</dd></div>
        <div class="sm:col-span-2"><dt class="font-semibold text-gray-500 dark:text-gray-400">Abstract</dt><dd class="mt-1 whitespace-pre-line text-gray-900 dark:text-white">{{ $publicationSnapshot['abstract'] ?: '-' }}</dd></div>
    </dl>

    <div class="mt-6 border-t border-gray-200 pt-5 dark:border-gray-700">
        <h2 class="font-semibold text-gray-900 dark:text-white">Penulis dan afiliasi</h2>
        <ol class="mt-3 space-y-2">
            @foreach($publicationSnapshot['authors'] as $author)
                <li class="rounded-lg bg-gray-50 p-3 text-sm dark:bg-gray-900">
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $author['author_order'] }}. {{ $author['author_name'] }}</p>
                    <p class="mt-1 text-gray-600 dark:text-gray-400">{{ $author['affiliation'] ?: '-' }}</p>
                </li>
            @endforeach
        </ol>
    </div>

    <div class="mt-6 border-t border-gray-200 pt-5 dark:border-gray-700">
        <h2 class="font-semibold text-gray-900 dark:text-white">Informasi publikasi tambahan</h2>
        <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
            @foreach([
                'DOI' => $publicationSnapshot['publication']['doi'],
                'Sitasi' => $publicationSnapshot['publication']['citation'],
                'Lisensi' => $publicationSnapshot['publication']['license'],
                'Tanggal publikasi' => $publicationSnapshot['publication']['publication_date'],
                'Penerbit' => $publicationSnapshot['publication']['publisher'],
                'URL publikasi' => $publicationSnapshot['publication']['additional_metadata']['url'] ?? null,
                'Volume' => $publicationSnapshot['publication']['volume'],
                'Edisi' => $publicationSnapshot['publication']['issue'],
                'Halaman' => $publicationSnapshot['publication']['page_range'],
            ] as $label => $value)
                @if($value)
                    <div><dt class="font-semibold text-gray-500 dark:text-gray-400">{{ $label }}</dt><dd class="mt-1 text-gray-900 dark:text-white">{{ $value }}</dd></div>
                @endif
            @endforeach
            @foreach($publicationSnapshot['publication']['additional_metadata'] as $key => $value)
                <div><dt class="font-semibold text-gray-500 dark:text-gray-400">{{ $key }}</dt><dd class="mt-1 break-words text-gray-900 dark:text-white">{{ is_scalar($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</dd></div>
            @endforeach
        </dl>
    </div>

    <div class="mt-6 rounded-lg bg-gray-50 p-4 text-sm text-gray-700 dark:bg-gray-900 dark:text-gray-300">
        <p class="font-semibold">Pernyataan persetujuan</p>
        <p class="mt-1">Saya telah memeriksa metadata di atas dan memahami bahwa persetujuan ini mencatat keputusan untuk versi informasi tersebut. Perubahan metadata memerlukan keputusan baru. Keputusan yang sudah dikirim tidak dapat diubah.</p>
    </div>

    @if($currentConsent)
        <div class="mt-5 rounded-lg {{ $currentConsent->decision === 'approved' ? 'bg-green-50 text-green-900 dark:bg-green-950/40 dark:text-green-200' : 'bg-red-50 text-red-900 dark:bg-red-950/40 dark:text-red-200' }} p-4 text-sm">
            Keputusan Anda untuk versi informasi ini telah tercatat sebagai <strong>{{ $currentConsent->decision === 'approved' ? 'Setuju' : 'Tolak' }}</strong> pada {{ $currentConsent->responded_at?->format('d M Y H:i') }}. Keputusan tidak dapat diubah.
        </div>
    @else
        <div class="mt-5 flex flex-col gap-3 sm:flex-row">
            <form action="{{ route('member.papers.publication-consent.store', $paperSubmission) }}" method="POST" data-confirm="Apakah Anda menyetujui publikasi dengan informasi yang ditampilkan?">
                @csrf
                <input type="hidden" name="decision" value="approved">
                <button type="submit" class="rounded-lg bg-green-700 px-4 py-2 font-semibold text-white hover:bg-green-800">Setuju publikasi</button>
            </form>
            <form action="{{ route('member.papers.publication-consent.store', $paperSubmission) }}" method="POST" data-confirm="Apakah Anda yakin menolak publikasi paper ini?">
                @csrf
                <input type="hidden" name="decision" value="rejected">
                <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 font-semibold text-red-700 hover:bg-red-50 dark:border-red-800 dark:text-red-300 dark:hover:bg-red-950/30">Tolak publikasi</button>
            </form>
        </div>
    @endif
</section>
@endsection
