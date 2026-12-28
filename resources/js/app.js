const search = document.querySelector('#data-search');

const menuToggle = document.querySelector('#report-navigation-toggle');
const sidebar = document.querySelector('#report-sidebar');
const sidebarBackdrop = document.querySelector('.report-sidebar__backdrop');

if (menuToggle && sidebar && sidebarBackdrop) {
    const mobileNavigation = window.matchMedia('(max-width: 720px)');
    const navigation = sidebar.querySelector('#report-navigation');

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
