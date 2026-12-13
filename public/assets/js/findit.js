document.documentElement.classList.add('js');

const appShell = document.querySelector('[data-app-shell]');
const mobileMenuButton = document.querySelector('[data-sidebar-open]');
const desktopCollapseButton = document.querySelector('[data-sidebar-collapse]');

const closeMobileSidebar = () => {
    if (!appShell) {
        return;
    }

    appShell.classList.remove('is-sidebar-open');
    mobileMenuButton?.setAttribute('aria-expanded', 'false');
};

mobileMenuButton?.addEventListener('click', () => {
    const isOpen = appShell.classList.toggle('is-sidebar-open');
    mobileMenuButton.setAttribute('aria-expanded', String(isOpen));
});

document.querySelector('[data-sidebar-close]')?.addEventListener('click', closeMobileSidebar);
document.querySelectorAll('.sidebar-nav a').forEach((link) => {
    link.addEventListener('click', closeMobileSidebar);
});

desktopCollapseButton?.addEventListener('click', () => {
    const isCollapsed = appShell.classList.toggle('is-collapsed');
    desktopCollapseButton.setAttribute('aria-pressed', String(isCollapsed));
    desktopCollapseButton.setAttribute('aria-label', isCollapsed ? 'Lebarkan sidebar' : 'Ciutkan sidebar');
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeMobileSidebar();
        document.querySelectorAll('dialog[open]').forEach((dialog) => dialog.close());
    }
});

document.querySelectorAll('[data-photo-input]').forEach((input) => {
    const preview = input.parentElement.querySelector('[data-photo-preview]');
    const image = preview?.querySelector('img');
    let previewUrl = null;

    if (!preview || !image) {
        return;
    }

    const releasePreviewUrl = () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
    };

    input.addEventListener('change', () => {
        releasePreviewUrl();

        const file = input.files?.[0];
        if (!file) {
            preview.hidden = true;
            image.removeAttribute('src');
            return;
        }

        previewUrl = URL.createObjectURL(file);
        image.src = previewUrl;
        preview.hidden = false;
    });

    window.addEventListener('beforeunload', releasePreviewUrl, { once: true });
});

document.querySelectorAll('[data-dialog-open]').forEach((button) => {
    button.addEventListener('click', () => {
        const dialog = document.getElementById(button.dataset.dialogOpen);
        if (dialog instanceof HTMLDialogElement) {
            dialog.showModal();
        }
    });
});

document.querySelectorAll('[data-dialog-close]').forEach((button) => {
    button.addEventListener('click', () => button.closest('dialog')?.close());
});

const handoverDialog = document.getElementById('handover-dialog');
if (handoverDialog instanceof HTMLDialogElement && handoverDialog.hasAttribute('data-auto-open')) {
    handoverDialog.showModal();
}

document.querySelectorAll('[data-record-filter]').forEach((button) => {
    button.addEventListener('click', () => {
        const selectedFilter = button.dataset.recordFilter;
        const searchTerm = document.querySelector('[data-record-search]')?.value.trim().toLowerCase() || '';
        const rows = [...document.querySelectorAll('[data-record-row]')];
        let visibleCount = 0;

        document.querySelectorAll('[data-record-filter]').forEach((filterButton) => {
            const isSelected = filterButton === button;
            filterButton.classList.toggle('is-selected', isSelected);
            filterButton.setAttribute('aria-pressed', String(isSelected));
        });

        rows.forEach((row) => {
            const matchesStatus = selectedFilter === 'all' || row.dataset.status === selectedFilter;
            const matchesSearch = !searchTerm || row.dataset.search.includes(searchTerm);
            row.hidden = !(matchesStatus && matchesSearch);
            if (!row.hidden) {
                visibleCount += 1;
            }
        });

        const emptyState = document.querySelector('[data-record-empty]');
        if (emptyState) {
            emptyState.hidden = visibleCount > 0;
        }
    });
});

const handoverSearch = document.querySelector('[data-record-search]');
handoverSearch?.addEventListener('input', () => {
    document.querySelector('.filter-chip.is-selected')?.click();
});

document.querySelectorAll('[data-print-bast]').forEach((button) => {
    button.addEventListener('click', () => {
        const sheet = button.closest('.bast-sheet');
        if (!sheet) {
            return;
        }

        sheet.classList.add('is-print-target');
        document.body.classList.add('printing-bast');
        window.print();
        window.addEventListener('afterprint', () => {
            sheet.classList.remove('is-print-target');
            document.body.classList.remove('printing-bast');
        }, { once: true });
    });
});
