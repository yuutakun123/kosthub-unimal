(function () {
    const STORAGE_KEY = 'kosthub-theme';

    function applyTheme(theme) {
        const isDark = theme === 'dark';
        document.documentElement.classList.toggle('dark', isDark);
        document.documentElement.style.colorScheme = isDark ? 'dark' : 'light';
        try {
            localStorage.setItem(STORAGE_KEY, theme);
            localStorage.setItem('flux.appearance', theme);
        } catch (e) {
            // Ignore storage restriction
        }
        syncThemeToggles(isDark);
    }

    function syncThemeToggles(isDark) {
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            const sun = btn.querySelector('[data-theme-icon="sun"]');
            const moon = btn.querySelector('[data-theme-icon="moon"]');
            if (sun && moon) {
                sun.classList.toggle('hidden', !isDark);
                moon.classList.toggle('hidden', isDark);
            }
        });
    }

    window.KostHubTheme = {
        get() {
            return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        },
        toggle() {
            applyTheme(this.get() === 'dark' ? 'light' : 'dark');
        },
        set(theme) {
            applyTheme(theme === 'dark' ? 'dark' : 'light');
        },
    };

    function initThemeToggles() {
        syncThemeToggles(document.documentElement.classList.contains('dark'));
        document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
            if (btn.dataset.boundTheme === '1') return;
            btn.dataset.boundTheme = '1';
            btn.addEventListener('click', () => window.KostHubTheme.toggle());
        });
    }

    function initBrandIntro() {
        const overlay = document.getElementById('kh-brand-intro');
        if (!overlay) return;

        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let seen = false;
        try {
            seen = sessionStorage.getItem('kh_intro_seen') === '1';
        } catch (e) {
            seen = false;
        }

        if (reduced || seen) {
            overlay.remove();
            return;
        }

        let dismissed = false;
        const dismiss = () => {
            if (dismissed) return;
            dismissed = true;
            try {
                sessionStorage.setItem('kh_intro_seen', '1');
            } catch (e) {
                // Ignore storage restriction
            }
            overlay.classList.add('is-leaving');
            window.setTimeout(() => {
                overlay.remove();
            }, 360);
        };

        const skipBtn = overlay.querySelector('[data-intro-skip]');
        if (skipBtn) {
            skipBtn.addEventListener('click', dismiss);
        }
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) dismiss();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !dismissed) dismiss();
        });

        window.setTimeout(dismiss, 900);
    }

    function initScrollReveal() {
        const items = document.querySelectorAll('[data-reveal]');
        if (!items.length) return;

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            items.forEach((el) => el.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
        );

        items.forEach((el) => observer.observe(el));
    }

    function initLoadingForms() {
        document.querySelectorAll('form[data-loading-form]').forEach((form) => {
            if (form.dataset.boundLoading === '1') return;
            form.dataset.boundLoading = '1';
            form.addEventListener('submit', () => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (!submitBtn || submitBtn.disabled) return;
                submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.setAttribute('aria-busy', 'true');
                const loadingLabel = submitBtn.dataset.loadingText || 'Memproses...';
                submitBtn.innerHTML = `<svg class="w-4 h-4 animate-spin shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path></svg><span>${loadingLabel}</span>`;
            });
        });

        window.addEventListener('pageshow', () => {
            document.querySelectorAll('form[data-loading-form] button[type="submit"]').forEach((btn) => {
                if (btn.dataset.originalHtml) {
                    btn.innerHTML = btn.dataset.originalHtml;
                    btn.disabled = false;
                    btn.removeAttribute('aria-busy');
                }
            });
        });
    }

    function initModals() {
        let lastTrigger = null;

        function closeModal(modal) {
            if (!modal) return;
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
            if (lastTrigger && typeof lastTrigger.focus === 'function') {
                lastTrigger.focus();
                lastTrigger = null;
            }
        }

        function openModal(modal, trigger) {
            if (!modal) return;
            lastTrigger = trigger || document.activeElement;
            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
            const focusTarget = modal.querySelector('[data-modal-initial], button, [href], input');
            if (focusTarget) focusTarget.focus();
        }

        document.querySelectorAll('[data-modal-open]').forEach((btn) => {
            if (btn.dataset.boundModal === '1') return;
            btn.dataset.boundModal = '1';
            btn.addEventListener('click', () => {
                const targetId = btn.getAttribute('data-modal-open');
                openModal(document.getElementById(targetId), btn);
            });
        });

        document.querySelectorAll('[data-kh-modal]').forEach((modal) => {
            if (modal.dataset.boundModalBox === '1') return;
            modal.dataset.boundModalBox = '1';
            modal.addEventListener('click', (e) => {
                if (e.target === modal || e.target.closest('[data-modal-close]')) {
                    closeModal(modal);
                }
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('[data-kh-modal]:not(.hidden)').forEach((modal) => closeModal(modal));
            }
        });
    }

    function initMobileMenus() {
        document.querySelectorAll('[data-mobile-menu-toggle]').forEach((btn) => {
            if (btn.dataset.boundMenu === '1') return;
            btn.dataset.boundMenu = '1';
            const targetId = btn.getAttribute('data-mobile-menu-toggle');
            const drawer = document.getElementById(targetId);
            if (!drawer) return;

            const setOpen = (open) => {
                drawer.classList.toggle('hidden', !open);
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            btn.addEventListener('click', () => {
                setOpen(drawer.classList.contains('hidden'));
            });

            drawer.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => setOpen(false));
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
                    setOpen(false);
                    btn.focus();
                }
            });
        });
    }

    function initQuickFilters() {
        document.querySelectorAll('[data-filter-root]').forEach((root) => {
            if (root.dataset.boundFilter === '1') return;
            root.dataset.boundFilter = '1';

            const searchInput = root.querySelector('[data-filter-search]');
            const buttons = root.querySelectorAll('[data-filter-btn]');
            const items = root.querySelectorAll('[data-filter-item]');
            const emptyState = root.querySelector('[data-filter-empty]');
            const countBadge = root.querySelector('[data-filter-count]');
            let activeFilter = 'all';

            function applyFilter() {
                const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
                let visible = 0;

                items.forEach((item) => {
                    const statusVal = (item.dataset.status || '').toLowerCase();
                    const typeVal = (item.dataset.type || '').toLowerCase();
                    const searchHaystack = (item.dataset.search || item.textContent || '').toLowerCase();

                    const matchesPill = activeFilter === 'all' || statusVal === activeFilter || typeVal === activeFilter;
                    const matchesSearch = !query || searchHaystack.includes(query);
                    const show = matchesPill && matchesSearch;

                    item.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visible > 0 || items.length === 0);
                }
                if (countBadge) {
                    countBadge.textContent = `${visible} ditampilkan`;
                }
            }

            buttons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    activeFilter = btn.dataset.filterBtn || 'all';
                    buttons.forEach((b) => {
                        const isSelected = b === btn;
                        b.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                        b.classList.toggle('bg-blue-600', isSelected);
                        b.classList.toggle('text-white', isSelected);
                        b.classList.toggle('border-blue-600', isSelected);
                        b.classList.toggle('bg-white', !isSelected);
                        b.classList.toggle('dark:bg-slate-900', !isSelected);
                        b.classList.toggle('text-slate-700', !isSelected);
                        b.classList.toggle('dark:text-slate-300', !isSelected);
                        b.classList.toggle('border-slate-300', !isSelected);
                        b.classList.toggle('dark:border-slate-700', !isSelected);
                    });
                    applyFilter();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilter);
            }
        });
    }

    function boot() {
        initThemeToggles();
        initBrandIntro();
        initScrollReveal();
        initLoadingForms();
        initModals();
        initMobileMenus();
        initQuickFilters();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }

    document.addEventListener('livewire:navigated', boot);
})();
