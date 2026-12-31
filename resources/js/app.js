import { renderCharts } from './charts';

renderCharts();

const search = document.querySelector('#data-search');

const menuToggle = document.querySelector('#report-navigation-toggle');
const sidebar = document.querySelector('#report-sidebar');
const sidebarBackdrop = document.querySelector('.report-sidebar__backdrop');

if (menuToggle && sidebar && sidebarBackdrop) {
    const mobileNavigation = window.matchMedia('(max-width: 720px)');
    const navigation = sidebar.querySelector('#report-navigation');
    const navigationCategories = [...sidebar.querySelectorAll('[data-navigation-category]')];

    navigationCategories.forEach((category) => {
        const storageKey = `report-navigation-category:${category.dataset.navigationCategory}`;
        const savedState = sessionStorage.getItem(storageKey);

        if (savedState !== null) {
            category.open = savedState === 'open';
        }

        category.addEventListener('toggle', () => {
            sessionStorage.setItem(storageKey, category.open ? 'open' : 'closed');
        });
    });

    const setNavigationOpen = (isOpen, returnFocus = false) => {
        const shouldOpen = mobileNavigation.matches && isOpen;

        sidebar.classList.toggle('is-open', shouldOpen);
        sidebar.inert = mobileNavigation.matches && !shouldOpen;
        sidebar.setAttribute('aria-hidden', String(mobileNavigation.matches && !shouldOpen));
        sidebarBackdrop.hidden = !shouldOpen;
        menuToggle.setAttribute('aria-expanded', String(shouldOpen));
        menuToggle.setAttribute('aria-label', shouldOpen ? 'Tutup navigasi halaman' : 'Buka navigasi halaman');
        document.body.classList.toggle('report-navigation-open', shouldOpen);

        if (returnFocus) {
            menuToggle.focus();
        }
    };

    setNavigationOpen(false);

    menuToggle.addEventListener('click', () => {
        const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';

        setNavigationOpen(!isOpen);

        if (!isOpen) {
            navigation?.querySelector('a')?.focus();
        }
    });

    sidebarBackdrop.addEventListener('click', () => setNavigationOpen(false, true));
    navigation?.addEventListener('click', (event) => {
        if (event.target instanceof Element && event.target.closest('a')) {
            setNavigationOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
            setNavigationOpen(false, true);
        }
    });

    mobileNavigation.addEventListener('change', () => setNavigationOpen(false));
}

if (search) {
    const categories = [...document.querySelectorAll('[data-category]')];
    const emptyState = document.querySelector('#search-empty');

    search.addEventListener('input', () => {
        const query = search.value.trim().toLocaleLowerCase('id');
        let visibleItems = 0;

        categories.forEach((category) => {
            const items = [...category.querySelectorAll('[data-search-item]')];
            let visibleInCategory = 0;

            items.forEach((item) => {
                const matches = item.textContent.toLocaleLowerCase('id').includes(query);
                item.hidden = !matches;
                visibleInCategory += Number(matches);
            });

            category.hidden = visibleInCategory === 0;
            visibleItems += visibleInCategory;
        });

        if (emptyState) {
            emptyState.hidden = visibleItems !== 0;
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === '/' && !['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName)) {
            event.preventDefault();
            search.focus();
        }

        if (event.key === 'Escape' && document.activeElement === search) {
            search.value = '';
            search.dispatchEvent(new Event('input'));
            search.blur();
        }
    });
}

const pagePreview = document.querySelector('[data-admin-page-preview]');

if (pagePreview) {
    const navigationNameInput = document.querySelector('[data-preview-navigation-name]');
    const categoryInput = document.querySelector('[data-preview-category-input]');
    const titleInput = document.querySelector('[data-preview-title-input]');
    const metricsInput = document.querySelector('[data-preview-metrics-input]');
    const metricsContainer = pagePreview.querySelector('[data-preview-metrics-container]');
    const metricTemplate = pagePreview.querySelector('template[data-preview-metric-template]');

    const updatePreviewText = (input, selector) => {
        const target = pagePreview.querySelector(selector);

        if (input && target) {
            target.textContent = input.value;
        }
    };

    navigationNameInput?.addEventListener('input', () => {
        const label = document.querySelector('[data-preview-navigation-label]');

        if (label) {
            label.textContent = navigationNameInput.value;
        }
    });

    categoryInput?.addEventListener('input', () => updatePreviewText(categoryInput, '[data-preview-category]'));
    titleInput?.addEventListener('input', () => updatePreviewText(titleInput, '[data-preview-title]'));

    metricsInput?.addEventListener('input', () => {
        if (!metricsContainer || !metricTemplate) {
            return;
        }

        const metrics = metricsInput.value.split(/\r?\n/).map((metric) => metric.trim()).filter(Boolean);
        const cards = metrics.map((metric) => {
            const card = metricTemplate.content.firstElementChild.cloneNode(true);
            card.querySelector('[data-preview-metric-label]').textContent = metric;

            return card;
        });

        metricsContainer.replaceChildren(...cards);
        metricsContainer.hidden = cards.length === 0;
        metricsContainer.className = `report-metrics report-metrics--${cards.length === 1 ? 'single' : (cards.length === 2 ? 'double' : 'triple')}`;
    });

    const formatPreviewNumber = (value) => new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: Number.isInteger(value) ? 0 : 2,
    }).format(value);

    const buildPreviewTable = (columns, rows) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'report-data-table-wrap';
        const table = document.createElement('table');
        table.className = 'report-data-table';
        const head = document.createElement('thead');
        const headingRow = document.createElement('tr');

        columns.forEach((label) => {
            const heading = document.createElement('th');
            heading.scope = 'col';
            heading.textContent = label;
            headingRow.append(heading);
        });

        head.append(headingRow);
        const body = document.createElement('tbody');

        rows.forEach((row) => {
            const tableRow = document.createElement('tr');

            row.forEach((cell, cellIndex) => {
                const td = document.createElement('td');
                td.textContent = cellIndex === 0 ? String(cell) : formatPreviewNumber(Number(cell) || 0);
                tableRow.append(td);
            });

            body.append(tableRow);
        });

        table.append(head, body);
        wrapper.append(table);

        return wrapper;
    };

    const parsePastedCsv = (text) => {
        const lines = text.split(/\r?\n/).map((line) => line.trim()).filter(Boolean);

        if (lines.length < 2) {
            return null;
        }

        const delimiter = (lines[0].match(/;/g) || []).length > (lines[0].match(/,/g) || []).length ? ';' : ',';
        const columns = lines[0].split(delimiter).map((cell) => cell.trim());
        const rows = lines.slice(1).map((line) => line.split(delimiter).map((cell, cellIndex) => {
            const trimmed = cell.trim();

            if (cellIndex === 0) {
                return trimmed;
            }

            const number = Number(trimmed.replace(/\./g, '').replace(',', '.'));

            return Number.isFinite(number) ? number : 0;
        }));

        return { columns, rows };
    };

    pagePreview.querySelectorAll('[data-preview-type="chart"]').forEach((block) => {
        const index = block.dataset.previewBlock;
        const titleInput = document.querySelector(`[data-preview-chart-title-input="${index}"]`);
        const hiddenInput = document.querySelector(`[data-chart-data="${index}"]`);
        const typeSelect = document.querySelector(`[data-chart-type="${index}"]`);
        const uploadInput = document.querySelector(`[data-chart-upload="${index}"]`);
        const pasteInput = document.querySelector(`[data-chart-paste="${index}"]`);
        const warning = block.querySelector('[data-preview-warning]');
        const emptyTemplate = block.querySelector('template[data-preview-empty-template]');

        const readDataset = () => {
            try {
                const parsed = JSON.parse(hiddenInput?.value || '{}');

                if (Array.isArray(parsed.columns) && Array.isArray(parsed.rows)) {
                    return { columns: parsed.columns, rows: parsed.rows };
                }
            } catch {
                // Ignore malformed JSON and fall back to an empty dataset.
            }

            return { columns: ['Kategori', 'Jumlah'], rows: [] };
        };

        const showWarning = (message) => {
            if (warning) {
                warning.hidden = false;
                warning.textContent = message;
            }
        };

        const renderPreview = () => {
            const titleElement = block.querySelector('[data-preview-chart-title]');

            if (titleElement && titleInput) {
                titleElement.textContent = titleInput.value;
            }

            const container = block.querySelector('[data-preview-chart-content]');

            if (!container) {
                return;
            }

            const dataset = readDataset();
            const type = typeSelect?.value || 'bar';

            if (dataset.rows.length === 0) {
                if (emptyTemplate) {
                    const emptyState = emptyTemplate.content.firstElementChild.cloneNode(true);
                    emptyState.setAttribute('data-preview-chart-content', '');
                    container.replaceWith(emptyState);
                }

                return;
            }

            const content = document.createElement('div');
            content.className = 'report-chart-data';
            content.setAttribute('data-preview-chart-content', '');

            if (type === 'table') {
                content.append(buildPreviewTable(dataset.columns, dataset.rows));
                container.replaceWith(content);

                return;
            }

            const canvasWrap = document.createElement('div');
            canvasWrap.className = 'report-chart-canvas';
            const canvas = document.createElement('canvas');
            canvas.dataset.chart = JSON.stringify({ type, columns: dataset.columns, rows: dataset.rows });
            canvasWrap.append(canvas);
            content.append(canvasWrap);
            container.replaceWith(content);
            renderCharts(content);
        };

        titleInput?.addEventListener('input', renderPreview);
        typeSelect?.addEventListener('change', renderPreview);

        uploadInput?.addEventListener('change', async () => {
            const [file] = uploadInput.files ?? [];

            if (!file) {
                return;
            }

            if (warning) {
                warning.hidden = true;
            }

            const body = new FormData();
            body.append('file', file);

            try {
                const response = await fetch(uploadInput.dataset.parseUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': uploadInput.dataset.csrf, Accept: 'application/json' },
                    body,
                });
                const payload = await response.json().catch(() => ({}));

                if (!response.ok) {
                    showWarning(payload?.message || 'File tidak dapat diproses.');

                    return;
                }

                if (hiddenInput) {
                    hiddenInput.value = JSON.stringify({ columns: payload.columns, rows: payload.rows });
                }

                renderPreview();
            } catch {
                showWarning('Gagal mengunggah file. Silakan coba lagi.');
            } finally {
                uploadInput.value = '';
            }
        });

        pasteInput?.addEventListener('input', () => {
            if (warning) {
                warning.hidden = true;
            }

            const text = pasteInput.value.trim();

            if (text === '') {
                if (hiddenInput) {
                    hiddenInput.value = JSON.stringify({ columns: ['Kategori', 'Jumlah'], rows: [] });
                }

                renderPreview();

                return;
            }

            const parsed = parsePastedCsv(text);

            if (parsed === null) {
                showWarning('Tempel minimal baris judul kolom dan satu baris data.');

                return;
            }

            if (hiddenInput) {
                hiddenInput.value = JSON.stringify(parsed);
            }

            renderPreview();
        });

        renderPreview();
    });

    pagePreview.querySelectorAll('[data-preview-type="note"]').forEach((block) => {
        const input = document.querySelector(`[data-preview-note-input="${block.dataset.previewBlock}"]`);
        const body = block.querySelector('[data-preview-note-body]');

        input?.addEventListener('input', () => {
            if (body) {
                body.textContent = input.value;
            }
        });

        input?.dispatchEvent(new Event('input'));
    });

    navigationNameInput?.dispatchEvent(new Event('input'));
    categoryInput?.dispatchEvent(new Event('input'));
    titleInput?.dispatchEvent(new Event('input'));
    metricsInput?.dispatchEvent(new Event('input'));
}

document.querySelectorAll('[data-photo-editor]').forEach((editor) => {
    const image = editor.querySelector('[data-photo-preview]');
    const fileInput = editor.querySelector('[data-photo-input]');

    if (!image || !fileInput) {
        return;
    }

    let previewUrl = null;

    const releasePreviewUrl = () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
    };

    fileInput.addEventListener('change', () => {
        const [file] = fileInput.files ?? [];

        if (!file) {
            return;
        }

        releasePreviewUrl();
        previewUrl = URL.createObjectURL(file);
        image.src = previewUrl;
        image.hidden = false;
    });
});
