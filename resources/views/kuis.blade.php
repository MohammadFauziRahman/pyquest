@extends('layouts.app')

@section('title', $sub['title'] . ' – PyQuest')
@section('crumb', 'PYQUEST / ' . strtoupper($module['code']) . ' / ' . strtoupper($sub['title']))
@section('topbar_title', $sub['title'])

@section('content')
<div class="pq-quiz-page-wrap">
    {{-- Screen 1: Informasi Kuis --}}
    <section id="quizIntroScreen" class="pq-panel pq-quiz-center-card" {{ $sub['done'] ? 'hidden' : '' }}>
        <div class="pq-quiz-intro-head">
            <span class="pq-eyebrow pq-eyebrow-dash">{{ strtoupper($sub['title']) }} : {{ strtoupper($module['title']) }}</span>
            <h2>INFORMASI {{ strtoupper($sub['title']) }}</h2>
            <p>{{ $sub['desc'] }}</p>
        </div>

        <div class="pq-quiz-info-list">
            <div class="pq-quiz-info-item">
                <span>1</span>
                <div>
                    <strong>Jumlah &amp; Bentuk Soal</strong>
                    <p>10 soal pilihan ganda (mencakup konsep algoritma dan melengkapi kode Python).</p>
                </div>
            </div>
            <div class="pq-quiz-info-item">
                <span>2</span>
                <div>
                    <strong>Waktu Pengerjaan</strong>
                    <p>Batas waktu pengerjaan adalah <strong>10 Menit (10:00)</strong> dengan penghitung waktu mundur otomatis.</p>
                </div>
            </div>
            <div class="pq-quiz-info-item">
                <span>3</span>
                <div>
                    <strong>Syarat Kelulusan</strong>
                    <p>Batas skor kelulusan adalah <strong>70%</strong> (minimal 7 dari 10 soal dijawab benar).</p>
                </div>
            </div>
            <div class="pq-quiz-info-item">
                <span>4</span>
                <div>
                    <strong>Penilaian di Akhir &amp; Urutan Acak</strong>
                    <p>Urutan soal &amp; opsi jawaban diacak. Nilai akhir, pembahasan detail, dan sertifikat PDF muncul setelah selesai.</p>
                </div>
            </div>
        </div>

        <div class="pq-quiz-ready-box">
            Apakah kamu sudah siap mengerjakan <strong>{{ $sub['title'] }}</strong>? Klik <strong>Lanjut</strong> untuk memulai timer 10 menit.
        </div>

        <div class="pq-quiz-intro-actions">
            <button type="button" class="pq-btn-primary" id="startQuizBtn">Lanjut</button>
            <a href="{{ route('belajar') }}" class="pq-btn-outline">Kembali</a>
        </div>
    </section>

    {{-- Screen 2: Pengerjaan 10 Soal + Navigasi Angka + Timer 10 Menit --}}
    <section id="quizRunScreen" class="pq-panel pq-quiz-center-card" hidden>
        <div class="pq-quiz-run-top">
            <span class="pq-quiz-counter" id="runQuizCounter">SOAL 1 / 10</span>
            <span class="pq-quiz-timer" id="runQuizTimer">⏱ 10:00</span>
        </div>

        <div class="pq-quiz-num-nav" id="runQuizNumNav" aria-label="Navigasi Nomor Soal"></div>

        <div class="pq-xp-progress" style="margin-bottom: 18px;">
            <div class="pq-xp-bar"><span id="runQuizBar" style="width: 10%;"></span></div>
        </div>

        <pre class="pq-quiz-q-code" id="runQuizQ"></pre>

        <div class="pq-quiz-opts" id="runQuizOpts"></div>

        <div class="pq-quiz-run-actions">
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <a href="{{ route('belajar') }}" class="pq-btn-outline">Batal / Kembali</a>
                <button type="button" class="pq-btn-outline" id="runPrevBtn">Sebelumnya</button>
            </div>
            <button type="button" class="pq-btn-primary" id="runNextBtn">Selanjutnya</button>
        </div>
    </section>

    {{-- Screen 3: Hasil Akhir, Skor, Sertifikat PDF, & Pembahasan Detail --}}
    <section id="quizResultScreen" class="pq-panel pq-quiz-center-card" {{ $sub['done'] ? '' : 'hidden' }}>
        <div class="pq-quiz-score-box" style="border-bottom: none; padding-bottom: 0; margin-bottom: 0;">
            <span class="pq-eyebrow pq-eyebrow-dash">HASIL {{ strtoupper($sub['title']) }}</span>
            <div class="pq-score-big" id="resScoreNum">{{ $savedResult['score'] ?? ($sub['done'] ? 100 : 0) }}</div>
            @php
                $initCorrect = ! empty($savedResult) ? ($savedResult['correctCount'] ?? 10) : ($sub['done'] ? 10 : 0);
                $initTotal = ! empty($savedResult) ? ($savedResult['total'] ?? 10) : ($sub['done'] ? 10 : 0);
                $initWrong = max(0, $initTotal - $initCorrect);
            @endphp
            <div class="pq-res-badges">
                <span class="pq-res-badge is-ok" id="resCorrectLabel">Benar : {{ $initCorrect }}</span>
                <span class="pq-res-badge is-err" id="resWrongLabel">Salah : {{ $initWrong }}</span>
            </div>
            <div class="pq-quiz-pass-banner {{ $sub['done'] ? 'is-ok' : '' }}" id="resPassBanner">
                @if ($sub['done'])
                    Selamat! Kuis ini sudah kamu selesaikan dengan skor memenuhi syarat kelulusan (minimal 70).
                @endif
            </div>

            <div class="pq-quiz-intro-actions">
                <a href="{{ route('sertifikat.show', ['slug' => $sub['slug'], 'score' => $savedResult['score'] ?? 100]) }}" id="resCertBtn" class="pq-btn-primary" target="_blank" {{ $sub['done'] ? '' : 'hidden' }}>Download Sertifikat (PDF)</a>
                @if ($nextSub)
                    <a href="{{ ! empty($nextSub['is_exam']) ? route('kuis.show', $nextSub['slug']) : route('belajar.detail', $nextSub['slug']) }}" id="resNextBtn" class="pq-btn-primary" {{ $sub['done'] ? '' : 'hidden' }}>Lanjut ke {{ $nextSub['title'] }}</a>
                @endif
                <button type="button" class="pq-btn-outline" id="resRetryBtn" hidden>Ulangi Kuis</button>
                <a href="{{ route('belajar') }}" class="pq-btn-outline">Kembali ke Daftar Materi</a>
            </div>
        </div>
    </section>
</div>

{{-- Modal Konfirmasi Kirim Jawaban --}}
<div class="pq-modal-backdrop" id="quizConfirmModal" hidden>
    <div class="pq-modal-card" style="max-width: 440px; text-align: center;">
        <div class="pq-modal-head">
            <span class="pq-eyebrow pq-eyebrow-dash">KONFIRMASI PENGIRIMAN</span>
            <h3>Apakah Anda yakin untuk mengirimkan jawaban?</h3>
            <p id="confirmSummaryText">Pastikan seluruh jawaban sudah sesuai sebelum dinilai.</p>
        </div>
        <div class="pq-quiz-intro-actions">
            <button type="button" class="pq-btn-outline" id="confirmCancelBtn">Tidak, Cek Kembali</button>
            <button type="button" class="pq-btn-primary" id="confirmSendBtn">Ya, Kirim Jawaban</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const rawQuizzes = @json($sub['quizzes']);
    const savedResult = @json($savedResult ?? null);
    const isAlreadyDone = @json($sub['done']);
    const completeUrl = @json(route('belajar.complete', $sub['slug']));
    const certBaseUrl = @json(route('sertifikat.show', $sub['slug']));
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const introScreen = document.getElementById('quizIntroScreen');
    const runScreen = document.getElementById('quizRunScreen');
    const resultScreen = document.getElementById('quizResultScreen');

    const counterEl = document.getElementById('runQuizCounter');
    const timerEl = document.getElementById('runQuizTimer');
    const numNavEl = document.getElementById('runQuizNumNav');
    const barEl = document.getElementById('runQuizBar');
    const qEl = document.getElementById('runQuizQ');
    const optsEl = document.getElementById('runQuizOpts');
    const prevBtn = document.getElementById('runPrevBtn');
    const nextBtn = document.getElementById('runNextBtn');
    const confirmModal = document.getElementById('quizConfirmModal');
    const confirmSummaryText = document.getElementById('confirmSummaryText');

    let shuffledQuestions = [];
    let currentIdx = 0;
    let userAnswers = [];
    let timerId = null;
    let secondsLeft = 600;

    function shuffleArray(arr) {
        const copy = [...arr];
        for (let i = copy.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [copy[i], copy[j]] = [copy[j], copy[i]];
        }
        return copy;
    }

    function prepareQuiz() {
        const qList = shuffleArray(rawQuizzes).slice(0, 10);
        shuffledQuestions = qList.map((q) => {
            const indexedOpts = q.options.map((text, idx) => ({ text, isCorrect: idx === q.answer }));
            return {
                question: q.question,
                options: shuffleArray(indexedOpts),
                explain: q.explain,
            };
        });
        currentIdx = 0;
        userAnswers = new Array(shuffledQuestions.length).fill(null);
        secondsLeft = 600;
    }

    function formatTime(sec) {
        const m = String(Math.floor(sec / 60)).padStart(2, '0');
        const s = String(sec % 60).padStart(2, '0');
        return `⏱ ${m}:${s}`;
    }

    function startTimer() {
        clearInterval(timerId);
        if (timerEl) timerEl.textContent = formatTime(secondsLeft);
        timerId = setInterval(() => {
            secondsLeft--;
            if (timerEl) timerEl.textContent = formatTime(Math.max(0, secondsLeft));
            if (secondsLeft <= 0) {
                clearInterval(timerId);
                if (confirmModal) confirmModal.hidden = true;
                finishQuiz();
            }
        }, 1000);
    }

    function renderNumberNav() {
        if (!numNavEl) return;
        numNavEl.innerHTML = '';
        shuffledQuestions.forEach((_, idx) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'pq-quiz-num-btn'
                + (idx === currentIdx ? ' is-current' : '')
                + (userAnswers[idx] !== null && idx !== currentIdx ? ' is-answered' : '');
            b.textContent = String(idx + 1);
            b.addEventListener('click', () => {
                currentIdx = idx;
                renderQuestion();
            });
            numNavEl.appendChild(b);
        });
    }

    function renderQuestion() {
        const q = shuffledQuestions[currentIdx];
        const total = shuffledQuestions.length;
        if (!q) return;

        renderNumberNav();
        if (counterEl) counterEl.textContent = `SOAL ${currentIdx + 1} / ${total}`;
        if (barEl) barEl.style.width = `${Math.round(((currentIdx + 1) / total) * 100)}%`;
        if (qEl) qEl.textContent = q.question;
        if (prevBtn) prevBtn.disabled = currentIdx <= 0;
        if (nextBtn) nextBtn.textContent = currentIdx >= total - 1 ? 'Kirim Jawaban' : 'Selanjutnya';

        const letters = ['A', 'B', 'C', 'D'];
        optsEl.innerHTML = '';
        q.options.forEach((opt, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'pq-quiz-btn' + (userAnswers[currentIdx] === idx ? ' is-selected-opt' : '');
            btn.innerHTML = `<span class="pq-quiz-letter">${letters[idx]}</span><span></span>`;
            btn.querySelector('span:last-child').textContent = opt.text;
            btn.addEventListener('click', () => {
                userAnswers[currentIdx] = idx;
                optsEl.querySelectorAll('.pq-quiz-btn').forEach((b, i) => b.classList.toggle('is-selected-opt', i === idx));
                renderNumberNav();
            });
            optsEl.appendChild(btn);
        });
    }

    async function finishQuiz() {
        clearInterval(timerId);
        if (confirmModal) confirmModal.hidden = true;
        runScreen.hidden = true;
        resultScreen.hidden = false;

        let correctCount = 0;
        const total = shuffledQuestions.length;
        shuffledQuestions.forEach((q, idx) => {
            const chosenIdx = userAnswers[idx];
            const chosenOpt = chosenIdx !== null ? q.options[chosenIdx] : null;
            if (chosenOpt?.isCorrect) correctCount++;
        });

        const score = total > 0 ? Math.round((correctCount / total) * 100) : 0;
        const passed = score >= 70;

        document.getElementById('resScoreNum').textContent = String(score);
        document.getElementById('resCorrectLabel').textContent = `Benar : ${correctCount}`;
        document.getElementById('resWrongLabel').textContent = `Salah : ${total - correctCount}`;

        const banner = document.getElementById('resPassBanner');
        const certBtn = document.getElementById('resCertBtn');
        const nextModBtn = document.getElementById('resNextBtn');
        const retryBtn = document.getElementById('resRetryBtn');

        if (passed) {
            banner.className = 'pq-quiz-pass-banner is-ok';
            banner.textContent = 'Selamat! Skor kamu memenuhi syarat kelulusan (minimal 70).';
            certBtn.hidden = false;
            certBtn.href = `${certBaseUrl}?score=${score}`;
            if (nextModBtn) nextModBtn.hidden = false;
            if (retryBtn) retryBtn.hidden = true;

            try {
                await fetch(completeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        quiz_result: { score, correctCount, total },
                    }),
                });
            } catch (_) {}
        } else {
            banner.className = 'pq-quiz-pass-banner is-err';
            banner.textContent = 'Skor belum mencapai 70. Silakan pelajari kembali materi dan ulangi kuis ini.';
            certBtn.hidden = true;
            if (nextModBtn) nextModBtn.hidden = true;
            if (retryBtn) retryBtn.hidden = false;
        }
    }

    document.getElementById('startQuizBtn')?.addEventListener('click', () => {
        prepareQuiz();
        introScreen.hidden = true;
        resultScreen.hidden = true;
        runScreen.hidden = false;
        renderQuestion();
        startTimer();
    });

    prevBtn?.addEventListener('click', () => {
        if (currentIdx > 0) {
            currentIdx--;
            renderQuestion();
        }
    });

    nextBtn?.addEventListener('click', () => {
        if (currentIdx < shuffledQuestions.length - 1) {
            currentIdx++;
            renderQuestion();
        } else {
            const answered = userAnswers.filter((a) => a !== null).length;
            if (confirmSummaryText) {
                confirmSummaryText.textContent = `${answered} dari ${shuffledQuestions.length} soal telah dijawab. Yakin ingin mengirimkan sekarang?`;
            }
            if (confirmModal) confirmModal.hidden = false;
        }
    });

    document.getElementById('confirmCancelBtn')?.addEventListener('click', () => {
        if (confirmModal) confirmModal.hidden = true;
    });

    document.getElementById('confirmSendBtn')?.addEventListener('click', finishQuiz);

    document.getElementById('resRetryBtn')?.addEventListener('click', () => {
        prepareQuiz();
        resultScreen.hidden = true;
        runScreen.hidden = false;
        renderQuestion();
        startTimer();
    });
});
</script>
@endsection
