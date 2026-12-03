@extends('layouts.member')

@section('page-title', 'Buat Paper Submission')

@section('content')
<div class="mx-auto max-w-7xl">
    <a href="{{ route('member.papers.index') }}" class="mb-5 inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:border-red-200 hover:text-red-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:text-red-300">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Submission saya
    </a>

@if($eligibilityError)
    <div class="flex gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-amber-950 shadow-sm dark:border-amber-800 dark:bg-amber-950/30 dark:text-amber-100 sm:p-6" role="alert">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700 dark:bg-amber-900/60 dark:text-amber-300">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3m0 4h.01M10.3 3.86L1.82 18.5A1.7 1.7 0 003.3 21h17.4a1.7 1.7 0 001.48-2.5L13.7 3.86a1.96 1.96 0 00-3.4 0z"></path></svg>
        </div>
        <div>
            <h2 class="font-semibold">Submission belum tersedia</h2>
            <p class="mt-2 text-sm leading-6">{{ $eligibilityError }}</p>
            <p class="mt-2 text-xs text-amber-800/80 dark:text-amber-200/80">Akses submission hanya tersedia untuk anggota REPRO yang sudah dikonfirmasi Bendahara dan masih aktif.</p>
        </div>
    </div>
@else
    @if($errors->any())
        <div class="mb-5 flex gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/30 dark:text-red-200 sm:p-5" role="alert">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 4h.01M10.3 3.86L1.82 18.5A1.7 1.7 0 003.3 21h17.4a1.7 1.7 0 001.48-2.5L13.7 3.86a1.96 1.96 0 00-3.4 0z"></path></svg>
            <div>
                <p class="font-semibold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,1fr)_280px]">
    <form action="{{ route('member.papers.store') }}" method="POST" enctype="multipart/form-data" class="min-w-0 space-y-5">
        @csrf
        <section class="space-y-5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-7">
            <div class="flex items-start gap-3 border-b border-gray-100 pb-4 dark:border-gray-700">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-50 text-sm font-bold text-red-700 dark:bg-red-900/30 dark:text-red-300">01</span>
                <div>
                    <h2 class="font-semibold text-gray-900 dark:text-white">Informasi paper</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Berikan informasi utama tentang penelitian Anda.</p>
                </div>
            </div>
            <div>
                <label for="title" class="mb-2 block text-sm font-semibold text-gray-800 dark:text-gray-200">Judul paper <span class="text-red-600">*</span></label>
                <input id="title" name="title" value="{{ old('title') }}" required maxlength="500" placeholder="Masukkan judul paper" class="w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm transition placeholder:text-gray-400 focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                @error('title')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="abstract" class="mb-2 block text-sm font-semibold text-gray-800 dark:text-gray-200">Abstrak <span class="text-red-600">*</span></label>
                <textarea id="abstract" name="abstract" rows="7" required maxlength="20000" placeholder="Jelaskan tujuan, metode, hasil utama, dan kesimpulan penelitian..." class="w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-sm leading-6 text-gray-900 shadow-sm transition placeholder:text-gray-400 focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">{{ old('abstract') }}</textarea>
                @error('abstract')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="keywords" class="mb-2 block text-sm font-semibold text-gray-800 dark:text-gray-200">Keywords</label>
                <input id="keywords" name="keywords" value="{{ old('keywords') }}" maxlength="1000" placeholder="Contoh: energi, kebijakan, Indonesia" class="w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm transition placeholder:text-gray-400 focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Pisahkan setiap kata kunci dengan koma.</p>
            </div>
            <div>
                <label for="research_category" class="mb-2 block text-sm font-semibold text-gray-800 dark:text-gray-200">Kategori paper <span class="text-red-600">*</span></label>
                <input id="research_category" name="research_category" value="{{ old('research_category') }}" required maxlength="100" placeholder="Contoh: Ilmu Sosial" class="w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm transition placeholder:text-gray-400 focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                @error('research_category')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            </div>

            <div class="max-w-sm">
            <label for="language" class="mb-2 block text-sm font-semibold text-gray-800 dark:text-gray-200">Bahasa paper <span class="text-red-600">*</span></label>
            <select id="language" name="language" required class="w-full rounded-xl border-gray-300 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white">
                <option value="">Pilih bahasa</option>
                <option value="id" @selected(old('language') === 'id')>Bahasa Indonesia</option>
                <option value="en" @selected(old('language') === 'en')>English</option>
                <option value="other" @selected(old('language') === 'other')>Lainnya</option>
            </select>
            @error('language')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </section>

        <fieldset class="space-y-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-start gap-3">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-50 text-sm font-bold text-red-700 dark:bg-red-900/30 dark:text-red-300">02</span>
                    <div>
                    <legend class="text-sm font-semibold text-gray-800 dark:text-gray-200">Informasi penulis <span class="text-red-600">*</span></legend>
                    <p class="mt-1 text-xs leading-5 text-gray-500 dark:text-gray-400">Urutan penulis mengikuti urutan yang ditambahkan. Setiap afiliasi wajib diisi.</p>
                    </div>
                </div>
                <button id="add-author" type="button" class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:border-red-900 dark:bg-red-900/20 dark:text-red-300 dark:hover:bg-red-900/40">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"></path></svg>
                    Tambah penulis
                </button>
            </div>
            <div id="authors" class="space-y-3">
                @php($oldAuthors = old('authors', [['author_name' => '', 'affiliation' => '', 'email' => '']]))
                @foreach($oldAuthors as $index => $author)
                    <div class="author-card rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/50 sm:p-5">
                        <div class="mb-3 flex items-center justify-between">
                            <h3 class="author-heading text-sm font-semibold text-gray-900 dark:text-gray-100">Penulis {{ $loop->iteration }}</h3>
                            <button type="button" class="remove-author rounded-lg px-2 py-1 text-xs font-semibold text-red-700 transition hover:bg-red-50 hover:text-red-900 dark:text-red-300 dark:hover:bg-red-900/30">Hapus</button>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Nama *</label>
                                <input name="authors[{{ $index }}][author_name]" value="{{ $author['author_name'] ?? '' }}" required maxlength="255" placeholder="Nama lengkap penulis" class="w-full rounded-xl border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Afiliasi *</label>
                                <input name="authors[{{ $index }}][affiliation]" value="{{ $author['affiliation'] ?? '' }}" required maxlength="255" placeholder="Universitas atau institusi" class="w-full rounded-xl border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Email (opsional)</label>
                                <input type="email" name="authors[{{ $index }}][email]" value="{{ $author['email'] ?? '' }}" maxlength="255" placeholder="nama@email.com" class="w-full rounded-xl border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" />
                            </div>
                            <label class="flex min-h-10 items-center gap-2 self-end rounded-xl border border-gray-200 bg-white px-3 text-sm text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                                <input type="checkbox" name="authors[{{ $index }}][is_corresponding_author]" value="1" @checked(!empty($author['is_corresponding_author'])) class="rounded border-gray-300 text-red-600 focus:ring-red-500" />
                                Corresponding author
                            </label>
                        </div>
                    </div>
                @endforeach
            </div>
            @error('authors')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            @error('authors.*.author_name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
            @error('authors.*.affiliation')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        </fieldset>

        <section class="space-y-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:p-7">
            <div class="flex items-start gap-3">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-red-50 text-sm font-bold text-red-700 dark:bg-red-900/30 dark:text-red-300">03</span>
                <div>
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Dokumen paper</h2>
                    <p class="mt-1 text-xs leading-5 text-gray-500 dark:text-gray-400">Unggah naskah utama dalam format PDF.</p>
                </div>
            </div>
            <div class="rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50/70 p-5 transition hover:border-red-300 dark:border-gray-600 dark:bg-gray-900/40 sm:p-6">
                <label for="paper_file" class="mb-3 block text-sm font-semibold text-gray-800 dark:text-gray-200">File paper (PDF) <span class="text-red-600">*</span></label>
                <input id="paper_file" name="paper_file" type="file" accept=".pdf,application/pdf" required class="block w-full cursor-pointer rounded-xl border border-gray-300 bg-white text-sm text-gray-700 shadow-sm file:mr-4 file:cursor-pointer file:border-0 file:bg-red-50 file:px-4 file:py-3 file:text-sm file:font-semibold file:text-red-700 hover:file:bg-red-100 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:file:bg-red-900/30 dark:file:text-red-300" />
                <p class="mt-3 flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                    <svg class="h-4 w-4 shrink-0 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 16V4m0 0L7 9m5-5l5 5M5 14v5a1 1 0 001 1h12a1 1 0 001-1v-5"></path></svg>
                    PDF saja, maksimal {{ number_format($maxFileSizeKb / 1024, 0) }} MB.
                </p>
                @error('paper_file')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
        </section>

        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm dark:border-gray-700 dark:bg-gray-800 sm:flex-row sm:justify-end sm:p-5">
            <a href="{{ route('member.papers.index') }}" class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-700 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                Kirim Submission
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"></path></svg>
            </button>
        </div>
    </form>

    <aside class="space-y-4 xl:sticky xl:top-6">
        <section class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </span>
                <div>
                    <h2 class="font-semibold text-gray-900 dark:text-white">Sebelum mengirim</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Periksa kembali hal berikut</p>
                </div>
            </div>
            <ul class="mt-5 space-y-4 text-sm text-gray-600 dark:text-gray-300">
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300"><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 12l4 4L19 6"></path></svg></span>
                    Pastikan judul dan abstrak sesuai dengan isi naskah.
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300"><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 12l4 4L19 6"></path></svg></span>
                    Urutkan penulis dan afiliasinya dengan benar.
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-300"><svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 12l4 4L19 6"></path></svg></span>
                    Naskah harus berupa PDF dan tidak melebihi {{ number_format($maxFileSizeKb / 1024, 0) }} MB.
                </li>
            </ul>
        </section>

        <section class="rounded-2xl border border-blue-100 bg-blue-50 p-5 dark:border-blue-900/60 dark:bg-blue-950/30">
            <div class="flex gap-3">
                <svg class="h-5 w-5 shrink-0 text-blue-700 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M12 14a4 4 0 10-4-4m4 8a9 9 0 110-18 9 9 0 010 18z"></path></svg>
                <div>
                    <h2 class="text-sm font-semibold text-blue-950 dark:text-blue-100">Apa selanjutnya?</h2>
                    <p class="mt-1.5 text-xs leading-5 text-blue-800 dark:text-blue-200">Submission Anda akan tercatat untuk ditinjau. Pantau status dan permintaan revisi melalui halaman Paper Submission Saya.</p>
                </div>
            </div>
        </section>
    </aside>
    </div>

    <template id="author-template">
        <div class="author-card rounded-xl border border-gray-200 bg-gray-50/70 p-4 dark:border-gray-700 dark:bg-gray-900/50 sm:p-5">
            <div class="mb-3 flex items-center justify-between">
                <h3 class="author-heading text-sm font-semibold text-gray-900 dark:text-gray-100"></h3>
                <button type="button" class="remove-author rounded-lg px-2 py-1 text-xs font-semibold text-red-700 transition hover:bg-red-50 hover:text-red-900 dark:text-red-300 dark:hover:bg-red-900/30">Hapus</button>
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div><label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Nama *</label><input data-field="author_name" required maxlength="255" placeholder="Nama lengkap penulis" class="w-full rounded-xl border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" /></div>
                <div><label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Afiliasi *</label><input data-field="affiliation" required maxlength="255" placeholder="Universitas atau institusi" class="w-full rounded-xl border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" /></div>
                <div><label class="mb-1 block text-xs font-medium text-gray-600 dark:text-gray-400">Email (opsional)</label><input data-field="email" type="email" maxlength="255" placeholder="nama@email.com" class="w-full rounded-xl border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-sm focus:border-red-500 focus:ring-red-500 dark:border-gray-600 dark:bg-gray-900 dark:text-white" /></div>
                <label class="flex min-h-10 items-center gap-2 self-end rounded-xl border border-gray-200 bg-white px-3 text-sm text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"><input data-field="is_corresponding_author" type="checkbox" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500" />Corresponding author</label>
            </div>
        </div>
    </template>
@endif
</div>
@endsection

@section('scripts')
@if(!$eligibilityError)
<script>
    (() => {
        const authors = document.getElementById('authors');
        const template = document.getElementById('author-template');
        const addButton = document.getElementById('add-author');
        if (!authors || !template || !addButton) return;

        const renumberAuthors = () => {
            [...authors.querySelectorAll('.author-card')].forEach((card, index) => {
                card.querySelector('.author-heading').textContent = `Penulis ${index + 1}`;
                card.querySelectorAll('[data-field]').forEach((input) => {
                    input.name = `authors[${index}][${input.dataset.field}]`;
                });
            });
        };

        addButton.addEventListener('click', () => {
            if (authors.querySelectorAll('.author-card').length >= 20) return;
            authors.append(template.content.cloneNode(true));
            renumberAuthors();
        });

        authors.addEventListener('click', (event) => {
            if (!event.target.classList.contains('remove-author')) return;
            const cards = authors.querySelectorAll('.author-card');
            if (cards.length <= 1) return;
            event.target.closest('.author-card').remove();
            renumberAuthors();
        });
    })();
</script>
@endif
@endsection
