@extends('layouts.app')

@section('title', $game['title'] . ' – Game PyQuest')
@section('crumb', 'PYQUEST / GAME / ' . strtoupper($game['tag']))
@section('topbar_title', $game['title'])

@section('content')
@php
    $howToPlay = [
        'sorting-challenge' => 'Klik dua kartu angka untuk menukar posisinya sampai seluruh angka tersusun urut dari kecil ke besar. Menang memberikan +50 XP!',
        'maze-explorer' => 'Klik kotak putih yang bertetangga langsung dengan posisi 🐍 untuk berjalan menuju garis finis 🏁. Posisi dinding hitam diacak setiap ronde. Menang memberikan +50 XP!',
        'tree-builder' => 'Kelompokkan angka yang muncul ke Cabang Kiri (< 10) atau Cabang Kanan (> 10) sesuai aturan Binary Search Tree. Semua angka tetap terlihat hingga selesai (+50 XP)!',
        'number-detective' => 'Tebak angka rahasia antara 1 hingga 100 menggunakan strategi Binary Search (pilih nilai tengah dari rentang aktif). Menang memberikan +50 XP!',
        'find-the-minimum' => 'Terapkan logika Selection Sort: klik angka TERKECIL dari sisa barisan yang belum terkunci untuk memindahkannya ke depan (+50 XP)!',
        'merge-puzzle' => 'Terapkan tahap Merge pada Merge Sort: bandingkan angka terdepan Sublist Kiri dan Sublist Kanan, lalu pilih yang lebih kecil (+50 XP)!',
    ];
@endphp

<section class="pq-detail-head">
    <div class="pq-detail-title-row">
        <div>
            <span class="pq-eyebrow">ARENA GAME {{ strtoupper($game['tag']) }}</span>
            <h1>{{ $game['title'] }}</h1>
            <p>{{ $game['desc'] }}</p>
        </div>
        <a href="{{ route('game') }}" class="pq-btn-outline">Kembali ke Daftar Game</a>
    </div>
</section>

<section class="pq-panel">
    <div class="pq-panel-head">
        <div>
            <span class="pq-eyebrow">SIMULASI INTERAKTIF</span>
            <h3 id="gpSubtitle">Mainkan {{ $game['title'] }}</h3>
        </div>
        <div class="pq-game-hud">
            <span class="pq-pill-soft" id="gpXpBadge">Reward: +50 XP / Menang</span>
            <span class="pq-pill-soft" id="gpScoreBadge">Skor: 0</span>
            <span class="pq-pill-soft" id="gpMovesBadge">Langkah: 0</span>
        </div>
    </div>

    <div class="pq-how-to-play">
        <span class="pq-how-to-ico">?</span>
        <div>
            <strong>Cara Bermain {{ $game['title'] }}</strong>
            <p>{{ $howToPlay[$game['slug']] ?? $game['desc'] }}</p>
        </div>
    </div>

    <div class="pq-arena-box" id="gpArena">
        <div id="gpStage"></div>
        <p class="pq-arena-msg" id="gpMsg">Siap bermain!</p>
        <div class="pq-demo-controls" id="gpControls"></div>
    </div>
</section>

<section class="pq-panel">
    <div class="pq-panel-head">
        <div>
            <span class="pq-eyebrow">PILIH GAME LAINNYA</span>
            <h3>Jelajahi 6 Game PyQuest</h3>
        </div>
    </div>
    <div class="pq-jump-pills">
        @foreach ($games as $g)
            <a href="{{ route('game.play', $g['slug']) }}" class="{{ $g['slug'] === $game['slug'] ? 'is-active' : '' }}">{{ $g['title'] }}</a>
        @endforeach
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const slug = @json($game['slug']);
    const rewardUrl = @json(route('game.reward', $game['slug']));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const stage = document.getElementById('gpStage');
    const msgEl = document.getElementById('gpMsg');
    const controlsEl = document.getElementById('gpControls');
    const scoreEl = document.getElementById('gpScoreBadge');
    const movesEl = document.getElementById('gpMovesBadge');
    const xpBadge = document.getElementById('gpXpBadge');

    let score = 0;
    let moves = 0;
    let roundRewarded = false;

    function updateHud() {
        if (scoreEl) scoreEl.textContent = `Skor: ${score}`;
        if (movesEl) movesEl.textContent = `Langkah: ${moves}`;
    }

    async function claimGameXp() {
        if (roundRewarded) return;
        roundRewarded = true;
        try {
            const res = await fetch(rewardUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
            });
            const data = await res.json();
            if (data.success && xpBadge) {
                xpBadge.textContent = `+50 XP Diraih! (Total: ${data.total_xp} XP)`;
            }
        } catch (_) {}
    }

    // 1. SORTING CHALLENGE
    if (slug === 'sorting-challenge') {
        let arr = [8, 3, 6, 1, 5, 2];
        let sel = null;

        function shuffleArr() {
            arr = [1, 2, 3, 5, 6, 8].sort(() => Math.random() - 0.5);
            sel = null; moves = 0; roundRewarded = false; updateHud();
            msgEl.textContent = 'Klik dua kartu angka untuk menukar posisinya hingga terurut menaik.';
            draw();
        }

        function draw() {
            stage.innerHTML = '';
            const wrap = document.createElement('div');
            wrap.className = 'pq-arena-tiles';
            arr.forEach((n, idx) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'pq-tile-btn' + (sel === idx ? ' is-selected' : '');
                b.textContent = String(n);
                b.disabled = roundRewarded;
                b.addEventListener('click', () => {
                    if (roundRewarded) return;
                    if (sel === null) { sel = idx; draw(); }
                    else if (sel === idx) { sel = null; draw(); }
                    else {
                        [arr[sel], arr[idx]] = [arr[idx], arr[sel]];
                        sel = null; moves++; updateHud(); draw();
                        if (arr.every((v, i, a) => i === 0 || a[i - 1] <= v)) {
                            score += 100; updateHud();
                            msgEl.textContent = `Hebat! Seluruh angka terurut sempurna dalam ${moves} langkah (+50 XP)!`;
                            claimGameXp();
                            draw();
                        }
                    }
                });
                wrap.appendChild(b);
            });
            stage.appendChild(wrap);
        }

        controlsEl.innerHTML = '<button type="button" class="pq-btn-primary" id="gpReset">↻ Acak Ulang</button>';
        document.getElementById('gpReset')?.addEventListener('click', shuffleArr);
        shuffleArr();
    }

    // 2. MAZE EXPLORER (Random BFS-solvable Maze)
    else if (slug === 'maze-explorer') {
        let grid = [];
        let pos = { r: 0, c: 0 };
        const goal = { r: 5, c: 5 };
        let path = ['0,0'];

        function hasBfsPath(g) {
            const q = [[0, 0]];
            const vis = new Set(['0,0']);
            while (q.length) {
                const [r, c] = q.shift();
                if (r === 5 && c === 5) return true;
                for (const [dr, dc] of [[1,0],[-1,0],[0,1],[0,-1]]) {
                    const nr = r + dr, nc = c + dc;
                    if (nr >= 0 && nr < 6 && nc >= 0 && nc < 6 && g[nr][nc] === 0 && !vis.has(`${nr},${nc}`)) {
                        vis.add(`${nr},${nc}`);
                        q.push([nr, nc]);
                    }
                }
            }
            return false;
        }

        function generateRandomMaze() {
            let candidate;
            do {
                candidate = Array.from({ length: 6 }, () =>
                    Array.from({ length: 6 }, () => (Math.random() < 0.3 ? 1 : 0))
                );
                candidate[0][0] = 0;
                candidate[5][5] = 0;
            } while (!hasBfsPath(candidate));
            grid = candidate;
            pos = { r: 0, c: 0 };
            path = ['0,0'];
            moves = 0;
            roundRewarded = false;
            updateHud();
            msgEl.textContent = 'Klik kotak putih di sebelah 🐍 untuk berjalan menuju 🏁.';
            drawMaze();
        }

        function drawMaze() {
            stage.innerHTML = '';
            const tbl = document.createElement('div');
            tbl.className = 'pq-maze-grid';
            grid.forEach((row, r) => {
                row.forEach((cell, c) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'pq-maze-cell';
                    const isPlayer = pos.r === r && pos.c === c;
                    const isGoal = goal.r === r && goal.c === c;
                    if (cell === 1) btn.classList.add('is-wall');
                    else if (isPlayer) { btn.classList.add('is-player'); btn.textContent = '🐍'; }
                    else if (isGoal) { btn.classList.add('is-goal'); btn.textContent = '🏁'; }
                    else if (path.includes(`${r},${c}`)) btn.classList.add('is-visited');

                    btn.addEventListener('click', () => {
                        if (cell === 1 || roundRewarded) return;
                        if (Math.abs(pos.r - r) + Math.abs(pos.c - c) !== 1) {
                            msgEl.textContent = 'Klik kotak putih yang bertetangga langsung dengan 🐍!';
                            return;
                        }
                        pos = { r, c };
                        if (!path.includes(`${r},${c}`)) path.push(`${r},${c}`);
                        moves++; updateHud(); drawMaze();
                        if (isGoal) {
                            score += 120; updateHud();
                            msgEl.textContent = `Berhasil! Kamu mencapai garis akhir dalam ${moves} langkah (+50 XP)!`;
                            claimGameXp();
                        } else {
                            msgEl.textContent = `Posisi saat ini: (${r}, ${c}). Lanjutkan menuju 🏁!`;
                        }
                    });
                    tbl.appendChild(btn);
                });
            });
            stage.appendChild(tbl);
        }

        controlsEl.innerHTML = '<button type="button" class="pq-btn-primary" id="gpMazeReset">↻ Acak Labirin Baru</button>';
        document.getElementById('gpMazeReset')?.addEventListener('click', generateRandomMaze);
        generateRandomMaze();
    }

    // 3. TREE BUILDER (Group Numbers in Left & Right Subtree Chips)
    else if (slug === 'tree-builder') {
        const queue = [5, 15, 3, 7, 12, 18];
        let qIdx = 0;
        const root = 10;
        let leftGroup = [];
        let rightGroup = [];

        function drawTree() {
            const cur = queue[qIdx];
            const leftChips = leftGroup.length
                ? leftGroup.map((n) => `<span class="pq-tree-chip">${n}</span>`).join('')
                : '<span>Kosong</span>';
            const rightChips = rightGroup.length
                ? rightGroup.map((n) => `<span class="pq-tree-chip">${n}</span>`).join('')
                : '<span>Kosong</span>';

            stage.innerHTML = `
                <div class="pq-tree-arena">
                    <div class="pq-tree-prompt">Sisipkan angka: <strong>${cur !== undefined ? cur : 'Selesai!'}</strong></div>
                    <div class="pq-tree-root">Root: ${root}</div>
                    <div class="pq-tree-children">
                        <button type="button" class="pq-tree-slot" id="slotLeft">
                            Kelompok Kiri (&lt; ${root})
                            <div class="pq-tree-chips">${leftChips}</div>
                        </button>
                        <button type="button" class="pq-tree-slot" id="slotRight">
                            Kelompok Kanan (&gt; ${root})
                            <div class="pq-tree-chips">${rightChips}</div>
                        </button>
                    </div>
                </div>
            `;
            document.getElementById('slotLeft')?.addEventListener('click', () => checkPlace('left'));
            document.getElementById('slotRight')?.addEventListener('click', () => checkPlace('right'));
        }

        function checkPlace(side) {
            if (qIdx >= queue.length) return;
            const val = queue[qIdx];
            const ok = (side === 'left' && val < root) || (side === 'right' && val > root);
            moves++;
            if (ok) {
                if (side === 'left') leftGroup.push(val);
                else rightGroup.push(val);
                score += 25;
                qIdx++;
                if (qIdx >= queue.length) {
                    msgEl.textContent = `Luar biasa! Semua ${queue.length} angka terkelompokkan dengan rapi (+50 XP)!`;
                    claimGameXp();
                } else {
                    msgEl.textContent = `Benar! ${val} masuk ke Kelompok ${side === 'left' ? 'Kiri' : 'Kanan'}.`;
                }
            } else {
                msgEl.textContent = `Salah! Nilai < ${root} masuk Kelompok Kiri, nilai > ${root} masuk Kelompok Kanan.`;
            }
            updateHud();
            drawTree();
        }

        controlsEl.innerHTML = '<button type="button" class="pq-btn-primary" id="gpTreeReset">↻ Ulangi Tree</button>';
        document.getElementById('gpTreeReset')?.addEventListener('click', () => {
            qIdx = 0; leftGroup = []; rightGroup = []; moves = 0; roundRewarded = false; updateHud();
            msgEl.textContent = 'Klik Kelompok Kiri jika angka < 10, atau Kelompok Kanan jika angka > 10.';
            drawTree();
        });
        msgEl.textContent = 'Klik Kelompok Kiri jika angka < 10, atau Kelompok Kanan jika angka > 10.';
        drawTree();
    }

    // 4. NUMBER DETECTIVE
    else if (slug === 'number-detective') {
        let target = Math.floor(Math.random() * 100) + 1;
        let low = 1, high = 100;

        function resetDetective(customMsg = null) {
            target = Math.floor(Math.random() * 100) + 1;
            low = 1; high = 100; moves = 0; roundRewarded = false; updateHud();
            msgEl.textContent = customMsg || 'Gunakan strategi Binary Search (tebak titik tengah) untuk menemukan angka 1–100!';
            drawDetective();
        }

        function drawDetective() {
            stage.innerHTML = `
                <div class="pq-detective-box">
                    <div class="pq-detective-range">Rentang aktif: <strong>${low}</strong> sampai <strong>${high}</strong> (Saran mid: ${(low + high) >> 1})</div>
                    <div class="pq-detective-form">
                        <input type="number" id="detectiveInput" min="1" max="100" value="${(low + high) >> 1}">
                        <button type="button" class="pq-btn-primary" id="detectiveGuessBtn">Tebak Angka</button>
                    </div>
                </div>
            `;
            document.getElementById('detectiveGuessBtn')?.addEventListener('click', () => {
                const val = parseInt(document.getElementById('detectiveInput')?.value || '0', 10);
                if (Number.isNaN(val) || val < 1 || val > 100) return;
                moves++;
                if (val === target) {
                    const usedMoves = moves;
                    score += Math.max(40, 150 - usedMoves * 15);
                    claimGameXp();
                    resetDetective(`Ketemu! Angka rahasianya adalah ${target} dalam ${usedMoves} tebakan (+50 XP)! Angka baru sudah diacak.`);
                    return;
                } else if (val < target) {
                    low = Math.max(low, val + 1);
                    msgEl.textContent = `${val} terlalu KECIL! Geser batas kiri ke ${low}.`;
                } else {
                    high = Math.min(high, val - 1);
                    msgEl.textContent = `${val} terlalu BESAR! Geser batas kanan ke ${high}.`;
                }
                updateHud();
                drawDetective();
            });
        }

        controlsEl.innerHTML = '<button type="button" class="pq-btn-primary" id="gpDetReset">↻ Angka Baru</button>';
        document.getElementById('gpDetReset')?.addEventListener('click', () => resetDetective());
        resetDetective();
    }

    // 5. FIND THE MINIMUM
    else if (slug === 'find-the-minimum') {
        let pool = [42, 17, 89, 11, 63, 25];
        let lockedCount = 0;

        function drawMin() {
            stage.innerHTML = '';
            const wrap = document.createElement('div');
            wrap.className = 'pq-arena-tiles';
            pool.forEach((n, idx) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'pq-tile-btn' + (idx < lockedCount ? ' is-selected' : '');
                b.textContent = String(n);
                b.disabled = idx < lockedCount;
                b.addEventListener('click', () => {
                    const remaining = pool.slice(lockedCount);
                    const minVal = Math.min(...remaining);
                    moves++;
                    if (n === minVal) {
                        [pool[lockedCount], pool[idx]] = [pool[idx], pool[lockedCount]];
                        lockedCount++;
                        score += 20;
                        if (lockedCount >= pool.length - 1) {
                            msgEl.textContent = `Selesai! Seluruh angka terurut dengan Selection Sort (+50 XP)!`;
                            claimGameXp();
                        } else {
                            msgEl.textContent = `Tepat! ${n} adalah nilai minimum, dikunci di indeks ${lockedCount - 1}.`;
                        }
                    } else {
                        msgEl.textContent = `Belum tepat! Cari angka terkecil dari sisa barisan (${remaining.join(', ')}).`;
                    }
                    updateHud();
                    drawMin();
                });
                wrap.appendChild(b);
            });
            stage.appendChild(wrap);
        }

        controlsEl.innerHTML = '<button type="button" class="pq-btn-primary" id="gpMinReset">↻ Acak Angka</button>';
        document.getElementById('gpMinReset')?.addEventListener('click', () => {
            pool = [11, 17, 25, 42, 63, 89].sort(() => Math.random() - 0.5);
            lockedCount = 0; moves = 0; roundRewarded = false; updateHud();
            msgEl.textContent = 'Klik angka TERKECIL dari sisa deretan untuk memindahkannya ke depan!';
            drawMin();
        });
        msgEl.textContent = 'Klik angka TERKECIL dari sisa deretan untuk memindahkannya ke depan!';
        drawMin();
    }

    // 6. MERGE PUZZLE
    else if (slug === 'merge-puzzle') {
        let left = [4, 15, 28];
        let right = [7, 12, 31];
        let merged = [];

        function drawMerge() {
            stage.innerHTML = `
                <div class="pq-merge-arena">
                    <div class="pq-merge-queues">
                        <button type="button" class="pq-merge-box" id="pickLeft" ${left.length === 0 ? 'disabled' : ''}>
                            <small>Sublist Kiri</small>
                            <strong>${left.length ? left[0] : 'Habis'}</strong>
                            <span>Sisa: [${left.join(', ')}]</span>
                        </button>
                        <button type="button" class="pq-merge-box" id="pickRight" ${right.length === 0 ? 'disabled' : ''}>
                            <small>Sublist Kanan</small>
                            <strong>${right.length ? right[0] : 'Habis'}</strong>
                            <span>Sisa: [${right.join(', ')}]</span>
                        </button>
                    </div>
                    <div class="pq-merge-result">Hasil Gabungan: <strong>[${merged.join(', ')}]</strong></div>
                </div>
            `;
            document.getElementById('pickLeft')?.addEventListener('click', () => pick('left'));
            document.getElementById('pickRight')?.addEventListener('click', () => pick('right'));
        }

        function pick(side) {
            const lVal = left.length ? left[0] : Infinity;
            const rVal = right.length ? right[0] : Infinity;
            const ok = (side === 'left' && lVal <= rVal) || (side === 'right' && rVal <= lVal);
            moves++;
            if (ok) {
                merged.push(side === 'left' ? left.shift() : right.shift());
                score += 20;
                if (left.length === 0 && right.length === 0) {
                    msgEl.textContent = `Selesai! Kedua sublist berhasil digabungkan: [${merged.join(', ')}] (+50 XP)!`;
                    claimGameXp();
                } else {
                    msgEl.textContent = `Benar! Ambil nilai lebih kecil ke daftar gabungan.`;
                }
            } else {
                msgEl.textContent = 'Salah! Bandingkan elemen terdepan kiri dan kanan lalu pilih yang LEBIH KECIL.';
            }
            updateHud();
            drawMerge();
        }

        controlsEl.innerHTML = '<button type="button" class="pq-btn-primary" id="gpMergeReset">↻ Ulangi Merge</button>';
        document.getElementById('gpMergeReset')?.addEventListener('click', () => {
            left = [4, 15, 28]; right = [7, 12, 31]; merged = []; moves = 0; roundRewarded = false; updateHud();
            msgEl.textContent = 'Pilih elemen terdepan yang lebih kecil antara Sublist Kiri dan Kanan!';
            drawMerge();
        });
        msgEl.textContent = 'Pilih elemen terdepan yang lebih kecil antara Sublist Kiri dan Kanan!';
        drawMerge();
    }
});
</script>
@endsection
