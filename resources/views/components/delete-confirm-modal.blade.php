<dialog id="delete-confirm-modal"
        aria-labelledby="delete-confirm-title"
        aria-describedby="delete-confirm-message"
        closedby="any"
        class="fixed inset-0 z-[400] m-auto w-[calc(100%-2rem)] max-w-md p-0 bg-white border-2 border-[#111111] text-[#111111] shadow-[6px_6px_0px_#111111] rounded-none flex-col overflow-hidden">

    <!-- Top Mondrian Danger Ribbon -->
    <div class="grid grid-cols-12 h-2 border-b-2 border-[#111111] shrink-0" aria-hidden="true">
        <div class="col-span-6 bg-[#DC2626] border-r-2 border-[#111111]"></div>
        <div class="col-span-3 bg-[#FF8C00] border-r-2 border-[#111111]"></div>
        <div class="col-span-3 bg-[#FFD700]"></div>
    </div>

    <!-- Header -->
    <div class="p-4 sm:p-5 border-b-2 border-[#111111] flex items-start justify-between gap-3 bg-white shrink-0">
        <div class="flex items-start gap-3 min-w-0">
            <div class="w-11 h-11 bg-[#DC2626] text-white border-2 border-[#111111] flex items-center justify-center shrink-0" aria-hidden="true">
                <i class="fa-solid fa-trash-can text-base"></i>
            </div>
            <div class="min-w-0 space-y-0.5">
                <span class="text-[11px] font-mono font-bold text-[#991B1B] uppercase tracking-wider block">
                    Konfirmasi Hapus
                </span>
                <h1 id="delete-confirm-title" class="font-bold text-[#111111] text-base sm:text-lg leading-snug">
                    Hapus Data Ini?
                </h1>
            </div>
        </div>
        <button type="button" id="delete-confirm-close" aria-label="Tutup dialog konfirmasi hapus"
                class="min-w-[44px] min-h-[44px] w-11 h-11 border-2 border-[#111111] bg-white hover:bg-[#FFD700] text-[#111111] flex items-center justify-center transition-colors cursor-pointer shrink-0">
            <i class="fa-solid fa-xmark text-base" aria-hidden="true"></i>
        </button>
    </div>

    <!-- Body -->
    <div class="p-4 sm:p-5 space-y-3.5 bg-white">
        <div class="p-3.5 bg-[#F4F4F4] border-2 border-[#111111] space-y-1">
            <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-[#525252] block">
                Target Data
            </span>
            <div id="delete-confirm-entity" class="font-bold text-sm text-[#111111] break-words">
                -
            </div>
            <div id="delete-confirm-meta" class="text-xs font-mono font-bold text-[#991B1B] break-words hidden"></div>
        </div>

        <p id="delete-confirm-message" class="text-xs sm:text-sm text-[#374151] leading-relaxed">
            Apakah Anda yakin ingin menghapus data ini?
        </p>

        <div class="bg-[#FEF2F2] border-l-4 border-[#DC2626] px-3 py-2 flex items-center gap-2 text-xs font-medium text-[#991B1B]">
            <i class="fa-solid fa-triangle-exclamation shrink-0" aria-hidden="true"></i>
            <span>Data yang sudah dihapus bersifat permanen dan tidak dapat dikembalikan.</span>
        </div>
    </div>

    <!-- Footer Actions -->
    <div class="p-4 sm:px-5 border-t-2 border-[#111111] bg-[#F4F4F4] flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 shrink-0">
        <button type="button" id="delete-confirm-cancel" autofocus
                class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 bg-white hover:bg-[#FFD700] text-[#111111] border-2 border-[#111111] font-bold text-xs transition-colors cursor-pointer">
            Batal
        </button>
        <button type="button" id="delete-confirm-submit"
                class="w-full sm:w-auto min-h-[44px] px-5 py-2.5 bg-[#DC2626] hover:bg-[#B91C1C] text-white border-2 border-[#111111] font-bold text-xs transition-colors cursor-pointer inline-flex items-center justify-center gap-2">
            <i class="fa-solid fa-trash-can text-xs" aria-hidden="true"></i>
            <span id="delete-confirm-btn-label">Ya, Hapus Data</span>
        </button>
    </div>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('delete-confirm-modal');
    if (!modal || typeof modal.showModal !== 'function') return;

    const titleEl = document.getElementById('delete-confirm-title');
    const entityEl = document.getElementById('delete-confirm-entity');
    const metaEl = document.getElementById('delete-confirm-meta');
    const messageEl = document.getElementById('delete-confirm-message');
    const submitBtn = document.getElementById('delete-confirm-submit');
    const submitLabelEl = document.getElementById('delete-confirm-btn-label');
    const cancelBtn = document.getElementById('delete-confirm-cancel');
    const closeBtn = document.getElementById('delete-confirm-close');

    let pendingForm = null;

    // Intercept any form marked with data-confirm-delete
    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (!form.hasAttribute('data-confirm-delete')) return;
        if (form.dataset.deleteConfirmed === 'true') return;

        event.preventDefault();
        pendingForm = form;

        titleEl.textContent = form.dataset.confirmTitle || 'Hapus Data Ini?';
        entityEl.textContent = form.dataset.confirmEntity || 'Data Terpilih';

        const meta = (form.dataset.confirmMeta || '').trim();
        if (meta) {
            metaEl.textContent = meta;
            metaEl.classList.remove('hidden');
        } else {
            metaEl.textContent = '';
            metaEl.classList.add('hidden');
        }

        messageEl.textContent = form.dataset.confirmMessage || 'Apakah Anda yakin ingin menghapus data ini?';
        submitLabelEl.textContent = form.dataset.confirmButton || 'Ya, Hapus Data';
        submitBtn.disabled = false;

        modal.showModal();
    });

    function closeDeleteModal() {
        if (modal.open) {
            modal.close('cancel');
        }
    }

    cancelBtn.addEventListener('click', closeDeleteModal);
    closeBtn.addEventListener('click', closeDeleteModal);

    submitBtn.addEventListener('click', function () {
        if (!pendingForm) {
            closeDeleteModal();
            return;
        }
        const formToSubmit = pendingForm;
        submitBtn.disabled = true;
        submitLabelEl.textContent = 'Menghapus...';
        formToSubmit.dataset.deleteConfirmed = 'true';
        modal.close('confirm');
        formToSubmit.submit();
    });

    modal.addEventListener('close', function () {
        if (modal.returnValue !== 'confirm') {
            pendingForm = null;
        }
        modal.returnValue = '';
        submitBtn.disabled = false;
    });

    // Fallback light-dismiss for browsers without native closedby="any"
    if (!('closedBy' in HTMLDialogElement.prototype)) {
        let pressedOutside = false;
        const isOutside = function (e) {
            const rect = modal.getBoundingClientRect();
            return e.clientX < rect.left || e.clientX > rect.right || e.clientY < rect.top || e.clientY > rect.bottom;
        };
        modal.addEventListener('pointerdown', function (e) {
            pressedOutside = isOutside(e);
        });
        modal.addEventListener('pointerup', function (e) {
            if (pressedOutside && isOutside(e)) {
                closeDeleteModal();
            }
            pressedOutside = false;
        });
    }
});
</script>
