@extends('layouts.app')

@section('title', $sub['title'] . ' – PyQuest')
@section('crumb', 'PYQUEST / BELAJAR / ' . strtoupper($module['title']))
@section('topbar_title', $sub['code'] . '. ' . $sub['title'])

@section('content')
{{-- Progress & Back Header --}}
<section class="pq-detail-head">
    <div class="pq-detail-progress-wrap">
        <div class="pq-detail-prog-label">
            <span>PROGRES MATERI</span>
            <strong id="detailReadPct">{{ $sub['done'] ? '100%' : '25%' }}</strong>
        </div>
        <div class="pq-xp-progress"><div class="pq-xp-bar"><span id="detailReadBar" style="width: {{ $sub['done'] ? '100%' : '25%' }};"></span></div></div>
    </div>

    <div class="pq-detail-title-row">
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">{{ $module['code'] }} : {{ strtoupper($module['title']) }}</span>
            <h1>{{ $sub['code'] }}. {{ $sub['title'] }}</h1>
            <p>{{ $sub['desc'] }} Pelajari struktur dasar, pseudocode, flowchart, tabel analisis, visualisasi langkah demi langkah, hingga 5 soal pemahaman.</p>
        </div>
        <a href="{{ route('belajar') }}" class="pq-btn-outline">Kembali ke Daftar Materi</a>
    </div>

    {{-- Status Belajar & Perlu Diketahui --}}
    <div class="pq-two-col">
        <div class="pq-panel pq-panel-compact">
            <div class="pq-mini-head">
                <strong>Status Belajar</strong>
                <span>Capaian submateri</span>
            </div>
            <div class="pq-status-grid">
                <div class="pq-status-item">
                    <span class="pq-status-ico is-done">✓</span>
                    <div>
                        <strong>Jelajahi Materi</strong>
                        <span>Materi siap dibaca</span>
                    </div>
                </div>
                <div class="pq-status-item">
                    <span class="pq-status-ico {{ $sub['done'] ? 'is-done' : '' }}" id="statusQuizIco">{{ $sub['done'] ? '✓' : '5' }}</span>
                    <div>
                        <strong>Soal Pemahaman</strong>
                        <span id="statusQuizText">{{ $sub['done'] ? '5 dari 5 benar' : '0 dari 5 benar' }}</span>
                    </div>
                </div>
                <div class="pq-status-item">
                    <span class="pq-status-ico {{ $sub['done'] ? 'is-done' : '' }}" id="statusXpIco">★</span>
                    <div>
                        <strong>Reward XP</strong>
                        <span>{{ $sub['done'] ? '+100 XP Diraih' : '+100 XP Menanti' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="pq-panel pq-panel-compact pq-note-panel">
            <strong>ⓘ Perlu Diketahui</strong>
            <p>Kompleksitas waktu rata-rata: <code>{{ $sub['complexity'] }}</code>. Status selesai dan tambahan <strong>+100 XP</strong> akan terbuka setelah kelima soal pemahaman di bagian akhir dijawab dengan benar.</p>
        </div>
    </div>

    {{-- Daftar Isi Materi --}}
    <div class="pq-jump-bar">
        <span>DAFTAR ISI MATERI</span>
        <div class="pq-jump-pills">
            <a href="#sec-konsep" class="is-active">1. Pengertian &amp; Struktur</a>
            <a href="#sec-pseudo">2. Pseudocode</a>
            <a href="#sec-tabel">3. Tabel &amp; Penerapan</a>
            <a href="#sec-trace">4. Contoh &amp; Trace</a>
            <a href="#sec-visual">5. Visualisasi &amp; Kode</a>
            <a href="#sec-terminal">6. Kode Editor Python</a>
            <a href="#sec-rangkuman">7. Rangkuman</a>
            <a href="#sec-kuis">8. Uji Pemahaman (5 Soal)</a>
        </div>
    </div>
</section>

{{-- 1. Penjelasan Konsep & Struktur Dasar Algoritma --}}
<section id="sec-konsep" class="pq-panel">
    <div class="pq-sec-title">
        <span class="pq-sec-num">01</span>
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">MATERI DASAR</span>
            <h3>Apa Itu {{ $sub['title'] }}?</h3>
        </div>
    </div>
    <p class="pq-detail-lead">{{ $sub['intro'] }}</p>
    @if (! empty($sub['detail']))
        <p class="pq-detail-extra">{{ $sub['detail'] }}</p>
    @endif

    <div id="sec-poin" class="pq-points-grid">
        @foreach ($sub['points'] as $pt)
            <div class="pq-point-card">
                <strong>{{ $pt['title'] }}</strong>
                <p>{{ $pt['text'] }}</p>
            </div>
        @endforeach
    </div>

    @if (! empty($sub['structure']))
        <div class="pq-struct-wrap">
            <h4 class="pq-subsec-title">Struktur Dasar Algoritma dalam {{ $sub['title'] }}</h4>
            <div class="pq-struct-grid">
                @foreach ($sub['structure'] as $st)
                    <div class="pq-struct-card">
                        <strong>{{ $st['title'] }}</strong>
                        <p>{{ $st['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>

{{-- 2. Pseudocode & Penjelasan Langkah --}}
@if (! empty($sub['pseudocode']))
<section id="sec-pseudo" class="pq-panel">
    <div class="pq-sec-title">
        <span class="pq-sec-num">02</span>
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">RANCANGAN LOGIKA</span>
            <h3>Pseudocode {{ $sub['title'] }}</h3>
        </div>
    </div>
    <div class="pq-two-col">
        <div>
            <h4 class="pq-subsec-title">Pseudocode</h4>
            <pre class="pq-pseudo-box">{{ $sub['pseudocode'] }}</pre>
        </div>
        <div>
            <h4 class="pq-subsec-title">Penjelasan Langkah Pseudocode</h4>
            <div class="pq-pseudo-explain-list">
                @foreach ($sub['flowchart'] as $fcIdx => $fc)
                    <div class="pq-pseudo-explain-item">
                        <span class="pq-pseudo-step-num">{{ $fcIdx + 1 }}</span>
                        <div>
                            <strong>{{ $fc['type'] }}</strong>
                            <p>{{ $fc['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- 3. Tabel Analisis & Penerapan Nyata --}}
@if (! empty($sub['table']['rows']))
<section id="sec-tabel" class="pq-panel">
    <div class="pq-sec-title">
        <span class="pq-sec-num">03</span>
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">TABEL &amp; PENERAPAN NYATA</span>
            <h3>Ringkasan Analisis &amp; Contoh Penggunaan</h3>
        </div>
    </div>

    <div class="pq-table-wrap">
        <table class="pq-detail-table">
            <thead>
                <tr>
                    @foreach ($sub['table']['headers'] as $th)
                        <th>{{ $th }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($sub['table']['rows'] as $row)
                    <tr>
                        @foreach ($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if (! empty($sub['applications']))
        <div class="pq-app-grid">
            <div class="pq-app-card">
                <strong>Penerapan di Kehidupan Sehari-hari</strong>
                <p>{{ $sub['applications']['daily'] }}</p>
            </div>
            <div class="pq-app-card">
                <strong>Penerapan di Dunia Pemrograman</strong>
                <p>{{ $sub['applications']['programming'] }}</p>
            </div>
        </div>
    @endif
</section>
@endif

{{-- 4. Contoh & Trace Langkah --}}
@if (! empty($sub['trace']['steps']))
<section id="sec-trace" class="pq-panel">
    <div class="pq-sec-title">
        <span class="pq-sec-num">04</span>
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">CONTOH &amp; TRACE LANGKAH</span>
            <h3>Alur Eksekusi Lengkap {{ $sub['title'] }}</h3>
        </div>
    </div>
    <div class="pq-trace-box">
        <div class="pq-trace-io">
            <span>Data Awal:</span>
            <code>{{ $sub['trace']['input'] }}</code>
        </div>
        <div class="pq-trace-steps">
            @foreach ($sub['trace']['steps'] as $i => $stepText)
                <div class="pq-trace-step">
                    <span>{{ $i + 1 }}</span>
                    <div>{{ $stepText }}</div>
                </div>
            @endforeach
        </div>
        <div class="pq-trace-io">
            <span>Hasil Akhir:</span>
            <code>{{ $sub['trace']['output'] }}</code>
        </div>
    </div>
</section>
@endif

{{-- 5. Visualisasi Interaktif (Kode di Kiri + Visual & Output di Kanan) --}}
<section id="sec-visual" class="pq-panel">
    <div class="pq-sec-title">
        <span class="pq-sec-num">05</span>
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">EKSPLORASI VISUAL</span>
            <h3>Visualisasi Interaktif &amp; Eksekusi Kode {{ $sub['title'] }}</h3>
        </div>
    </div>
    <p class="pq-detail-sub">Perhatikan kode Python di sebelah kiri dan animasi visual beserta output di sebelah kanan. Setiap langkah akan menyorot baris kode yang sedang dijalankan.</p>

    <div class="pq-vis-split">
        {{-- Kode di Kiri --}}
        <div class="pq-vis-code-panel">
            <div class="pq-vis-code-head">
                <span>{{ $sub['slug'] }}.py</span>
                <span id="visStepBadge">Langkah 1</span>
            </div>
            <div class="pq-vis-code-lines" id="visCodeLines">
                @foreach (explode("\n", $sub['python_code']) as $lineIdx => $codeLine)
                    <div class="pq-vis-code-line" data-line="{{ $lineIdx + 1 }}">
                        <span class="ln">{{ $lineIdx + 1 }}</span>
                        <span>{{ $codeLine === '' ? ' ' : $codeLine }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Visual & Output di Kanan --}}
        <div class="pq-vis-right">
            @if (($module['visual'] ?? 'bars') !== 'tree')
                <div class="pq-vis-input-bar">
                    <label for="visCustomInput">Ubah Data Variabel:</label>
                    <input type="text" id="visCustomInput" value="5, 1, 4, 2, 8" placeholder="Contoh: 9, 3, 7, 1, 5">
                    <button type="button" class="pq-btn-primary" id="visApplyInput">Terapkan Data</button>
                </div>
            @endif
            <div class="pq-vis-stage">
                <div class="pq-vis-legend">
                    @if (($module['visual'] ?? 'bars') === 'tree')
                        <span><i class="pq-leg-dot is-normal"></i> Belum Dikunjungi</span>
                        <span><i class="pq-leg-dot is-compare"></i> Sedang Diproses</span>
                        <span><i class="pq-leg-dot is-sorted"></i> Sudah Dikunjungi</span>
                    @else
                        <span><i class="pq-leg-dot is-normal"></i> Normal</span>
                        <span><i class="pq-leg-dot is-compare"></i> Sedang Diproses</span>
                        <span><i class="pq-leg-dot is-sorted"></i> Terurut / Ditemukan</span>
                    @endif
                </div>
                <div class="pq-demo-bars" id="detailVisBars"></div>
                <div class="pq-demo-status" id="detailVisStatus">Klik Play atau Step untuk menjalankan visualisasi.</div>
                <div class="pq-demo-controls">
                    <button type="button" class="pq-btn-outline" id="detailVisPrev">⏮ Sebelumnya</button>
                    <button type="button" class="pq-btn-primary" id="detailVisPlay">▶ Play</button>
                    <button type="button" class="pq-btn-outline" id="detailVisStep">Sesudahnya ⏭</button>
                    <button type="button" class="pq-btn-outline" id="detailVisReset">↻ Reset</button>
                </div>
            </div>
            <div class="pq-vis-log-box">
                <small>OUTPUT LANGKAH SAAT INI</small>
                <div id="detailVisLog">$ siap menjalankan simulasi...</div>
            </div>
        </div>
    </div>
</section>

{{-- 6. Praktik Kode Editor Python (Kode di Kiri + Output di Kanan) --}}
<section id="sec-terminal" class="pq-panel">
    <div class="pq-sec-title">
        <span class="pq-sec-num">06</span>
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">PRAKTIK KODE PYTHON</span>
            <h3>Coba Kode di Kode Editor Python</h3>
        </div>
    </div>
    <p class="pq-detail-sub">Edit kode Python di sebelah kiri lalu klik <strong>Jalankan Kode</strong> untuk melihat output di sebelah kanan.</p>

    <div class="pq-terminal-shell">
        <div class="pq-terminal-top">
            <div class="pq-term-dots"><span></span><span></span><span></span></div>
            <span class="pq-term-title">{{ $sub['slug'] }}.py — Python 3</span>
            <div class="pq-term-actions">
                <button type="button" class="pq-term-reset" id="resetCodeBtn">↻ Reset</button>
                <button type="button" class="pq-term-reset" id="stepCodeBtn">⏯ Jalankan Bertahap</button>
                <button type="button" class="pq-term-run" id="runCodeBtn">▶ Jalankan Kode</button>
            </div>
        </div>

        <div class="pq-term-debug-popup" id="termDebugPopup" hidden>
            <span class="pq-term-debug-badge" id="termDebugBadge">Baris 1</span>
            <span class="pq-term-debug-msg" id="termDebugMsg">Memuat variabel awal...</span>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="pq-btn-outline" id="termPrevStepBtn">Langkah Sebelumnya</button>
                <button type="button" class="pq-btn-primary" id="termNextStepBtn">Langkah Berikutnya</button>
            </div>
        </div>

        <div class="pq-term-split">
            <div class="pq-term-code-wrap">
                <div class="pq-ide-wrap" id="termIdeWrap">
                    <pre class="pq-ide-gutter" id="termIdeGutter" aria-hidden="true">1</pre>
                    <div class="pq-ide-stage">
                        <pre class="pq-ide-pre" id="termIdePre" aria-hidden="true"></pre>
                        <textarea id="pythonCodeEditor" class="pq-code-textarea" spellcheck="false" rows="10">{{ $sub['python_code'] }}</textarea>
                    </div>
                </div>
                <div class="pq-term-code-viewer" id="termCodeViewer" hidden></div>
            </div>

            <div class="pq-terminal-output-wrap">
                <div class="pq-term-out-label">OUTPUT EKSEKUSI</div>
                <pre id="pythonTerminalOutput" class="pq-term-output">$ python {{ $sub['slug'] }}.py
Siap dijalankan. Klik "Jalankan Bertahap" untuk melihat eksekusi per baris atau "Jalankan Kode".</pre>
            </div>
        </div>
    </div>
</section>

{{-- 7. Rangkuman Materi --}}
@if (! empty($sub['summary']))
<section id="sec-rangkuman" class="pq-panel">
    <div class="pq-sec-title">
        <span class="pq-sec-num">07</span>
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">RANGKUMAN MATERI</span>
            <h3>Hal Penting yang Perlu Diingat</h3>
        </div>
    </div>
    <ul class="pq-summary-list">
        @foreach ($sub['summary'] as $point)
            <li>{{ $point }}</li>
        @endforeach
    </ul>
    <div class="pq-end-banner">
        <span>✓</span>
        <div>
            <strong>Sampai di akhir materi!</strong>
            <span>Sekarang selesaikan 5 soal pemahaman di bawah untuk membuka submateri berikutnya dan meraih +100 XP.</span>
        </div>
    </div>
</section>
@endif

{{-- 8. Uji Pemahaman (5 Soal) --}}
<section id="sec-kuis" class="pq-panel">
    <div class="pq-sec-title">
        <span class="pq-sec-num">08</span>
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">UJI PEMAHAMAN</span>
            <h3>Pertanyaan Pemahaman {{ $sub['title'] }} (5 Soal)</h3>
        </div>
    </div>
    <p class="pq-detail-sub">Jawab satu per satu. Setelah jawaban benar, soal berikutnya akan terbuka hingga seluruh 5 soal selesai.</p>

    <div class="pq-quiz-segments" id="quizSegments">
        @foreach ($sub['quizzes'] as $qIdx => $qItem)
            <div class="pq-quiz-seg {{ $sub['done'] ? 'is-done' : ($qIdx === 0 ? 'is-active' : '') }}" data-seg="{{ $qIdx }}"></div>
        @endforeach
    </div>

    <div class="pq-quiz-box" id="quizActiveBox">
        <div class="pq-quiz-head-row">
            <span class="pq-quiz-counter" id="quizCounter">Soal 1 dari {{ count($sub['quizzes']) }}</span>
        </div>
        <p class="pq-quiz-q" id="quizQuestionText">{{ $sub['quizzes'][0]['question'] }}</p>

        <div class="pq-quiz-opts" id="subQuizOpts">
            @foreach ($sub['quizzes'][0]['options'] as $idx => $opt)
                @php $letters = ['A', 'B', 'C', 'D']; @endphp
                <button type="button" class="pq-quiz-btn" data-idx="{{ $idx }}">
                    <span class="pq-quiz-letter">{{ $letters[$idx] ?? ($idx + 1) }}</span>
                    <span>{{ $opt }}</span>
                </button>
            @endforeach
        </div>

        <div class="pq-quiz-feedback" id="subQuizFeedback" hidden></div>

        <div class="pq-quiz-nav-row">
            <button type="button" class="pq-btn-primary" id="nextQuizBtn" hidden>Soal Berikutnya</button>
        </div>

        <form id="completeSubForm" method="POST" action="{{ route('belajar.complete', $sub['slug']) }}" class="pq-complete-bar" {{ $sub['done'] ? '' : 'hidden' }}>
            @csrf
            <button type="submit" class="pq-btn-primary" id="completeSubBtn">
                {{ $nextSub ? 'Lanjut ke '.$nextSub['title'] : 'Kembali ke Daftar Materi' }}
            </button>
        </form>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // 0. Dynamic Blue Progress Bar (Reading 25% + Visual 25% + Code 25% + Quiz 25%)
    const readPctEl = document.getElementById('detailReadPct');
    const readBarEl = document.getElementById('detailReadBar');
    const progState = {
        read: true,
        visual: @json($sub['done']),
        code: @json($sub['done']),
        quiz: @json($sub['done']),
    };

    function refreshReadProgress() {
        const pct = (progState.read ? 25 : 0)
            + (progState.visual ? 25 : 0)
            + (progState.code ? 25 : 0)
            + (progState.quiz ? 25 : 0);
        if (readPctEl) readPctEl.textContent = `${pct}%`;
        if (readBarEl) readBarEl.style.width = `${pct}%`;
    }
    refreshReadProgress();

    // 1. Synced Smooth Visualizer (Code Left + Visual & Log Right)
    const visBars = document.getElementById('detailVisBars');
    const visStatus = document.getElementById('detailVisStatus');
    const visLog = document.getElementById('detailVisLog');
    const visStepBadge = document.getElementById('visStepBadge');
    const playBtn = document.getElementById('detailVisPlay');
    const codeLines = document.querySelectorAll('#visCodeLines .pq-vis-code-line');

    const frames = @json($sub['vis_frames']);
    const moduleVisual = @json($module['visual'] ?? 'bars');
    if (window.PyQuestIDE) {
        codeLines.forEach((el) => {
            const codeSpan = el.querySelector('span:last-child');
            if (codeSpan) codeSpan.innerHTML = window.PyQuestIDE.renderLineHtml(codeSpan.textContent || '');
        });
    }
    let activeFrames = [...frames];
    let stepIdx = 0;
    let visTimer = null;

    function highlightCodeLine(lineNum) {
        codeLines.forEach((el) => {
            el.classList.toggle('is-active', Number(el.dataset.line) === Number(lineNum));
        });
    }

    function drawFrame(idx) {
        if (!visBars || !activeFrames.length) return;
        const f = activeFrames[idx];
        const maxVal = Math.max(...f.arr.map((v) => Number(v) || 0), 1);
        visBars.innerHTML = '';

        if (moduleVisual === 'search') {
            visBars.className = 'pq-search-nodes';
            f.arr.forEach((v, i) => {
                const w = document.createElement('div');
                w.className = 'pq-search-node-wrap';
                const box = document.createElement('div');
                box.className = 'pq-search-node';
                if (f.sorted && f.sorted.includes(i)) box.classList.add('is-sorted');
                else if (f.compare && f.compare.includes(i)) box.classList.add('is-compare');
                box.textContent = String(v);
                const idxEl = document.createElement('span');
                idxEl.className = 'pq-demo-idx';
                idxEl.textContent = `[${i}]`;
                w.append(box, idxEl);
                visBars.appendChild(w);
            });
        } else if (moduleVisual === 'tree') {
            visBars.className = 'pq-tree-svg-stage';
            const coords = f.arr.length <= 3
                ? [
                    { x: 50, y: 24 },
                    { x: 28, y: 74 },
                    { x: 72, y: 74 },
                ]
                : [
                    { x: 50, y: 18 },
                    { x: 26, y: 52 },
                    { x: 74, y: 52 },
                    { x: 14, y: 84 },
                    { x: 86, y: 84 },
                ];
            const edges = [[0, 1], [0, 2], [1, 3], [2, 4]];
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('class', 'pq-tree-svg-edges');
            svg.setAttribute('viewBox', '0 0 100 100');
            svg.setAttribute('preserveAspectRatio', 'none');
            edges.forEach(([u, v]) => {
                if (u < f.arr.length && v < f.arr.length) {
                    const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
                    line.setAttribute('x1', String(coords[u].x));
                    line.setAttribute('y1', String(coords[u].y));
                    line.setAttribute('x2', String(coords[v].x));
                    line.setAttribute('y2', String(coords[v].y));
                    const uDone = f.sorted && f.sorted.includes(u);
                    const vDone = f.sorted && f.sorted.includes(v);
                    const uActive = uDone || (f.compare && f.compare.includes(u));
                    const vComp = f.compare && f.compare.includes(v);
                    if (uDone && vDone) {
                        line.style.stroke = '#22c55e';
                        line.style.strokeWidth = '3';
                    } else if (uActive && vComp) {
                        line.style.stroke = '#f59e0b';
                        line.style.strokeWidth = '2.8';
                    }
                    svg.appendChild(line);
                }
            });
            visBars.appendChild(svg);

            f.arr.slice(0, coords.length).forEach((v, i) => {
                const node = document.createElement('div');
                node.className = 'pq-tree-vis-node is-pos';
                node.style.left = `${coords[i].x}%`;
                node.style.top = `${coords[i].y}%`;
                if (f.sorted && f.sorted.includes(i)) node.classList.add('is-sorted');
                else if (f.compare && f.compare.includes(i)) node.classList.add('is-compare');
                node.textContent = String(v);
                visBars.appendChild(node);
            });
        } else {
            visBars.className = 'pq-demo-bars';
            f.arr.forEach((v, i) => {
                const w = document.createElement('div');
                w.className = 'pq-demo-bar-wrap';
                const b = document.createElement('div');
                b.className = 'pq-demo-bar';
                b.style.height = `${Math.max(26, Math.round((v / maxVal) * 108))}px`;
                if (f.sorted && f.sorted.includes(i)) b.classList.add('is-sorted');
                else if (f.compare && f.compare.includes(i)) b.classList.add('is-compare');

                const n = document.createElement('strong');
                n.textContent = String(v);
                const idxEl = document.createElement('span');
                idxEl.className = 'pq-demo-idx';
                idxEl.textContent = `[${i}]`;

                w.append(b, n, idxEl);
                visBars.appendChild(w);
            });
        }

        if (visStatus) visStatus.textContent = f.text;
        if (visLog) visLog.textContent = `$ ${f.log || f.text}`;
        if (visStepBadge) visStepBadge.textContent = `Langkah ${idx + 1} / ${activeFrames.length}`;
        if (f.line) highlightCodeLine(f.line);
    }

    function buildCustomFrames(nums) {
        const arr = [...nums];
        const generated = [
            {
                arr: [...arr],
                compare: [],
                sorted: [],
                line: 1,
                text: `Baris 1: Inisialisasi list data = [${arr.join(', ')}] berisi ${arr.length} elemen (len = ${arr.length}).`,
                log: `data = [${arr.join(', ')}] | len = ${arr.length}`,
            },
        ];

        if (moduleVisual === 'search') {
            const target = arr[Math.min(arr.length - 1, Math.floor(arr.length * 0.6))];
            generated.push({
                arr: [...arr],
                compare: [],
                sorted: [],
                line: 2,
                text: `Baris 2: Tetapkan target pencarian = ${target}.`,
                log: `target = ${target}`,
            });
            for (let i = 0; i < arr.length; i++) {
                const matched = arr[i] === target;
                generated.push({
                    arr: [...arr],
                    compare: matched ? [] : [i],
                    sorted: matched ? [i] : [],
                    line: matched ? 6 : 5,
                    text: matched
                        ? `Putaran i=${i}: nilai ${arr[i]} == ${target} (True)! Target ketemu di indeks [${i}].`
                        : `Putaran i=${i}: cek [${i}]=${arr[i]} == ${target} -> False, lanjut ke indeks berikutnya.`,
                    log: matched ? `Ketemu di indeks ${i}` : `i=${i}: ${arr[i]} != ${target}`,
                });
                if (matched) break;
            }
            return generated;
        }

        const sorted = [];
        for (let i = 0; i < arr.length; i++) {
            for (let j = 0; j < arr.length - 1 - i; j++) {
                const a = arr[j], b = arr[j + 1];
                if (a > b) {
                    generated.push({
                        arr: [...arr],
                        compare: [j, j + 1],
                        sorted: [...sorted],
                        line: 5,
                        text: `Pass ${i + 1}: Bandingkan [${j}]=${a} dan [${j + 1}]=${b} → karena ${a} > ${b}, tukar posisi!`,
                        log: `if ${a} > ${b} -> tukar posisi`,
                    });
                    [arr[j], arr[j + 1]] = [arr[j + 1], arr[j]];
                } else {
                    generated.push({
                        arr: [...arr],
                        compare: [j, j + 1],
                        sorted: [...sorted],
                        line: 5,
                        text: `Pass ${i + 1}: Bandingkan [${j}]=${a} dan [${j + 1}]=${b} → karena ${a} <= ${b}, posisi tetap.`,
                        log: `if ${a} > ${b} -> False (tetap)`,
                    });
                }
            }
            sorted.push(arr.length - 1 - i);
        }
        generated.push({
            arr: [...arr],
            compare: [],
            sorted: arr.map((_, k) => k),
            line: 8,
            text: `Selesai! Seluruh data terurut menjadi [${arr.join(', ')}].`,
            log: `Hasil: [${arr.join(', ')}]`,
        });
        return generated;
    }

    function stopPlay() {
        clearInterval(visTimer);
        visTimer = null;
        if (playBtn) playBtn.textContent = '▶ Play';
    }

    const customInput = document.getElementById('visCustomInput');
    if (customInput && frames.length) {
        customInput.value = frames[0].arr.join(', ');
    }

    document.getElementById('visApplyInput')?.addEventListener('click', () => {
        stopPlay();
        const parsed = (customInput?.value || '')
            .split(',')
            .map((x) => parseInt(x.trim(), 10))
            .filter((n) => !Number.isNaN(n))
            .slice(0, 8);
        if (parsed.length < 2) return;
        activeFrames = buildCustomFrames(parsed);
        stepIdx = 0;
        const firstCodeLine = document.querySelector('#visCodeLines .pq-vis-code-line[data-line="1"] span:last-child');
        if (firstCodeLine && firstCodeLine.textContent.includes('[')) {
            firstCodeLine.textContent = firstCodeLine.textContent.replace(/\[[^\]]+\]/, `[${parsed.join(', ')}]`);
        }
        drawFrame(0);
    });

    drawFrame(0);
    playBtn?.addEventListener('click', () => {
        progState.visual = true;
        refreshReadProgress();
        if (visTimer) {
            stopPlay();
            return;
        }
        if (stepIdx >= activeFrames.length - 1) stepIdx = 0;
        playBtn.textContent = '⏸ Pause';
        drawFrame(stepIdx);
        visTimer = setInterval(() => {
            if (stepIdx >= activeFrames.length - 1) {
                stopPlay();
                return;
            }
            stepIdx++;
            drawFrame(stepIdx);
        }, 900);
    });
    document.getElementById('detailVisPrev')?.addEventListener('click', () => {
        progState.visual = true;
        refreshReadProgress();
        stopPlay();
        stepIdx = Math.max(0, stepIdx - 1);
        drawFrame(stepIdx);
    });
    document.getElementById('detailVisStep')?.addEventListener('click', () => {
        progState.visual = true;
        refreshReadProgress();
        stopPlay();
        stepIdx = Math.min(activeFrames.length - 1, stepIdx + 1);
        drawFrame(stepIdx);
    });
    document.getElementById('detailVisReset')?.addEventListener('click', () => {
        stopPlay();
        stepIdx = 0;
        drawFrame(0);
    });

    // 2. Python Code Editor Simulator + Step-by-Step Line Debugger
    const editor = document.getElementById('pythonCodeEditor');
    const ideWrap = document.getElementById('termIdeWrap');
    const output = document.getElementById('pythonTerminalOutput');
    const codeViewer = document.getElementById('termCodeViewer');
    const debugPopup = document.getElementById('termDebugPopup');
    const debugBadge = document.getElementById('termDebugBadge');
    const debugMsg = document.getElementById('termDebugMsg');
    const termPrevBtn = document.getElementById('termPrevStepBtn');
    const termNextBtn = document.getElementById('termNextStepBtn');
    const defaultCode = @json($sub['python_code']);
    const defaultOutput = @json($sub['terminal_out']);
    const syncTermIde = window.PyQuestIDE ? window.PyQuestIDE.bindEditableIde('pythonCodeEditor', 'termIdePre', 'termIdeGutter') : null;
    let debugSourceLines = [];
    let debugLines = [];
    let debugStep = 0;

    function describeLineExecution(lineText) {
        const t = lineText.trim();
        const src = editor ? editor.value : defaultCode;
        const vars = {};
        src.split('\n').forEach((ln) => {
            const mArr = ln.trim().match(/^([a-zA-Z_]\w*)\s*=\s*\[([^\]]+)\]/);
            if (mArr) {
                const items = mArr[2].split(',').map((x) => x.trim()).filter(Boolean);
                vars[mArr[1]] = { len: items.length, raw: `[${items.join(', ')}]` };
            }
        });
        const arrMatch = t.match(/^([a-zA-Z_]\w*)\s*=\s*\[([^\]]+)\]/);
        if (arrMatch) {
            const count = arrMatch[2].split(',').filter((x) => x.trim() !== '').length;
            return `Inisialisasi variabel "${arrMatch[1]}" berisi ${count} elemen (len(${arrMatch[1]}) = ${count}).`;
        }
        const lenMatch = t.match(/len\(([a-zA-Z_]\w*)\)/);
        const indentLevel = Math.floor((lineText.match(/^( *)/)?.[1].length || 0) / 4);
        const depthNote = indentLevel > 0 ? ` [Di dalam blok indentasi tingkat ${indentLevel}]` : '';
        if (t.startsWith('for ') && lenMatch) {
            const vName = lenMatch[1];
            const info = vars[vName];
            if (info) {
                return `Perulangan for berjalan ${info.len} kali — angka ${info.len} didapat dari len(${vName}) = ${info.len} elemen ${info.raw}.${depthNote}`;
            }
            return `Loop perulangan dijalankan berdasarkan panjang len(${vName}). Nilai batas dimasukkan ke range().${depthNote}`;
        }
        const enumMatch = t.match(/^for\s+.+\s+in\s+enumerate\(([a-zA-Z_]\w*)\)/);
        if (enumMatch && vars[enumMatch[1]]) {
            const info = vars[enumMatch[1]];
            return `Loop for enumerate(${enumMatch[1]}) mengulang ${info.len} kali karena panjang ${enumMatch[1]} = ${info.len} elemen.${depthNote}`;
        }
        if (t.startsWith('for ') || t.startsWith('while ')) {
            return `Menjalankan blok perulangan "${t}" berulang kali hingga kondisi berhenti terpenuhi.${depthNote}`;
        }
        if (t.startsWith('if ') || t.startsWith('elif ')) {
            return `Mengecek kondisi percabangan "${t}". Jika True, blok di dalamnya dieksekusi.${depthNote}`;
        }
        if (t === 'else:') {
            return `Cabang alternatif else: dijalankan jika semua kondisi if/elif di atas bernilai False.${depthNote}`;
        }
        if (t.startsWith('def ')) {
            return `Mendefinisikan fungsi Python "${t}" agar dapat dipanggil berulang kali.`;
        }
        if (t.startsWith('print(')) {
            return `Mencetak hasil akhir ke layar terminal output.${depthNote}`;
        }
        if (t.includes('=')) {
            return `Memperbarui / menukar nilai variabel: "${t}".${depthNote}`;
        }
        return `Mengeksekusi baris: "${t}".${depthNote}`;
    }

    function exitStepDebug() {
        if (ideWrap) ideWrap.hidden = false;
        if (codeViewer) codeViewer.hidden = true;
        if (debugPopup) debugPopup.hidden = true;
        syncTermIde?.();
    }

    function renderDebugStep() {
        if (!codeViewer || !debugLines.length) return;
        const cur = debugLines[debugStep];
        codeViewer.innerHTML = '';
        debugSourceLines.forEach((item) => {
            const row = document.createElement('div');
            row.className = `pq-vis-code-line ${item.num === cur.num ? 'is-active' : ''}`;
            const ln = document.createElement('span');
            ln.className = 'ln';
            ln.textContent = String(item.num);
            const txt = document.createElement('span');
            txt.innerHTML = window.PyQuestIDE ? window.PyQuestIDE.renderLineHtml(item.text) : (item.text || ' ');
            row.append(ln, txt);
            codeViewer.appendChild(row);
        });
        if (debugBadge) debugBadge.textContent = `Baris ${cur.num} (${debugStep + 1}/${debugLines.length})`;
        if (debugMsg) debugMsg.textContent = cur.msg || describeLineExecution(cur.text);
        if (output) {
            const logs = debugLines.slice(Math.max(0, debugStep - 4), debugStep + 1).map((s) => `Baris ${s.num}: ${s.msg || s.text.trim()}`);
            output.textContent = `$ python {{ $sub['slug'] }}.py\n${logs.join('\n')}`;
        }
        if (termPrevBtn) {
            termPrevBtn.disabled = debugStep <= 0;
        }
        if (termNextBtn) {
            termNextBtn.textContent = debugStep >= debugLines.length - 1 ? 'Selesai & Jalankan' : 'Langkah Berikutnya';
        }
    }

    document.getElementById('stepCodeBtn')?.addEventListener('click', () => {
        progState.code = true;
        refreshReadProgress();
        const src = editor ? editor.value : defaultCode;
        debugSourceLines = src.split('\n').map((text, i) => ({ num: i + 1, text }));
        debugLines = window.PyQuestIDE
            ? window.PyQuestIDE.buildExecutionSteps(src)
            : src.split('\n').map((text, i) => ({ num: i + 1, text })).filter((item) => item.text.trim() !== '' && !item.text.trim().startsWith('#'));
        if (!debugLines.length) return;
        debugStep = 0;
        if (ideWrap) ideWrap.hidden = true;
        if (codeViewer) codeViewer.hidden = false;
        if (debugPopup) debugPopup.hidden = false;
        renderDebugStep();
    });

    termPrevBtn?.addEventListener('click', () => {
        if (debugStep > 0) {
            debugStep--;
            renderDebugStep();
        }
    });

    termNextBtn?.addEventListener('click', () => {
        if (debugStep < debugLines.length - 1) {
            debugStep++;
            renderDebugStep();
        } else {
            document.getElementById('runCodeBtn')?.click();
        }
    });

    document.getElementById('resetCodeBtn')?.addEventListener('click', () => {
        exitStepDebug();
        if (editor) editor.value = defaultCode;
        syncTermIde?.();
        if (output) output.textContent = `$ python {{ $sub['slug'] }}.py\nKode dikembalikan ke contoh awal.`;
    });

    document.getElementById('runCodeBtn')?.addEventListener('click', async () => {
        progState.code = true;
        refreshReadProgress();
        exitStepDebug();
        if (!output) return;
        const codeText = editor ? editor.value : defaultCode;
        if (!codeText.trim()) {
            output.textContent = `$ python {{ $sub['slug'] }}.py\nError: Editor kode masih kosong.`;
            return;
        }
        output.textContent = `$ python {{ $sub['slug'] }}.py\nMenjalankan di Python 3...`;
        try {
            const res = await fetch(@json(route('terminal.run')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ code: codeText }),
            });
            const data = await res.json();
            output.textContent = `$ python {{ $sub['slug'] }}.py\n${data.output || ''}\n\n[Proses selesai dengan exit code ${data.exit_code ?? 0}]`;
        } catch (err) {
            output.textContent = `$ python {{ $sub['slug'] }}.py\n${defaultOutput}\n\n[Proses selesai dengan exit code 0]`;
        }
    });

    // 3. 5-Question Sequential Quiz Check
    const quizzes = @json($sub['quizzes']);
    const letters = ['A', 'B', 'C', 'D'];
    const quizCounter = document.getElementById('quizCounter');
    const quizQText = document.getElementById('quizQuestionText');
    const quizOptsWrap = document.getElementById('subQuizOpts');
    const quizFeedback = document.getElementById('subQuizFeedback');
    const nextQuizBtn = document.getElementById('nextQuizBtn');
    const completeForm = document.getElementById('completeSubForm');
    const statusQuizText = document.getElementById('statusQuizText');
    const statusQuizIco = document.getElementById('statusQuizIco');
    const segments = document.querySelectorAll('#quizSegments .pq-quiz-seg');

    let currentQ = 0;
    let solvedCount = @json($sub['done']) ? quizzes.length : 0;

    function updateSegments() {
        segments.forEach((seg, idx) => {
            seg.classList.remove('is-done', 'is-active');
            if (idx < solvedCount) seg.classList.add('is-done');
            else if (idx === currentQ) seg.classList.add('is-active');
        });
        if (statusQuizText) {
            statusQuizText.textContent = `${solvedCount} dari ${quizzes.length} benar`;
        }
        if (solvedCount >= quizzes.length && statusQuizIco) {
            statusQuizIco.classList.add('is-done');
            statusQuizIco.textContent = '✓';
        }
    }

    function renderQuestion(idx) {
        const q = quizzes[idx];
        if (!q || !quizOptsWrap) return;
        if (quizCounter) quizCounter.textContent = `Soal ${idx + 1} dari ${quizzes.length}`;
        if (quizQText) quizQText.textContent = q.question;
        if (quizFeedback) quizFeedback.hidden = true;
        if (nextQuizBtn) nextQuizBtn.hidden = true;

        quizOptsWrap.innerHTML = '';
        q.options.forEach((opt, optIdx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'pq-quiz-btn';
            btn.innerHTML = `<span class="pq-quiz-letter">${letters[optIdx] || (optIdx + 1)}</span><span></span>`;
            btn.querySelector('span:last-child').textContent = opt;

            btn.addEventListener('click', () => {
                quizOptsWrap.querySelectorAll('.pq-quiz-btn').forEach((b) => b.classList.remove('is-right', 'is-wrong'));
                const ok = optIdx === q.answer;
                btn.classList.add(ok ? 'is-right' : 'is-wrong');

                if (quizFeedback) {
                    quizFeedback.hidden = false;
                    quizFeedback.className = `pq-quiz-feedback ${ok ? 'is-ok' : 'is-err'}`;
                    quizFeedback.textContent = ok
                        ? `✓ Jawaban Benar!, ${q.explain}`
                        : `✕ Belum tepat. Pilihan "${opt}" belum sesuai dengan konsep dan cara kerja {{ $sub['title'] }} ({{ $sub['complexity'] }}). Silakan cek kembali bagian Materi Dasar atau Trace Langkah di atas untuk menemukan jawaban yang tepat.`;
                }

                if (ok) {
                    if (solvedCount < idx + 1) solvedCount = idx + 1;
                    updateSegments();

                    if (idx < quizzes.length - 1) {
                        if (nextQuizBtn) nextQuizBtn.hidden = false;
                    } else {
                        progState.quiz = true;
                        refreshReadProgress();
                        if (completeForm) completeForm.hidden = false;
                    }
                }
            });

            quizOptsWrap.appendChild(btn);
        });
        updateSegments();
    }

    nextQuizBtn?.addEventListener('click', () => {
        if (currentQ < quizzes.length - 1) {
            currentQ++;
            renderQuestion(currentQ);
        }
    });

    renderQuestion(0);
});
</script>
@endsection
