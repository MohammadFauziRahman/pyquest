/* ==========================================================================
   PyQuest Landing Page – Polished Animations & Interactions
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function showToast(message) {
        const toast = document.getElementById('pqToast');
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('is-visible');
        clearTimeout(toast._timer);
        toast._timer = setTimeout(() => toast.classList.remove('is-visible'), 3200);
    }

    /* ----------------------------------------------------------------------
       1. Smooth Scroll, Glass Header & Scroll-Spy
       ---------------------------------------------------------------------- */
    const header = document.getElementById('pqHeader');
    const hamburger = document.getElementById('pqHamburger');
    const navMenu = document.getElementById('pqNavMenu');
    const navLinks = Array.from(document.querySelectorAll('.pq-nav-link'));
    const sectionIds = ['beranda', 'materi', 'fitur', 'cara-belajar', 'tentang', 'tim'];

    hamburger?.addEventListener('click', () => {
        navMenu?.classList.toggle('is-open');
    });

    document.querySelectorAll('.js-scroll-link').forEach((link) => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (!href || !href.startsWith('#')) return;
            const target = document.querySelector(href);
            if (!target) return;

            e.preventDefault();
            navMenu?.classList.remove('is-open');
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    let ticking = false;

    function onScrollUpdate() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            const y = window.scrollY;
            header?.classList.toggle('is-scrolled', y > 20);

            const scrollPos = y + 150;
            let currentId = 'beranda';
            sectionIds.forEach((id) => {
                const sec = document.getElementById(id);
                if (sec && sec.offsetTop <= scrollPos) {
                    currentId = id;
                }
            });

            navLinks.forEach((link) => {
                link.classList.toggle('is-active', link.getAttribute('href') === `#${currentId}`);
            });

            ticking = false;
        });
    }

    window.addEventListener('scroll', onScrollUpdate, { passive: true });
    onScrollUpdate();

    /* ----------------------------------------------------------------------
       2. Staggered Scroll-Reveal with IntersectionObserver
       ---------------------------------------------------------------------- */
    const revealEls = document.querySelectorAll('.pq-reveal');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -40px 0px' }
        );
        revealEls.forEach((el) => revealObserver.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    /* ----------------------------------------------------------------------
       3. Stat Counter Animation (triggered when visible)
       ---------------------------------------------------------------------- */
    function animateCounter(counter) {
        const target = Number(counter.dataset.target || 0);
        const suffix = counter.dataset.suffix || '';
        const duration = 1200;
        const startTime = performance.now();

        function step(now) {
            const progress = Math.min(1, (now - startTime) / duration);
            // Ease out cubic for a natural feel
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = Math.max(1, Math.round(target * eased));
            counter.textContent = `${value}${suffix}`;
            if (progress < 1) requestAnimationFrame(step);
        }

        requestAnimationFrame(step);
    }

    const counters = document.querySelectorAll('.js-counter');
    if ('IntersectionObserver' in window) {
        const counterObs = new IntersectionObserver(
            (entries, obs) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        obs.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.5 }
        );
        counters.forEach((c) => counterObs.observe(c));
    } else {
        counters.forEach(animateCounter);
    }

    /* ----------------------------------------------------------------------
       4. Materials Expandable Catalog & Category Tabs
       ---------------------------------------------------------------------- */
    const toggleMaterialsBtn = document.getElementById('toggleAllMaterialsBtn');
    const allMaterialsDrawer = document.getElementById('allMaterialsDrawer');

    toggleMaterialsBtn?.addEventListener('click', () => {
        if (!allMaterialsDrawer) return;
        const willOpen = allMaterialsDrawer.hidden;
        allMaterialsDrawer.hidden = !willOpen;
        toggleMaterialsBtn.innerHTML = willOpen
            ? 'Tutup Daftar Materi <span class="pq-arrow-shift">↑</span>'
            : 'Lihat Semua Materi <span class="pq-arrow-shift">→</span>';
    });

    document.querySelectorAll('[data-cat-tab]').forEach((tab) => {
        tab.addEventListener('click', () => {
            const cat = tab.dataset.catTab;
            document.querySelectorAll('[data-cat-tab]').forEach((t) => t.classList.remove('is-active'));
            tab.classList.add('is-active');
            document.querySelectorAll('[data-cat-panel]').forEach((panel) => {
                panel.hidden = panel.dataset.catPanel !== cat;
            });
        });
    });

    document.querySelectorAll('.js-preview-material').forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.category;
            if (allMaterialsDrawer) allMaterialsDrawer.hidden = false;
            if (toggleMaterialsBtn) {
                toggleMaterialsBtn.innerHTML = 'Tutup Daftar Materi <span class="pq-arrow-shift">↑</span>';
            }
            document.querySelector(`[data-cat-tab="${cat}"]`)?.click();
            allMaterialsDrawer?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    /* ----------------------------------------------------------------------
       6. Popup Modals (Login, Register, Interactive Demo)
       ---------------------------------------------------------------------- */
    function openModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.hidden = false;
        modal.setAttribute('aria-hidden', 'false');
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.hidden = true;
        modal.setAttribute('aria-hidden', 'true');
        // Restore body scroll if no other modals open
        const anyOpen = document.querySelector('.pq-modal-backdrop:not([hidden])');
        if (!anyOpen) document.body.style.overflow = '';
    }

    document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
        trigger.addEventListener('click', () => openModal(trigger.dataset.openModal));
    });

    // Password visibility toggle
    document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePw);
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.style.color = isHidden ? '#2563eb' : '';
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach((btn) => {
        btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
    });

    document.querySelectorAll('[data-switch-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const parentModal = btn.closest('.pq-modal-backdrop');
            if (parentModal) closeModal(parentModal.id);
            openModal(btn.dataset.switchModal);
        });
    });

    document.querySelectorAll('.pq-modal-backdrop').forEach((backdrop) => {
        backdrop.addEventListener('click', (e) => {
            if (e.target === backdrop) closeModal(backdrop.id);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.pq-modal-backdrop').forEach((m) => closeModal(m.id));
        }
    });

    /* ----------------------------------------------------------------------
       7. AJAX Popup Login & Register (@pyquest.id Domain Enforcement)
       ---------------------------------------------------------------------- */
    function wireAuthForm(formId, msgId, modalId) {
        const form = document.getElementById(formId);
        const msgEl = document.getElementById(msgId);
        if (!form || !msgEl) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            msgEl.hidden = true;
            msgEl.className = 'pq-modal-msg';

            const formData = new FormData(form);
            const email = String(formData.get('email') || '').trim();
            if (!/@pyquest\.id$/i.test(email)) {
                msgEl.textContent = 'Email wajib menggunakan domain @pyquest.id.';
                msgEl.classList.add('is-error');
                msgEl.hidden = false;
                return;
            }

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });
                const data = await res.json();

                if (res.ok && data.success) {
                    msgEl.textContent = data.message;
                    msgEl.classList.add('is-success');
                    msgEl.hidden = false;
                    showToast(data.message);
                    setTimeout(() => {
                        closeModal(modalId);
                        window.location.href = data.redirect || '/dashboard';
                    }, 550);
                } else {
                    const firstErr = data.errors ? Object.values(data.errors).flat()[0] : data.message;
                    msgEl.textContent = firstErr || 'Terjadi kesalahan validasi.';
                    msgEl.classList.add('is-error');
                    msgEl.hidden = false;
                }
            } catch {
                form.submit();
            }
        });
    }

    wireAuthForm('popupLoginForm', 'loginModalMsg', 'loginModal');
    wireAuthForm('popupRegisterForm', 'registerModalMsg', 'registerModal');

    /* ----------------------------------------------------------------------
       8. Interactive Demo Visualizer Modal (Bubble Sort & Selection Sort)
       ---------------------------------------------------------------------- */
    const openDemoBtn = document.getElementById('openDemoBtn');
    const demoBars = document.getElementById('demoBars');
    const demoStatus = document.getElementById('demoStatus');
    const demoPlayBtn = document.getElementById('demoPlayBtn');
    const demoResetBtn = document.getElementById('demoResetBtn');

    let demoAlgo = 'bubble';
    let demoArr = [5, 1, 4, 2, 3];
    let demoTimer = null;

    function renderDemoBars(arr, compare = [], sorted = []) {
        if (!demoBars) return;
        const maxVal = Math.max(...arr, 1);
        demoBars.innerHTML = '';
        arr.forEach((val, idx) => {
            const wrap = document.createElement('div');
            wrap.className = 'pq-demo-bar-wrap';

            const bar = document.createElement('div');
            bar.className = `pq-demo-bar is-c${idx % 5}`;
            bar.style.height = `${Math.max(28, Math.round((val / maxVal) * 120))}px`;
            if (sorted.includes(idx)) bar.classList.add('is-sorted');
            else if (compare.includes(idx)) bar.classList.add('is-compare');

            const num = document.createElement('strong');
            num.textContent = String(val);

            wrap.append(bar, num);
            demoBars.appendChild(wrap);
        });
    }

    function resetDemo() {
        clearInterval(demoTimer);
        demoArr = [5, 1, 4, 2, 3];
        renderDemoBars(demoArr);
        if (demoStatus) {
            const label = demoAlgo === 'bubble' ? 'Bubble Sort' : 'Selection Sort';
            demoStatus.textContent = `${label} • Data awal: [5, 1, 4, 2, 3]`;
        }
    }

    function buildDemoFrames() {
        const arr = [...demoArr];
        const frames = [];
        const sorted = [];

        if (demoAlgo === 'bubble') {
            for (let i = 0; i < arr.length; i++) {
                for (let j = 0; j < arr.length - 1 - i; j++) {
                    frames.push({ arr: [...arr], compare: [j, j + 1], sorted: [...sorted], text: `Bandingkan ${arr[j]} dan ${arr[j + 1]}` });
                    if (arr[j] > arr[j + 1]) {
                        [arr[j], arr[j + 1]] = [arr[j + 1], arr[j]];
                        frames.push({ arr: [...arr], compare: [j, j + 1], sorted: [...sorted], text: `Tukar posisi menjadi [${arr.join(', ')}]` });
                    }
                }
                sorted.push(arr.length - 1 - i);
            }
        } else {
            for (let i = 0; i < arr.length; i++) {
                let minIdx = i;
                for (let j = i + 1; j < arr.length; j++) {
                    frames.push({ arr: [...arr], compare: [minIdx, j], sorted: [...sorted], text: `Cari minimum: ${arr[minIdx]} vs ${arr[j]}` });
                    if (arr[j] < arr[minIdx]) minIdx = j;
                }
                if (minIdx !== i) {
                    [arr[i], arr[minIdx]] = [arr[minIdx], arr[i]];
                    frames.push({ arr: [...arr], compare: [i, minIdx], sorted: [...sorted], text: `Pindahkan minimum ${arr[i]} ke indeks ${i}` });
                }
                sorted.push(i);
            }
        }

        frames.push({ arr: [...arr], compare: [], sorted: arr.map((_, i) => i), text: `Selesai terurut: [${arr.join(', ')}]!` });
        return frames;
    }

    function playDemo() {
        clearInterval(demoTimer);
        const frames = buildDemoFrames();
        let step = 0;
        demoTimer = setInterval(() => {
            if (step >= frames.length) {
                clearInterval(demoTimer);
                return;
            }
            const f = frames[step++];
            renderDemoBars(f.arr, f.compare, f.sorted);
            if (demoStatus) demoStatus.textContent = f.text;
        }, 500);
    }

    document.querySelectorAll('[data-demo-algo]').forEach((tab) => {
        tab.addEventListener('click', () => {
            demoAlgo = tab.dataset.demoAlgo || 'bubble';
            document.querySelectorAll('[data-demo-algo]').forEach((t) => t.classList.remove('is-active'));
            tab.classList.add('is-active');
            resetDemo();
        });
    });

    openDemoBtn?.addEventListener('click', () => {
        resetDemo();
        openModal('demoModal');
    });
    demoPlayBtn?.addEventListener('click', playDemo);
    demoResetBtn?.addEventListener('click', resetDemo);
});
