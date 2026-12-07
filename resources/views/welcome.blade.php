<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PyQuest – Platform Edukasi Algoritma Python</title>
    <link rel="icon" type="image/png" href="{{ asset('images/LogoPyQuest.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pyquest.css') }}">
</head>
<body>
    <div class="pq-shell">
        {{-- Fixed Navbar --}}
        <header class="pq-navbar-wrap" id="pqHeader">
            <div class="pq-container pq-navbar">
                <a href="#beranda" class="pq-brand js-scroll-link" aria-label="Beranda PyQuest">
                    <img src="{{ asset('images/LogoPyQuest.png') }}" alt="Logo PyQuest" class="pq-logo-img">
                    <span class="pq-brand-text">
                        <span class="pq-brand-name">PyQuest</span>
                        <span class="pq-brand-tag">Platform Edukasi Algoritma Python</span>
                    </span>
                </a>

                <nav class="pq-nav-links" id="pqNavMenu" aria-label="Navigasi Utama">
                    <a href="#beranda" class="pq-nav-link is-active js-scroll-link">Beranda</a>
                    <a href="#materi" class="pq-nav-link js-scroll-link">Materi</a>
                    <a href="#fitur" class="pq-nav-link js-scroll-link">Fitur</a>
                    <a href="#cara-belajar" class="pq-nav-link js-scroll-link">Cara Belajar</a>
                    <a href="#harga" class="pq-nav-link js-scroll-link">Paket</a>
                    <a href="#tentang" class="pq-nav-link js-scroll-link">Tentang</a>
                    <a href="#tim" class="pq-nav-link js-scroll-link">Tim</a>
                </nav>

                <div class="pq-nav-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="pq-btn pq-btn-primary">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline">
                            @csrf
                            <button type="submit" class="pq-btn pq-btn-ghost">Keluar</button>
                        </form>
                    @else
                        <button type="button" class="pq-btn pq-btn-ghost" data-open-modal="loginModal">Masuk</button>
                        <button type="button" class="pq-btn pq-btn-primary" data-open-modal="registerModal">Daftar Gratis</button>
                    @endauth
                    <button type="button" class="pq-hamburger" id="pqHamburger" aria-label="Menu">
                        <span></span><span></span><span></span>
                    </button>
                </div>
            </div>
        </header>

        @if (session('success'))
            <div class="pq-flash-wrap">
                <div class="pq-alert pq-alert-success">{{ session('success') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="pq-flash-wrap">
                <div class="pq-alert pq-alert-error">{{ $errors->first() }}</div>
            </div>
        @endif

        <main>
            {{-- 1. BERANDA / HERO --}}
            <section id="beranda" class="pq-hero">
                <div class="pq-container pq-hero-grid">
                    <div class="pq-hero-copy pq-reveal is-visible">
                        <span class="pq-eyebrow-left">PLATFORM EDUKASI ALGORITMA PYTHON</span>

                        <h1>
                            Konsep Algoritma,<br>
                            Dibuat Lebih<br>
                            <span class="pq-txt-blue">Nyata &amp; Terarah.</span>
                        </h1>

                        <p class="pq-hero-desc">
                            PyQuest membantu pelajar memahami algoritma secara terstruktur melalui visualisasi interaktif,
                            praktik kode Python, dan permainan edukasi dalam satu tempat.
                        </p>

                        <div class="pq-hero-cta">
                            <a href="#materi" class="pq-btn pq-btn-primary pq-btn-lg js-scroll-link">
                                Mulai Belajar Sekarang
                            </a>
                            <button type="button" class="pq-btn pq-btn-outline pq-btn-lg" id="openDemoBtn">
                                Lihat Visualisasi
                            </button>
                        </div>

                        <div class="pq-hero-metrics">
                            <div class="pq-metric">
                                <strong>3 Modul</strong>
                                <span>Kurikulum Inti</span>
                            </div>
                            <div class="pq-metric">
                                <strong>10+ Materi</strong>
                                <span>Pembahasan Terarah</span>
                            </div>
                            <div class="pq-metric">
                                <strong>6 Game</strong>
                                <span>Edukasi Interaktif</span>
                            </div>
                            <div class="pq-metric">
                                <strong>Python 3</strong>
                                <span>Praktik &amp; Simulasi</span>
                            </div>
                        </div>
                    </div>

                    {{-- Static Clean App Preview (Tanpa Animasi) --}}
                    <div class="pq-hero-mockup-wrap">
                        <div class="pq-app-window">
                            <div class="pq-app-topbar">
                                <div class="pq-win-dots">
                                    <span></span><span></span><span></span>
                                </div>
                                <div class="pq-win-url">pyquest.id/visualisasi/bubble-sort</div>
                                <span class="pq-win-tag">MODUL 01</span>
                            </div>

                            <div class="pq-app-body">
                                <div class="pq-app-head">
                                    <div>
                                        <span class="pq-app-sub">VISUALISASI PENGURUTAN</span>
                                        <h3>Bubble Sort &amp; Perbandingan Data</h3>
                                    </div>
                                    <span class="pq-app-badge">O(n²)</span>
                                </div>

                                <div class="pq-mock-stage">
                                    <div class="pq-mock-legend">
                                        <span><i class="is-sky"></i>Normal</span>
                                        <span><i class="is-gold"></i>Dibandingkan</span>
                                        <span><i class="is-emerald"></i>Terurut</span>
                                    </div>

                                    <div class="pq-mock-chart">
                                        <div class="pq-chart-gridlines" aria-hidden="true">
                                            <span></span><span></span><span></span>
                                        </div>
                                        <div class="pq-mock-bars">
                                            <div class="pq-mock-bar-col">
                                                <div class="pq-mock-bar is-sky" style="height: 54px;"><span>5</span></div>
                                                <small>[0]</small>
                                            </div>
                                            <div class="pq-mock-bar-col">
                                                <div class="pq-mock-bar is-gold" style="height: 28px;"><span>1</span></div>
                                                <small>[1]</small>
                                            </div>
                                            <div class="pq-mock-bar-col">
                                                <div class="pq-mock-bar is-gold" style="height: 46px;"><span>4</span></div>
                                                <small>[2]</small>
                                            </div>
                                            <div class="pq-mock-bar-col">
                                                <div class="pq-mock-bar is-sky" style="height: 36px;"><span>2</span></div>
                                                <small>[3]</small>
                                            </div>
                                            <div class="pq-mock-bar-col">
                                                <div class="pq-mock-bar is-emerald" style="height: 76px;"><span>8</span></div>
                                                <small>[4]</small>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="pq-mock-caption">
                                        <strong>Langkah 2:</strong> Bandingkan indeks <code>[1]</code> dan <code>[2]</code>. Posisi <code>1 &lt; 4</code> tetap.
                                    </p>
                                </div>

                                <div class="pq-mock-quiz">
                                    <span class="pq-mock-q">Apa kompleksitas terbaik Bubble Sort saat data sudah terurut?</span>
                                    <div class="pq-mock-opts">
                                        <span>O(n log n)</span>
                                        <span>O(n²)</span>
                                        <span class="is-correct">O(n)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 2. MATERI (3 Modul Inti) --}}
            <section id="materi" class="pq-section pq-section-soft">
                <div class="pq-container">
                    <div class="pq-section-head pq-reveal">
                        <span class="pq-eyebrow">KURIKULUM PEMBELAJARAN</span>
                        <h2>Tiga Modul Inti Algoritma PyQuest</h2>
                        <p>Materi disusun secara bertahap agar mudah dipelajari dari dasar hingga struktur data lanjutan.</p>
                    </div>

                    <div class="pq-modules-grid">
                        @foreach ($modules as $idx => $mod)
                            <article class="pq-module-card pq-reveal" style="--delay: {{ $idx * 70 }}ms">
                                <div class="pq-mod-top">
                                    <span class="pq-mod-code">{{ $mod['code'] }}</span>
                                    <span class="pq-mod-count">{{ $mod['count'] }}</span>
                                </div>

                                <div class="pq-mod-preview">
                                    @if ($mod['visual'] === 'bars')
                                        <div class="pq-mini-bars" aria-hidden="true">
                                            <div class="pq-mbar" style="height:26px;background:#0ea5e9"><span>3</span></div>
                                            <div class="pq-mbar" style="height:44px;background:#f59e0b"><span>7</span></div>
                                            <div class="pq-mbar" style="height:22px;background:#f59e0b"><span>2</span></div>
                                            <div class="pq-mbar" style="height:36px;background:#2563eb"><span>5</span></div>
                                            <div class="pq-mbar" style="height:50px;background:#10b981"><span>9</span></div>
                                        </div>
                                    @elseif ($mod['visual'] === 'search')
                                        <div class="pq-mini-search" aria-hidden="true">
                                            <div class="pq-mini-nodes">
                                                <span>3</span>
                                                <span>7</span>
                                                <span class="is-target">12</span>
                                                <span>18</span>
                                                <span>24</span>
                                            </div>
                                            <small class="pq-mini-note">mid = 12 (Ketemu)</small>
                                        </div>
                                    @else
                                        <svg class="pq-mini-tree" viewBox="0 0 180 74" fill="none" aria-hidden="true">
                                            <line x1="90" y1="16" x2="50" y2="40" stroke="#94a3b8" stroke-width="2"/>
                                            <line x1="90" y1="16" x2="130" y2="40" stroke="#94a3b8" stroke-width="2"/>
                                            <line x1="50" y1="40" x2="30" y2="62" stroke="#cbd5e1" stroke-width="1.8"/>
                                            <line x1="50" y1="40" x2="70" y2="62" stroke="#cbd5e1" stroke-width="1.8"/>
                                            <line x1="130" y1="40" x2="110" y2="62" stroke="#cbd5e1" stroke-width="1.8"/>
                                            <line x1="130" y1="40" x2="150" y2="62" stroke="#cbd5e1" stroke-width="1.8"/>
                                            <circle cx="90" cy="16" r="10" fill="#2563eb"/>
                                            <text x="90" y="19.5" text-anchor="middle" fill="#fff" font-size="9" font-weight="700">8</text>
                                            <circle cx="50" cy="40" r="9" fill="#0ea5e9"/>
                                            <text x="50" y="43" text-anchor="middle" fill="#fff" font-size="8.5" font-weight="700">4</text>
                                            <circle cx="130" cy="40" r="9" fill="#f59e0b"/>
                                            <text x="130" y="43" text-anchor="middle" fill="#fff" font-size="8.5" font-weight="700">12</text>
                                            <circle cx="30" cy="62" r="7" fill="#10b981"/>
                                            <circle cx="70" cy="62" r="7" fill="#10b981"/>
                                            <circle cx="110" cy="62" r="7" fill="#94a3b8"/>
                                            <circle cx="150" cy="62" r="7" fill="#94a3b8"/>
                                        </svg>
                                    @endif
                                </div>

                                <h3>{{ $mod['title'] }}</h3>
                                <p>{{ $mod['description'] }}</p>

                                <div class="pq-mod-tags-wrap">
                                    <span class="pq-mod-tags-label">TOPIK TERCAKUP</span>
                                    <div class="pq-mod-tags">
                                        @foreach ($mod['tags'] as $tag)
                                            <span class="pq-mod-tag">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- 3. FITUR --}}
            <section id="fitur" class="pq-section pq-section-white">
                <div class="pq-container">
                    <div class="pq-section-head pq-reveal">
                        <span class="pq-eyebrow">PEMBELAJARAN MODERN</span>
                        <h2>Fitur yang Membantu Kamu Memahami Algoritma</h2>
                        <p>Dirancang untuk mendukung cara belajar aktif melalui visualisasi, kode, dan latihan terarah.</p>
                    </div>

                    <div class="pq-features-grid">
                        @foreach ($features as $idx => $feature)
                            <div class="pq-feature-card pq-reveal" style="--delay: {{ $idx * 70 }}ms">
                                <div class="pq-feature-ico">
                                    <img src="{{ asset($feature['image']) }}" alt="{{ $feature['title'] }}">
                                </div>
                                <h3>{{ $feature['title'] }}</h3>
                                <p>{{ $feature['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- 4. CARA BELAJAR --}}
            <section id="cara-belajar" class="pq-section pq-section-soft">
                <div class="pq-container">
                    <div class="pq-section-head pq-reveal">
                        <span class="pq-eyebrow">ALUR PEMBELAJARAN</span>
                        <h2>Pendekatan Belajar Terarah di PyQuest</h2>
                        <p>Menghubungkan pemahaman logika visual dengan praktik kode Python secara bertahap.</p>
                    </div>

                    <div class="pq-steps-grid">
                        @foreach ($learningSteps as $idx => $step)
                            <div class="pq-step-card pq-reveal" style="--delay: {{ $idx * 70 }}ms">
                                <span class="pq-step-label">{{ $step['num'] }} — {{ $step['badge'] }}</span>
                                <h3>{{ $step['title'] }}</h3>
                                <p>{{ $step['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- 5. PAKET LANGGANAN --}}
            <section id="harga" class="pq-section pq-section-white">
                <div class="pq-container">
                    <div class="pq-section-head pq-reveal">
                        <span class="pq-eyebrow">PAKET PEMBELAJARAN</span>
                        <h2>Pilih Paket yang Sesuai dengan Tujuan Belajarmu</h2>
                        <p>Mulai gratis, lanjutkan ke Premium, atau gunakan seluruh fitur intensif dengan Pro.</p>
                    </div>

                    <div class="pq-pricing-grid">
                        <article class="pq-price-card pq-reveal">
                            <span class="pq-price-kicker">Paket Dasar</span>
                            <h3>Gratis</h3>
                            <div class="pq-price-value"><strong>Rp0</strong><span>/ selamanya</span></div>
                            <ul>
                                <li>Materi Bubble Sort, Selection Sort, Linear Search</li>
                                <li>Visualisasi dan praktik terbatas</li>
                                <li>Game serta kuis dasar</li>
                                <li>Laporan progres dasar</li>
                            </ul>
                            @auth
                                <a href="{{ route('dashboard') }}" class="pq-btn pq-btn-outline pq-btn-block">Masuk ke Dashboard</a>
                            @else
                                <button type="button" class="pq-btn pq-btn-outline pq-btn-block" data-open-modal="registerModal">Daftar Gratis</button>
                            @endauth
                        </article>

                        <article class="pq-price-card is-featured pq-reveal">
                            <span class="pq-price-popular">PALING POPULER</span>
                            <span class="pq-price-kicker">Paket Pelajar</span>
                            <h3>Premium</h3>
                            <div class="pq-price-value"><strong>Rp45.000</strong><span>/ bulan</span></div>
                            <small class="pq-price-save">Rp450.000/tahun · hemat 16,7%</small>
                            <ul>
                                <li>Semua visualisasi utama</li>
                                <li>Praktik Python lengkap</li>
                                <li>Semua game dan kuis</li>
                                <li>Laporan lengkap</li>
                                <li>Materi lanjutan terbatas</li>
                            </ul>
                            <a href="{{ route('paket') }}" class="pq-btn pq-btn-primary pq-btn-block">Pilih Premium</a>
                        </article>

                        <article class="pq-price-card pq-reveal">
                            <span class="pq-price-kicker">Paket Intensif</span>
                            <h3>Pro</h3>
                            <div class="pq-price-value"><strong>Rp75.000</strong><span>/ bulan</span></div>
                            <small class="pq-price-save">Rp750.000/tahun · hemat 16,7%</small>
                            <ul>
                                <li>Seluruh fitur Premium</li>
                                <li>Quick Sort, DFS, dan Binary Tree</li>
                                <li>Materi algoritma lanjutan</li>
                                <li>Materi eksklusif dan pembelajaran intensif</li>
                            </ul>
                            <a href="{{ route('paket') }}" class="pq-btn pq-btn-dark pq-btn-block">Pilih Pro</a>
                        </article>
                    </div>
                    <p class="pq-price-note">Sertifikat Keahlian tetap terpisah seharga Rp100.000. Kelas eksklusif Rp35.000–Rp75.000 per kelas.</p>
                </div>
            </section>

            {{-- 6. TENTANG --}}
            <section id="tentang" class="pq-section pq-section-white">
                <div class="pq-container">
                    <div class="pq-about-block">
                        <div class="pq-about-copy pq-reveal">
                            <span class="pq-eyebrow-left">TENTANG PYQUEST</span>
                            <h2>Platform Edukasi Algoritma Python Interaktif</h2>
                            <p>
                                <strong>PyQuest</strong> dirancang untuk menjembatani kesenjangan antara teori algoritma yang terasa
                                abstrak dengan pemahaman visual yang konkret melalui simulasi interaktif, contoh kode Python, dan permainan edukasi.
                            </p>
                            <p>
                                Dengan memadukan materi terstruktur, visualisasi langkah demi langkah, dan evaluasi langsung,
                                pelajar dapat membangun intuisi pemecahan masalah secara bertahap dan terukur.
                            </p>

                            <div class="pq-about-stats">
                                <div class="pq-about-stat">
                                    <strong>3</strong>
                                    <span>Modul Inti</span>
                                </div>
                                <div class="pq-about-stat">
                                    <strong>10+</strong>
                                    <span>Algoritma Python</span>
                                </div>
                                <div class="pq-about-stat">
                                    <strong>100%</strong>
                                    <span>Visual &amp; Interaktif</span>
                                </div>
                            </div>
                        </div>

                        <div class="pq-about-showcase pq-reveal">
                            <span class="pq-showcase-kicker">KEUNGGULAN PLATFORM</span>
                            <h3>Mengapa Belajar di PyQuest?</h3>

                            <div class="pq-showcase-list">
                                <div class="pq-showcase-item">
                                    <span class="pq-showcase-num">01</span>
                                    <div>
                                        <strong>Visualisasi Langkah Demi Langkah</strong>
                                        <span>Setiap perbandingan dan pertukaran elemen tampil jelas dalam grafik interaktif.</span>
                                    </div>
                                </div>
                                <div class="pq-showcase-item">
                                    <span class="pq-showcase-num">02</span>
                                    <div>
                                        <strong>Implementasi Python Bersih</strong>
                                        <span>Belajar langsung dengan contoh kode Python yang mudah diikuti pemula.</span>
                                    </div>
                                </div>
                                <div class="pq-showcase-item">
                                    <span class="pq-showcase-num">03</span>
                                    <div>
                                        <strong>Evaluasi &amp; Gamifikasi Terarah</strong>
                                        <span>Latihan soal dan game edukasi untuk menguji pemahaman konsep.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 7. TIM PENGEMBANG --}}
            <section id="tim" class="pq-section pq-section-soft">
                <div class="pq-container">
                    <div class="pq-section-head pq-reveal">
                        <span class="pq-eyebrow">TIM PENGEMBANG</span>
                        <h2>Tim Pengembang PyQuest</h2>
                        <p>Dikembangkan oleh tim kreator PyQuest untuk mendukung pembelajaran algoritma interaktif.</p>
                    </div>

                    <div class="pq-team-grid">
                        @foreach ($teamMembers as $idx => $member)
                            @php
                                $parts = explode(' ', $member['name']);
                                $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
                            @endphp
                            <div class="pq-team-card pq-reveal" style="--delay: {{ $idx * 70 }}ms">
                                <div class="pq-team-initials">{{ $initials }}</div>
                                <h3>{{ $member['name'] }}</h3>
                            </div>
                        @endforeach
                    </div>

                    {{-- CTA Royal Blue Banner --}}
                    <div class="pq-cta-banner pq-reveal">
                        <div class="pq-cta-copy">
                            <span class="pq-cta-eyebrow">MULAI BELAJAR SEKARANG</span>
                            <h3>Siap Memahami Konsep Algoritma dengan Jelas?</h3>
                            <p>Buat akun @pyquest.id untuk mengakses seluruh modul materi, visualisasi interaktif, dan game edukasi.</p>
                        </div>
                        <button type="button" class="pq-btn pq-btn-white-solid pq-btn-lg" data-open-modal="registerModal">
                            Daftar Akun Gratis
                        </button>
                    </div>
                </div>
            </section>
        </main>

        {{-- WHITE & ROYAL BLUE FOOTER --}}
        <footer class="pq-footer">
            <div class="pq-container pq-footer-grid">
                <div>
                    <a href="#beranda" class="pq-brand js-scroll-link">
                        <img src="{{ asset('images/LogoPyQuest.png') }}" alt="Logo PyQuest" class="pq-logo-img">
                        <span class="pq-brand-text">
                            <span class="pq-brand-name">PyQuest</span>
                            <span class="pq-brand-tag">Platform Edukasi Algoritma Python</span>
                        </span>
                    </a>
                    <p class="pq-footer-desc">
                        Platform pembelajaran algoritma interaktif berbasis web dengan visualisasi langkah, praktik Python, dan gamifikasi.
                    </p>
                </div>

                <div>
                    <h4>MODUL MATERI</h4>
                    <ul class="pq-footer-links">
                        <li><a href="#materi" class="js-scroll-link">01. Algoritma Sorting</a></li>
                        <li><a href="#materi" class="js-scroll-link">02. Algoritma Searching</a></li>
                        <li><a href="#materi" class="js-scroll-link">03. Graph &amp; Tree</a></li>
                    </ul>
                </div>

                <div>
                    <h4>NAVIGASI</h4>
                    <ul class="pq-footer-links">
                        <li><a href="#beranda" class="js-scroll-link">Beranda</a></li>
                        <li><a href="#fitur" class="js-scroll-link">Fitur</a></li>
                        <li><a href="#cara-belajar" class="js-scroll-link">Cara Belajar</a></li>
                        <li><a href="#harga" class="js-scroll-link">Paket Langganan</a></li>
                        <li><a href="#tentang" class="js-scroll-link">Tentang</a></li>
                        <li><a href="#tim" class="js-scroll-link">Tim</a></li>
                    </ul>
                </div>
            </div>

            <div class="pq-container pq-footer-bottom">
                <span>© 2025 PyQuest. Semua hak dilindungi.</span>
                <span>Platform Edukasi Algoritma Python</span>
            </div>
        </footer>
    </div>

    {{-- POPUP MODAL: LOGIN --}}
    <div class="pq-modal-backdrop" id="loginModal" hidden aria-hidden="true">
        <div class="pq-modal-card" role="dialog" aria-modal="true" aria-labelledby="loginModalTitle">
            <button type="button" class="pq-modal-close" data-close-modal="loginModal" aria-label="Tutup">✕</button>
            <div class="pq-modal-head">
                <img src="{{ asset('images/LogoPyQuest.png') }}" alt="PyQuest" class="pq-logo-img pq-logo-modal">
                <h3 id="loginModalTitle">Masuk ke PyQuest</h3>
                <p>Gunakan akun email berdomain <strong>@pyquest.id</strong></p>
            </div>

            <div class="pq-modal-msg" id="loginModalMsg" hidden></div>

            <form id="popupLoginForm" method="POST" action="{{ route('login.post') }}" class="pq-modal-form">
                @csrf
                <div class="pq-field">
                    <label for="loginEmail">Email (@pyquest.id)</label>
                    <input id="loginEmail" type="email" name="email" placeholder="fauzi@pyquest.id" required>
                    <small class="pq-field-hint">Gunakan email berdomain @pyquest.id</small>
                </div>
                <div class="pq-field">
                    <label for="loginPassword">Password</label>
                    <div class="pq-pw-wrap">
                        <input id="loginPassword" type="password" name="password" placeholder="Masukkan password" required>
                        <button type="button" class="pq-pw-toggle" data-toggle-pw="loginPassword" aria-label="Lihat password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <small class="pq-field-hint">Masukkan kata sandi akun Anda</small>
                </div>
                <div class="pq-form-meta">
                    <label class="pq-check">
                        <input type="checkbox" name="remember" value="1"> Ingat saya
                    </label>
                    <span class="pq-demo-note">Demo: fauzi@pyquest.id / password</span>
                </div>
                <button type="submit" class="pq-btn pq-btn-primary pq-btn-block">Masuk Sekarang</button>
            </form>

            <div class="pq-modal-switch">
                Belum punya akun?
                <button type="button" class="pq-link-btn" data-switch-modal="registerModal">Daftar Gratis</button>
            </div>
        </div>
    </div>

    {{-- POPUP MODAL: REGISTER --}}
    <div class="pq-modal-backdrop" id="registerModal" hidden aria-hidden="true">
        <div class="pq-modal-card" role="dialog" aria-modal="true" aria-labelledby="registerModalTitle">
            <button type="button" class="pq-modal-close" data-close-modal="registerModal" aria-label="Tutup">✕</button>
            <div class="pq-modal-head">
                <img src="{{ asset('images/LogoPyQuest.png') }}" alt="PyQuest" class="pq-logo-img pq-logo-modal">
                <h3 id="registerModalTitle">Daftar Akun PyQuest</h3>
                <p>Wajib menggunakan alamat email <strong>@pyquest.id</strong></p>
            </div>

            <div class="pq-modal-msg" id="registerModalMsg" hidden></div>

            <form id="popupRegisterForm" method="POST" action="{{ route('register.post') }}" class="pq-modal-form">
                @csrf
                <div class="pq-field">
                    <label for="regName">Nama Lengkap</label>
                    <input id="regName" type="text" name="name" placeholder="Nama lengkap kamu" required>
                    <small class="pq-field-hint">Nama akan tampil di profil</small>
                </div>
                <div class="pq-field">
                    <label for="regEmail">Email (@pyquest.id)</label>
                    <input id="regEmail" type="email" name="email" placeholder="nama@pyquest.id" pattern="^[^@\s]+@pyquest\.id$" title="Gunakan email berdomain @pyquest.id" required>
                    <small class="pq-field-hint">Wajib memakai domain @pyquest.id</small>
                </div>
                <div class="pq-field">
                    <label for="regPassword">Password</label>
                    <div class="pq-pw-wrap">
                        <input id="regPassword" type="password" name="password" placeholder="Minimal 6 karakter" minlength="6" required>
                        <button type="button" class="pq-pw-toggle" data-toggle-pw="regPassword" aria-label="Lihat password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <small class="pq-field-hint">Minimal 6 karakter</small>
                </div>
                <div class="pq-field">
                    <label for="regPasswordConfirm">Konfirmasi Password</label>
                    <div class="pq-pw-wrap">
                        <input id="regPasswordConfirm" type="password" name="password_confirmation" placeholder="Ulangi password" minlength="6" required>
                        <button type="button" class="pq-pw-toggle" data-toggle-pw="regPasswordConfirm" aria-label="Lihat password">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <small class="pq-field-hint">Ulangi password yang sama</small>
                </div>
                <button type="submit" class="pq-btn pq-btn-primary pq-btn-block">Daftar Gratis</button>
            </form>

            <div class="pq-modal-switch">
                Sudah punya akun?
                <button type="button" class="pq-link-btn" data-switch-modal="loginModal">Masuk di sini</button>
            </div>
        </div>
    </div>

    {{-- POPUP MODAL: INTERACTIVE DEMO VISUALIZER --}}
    <div class="pq-modal-backdrop" id="demoModal" hidden aria-hidden="true">
        <div class="pq-modal-card pq-modal-wide" role="dialog" aria-modal="true" aria-labelledby="demoModalTitle">
            <button type="button" class="pq-modal-close" data-close-modal="demoModal" aria-label="Tutup">✕</button>
            <div class="pq-modal-head">
                <span class="pq-pill-badge">Demo Visualisasi Interaktif</span>
                <h3 id="demoModalTitle">Simulasi Pengurutan Algoritma</h3>
                <p>Pilih algoritma dan putar animasi langkah demi langkah secara langsung.</p>
            </div>
            <div class="pq-demo-stage">
                <div class="pq-demo-algo-tabs">
                    <button type="button" class="pq-cat-tab is-active" data-demo-algo="bubble">Bubble Sort</button>
                    <button type="button" class="pq-cat-tab" data-demo-algo="selection">Selection Sort</button>
                </div>
                <div class="pq-demo-bars" id="demoBars"></div>
                <div class="pq-demo-status" id="demoStatus">Data awal: [5, 1, 4, 2, 3]</div>
                <div class="pq-demo-controls">
                    <button type="button" class="pq-btn pq-btn-primary pq-btn-sm" id="demoPlayBtn">▶ Putar Simulasi</button>
                    <button type="button" class="pq-btn pq-btn-outline pq-btn-sm" id="demoResetBtn">↻ Reset</button>
                </div>
            </div>
        </div>
    </div>

    <div id="pqToast" class="pq-toast" role="status" aria-live="polite"></div>

    <script src="{{ asset('js/pyquest.js') }}" defer></script>
</body>
</html>
