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

    const createTable = (data) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'report-data-table-wrap';
        const table = document.createElement('table');
        table.className = 'report-data-table';
        const head = document.createElement('thead');
        const headingRow = document.createElement('tr');

        ['Kategori', 'Jumlah'].forEach((label) => {
            const heading = document.createElement('th');
            heading.scope = 'col';
            heading.textContent = label;
            headingRow.append(heading);
        });

        head.append(headingRow);
        const body = document.createElement('tbody');

        data.forEach((point) => {
            const row = document.createElement('tr');
            const label = document.createElement('td');
            const value = document.createElement('td');
            label.textContent = point.label;
            value.textContent = formatPreviewNumber(point.value);
            row.append(label, value);
            body.append(row);
        });

        table.append(head, body);
        wrapper.append(table);

        return wrapper;
    };

    const createBarChart = (data, title) => {
        const chart = document.createElement('div');
        chart.className = 'report-bar-chart';
        chart.setAttribute('role', 'img');
        chart.setAttribute('aria-label', title);
        const maximumValue = Math.max(...data.map((point) => point.value));

        data.forEach((point) => {
            const item = document.createElement('div');
            item.className = 'report-bar-chart__item';
            const label = document.createElement('div');
            label.className = 'report-bar-chart__label';
            const category = document.createElement('span');
            const value = document.createElement('strong');
            category.textContent = point.label;
            value.textContent = formatPreviewNumber(point.value);
            label.append(category, value);
            const track = document.createElement('div');
            track.className = 'report-bar-chart__track';
            track.setAttribute('aria-hidden', 'true');
            const bar = document.createElement('span');
            bar.style.width = `${maximumValue > 0 ? (point.value / maximumValue) * 100 : 0}%`;
            track.append(bar);
            item.append(label, track);
            chart.append(item);
        });

        return chart;
    };

    pagePreview.querySelectorAll('[data-preview-type="chart"]').forEach((block) => {
        const index = block.dataset.previewBlock;
        const titleInput = document.querySelector(`[data-preview-chart-title-input="${index}"]`);
        const datasetInput = document.querySelector(`[data-preview-chart-dataset-input="${index}"]`);
        const warning = block.querySelector('[data-preview-warning]');
        const emptyTemplate = block.querySelector('template[data-preview-empty-template]');

        const renderChart = () => {
            const title = titleInput?.value ?? '';
            const titleElement = block.querySelector('[data-preview-chart-title]');

            if (titleElement) {
                titleElement.textContent = title;
            }

            if (!datasetInput || !emptyTemplate) {
                return;
            }

            const lines = datasetInput.value.split(/\r?\n/).map((line) => line.trim()).filter(Boolean);
            const data = [];
            let isValid = true;

            lines.forEach((line) => {
                const separator = line.indexOf('|');
                const label = separator < 0 ? '' : line.slice(0, separator).trim();
                const rawValue = separator < 0 ? '' : line.slice(separator + 1).trim();

                if (
                    label === ''
                    || !/^[+-]?(?:\d+\.?\d*|\.\d+)(?:[eE][+-]?\d+)?$/.test(rawValue)
                ) {
                    isValid = false;

                    return;
                }

                const value = Number(rawValue);

                if (!Number.isFinite(value) || value < 0 || value > 1_000_000_000_000) {
                    isValid = false;

                    return;
                }

                data.push({ label, value });
            });

            if (warning) {
                warning.hidden = isValid;
            }

            const previousContent = block.querySelector('[data-preview-chart-content]');

            if (!previousContent) {
                return;
            }

            if (!isValid || data.length === 0) {
                const emptyState = emptyTemplate.content.firstElementChild.cloneNode(true);
                emptyState.setAttribute('data-preview-chart-content', '');
                previousContent.replaceWith(emptyState);

                return;
            }

            const content = document.createElement('div');
            content.className = 'report-chart-data';
            content.setAttribute('data-preview-chart-content', '');
            content.append(block.dataset.previewSize === 'table' ? createTable(data) : createBarChart(data, title));
            previousContent.replaceWith(content);
        };

        titleInput?.addEventListener('input', renderChart);
        datasetInput?.addEventListener('input', renderChart);
        renderChart();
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
    const removeInput = editor.querySelector('[data-photo-remove]');

    if (!image || !fileInput || !removeInput) {
        return;
    }

    const savedSource = image.getAttribute('src') ?? '';
    let previewUrl = null;

    const releasePreviewUrl = () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }
    };

    if (removeInput.checked) {
        image.hidden = true;
    }

    fileInput.addEventListener('change', () => {
        const [file] = fileInput.files ?? [];

        if (!file) {
            return;
        }

        releasePreviewUrl();
        previewUrl = URL.createObjectURL(file);
        image.src = previewUrl;
        image.hidden = false;
        removeInput.checked = false;
    });

    removeInput.addEventListener('change', () => {
        fileInput.value = '';
        releasePreviewUrl();
        image.src = savedSource;
        image.hidden = removeInput.checked || savedSource === '';
    });
});
