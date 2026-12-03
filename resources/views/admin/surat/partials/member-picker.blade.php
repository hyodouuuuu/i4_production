{{-- Modal pilih email penerima dari database anggota. Trigger: <button data-member-picker="#selector-textarea"> --}}
<div id="memberPickerModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeMemberPicker()"></div>
    <div class="relative mx-auto my-10 w-full max-w-2xl bg-white dark:bg-gray-800 rounded-xl shadow-xl overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b dark:border-gray-700">
            <h3 class="font-semibold text-gray-900 dark:text-white">Pilih Email dari Data Anggota</h3>
            <button type="button" onclick="closeMemberPicker()" class="text-gray-500 hover:text-gray-700 dark:hover:text-white">&times;</button>
        </div>

        <div class="px-5 py-3 border-b dark:border-gray-700 space-y-2">
            <input id="memberPickerSearch" type="search" autocomplete="off" placeholder="Cari nama, email, atau nomor anggota..." class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:text-white text-sm">
            <p class="text-xs text-gray-500">Minimal 2 karakter. Maksimal 25 hasil. Klik "Tambah" untuk memasukkan email ke kolom penerima.</p>
        </div>

        <div id="memberPickerResults" class="max-h-[55vh] overflow-y-auto">
            <p class="px-5 py-6 text-sm text-center text-gray-500">Ketik untuk mencari anggota.</p>
        </div>

        <div class="px-5 py-3 border-t dark:border-gray-700 flex items-center justify-between gap-3">
            <p id="memberPickerStatus" class="text-xs text-gray-500"></p>
            <button type="button" onclick="closeMemberPicker()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 dark:text-white rounded-md text-sm font-medium">Selesai</button>
        </div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('memberPickerModal');
    const searchInput = document.getElementById('memberPickerSearch');
    const results = document.getElementById('memberPickerResults');
    const status = document.getElementById('memberPickerStatus');
    const endpoint = @json(route('admin.surat.search-members'));
    let target = null;
    let timer = null;
    let lastQuery = '';

    function existingEmails(field) {
        return field.value.split(/[\r\n,;]+/).map(s => s.trim().toLowerCase()).filter(Boolean);
    }

    function addEmail(email) {
        if (!target) return;
        const list = existingEmails(target);
        if (list.includes(email.toLowerCase())) {
            status.textContent = email + ' sudah ada di daftar.';
            return;
        }
        const current = target.value.trim();
        target.value = current ? current.replace(/[,;\s]+$/, '') + ', ' + email : email;
        status.textContent = email + ' ditambahkan.';
    }

    function render(items) {
        results.textContent = '';
        if (!items.length) {
            const empty = document.createElement('p');
            empty.className = 'px-5 py-6 text-sm text-center text-gray-500';
            empty.textContent = 'Tidak ada anggota dengan email valid yang cocok.';
            results.appendChild(empty);
            return;
        }

        items.forEach(function (item) {
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between gap-3 px-5 py-3 border-b dark:border-gray-700 last:border-0';

            const info = document.createElement('div');
            info.className = 'min-w-0';

            const name = document.createElement('div');
            name.className = 'text-sm font-medium text-gray-900 dark:text-white truncate';
            name.textContent = item.nama || '(tanpa nama)';
            info.appendChild(name);

            const meta = document.createElement('div');
            meta.className = 'text-xs text-gray-500 truncate';
            meta.textContent = item.nomeranggota ? item.email + ' • ' + item.nomeranggota : item.email;
            info.appendChild(meta);

            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'shrink-0 px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded-md text-xs font-medium';
            button.textContent = 'Tambah';
            button.dataset.email = item.email;
            button.addEventListener('click', function () { addEmail(item.email); });

            row.append(info, button);
            results.appendChild(row);
        });
    }

    results.addEventListener('click', function (event) {
        const button = event.target.closest('button[data-email]');
        if (button) addEmail(button.dataset.email);
    });

    searchInput.addEventListener('input', function () {
        const query = searchInput.value.trim();
        clearTimeout(timer);
        if (query.length < 2) {
            lastQuery = '';
            results.innerHTML = '<p class="px-5 py-6 text-sm text-center text-gray-500">Ketik minimal 2 karakter.</p>';
            return;
        }
        timer = setTimeout(function () {
            if (query === lastQuery) return;
            lastQuery = query;
            results.innerHTML = '<p class="px-5 py-6 text-sm text-center text-gray-500">Mencari...</p>';
            fetch(endpoint + '?q=' + encodeURIComponent(query), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(function (response) { return response.ok ? response.json() : []; })
                .then(render)
                .catch(function () {
                    results.innerHTML = '<p class="px-5 py-6 text-sm text-center text-rose-600">Gagal memuat data anggota.</p>';
                });
        }, 300);
    });

    window.openMemberPicker = function (selector) {
        target = document.querySelector(selector);
        if (!target) return;
        status.textContent = '';
        searchInput.value = '';
        lastQuery = '';
        results.innerHTML = '<p class="px-5 py-6 text-sm text-center text-gray-500">Ketik minimal 2 karakter.</p>';
        modal.classList.remove('hidden');
        searchInput.focus();
    };

    window.closeMemberPicker = function () {
        modal.classList.add('hidden');
    };

    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-member-picker]');
        if (trigger) {
            event.preventDefault();
            window.openMemberPicker(trigger.dataset.memberPicker);
        }
    });
})();
</script>
