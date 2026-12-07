<div id="json-preview-modal" class="hidden fixed inset-0 z-50 bg-brand-950/70 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-gray-200 max-w-3xl w-full overflow-hidden flex flex-col max-h-[85vh]">
        <div class="bg-brand-900 text-white px-5 py-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
                <i data-lucide="braces" class="w-4 h-4 text-emerald-300 shrink-0"></i>
                <h3 id="json-modal-title" class="font-bold text-sm truncate">Preview JSON API</h3>
                <span id="json-modal-url" class="text-[11px] font-mono text-emerald-200/80 hidden sm:inline truncate"></span>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <button type="button" onclick="copyJsonModal()"
                        class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition flex items-center gap-1">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span id="json-copy-label">Salin</span>
                </button>
                <a id="json-modal-raw-link" href="#" target="_blank"
                   class="px-3 py-1.5 rounded-lg bg-brand-800 hover:bg-brand-700 text-emerald-100 text-xs font-semibold transition">
                    Tab Baru
                </a>
                <button type="button" onclick="closeJsonModal()"
                        class="p-1.5 rounded-lg hover:bg-brand-800 text-emerald-200 hover:text-white transition">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
        <div class="p-4 bg-[#0f172a] text-emerald-300 overflow-auto flex-1 text-xs font-mono leading-relaxed">
            <pre id="json-modal-body" class="whitespace-pre-wrap break-words">Memuat data JSON...</pre>
        </div>
    </div>
</div>
<script>
    function openJsonModal(url, title) {
        const modal = document.getElementById('json-preview-modal');
        const body = document.getElementById('json-modal-body');
        document.getElementById('json-modal-title').textContent = title || 'Preview JSON API';
        document.getElementById('json-modal-url').textContent = url;
        document.getElementById('json-modal-raw-link').href = url;
        document.getElementById('json-copy-label').textContent = 'Salin';
        body.textContent = 'Memuat data JSON...';
        modal.classList.remove('hidden');

        fetch(url, { credentials: 'same-origin' })
            .then(r => r.json())
            .then(data => {
                body.textContent = JSON.stringify(data, null, 2);
            })
            .catch(() => {
                body.textContent = 'Gagal memuat data JSON.';
            });
    }

    function closeJsonModal() {
        document.getElementById('json-preview-modal').classList.add('hidden');
    }

    function copyJsonModal() {
        const text = document.getElementById('json-modal-body').textContent;
        navigator.clipboard?.writeText(text);
        document.getElementById('json-copy-label').textContent = 'Tersalin!';
        setTimeout(() => {
            document.getElementById('json-copy-label').textContent = 'Salin';
        }, 1500);
    }

    document.getElementById('json-preview-modal')?.addEventListener('click', function (e) {
        if (e.target === this) closeJsonModal();
    });
</script>
