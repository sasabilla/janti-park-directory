import { getFacilityIconSvg } from './facility-icons';

export function initJantiMap(rootEl, facilities, options = {}) {
    if (!rootEl) return;

    const config = typeof options === 'string'
        ? { initialSlug: options, isKiosk: false, idleTimeoutSeconds: 60 }
        : { initialSlug: null, isKiosk: false, idleTimeoutSeconds: 60, ...options };

    const viewport = rootEl.querySelector('[data-map-viewport]');
    const stage = rootEl.querySelector('[data-map-stage]');
    const pinLayer = rootEl.querySelector('[data-pin-layer]');
    const listContainer = rootEl.querySelector('[data-facility-list]');
    const countBadge = rootEl.querySelector('[data-facility-count]');
    const searchInput = rootEl.querySelector('[data-search-input]');
    const zoneSelect = rootEl.querySelector('[data-zone-select]');
    const categoryButtons = rootEl.querySelectorAll('[data-category-btn]');
    const quickButtons = rootEl.querySelectorAll('[data-quick-slug]');
    const resetAllButtons = rootEl.querySelectorAll('[data-reset-all]');

    const detailCard = rootEl.querySelector('[data-detail-card]');
    const detailIcon = rootEl.querySelector('[data-detail-icon]');
    const detailName = rootEl.querySelector('[data-detail-name]');
    const detailCategory = rootEl.querySelector('[data-detail-category]');
    const detailZone = rootEl.querySelector('[data-detail-zone]');
    const detailDesc = rootEl.querySelector('[data-detail-desc]');
    const detailHours = rootEl.querySelector('[data-detail-hours]');
    const detailAccess = rootEl.querySelector('[data-detail-access]');
    const detailClose = rootEl.querySelector('[data-detail-close]');

    const zoomInBtn = rootEl.querySelector('[data-zoom-in]');
    const zoomOutBtn = rootEl.querySelector('[data-zoom-out]');
    const zoomResetBtn = rootEl.querySelector('[data-zoom-reset]');

    const tabMapBtn = rootEl.querySelector('[data-tab-map]');
    const tabListBtn = rootEl.querySelector('[data-tab-list]');
    const sidebarPane = rootEl.querySelector('[data-sidebar-pane]');
    const mapPane = rootEl.querySelector('[data-map-pane]');

    const idleNotice = rootEl.querySelector('[data-idle-notice]');
    const idleSecondsEl = rootEl.querySelector('[data-idle-seconds]');
    const infoModal = document.getElementById('infoModal');

    let activeCategory = 'all';
    let activeZone = 'all';
    let searchQuery = '';
    let selectedId = null;

    // Pan & Zoom state
    let scale = 1;
    let translateX = 0;
    let translateY = 0;
    let isDragging = false;
    let dragMoved = false;
    let startX = 0;
    let startY = 0;

    const MIN_SCALE = 0.85;
    const MAX_SCALE = 3.2;

    function clamp(val, min, max) {
        return Math.min(Math.max(val, min), max);
    }

    function applyTransform(animate = false) {
        stage.style.transition = animate ? 'transform 260ms cubic-bezier(0.22, 1, 0.36, 1)' : 'none';
        stage.style.transform = `translate(${translateX}px, ${translateY}px) scale(${scale})`;
    }

    function resetView() {
        scale = 1;
        translateX = 0;
        translateY = 0;
        applyTransform(true);
    }

    function syncCategoryButtons() {
        categoryButtons.forEach((b) => {
            const isActive = b.dataset.categoryBtn === activeCategory;
            b.dataset.active = isActive ? 'true' : 'false';
            b.classList.toggle('ring-2', isActive);
            b.classList.toggle('ring-slate-900', isActive);
            b.classList.toggle('bg-slate-900', isActive && b.dataset.categoryBtn === 'all');
            b.classList.toggle('text-white', isActive && b.dataset.categoryBtn === 'all');
        });
    }

    function syncQuickButtons() {
        const selectedFacility = facilities.find((f) => f.id === selectedId);
        const selectedSlug = selectedFacility?.slug || null;
        quickButtons.forEach((btn) => {
            const isActive = btn.dataset.quickSlug === selectedSlug;
            btn.classList.toggle('ring-2', isActive);
            btn.classList.toggle('ring-sky-600', isActive);
            btn.classList.toggle('bg-sky-50', isActive);
        });
    }

    function resetAll() {
        activeCategory = 'all';
        activeZone = 'all';
        searchQuery = '';
        selectedId = null;

        if (searchInput) searchInput.value = '';
        if (zoneSelect) zoneSelect.value = 'all';
        detailCard?.classList.add('hidden');
        infoModal?.classList.add('hidden');

        syncCategoryButtons();
        resetView();
        setMobileTab('map');
        render();
    }

    function isDefaultState() {
        const modalClosed = !infoModal || infoModal.classList.contains('hidden');
        return (
            activeCategory === 'all' &&
            activeZone === 'all' &&
            searchQuery === '' &&
            selectedId === null &&
            modalClosed &&
            Math.abs(scale - 1) < 0.05 &&
            Math.abs(translateX) < 5 &&
            Math.abs(translateY) < 5
        );
    }

    function focusFacilityOnMap(facility) {
        const vpRect = viewport.getBoundingClientRect();
        const stageWidth = stage.offsetWidth;

        if (!vpRect.width || !stageWidth) return;

        const targetScale = Math.max(scale, 1.75);
        const pointX = (facility.coord_x / 100) * stageWidth;
        const pointY = (facility.coord_y / 100) * stage.offsetHeight;

        scale = clamp(targetScale, MIN_SCALE, MAX_SCALE);
        translateX = vpRect.width / 2 - pointX * scale;
        translateY = vpRect.height / 2 - pointY * scale;

        applyTransform(true);
    }

    function getFilteredFacilities() {
        const q = searchQuery.trim().toLowerCase();
        return facilities.filter((f) => {
            const matchCat = activeCategory === 'all' || f.category?.slug === activeCategory;
            const matchZone = activeZone === 'all' || f.zone?.slug === activeZone;
            if (!matchCat || !matchZone) return false;
            if (!q) return true;

            const haystack = [
                f.name,
                f.description,
                f.tags || '',
                f.category?.name || '',
                f.zone?.name || '',
            ].join(' ').toLowerCase();

            return haystack.includes(q);
        });
    }

    function selectFacility(facility, shouldFocus = true) {
        selectedId = facility.id;

        if (shouldFocus) {
            setMobileTab('map');
            requestAnimationFrame(() => focusFacilityOnMap(facility));
        }

        const color = facility.category?.color_hex || '#0284C7';
        if (detailIcon) {
            detailIcon.style.backgroundColor = color;
            detailIcon.innerHTML = getFacilityIconSvg(facility.icon || 'map-pin', 'h-5 w-5 text-white');
        }
        detailName.textContent = facility.name;
        detailCategory.textContent = facility.category?.name || 'Fasilitas';
        detailCategory.style.backgroundColor = `${color}1A`;
        detailCategory.style.color = color;
        detailZone.textContent = facility.zone?.name || '-';
        detailDesc.textContent = facility.description;
        detailHours.textContent = facility.open_hours || '08.00 - 16.00 WIB';
        detailAccess.textContent = facility.is_accessible ? 'Ramah Kursi Roda' : 'Akses Terbatas / Tangga';
        detailAccess.className = facility.is_accessible
            ? 'inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700'
            : 'inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-amber-700';

        detailCard.classList.remove('hidden');
        render();
    }

    function renderPins(filtered) {
        pinLayer.innerHTML = '';

        filtered.forEach((f) => {
            const isSelected = f.id === selectedId;
            const color = f.category?.color_hex || '#0284C7';

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.style.left = `${f.coord_x}%`;
            btn.style.top = `${f.coord_y}%`;
            btn.setAttribute('aria-label', f.name);
            btn.className = [
                'group absolute -translate-x-1/2 -translate-y-full focus:outline-none',
                isSelected ? 'z-30' : 'z-10 hover:z-20',
            ].join(' ');

            const pinSizeClass = config.isKiosk ? 'h-9 w-9' : 'h-8 w-8';
            const iconClass = config.isKiosk ? 'h-5 w-5 text-white' : 'h-4 w-4 text-white';
            const iconSvg = getFacilityIconSvg(f.icon || 'map-pin', iconClass);

            btn.innerHTML = `
                <span class="relative flex flex-col items-center">
                    <span class="mb-1 whitespace-nowrap rounded-md px-2 py-0.5 text-[11px] font-semibold shadow-sm transition-all ${
                        isSelected
                            ? 'bg-slate-900 text-white scale-105'
                            : 'bg-white/95 text-slate-800 opacity-0 group-hover:opacity-100 border border-slate-200'
                    }">${escapeHtml(f.name)}</span>
                    <span class="relative flex flex-col items-center">
                        ${isSelected ? `<span class="absolute -top-0.5 inline-flex h-10 w-10 animate-ping rounded-full opacity-45" style="background-color:${color}"></span>` : ''}
                        <span class="relative flex ${pinSizeClass} items-center justify-center rounded-full border-2 border-white shadow-md transition-transform ${
                            isSelected ? 'scale-125 ring-2 ring-slate-900/30' : 'group-hover:scale-110'
                        }" style="background-color:${color}">
                            ${iconSvg}
                        </span>
                        <span class="-mt-1 h-2 w-2 rotate-45 border-b border-r border-white shadow-sm" style="background-color:${color}"></span>
                    </span>
                </span>
            `;

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                if (!dragMoved) {
                    selectFacility(f, true);
                }
            });

            pinLayer.appendChild(btn);
        });
    }

    function renderList(filtered) {
        countBadge.textContent = `${filtered.length} fasilitas`;
        listContainer.innerHTML = '';

        if (filtered.length === 0) {
            listContainer.innerHTML = `
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                    Tidak ada fasilitas yang cocok dengan pencarian Anda.
                </div>
            `;
            return;
        }

        filtered.forEach((f) => {
            const isSelected = f.id === selectedId;
            const color = f.category?.color_hex || '#0284C7';

            const item = document.createElement('button');
            item.type = 'button';
            item.className = [
                'w-full text-left rounded-xl border transition-all',
                config.isKiosk ? 'p-3.5' : 'p-3',
                isSelected
                    ? 'border-sky-500 bg-sky-50/70 shadow-sm ring-1 ring-sky-500'
                    : 'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50',
            ].join(' ');

            const iconBadge = getFacilityIconSvg(f.icon || 'map-pin', 'h-4 w-4 text-white');

            item.innerHTML = `
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg shadow-sm" style="background-color:${color}">
                        ${iconBadge}
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="truncate text-sm font-semibold text-slate-900">${escapeHtml(f.name)}</h3>
                        </div>
                        <p class="mt-0.5 text-xs font-medium text-slate-500">${escapeHtml(f.zone?.name || '')}</p>
                        <p class="mt-1 line-clamp-2 text-xs text-slate-600">${escapeHtml(f.description)}</p>
                    </div>
                </div>
            `;

            item.addEventListener('click', () => selectFacility(f, true));
            listContainer.appendChild(item);
        });
    }

    function render() {
        const filtered = getFilteredFacilities();
        renderPins(filtered);
        renderList(filtered);
        syncQuickButtons();
    }

    function setMobileTab(tab) {
        if (!sidebarPane || !mapPane || !tabMapBtn || !tabListBtn) return;
        if (window.innerWidth >= 1024) return;

        if (tab === 'map') {
            mapPane.classList.remove('hidden');
            sidebarPane.classList.add('hidden');
            tabMapBtn.className = 'flex-1 rounded-lg bg-sky-600 px-3 py-2 text-xs font-semibold text-white shadow-sm';
            tabListBtn.className = 'flex-1 rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700';
        } else {
            sidebarPane.classList.remove('hidden');
            mapPane.classList.add('hidden');
            tabListBtn.className = 'flex-1 rounded-lg bg-sky-600 px-3 py-2 text-xs font-semibold text-white shadow-sm';
            tabMapBtn.className = 'flex-1 rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700';
        }
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Filter & Search bindings
    searchInput?.addEventListener('input', (e) => {
        searchQuery = e.target.value;
        render();
    });

    zoneSelect?.addEventListener('change', (e) => {
        activeZone = e.target.value;
        render();
    });

    categoryButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.categoryBtn;
            syncCategoryButtons();
            render();
        });
    });

    // Quick Tap popular facility shortcuts
    quickButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const slug = btn.dataset.quickSlug;
            const target = facilities.find((f) => f.slug === slug);
            if (!target) return;

            // Ensure target pin isn't hidden by previous filters
            activeCategory = 'all';
            activeZone = 'all';
            searchQuery = '';
            if (searchInput) searchInput.value = '';
            if (zoneSelect) zoneSelect.value = 'all';
            syncCategoryButtons();

            selectFacility(target, true);
        });
    });

    resetAllButtons.forEach((btn) => {
        btn.addEventListener('click', resetAll);
    });

    detailClose?.addEventListener('click', () => {
        selectedId = null;
        detailCard.classList.add('hidden');
        render();
    });

    // Zoom & Pan controls
    zoomInBtn?.addEventListener('click', () => {
        const vpRect = viewport.getBoundingClientRect();
        const prevScale = scale;
        scale = clamp(scale * 1.25, MIN_SCALE, MAX_SCALE);
        const factor = scale / prevScale;
        translateX = vpRect.width / 2 - (vpRect.width / 2 - translateX) * factor;
        translateY = vpRect.height / 2 - (vpRect.height / 2 - translateY) * factor;
        applyTransform(true);
    });

    zoomOutBtn?.addEventListener('click', () => {
        const vpRect = viewport.getBoundingClientRect();
        const prevScale = scale;
        scale = clamp(scale / 1.25, MIN_SCALE, MAX_SCALE);
        const factor = scale / prevScale;
        translateX = vpRect.width / 2 - (vpRect.width / 2 - translateX) * factor;
        translateY = vpRect.height / 2 - (vpRect.height / 2 - translateY) * factor;
        applyTransform(true);
    });

    zoomResetBtn?.addEventListener('click', resetView);

    viewport?.addEventListener('wheel', (e) => {
        e.preventDefault();
        const vpRect = viewport.getBoundingClientRect();
        const mouseX = e.clientX - vpRect.left;
        const mouseY = e.clientY - vpRect.top;
        const prevScale = scale;
        const delta = e.deltaY < 0 ? 1.12 : 0.89;
        scale = clamp(scale * delta, MIN_SCALE, MAX_SCALE);
        const factor = scale / prevScale;

        translateX = mouseX - (mouseX - translateX) * factor;
        translateY = mouseY - (mouseY - translateY) * factor;
        applyTransform(false);
    }, { passive: false });

    viewport?.addEventListener('pointerdown', (e) => {
        if (e.target.closest('button')) return;
        isDragging = true;
        dragMoved = false;
        startX = e.clientX - translateX;
        startY = e.clientY - translateY;
        viewport.classList.add('cursor-grabbing');
    });

    window.addEventListener('pointermove', (e) => {
        if (!isDragging) return;
        const nextX = e.clientX - startX;
        const nextY = e.clientY - startY;
        if (Math.abs(nextX - translateX) > 3 || Math.abs(nextY - translateY) > 3) {
            dragMoved = true;
        }
        translateX = nextX;
        translateY = nextY;
        applyTransform(false);
    });

    window.addEventListener('pointerup', () => {
        if (!isDragging) return;
        isDragging = false;
        viewport.classList.remove('cursor-grabbing');
        setTimeout(() => { dragMoved = false; }, 50);
    });

    tabMapBtn?.addEventListener('click', () => setMobileTab('map'));
    tabListBtn?.addEventListener('click', () => setMobileTab('list'));

    // Idle Auto-Reset Timer for Touchscreen Kiosk
    if (config.isKiosk && config.idleTimeoutSeconds > 0) {
        let idleSeconds = 0;

        const resetIdleTimer = () => {
            idleSeconds = 0;
            idleNotice?.classList.add('hidden');
        };

        ['pointerdown', 'keydown', 'wheel', 'input', 'click'].forEach((evt) => {
            window.addEventListener(evt, resetIdleTimer, { passive: true });
        });

        setInterval(() => {
            if (isDefaultState()) {
                idleSeconds = 0;
                idleNotice?.classList.add('hidden');
                return;
            }

            idleSeconds += 1;
            const remaining = config.idleTimeoutSeconds - idleSeconds;

            if (remaining <= 10 && remaining > 0) {
                if (idleSecondsEl) idleSecondsEl.textContent = String(remaining);
                idleNotice?.classList.remove('hidden');
            } else if (remaining <= 0) {
                idleNotice?.classList.add('hidden');
                resetAll();
                idleSeconds = 0;
            }
        }, 1000);
    }

    render();

    if (config.initialSlug) {
        const found = facilities.find((f) => f.slug === config.initialSlug);
        if (found) selectFacility(found, true);
    }
}
