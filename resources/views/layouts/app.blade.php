<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard – PyQuest')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/LogoPyQuest.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <script src="{{ asset('js/pyquest-ide.js') }}" defer></script>
</head>
<body>
@php
    $user = auth()->user();
    $parts = explode(' ', trim($user->name));
    $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
@endphp

<div class="pq-dash-shell {{ request()->routeIs('kuis.show') ? 'is-no-sidebar' : '' }}">
    @if (! request()->routeIs('kuis.show'))
    {{-- Sidebar --}}
    <aside class="pq-sidebar" id="dashSidebar">
        <div class="pq-sidebar-top">
            <a href="{{ route('home') }}" class="pq-brand">
                <img src="{{ asset('images/LogoPyQuest.png') }}" alt="Logo PyQuest" class="pq-logo-img">
                <div>
                    <strong class="pq-brand-name">PyQuest</strong>
                    <span class="pq-brand-tag">Platform Edukasi Algoritma Python</span>
                </div>
            </a>

            @if (request()->routeIs('belajar.detail') && isset($modules) && isset($sub))
                <div class="pq-side-group pq-side-tree-wrap">
                    <div class="pq-side-tree-head">
                        <span class="pq-side-tree-ico">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                        </span>
                        <div>
                            <strong class="pq-side-tree-title">DAFTAR MATERI</strong>
                            <span class="pq-side-tree-sub">Algoritma Python</span>
                        </div>
                    </div>

                    <div class="pq-side-tree-list">
                        @foreach ($modules as $mod)
                            @php
                                $isCurrentMod = collect($mod['submaterials'])->contains('slug', $sub['slug']);
                            @endphp
                            <div class="pq-side-mod {{ $isCurrentMod ? 'is-open' : '' }}">
                                <button type="button" class="pq-side-mod-head js-side-acc-toggle">
                                    <span class="pq-side-mod-badge">{{ $mod['num'] }}</span>
                                    <span class="pq-side-mod-name">{{ $mod['num'] }}. {{ $mod['title'] }}</span>
                                    <svg class="pq-side-mod-chev" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                                </button>
                                <div class="pq-side-sub-list">
                                    @foreach ($mod['submaterials'] as $s)
                                        @php
                                            $isCurrentSub = $s['slug'] === $sub['slug'];
                                        @endphp
                                        @if ($s['unlocked'])
                                                @if (! empty($s['is_exam']))
                                                    <a href="{{ route('kuis.show', $s['slug']) }}" class="pq-side-sub-item {{ request()->routeIs('kuis.show') && request()->route('slug') === $s['slug'] ? 'is-current' : '' }}">
                                                @else
                                                    <a href="{{ route('belajar.detail', $s['slug']) }}" class="pq-side-sub-item {{ $isCurrentSub ? 'is-current' : '' }}">
                                                @endif
                                                <span class="pq-side-dot {{ $isCurrentSub ? 'is-current' : ($s['done'] ? 'is-done' : '') }}"></span>
                                                <span class="pq-side-sub-text">{{ $s['code'] }}. {{ $s['title'] }}</span>
                                                @if ($s['done'])
                                                    <span class="pq-side-check">✓</span>
                                                @endif
                                            </a>
                                        @else
                                            <span class="pq-side-sub-item is-locked" title="Selesaikan materi sebelumnya">
                                                <span class="pq-side-dot is-locked"></span>
                                                <span class="pq-side-sub-text">{{ $s['code'] }}. {{ $s['title'] }}</span>
                                                <span class="pq-side-lock">🔒</span>
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="pq-side-group">
                    <span class="pq-side-label">MENU PEMBELAJARAN</span>
                    <nav class="pq-side-nav" aria-label="Menu Utama">
                        <a href="{{ route('dashboard') }}" class="pq-side-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/></svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('belajar') }}" class="pq-side-link {{ request()->routeIs('belajar*') ? 'is-active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                            <span>Belajar</span>
                        </a>
                        <a href="{{ route('game') }}" class="pq-side-link {{ request()->routeIs('game') ? 'is-active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="6"/><path d="M8 10v4"/><path d="M6 12h4"/><circle cx="15" cy="11" r="1"/><circle cx="17" cy="13" r="1"/></svg>
                            <span>Game</span>
                        </a>
                        <a href="{{ route('terminal') }}" class="pq-side-link {{ request()->routeIs('terminal') ? 'is-active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                            <span>Kode Editor</span>
                        </a>
                        <a href="{{ route('leaderboard') }}" class="pq-side-link {{ request()->routeIs('leaderboard') ? 'is-active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                            <span>Leaderboard</span>
                        </a>
                        <a href="{{ route('profil') }}" class="pq-side-link {{ request()->routeIs('profil') ? 'is-active' : '' }}">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>Profil</span>
                        </a>
                    </nav>
                </div>
            @endif
        </div>

        <div class="pq-sidebar-bottom">
            @if (request()->routeIs('belajar.detail'))
                <a href="{{ route('dashboard') }}" class="pq-logout-btn pq-side-back-dash">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5"/><path d="M5 9.5V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.5"/></svg>
                    <span>Kembali ke Dashboard</span>
                </a>
            @else
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="pq-logout-btn">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            @endif
        </div>
    </aside>
    @endif

    {{-- Main Workspace --}}
    <div class="pq-dash-main">
        <header class="pq-topbar">
            <div class="pq-topbar-left">
                <button type="button" class="pq-menu-toggle" id="dashMenuToggle" aria-label="Menu">
                    <span></span><span></span><span></span>
                </button>
                <div>
                    <span class="pq-crumb">@yield('crumb', 'PYQUEST / DASHBOARD')</span>
                    <strong class="pq-topbar-title">@yield('topbar_title', 'Ruang Belajar Algoritma')</strong>
                </div>
            </div>

            <div class="pq-topbar-right">
                <div class="pq-user-chip">
                    <div class="pq-user-meta">
                        <strong>{{ $user->name }}</strong>
                        <span>{{ $user->email }}</span>
                    </div>
                    <span class="pq-avatar">{{ $initials }}</span>
                </div>
            </div>
        </header>

        <div class="pq-dash-content">
            @if (session('success'))
                <div class="pq-alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="pq-alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')

            <footer class="pq-dash-footer">
                <span>© 2026 PyQuest : Platform Edukasi Algoritma Python</span>
            </footer>
        </div>
    </div>
</div>

{{-- Interactive Demo Modal --}}
<div class="pq-modal-backdrop" id="dashDemoModal" hidden aria-hidden="true">
    <div class="pq-modal-card" role="dialog" aria-modal="true" aria-labelledby="dashDemoTitle">
        <button type="button" class="pq-modal-close" id="closeDashDemoBtn" aria-label="Tutup">✕</button>
        <div class="pq-modal-head">
            <span class="pq-pill-soft">Visualisasi Interaktif</span>
            <h3 id="dashDemoTitle">Simulasi Sorting Python</h3>
            <p>Amati proses perbandingan dan pertukaran elemen langkah demi langkah.</p>
        </div>
        <div class="pq-demo-stage">
            <div class="pq-demo-tabs">
                <button type="button" class="pq-tab is-active" data-algo="bubble">Bubble Sort</button>
                <button type="button" class="pq-tab" data-algo="selection">Selection Sort</button>
            </div>
            <div class="pq-demo-bars" id="dashDemoBars"></div>
            <div class="pq-demo-status" id="dashDemoStatus">Data awal: [5, 1, 4, 2, 3]</div>
            <div class="pq-demo-controls">
                <button type="button" class="pq-btn-primary" id="dashDemoPlayBtn">▶ Putar Simulasi</button>
                <button type="button" class="pq-btn-outline" id="dashDemoResetBtn">↻ Reset</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('dashMenuToggle');
    const sidebar = document.getElementById('dashSidebar');
    toggle?.addEventListener('click', () => sidebar?.classList.toggle('is-open'));

    document.querySelectorAll('.js-scroll-dash').forEach((link) => {
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (!href || !href.startsWith('#')) return;
            const target = document.querySelector(href);
            if (!target) return;
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // Accordion toggle on Belajar page
    document.querySelectorAll('.js-acc-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            const card = btn.closest('.pq-acc-card');
            if (!card) return;
            card.classList.toggle('is-open');
        });
    });

    // Daily challenge interactive check
    const feedback = document.getElementById('dailyChallengeFeedback');
    document.querySelectorAll('#dailyChallengeOpts .pq-opt-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('#dailyChallengeOpts .pq-opt-btn').forEach((b) => b.classList.remove('is-right', 'is-wrong'));
            const ok = btn.dataset.correct === 'true';
            btn.classList.add(ok ? 'is-right' : 'is-wrong');
            if (feedback) {
                feedback.textContent = ok
                    ? 'Benar! Binary Search membagi ruang pencarian menjadi dua sehingga sangat cepat (O(log n)). +15 XP!'
                    : 'Kurang tepat. Coba perhatikan algoritma pencarian untuk data yang sudah terurut.';
                feedback.style.color = ok ? '#047857' : '#b91c1c';
            }
        });
    });

    // Interactive sorting visualizer modal
    const modal = document.getElementById('dashDemoModal');
    const barsEl = document.getElementById('dashDemoBars');
    const statusEl = document.getElementById('dashDemoStatus');
    let algo = 'bubble';
    let timer = null;

    function renderBars(arr, compare = [], sorted = []) {
        if (!barsEl) return;
        const maxVal = Math.max(...arr, 1);
        barsEl.innerHTML = '';
        arr.forEach((val, i) => {
            const wrap = document.createElement('div');
            wrap.className = 'pq-demo-bar-wrap';
            const bar = document.createElement('div');
            bar.className = 'pq-demo-bar';
            bar.style.height = `${Math.max(26, Math.round((val / maxVal) * 116))}px`;
            if (sorted.includes(i)) bar.classList.add('is-sorted');
            else if (compare.includes(i)) bar.classList.add('is-compare');
            const num = document.createElement('strong');
            num.textContent = String(val);
            wrap.append(bar, num);
            barsEl.appendChild(wrap);
        });
    }

    function resetDemo() {
        clearInterval(timer);
        renderBars([5, 1, 4, 2, 3]);
        if (statusEl) statusEl.textContent = `${algo === 'bubble' ? 'Bubble Sort' : 'Selection Sort'} • Data awal: [5, 1, 4, 2, 3]`;
    }

    function playDemo() {
        clearInterval(timer);
        const arr = [5, 1, 4, 2, 3];
        const frames = [];
        const sorted = [];
        if (algo === 'bubble') {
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
        let step = 0;
        timer = setInterval(() => {
            if (step >= frames.length) { clearInterval(timer); return; }
            const f = frames[step++];
            renderBars(f.arr, f.compare, f.sorted);
            if (statusEl) statusEl.textContent = f.text;
        }, 480);
    }

    document.querySelectorAll('#dashDemoModal [data-algo]').forEach((t) => {
        t.addEventListener('click', () => {
            algo = t.dataset.algo || 'bubble';
            document.querySelectorAll('#dashDemoModal [data-algo]').forEach((x) => x.classList.remove('is-active'));
            t.classList.add('is-active');
            resetDemo();
        });
    });

    function openDemo() {
        resetDemo();
        if (modal) modal.hidden = false;
    }

    document.getElementById('openDashDemoBtn')?.addEventListener('click', openDemo);
    document.querySelectorAll('.js-open-module-demo').forEach((b) => b.addEventListener('click', openDemo));
    document.getElementById('closeDashDemoBtn')?.addEventListener('click', () => { if (modal) modal.hidden = true; });
    document.getElementById('dashDemoPlayBtn')?.addEventListener('click', playDemo);
    document.getElementById('dashDemoResetBtn')?.addEventListener('click', resetDemo);

    document.querySelectorAll('.js-side-acc-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.pq-side-mod')?.classList.toggle('is-open');
        });
    });
});
</script>
</body>
</html>
