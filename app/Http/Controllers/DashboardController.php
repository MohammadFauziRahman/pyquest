<?php

namespace App\Http\Controllers;

use App\Data\CurriculumExtras;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the authenticated PyQuest learning dashboard.
     */
    public function index(): View
    {
        $progress = $this->getProgressSummary();
        $modules = $progress['modules'];
        $exploreModules = array_slice($modules, 0, 3);
        $learningPath = [
            ['num' => 'A', 'title' => 'Algoritma Sorting', 'meta' => '5 submateri + Kuis'],
            ['num' => 'B', 'title' => 'Algoritma Searching', 'meta' => '2 submateri + Kuis'],
            ['num' => 'C', 'title' => 'Graph & Tree', 'meta' => '3 submateri + Kuis'],
            ['num' => 'D', 'title' => 'Evaluasi Akhir', 'meta' => 'Ujian seluruh materi'],
        ];
        $leaderboard = $this->getLeaderboardData();

        return view('dashboard', array_merge($progress, compact('modules', 'exploreModules', 'learningPath', 'leaderboard')));
    }

    /**
     * Display the Belajar (Learning Catalog) page.
     */
    public function belajar(): View
    {
        $progress = $this->getProgressSummary();

        return view('belajar', $progress);
    }

    /**
     * Display a specific submaterial detail page with visualization, Python terminal, and quiz.
     */
    public function materiDetail(string $slug): View|RedirectResponse
    {
        $progress = $this->getProgressSummary();
        $modules = $progress['modules'];
        $selectedSub = null;
        $parentModule = null;
        $nextSub = null;

        $flatSubs = [];
        foreach ($modules as $mod) {
            foreach ($mod['submaterials'] as $sub) {
                $flatSubs[] = ['sub' => $sub, 'mod' => $mod];
            }
        }

        foreach ($flatSubs as $idx => $entry) {
            if ($entry['sub']['slug'] === $slug) {
                $selectedSub = $entry['sub'];
                $parentModule = $entry['mod'];
                $nextSub = $flatSubs[$idx + 1]['sub'] ?? null;
                break;
            }
        }

        abort_if($selectedSub === null, 404);

        if (! $this->canAccessSubmaterial($selectedSub['slug'])) {
            return redirect()
                ->route('paket')
                ->with('error', 'Materi ini tidak tersedia pada paket akun Anda. Upgrade untuk membuka akses penuh.');
        }

        if (! $selectedSub['unlocked']) {
            return redirect()
                ->route('belajar')
                ->with('error', 'Selesaikan materi sebelumnya terlebih dahulu untuk membuka "'.$selectedSub['title'].'".');
        }

        if (! empty($selectedSub['is_exam'])) {
            return redirect()->route('kuis.show', $slug);
        }

        return view('materi-detail', [
            'sub' => $selectedSub,
            'module' => $parentModule,
            'modules' => $modules,
            'nextSub' => $nextSub,
            'totalXp' => $progress['totalXp'],
        ]);
    }

    /**
     * Display the dedicated 10-question timed quiz or final evaluation page.
     */
    public function showQuiz(string $slug): View|RedirectResponse
    {
        $progress = $this->getProgressSummary();
        $modules = $progress['modules'];
        $selectedSub = null;
        $parentModule = null;
        $nextSub = null;

        $flatSubs = [];
        foreach ($modules as $mod) {
            foreach ($mod['submaterials'] as $sub) {
                $flatSubs[] = ['sub' => $sub, 'mod' => $mod];
            }
        }

        foreach ($flatSubs as $idx => $entry) {
            if ($entry['sub']['slug'] === $slug) {
                $selectedSub = $entry['sub'];
                $parentModule = $entry['mod'];
                $nextSub = $flatSubs[$idx + 1]['sub'] ?? null;
                break;
            }
        }

        abort_if($selectedSub === null || empty($selectedSub['is_exam']), 404);

        if (! $selectedSub['unlocked']) {
            return redirect()
                ->route('belajar')
                ->with('error', 'Selesaikan seluruh submateri sebelumnya untuk membuka "'.$selectedSub['title'].'".');
        }

        /** @var User $user */
        $user = Auth::user();
        $savedResult = ($user->quiz_results ?? [])[$slug] ?? null;

        return view('kuis', [
            'sub' => $selectedSub,
            'module' => $parentModule,
            'nextSub' => $nextSub,
            'savedResult' => $savedResult,
        ]);
    }

    /**
     * Display the printable PDF certificate page for a passed quiz or final evaluation.
     */
    public function certificate(Request $request, string $slug): View|RedirectResponse
    {
        $progress = $this->getProgressSummary();
        $selectedSub = null;
        $parentModule = null;

        foreach ($progress['modules'] as $mod) {
            foreach ($mod['submaterials'] as $sub) {
                if ($sub['slug'] === $slug) {
                    $selectedSub = $sub;
                    $parentModule = $mod;
                    break 2;
                }
            }
        }

        abort_if($selectedSub === null || empty($selectedSub['is_exam']), 404);

        $score = (int) $request->query('score', 100);
        if (! $selectedSub['done'] && $score < 70) {
            return redirect()->route('kuis.show', $slug)->with('error', 'Selesaikan kuis dengan skor minimal 70 untuk mengunduh sertifikat.');
        }

        return view('sertifikat', [
            'user' => Auth::user(),
            'sub' => $selectedSub,
            'module' => $parentModule,
            'score' => max(70, min(100, $score)),
        ]);
    }

    /**
     * Mark a submaterial as completed and unlock the next one sequentially.
     */
    public function completeSubmaterial(Request $request, string $slug): JsonResponse|RedirectResponse
    {
        $progress = $this->getProgressSummary();
        $flatSubs = [];
        foreach ($progress['modules'] as $mod) {
            foreach ($mod['submaterials'] as $sub) {
                $flatSubs[] = $sub;
            }
        }

        $targetIndex = null;
        foreach ($flatSubs as $idx => $sub) {
            if ($sub['slug'] === $slug) {
                $targetIndex = $idx;
                break;
            }
        }

        abort_if($targetIndex === null, 404);

        $targetSub = $flatSubs[$targetIndex];
        if (! $targetSub['unlocked']) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Materi ini masih terkunci.'], 403);
            }

            return redirect()->route('belajar')->with('error', 'Materi ini masih terkunci.');
        }

        /** @var User $user */
        $user = Auth::user();
        $completed = $user->completed_submaterials ?? [];
        if (! in_array($slug, $completed, true)) {
            $completed[] = $slug;
            $user->completed_submaterials = array_values($completed);
        }

        if ($request->has('quiz_result') && is_array($request->input('quiz_result'))) {
            $results = $user->quiz_results ?? [];
            $results[$slug] = $request->input('quiz_result');
            $user->quiz_results = $results;
        }

        $user->save();

        $nextSub = $flatSubs[$targetIndex + 1] ?? null;

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Submateri "'.$targetSub['title'].'" selesai! +100 XP.',
                'next_url' => $nextSub ? route('belajar.detail', $nextSub['slug']) : route('belajar'),
                'next_title' => $nextSub['title'] ?? null,
            ]);
        }

        return redirect()
            ->route($nextSub ? 'belajar.detail' : 'belajar', $nextSub ? [$nextSub['slug']] : [])
            ->with('success', 'Submateri "'.$targetSub['title'].'" selesai! +100 XP.');
    }

    /**
     * Display the Game Edukasi page.
     */
    public function game(): View
    {
        $games = $this->getGamesCatalog();

        return view('game', compact('games'));
    }

    /**
     * Display a dedicated playable page for a specific educational game.
     */
    public function playGame(string $slug): View
    {
        $games = $this->getGamesCatalog();
        $selected = collect($games)->firstWhere('slug', $slug);
        abort_if($selected === null, 404);

        $freeGames = ['sorting-challenge', 'find-the-minimum', 'merge-puzzle'];
        if (! in_array($slug, $freeGames, true) && ! Auth::user()->hasPaidPlan()) {
            abort(403, 'Game ini memerlukan paket Premium atau Pro.');
        }

        return view('game-play', [
            'game' => $selected,
            'games' => $games,
        ]);
    }

    /**
     * Catalog of the 6 interactive PyQuest algorithm games.
     *
     * @return array<int, array<string, string>>
     */
    private function getGamesCatalog(): array
    {
        return [
            ['slug' => 'sorting-challenge', 'title' => 'Sorting Challenge', 'desc' => 'Susun balok angka dari kecil ke besar secepat mungkin.', 'image' => 'images/icon5.png', 'tag' => 'Sorting'],
            ['slug' => 'maze-explorer', 'title' => 'Maze Explorer', 'desc' => 'Temukan jalur tercepat keluar dari labirin dengan logika BFS.', 'image' => 'images/icon6.png', 'tag' => 'Graph'],
            ['slug' => 'tree-builder', 'title' => 'Tree Builder', 'desc' => 'Susun simpul Binary Tree agar hierarki cabang seimbang.', 'image' => 'images/icon7.png', 'tag' => 'Tree'],
            ['slug' => 'number-detective', 'title' => 'Number Detective', 'desc' => 'Tebak angka tersembunyi dengan strategi Binary Search.', 'image' => 'images/icon8.png', 'tag' => 'Searching'],
            ['slug' => 'find-the-minimum', 'title' => 'Find the Minimum', 'desc' => 'Latih ketelitian mencari nilai terkecil ala Selection Sort.', 'image' => 'images/icon9.png', 'tag' => 'Sorting'],
            ['slug' => 'merge-puzzle', 'title' => 'Merge Puzzle', 'desc' => 'Gabungkan dua kelompok angka terurut menjadi satu daftar utuh.', 'image' => 'images/icon10.png', 'tag' => 'Sorting'],
        ];
    }

    /**
     * Display the interactive Python Terminal Playground page.
     */
    public function terminal(): View
    {
        $progress = $this->getProgressSummary();

        return view('terminal', $progress);
    }

    private function canAccessSubmaterial(string $slug): bool
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isPro()) {
            return true;
        }

        $freeSlugs = ['bubble-sort', 'selection-sort', 'linear-search'];
        if (in_array($slug, $freeSlugs, true)) {
            return true;
        }

        if (! $user->hasPaidPlan()) {
            return false;
        }

        $proOnlySlugs = ['quick-sort', 'dfs', 'binary-tree'];

        return ! in_array($slug, $proOnlySlugs, true);
    }

    /**
     * Execute Python 3 code using the system Python interpreter with optional stdin.
     */
    public function runPython(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10000'],
            'stdin' => ['nullable', 'string', 'max:2000'],
        ]);

        $tmpFile = tempnam(sys_get_temp_dir(), 'pyq_');
        if ($tmpFile === false) {
            return response()->json(['success' => false, 'output' => 'Gagal menyiapkan berkas eksekusi.', 'exit_code' => 1], 500);
        }

        $pyFile = $tmpFile.'.py';
        @rename($tmpFile, $pyFile);
        file_put_contents($pyFile, $validated['code']);

        $cmd = PHP_OS_FAMILY === 'Windows' ? 'python -u '.escapeshellarg($pyFile) : 'python3 -u '.escapeshellarg($pyFile);
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $env = getenv();
        $env['PYTHONIOENCODING'] = 'utf-8';

        $process = proc_open($cmd, $descriptors, $pipes, null, $env);
        if (! is_resource($process)) {
            @unlink($pyFile);

            return response()->json(['success' => false, 'output' => 'Interpreter Python tidak tersedia.', 'exit_code' => 1], 500);
        }

        fwrite($pipes[0], (string) ($validated['stdin'] ?? ''));
        fclose($pipes[0]);

        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $stdout = '';
        $stderr = '';
        $start = microtime(true);
        $timedOut = false;

        while (true) {
            $status = proc_get_status($process);
            $stdout .= stream_get_contents($pipes[1]);
            $stderr .= stream_get_contents($pipes[2]);

            if (! $status['running']) {
                break;
            }
            if ((microtime(true) - $start) > 3.0) {
                $timedOut = true;
                proc_terminate($process);
                break;
            }
            usleep(20000);
        }

        $stdout .= stream_get_contents($pipes[1]);
        $stderr .= stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $exitCode = proc_close($process);
        @unlink($pyFile);

        if ($timedOut) {
            return response()->json([
                'success' => false,
                'output' => 'Timeout: Eksekusi melebihi batas 3 detik (kemungkinan infinite loop).',
                'exit_code' => 124,
            ]);
        }

        $combined = trim($stdout.($stderr !== '' ? ($stdout !== '' ? "\n" : '').$stderr : ''));
        if (str_contains($combined, 'EOFError: EOF when reading a line')) {
            $combined .= "\n\n[Petunjuk: Kode memakai input(). Isi kotak 'Input Stdin' di bawah editor sebelum klik Jalankan Kode.]";
        }

        return response()->json([
            'success' => $exitCode === 0,
            'output' => $combined !== '' ? $combined : '(Program selesai tanpa output)',
            'exit_code' => $exitCode,
        ]);
    }

    /**
     * Award +50 XP when the user completes a game round.
     */
    public function rewardGame(string $slug): JsonResponse
    {
        $games = $this->getGamesCatalog();
        abort_if(collect($games)->firstWhere('slug', $slug) === null, 404);

        /** @var User $user */
        $user = Auth::user();
        $user->game_xp = (int) ($user->game_xp ?? 0) + 50;
        $user->save();

        $progress = $this->getProgressSummary();

        return response()->json([
            'success' => true,
            'added' => 50,
            'game_xp' => $user->game_xp,
            'total_xp' => $progress['totalXp'],
        ]);
    }

    /**
     * Display the Leaderboard page.
     */
    public function leaderboard(): View
    {
        $progress = $this->getProgressSummary();
        $leaderboard = $this->getLeaderboardData();

        return view('leaderboard', array_merge($progress, compact('leaderboard')));
    }

    /**
     * Display the user Profil page.
     */
    public function profil(): View
    {
        $progress = $this->getProgressSummary();

        return view('profil', $progress);
    }

    /**
     * Update the authenticated user's profile name and email.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'ends_with:@pyquest.id', 'unique:users,email,'.$user->id],
        ], [
            'email.ends_with' => 'Email harus menggunakan domain @pyquest.id.',
        ]);

        $user->update($validated);

        return back()->with('success', 'Informasi profil berhasil diperbarui.');
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user->update(['password' => $validated['password']]);

        return back()->with('success', 'Kata sandi akun berhasil diperbarui.');
    }

    /**
     * Compute sequential unlock state and XP summary for the authenticated user.
     *
     * @return array<string, mixed>
     */
    private function getProgressSummary(): array
    {
        /** @var User|null $user */
        $user = Auth::user();
        $completed = $user?->completed_submaterials ?? [];

        $rawModules = $this->getRawModules();
        $extrasMap = CurriculumExtras::all();
        $prevCompleted = true;
        $totalDone = 0;
        $totalSubmaterials = 0;
        $modulesCompleted = 0;

        $modules = [];
        foreach ($rawModules as $mod) {
            $modDone = 0;
            $modLearningTotal = 0;
            $subList = [];
            $learningSubs = [];
            $examSub = null;

            foreach ($mod['submaterials'] as $sub) {
                $isExam = in_array($sub['slug'], ['kuis-modul-a', 'kuis-modul-b', 'kuis-modul-c', 'evaluasi-akhir'], true);
                $isDone = in_array($sub['slug'], $completed, true);
                $isUnlocked = $prevCompleted;

                if (! $isExam) {
                    $totalSubmaterials++;
                    $modLearningTotal++;
                    if ($isDone) {
                        $modDone++;
                        $totalDone++;
                    }
                }

                $extra = $extrasMap[$sub['slug']] ?? [];
                $sub['is_exam'] = $isExam;
                $sub['detail'] = $extra['detail'] ?? '';
                $sub['structure'] = $extra['structure'] ?? [];
                $sub['pseudocode'] = $extra['pseudocode'] ?? '';
                $sub['flowchart'] = $extra['flowchart'] ?? [];
                $sub['applications'] = $extra['applications'] ?? [];
                $sub['table'] = $extra['table'] ?? ['headers' => [], 'rows' => []];
                $sub['trace'] = $extra['trace'] ?? ['input' => '', 'steps' => [], 'output' => ''];
                $sub['vis_frames'] = $extra['vis_frames'] ?? [];
                $sub['summary'] = $extra['summary'] ?? [];
                $sub['quizzes'] = $extra['quizzes'] ?? [$sub['quiz']];
                $sub['done'] = $isDone;
                $sub['unlocked'] = $isUnlocked;
                $sub['status'] = $isDone ? 'Selesai' : ($isUnlocked ? 'Dipelajari' : 'Terkunci');

                $prevCompleted = $isDone;
                $subList[] = $sub;
                if ($isExam) {
                    $examSub = $sub;
                } else {
                    $learningSubs[] = $sub;
                }
            }

            $count = $modLearningTotal > 0 ? $modLearningTotal : count($subList);
            $mod['submaterials'] = $subList;
            $mod['learning_subs'] = $learningSubs;
            $mod['exam_sub'] = $examSub;
            $mod['done_count'] = $modLearningTotal > 0 ? $modDone : (($examSub && $examSub['done']) ? 1 : 0);
            $mod['total_count'] = $count;
            $mod['progress'] = $count > 0 ? (int) round(($mod['done_count'] / $count) * 100) : 0;
            $mod['quiz_unlocked'] = $examSub ? $examSub['unlocked'] : ($modDone === $count);

            if ($mod['done_count'] === $count && (! $examSub || $examSub['done'])) {
                $modulesCompleted++;
            }

            $modules[] = $mod;
        }

        $totalXp = ($totalDone * 100) + (int) ($user?->game_xp ?? 0);
        $overallPercent = $totalSubmaterials > 0 ? (int) round(($totalDone / $totalSubmaterials) * 100) : 0;

        $nextSub = null;
        $nextModuleTitle = null;
        foreach ($modules as $mod) {
            foreach ($mod['submaterials'] as $sub) {
                if (! $sub['done'] && $sub['unlocked']) {
                    $nextSub = $sub;
                    $nextModuleTitle = $mod['title'];
                    break 2;
                }
            }
        }

        return [
            'modules' => $modules,
            'totalDone' => $totalDone,
            'totalSubmaterials' => $totalSubmaterials,
            'totalXp' => $totalXp,
            'overallPercent' => $overallPercent,
            'modulesCompleted' => $modulesCompleted,
            'nextSub' => $nextSub,
            'nextModuleTitle' => $nextModuleTitle,
        ];
    }

    /**
     * Raw curriculum modules and submaterials data.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getRawModules(): array
    {
        return [
            [
                'num' => 'A',
                'code' => 'MATERI A',
                'subcount' => '5 Submateri',
                'visual' => 'bars',
                'title' => 'Algoritma Sorting',
                'description' => 'Pelajari cara mengurutkan data dari metode dasar hingga teknik divide-and-conquer.',
                'tags' => ['Bubble Sort', 'Selection Sort', 'Insertion Sort', 'Merge Sort', 'Quick Sort'],
                'submaterials' => [
                    [
                        'slug' => 'bubble-sort',
                        'code' => '1',
                        'title' => 'Bubble Sort',
                        'desc' => 'Membandingkan dan menukar elemen bersebelahan secara bertahap.',
                        'complexity' => 'O(n²)',
                        'intro' => 'Bubble Sort bekerja dengan membandingkan dua angka yang bersebelahan dari kiri ke kanan. Jika angka sebelah kiri lebih besar daripada sebelah kanan, posisinya ditukar. Proses ini diulang sampai seluruh data rapi.',
                        'points' => [
                            ['title' => 'Mudah Dipahami', 'text' => 'Sangat cocok untuk pemula yang baru belajar logika perulangan dan pertukaran data.'],
                            ['title' => 'Perbandingan Berdekatan', 'text' => 'Hanya membandingkan indeks [j] dan [j+1] dalam satu kali langkah.'],
                            ['title' => 'Elemen Terbesar Mengapung', 'text' => 'Setiap satu putaran selesai, nilai paling besar pasti berada di ujung kanan.'],
                            ['title' => 'Cocok Data Kecil', 'text' => 'Efektif untuk daftar berukuran kecil atau data yang hampir terurut.'],
                        ],
                        'python_code' => "angka = [5, 1, 4, 2, 8]\n\nfor i in range(len(angka)):\n    for j in range(len(angka) - 1 - i):\n        if angka[j] > angka[j + 1]:\n            angka[j], angka[j + 1] = angka[j + 1], angka[j]\n\nprint('Hasil urut:', angka)",
                        'terminal_out' => "Putaran 1: [1, 4, 2, 5, 8]\nPutaran 2: [1, 2, 4, 5, 8]\nHasil urut: [1, 2, 4, 5, 8]",
                        'quiz' => [
                            'question' => 'Apa langkah utama yang dilakukan Bubble Sort pada setiap iterasi?',
                            'options' => ['Memilih elemen tengah', 'Membandingkan dua elemen bersebelahan', 'Membagi array jadi dua bagian', 'Menghapus elemen terkecil'],
                            'answer' => 1,
                            'explain' => 'Bubble Sort selalu membandingkan dua elemen yang bersebelahan dan menukarnya jika urutannya salah.',
                        ],
                    ],
                    [
                        'slug' => 'selection-sort',
                        'code' => '2',
                        'title' => 'Selection Sort',
                        'desc' => 'Memilih nilai minimum dan menukarnya ke posisi depan.',
                        'complexity' => 'O(n²)',
                        'intro' => 'Selection Sort mencari nilai terkecil dari bagian daftar yang belum terurut, lalu menukarnya langsung dengan elemen paling depan di bagian tersebut.',
                        'points' => [
                            ['title' => 'Cari Nilai Minimum', 'text' => 'Memindai sisa daftar untuk menemukan angka paling kecil.'],
                            ['title' => 'Minimal Pertukaran', 'text' => 'Hanya melakukan maksimal satu kali pertukaran di setiap putaran luar.'],
                            ['title' => 'Dua Bagian Daftar', 'text' => 'Memisahkan bagian kiri yang sudah terurut dan kanan yang belum terurut.'],
                            ['title' => 'Stabil Sederhana', 'text' => 'Tidak membutuhkan memori tambahan karena bekerja langsung di tempat (in-place).'],
                        ],
                        'python_code' => "angka = [6, 3, 8, 2, 5]\n\nfor i in range(len(angka)):\n    min_idx = i\n    for j in range(i + 1, len(angka)):\n        if angka[j] < angka[min_idx]:\n            min_idx = j\n    angka[i], angka[min_idx] = angka[min_idx], angka[i]\n\nprint('Hasil urut:', angka)",
                        'terminal_out' => "Min ke indeks 0: [2, 3, 8, 6, 5]\nMin ke indeks 2: [2, 3, 5, 6, 8]\nHasil urut: [2, 3, 5, 6, 8]",
                        'quiz' => [
                            'question' => 'Berapa kali pertukaran maksimal yang dilakukan Selection Sort dalam satu putaran luar?',
                            'options' => ['Sebanyak jumlah elemen', '1 kali pertukaran', 'Tidak terbatas', '2 kali pertukaran'],
                            'answer' => 1,
                            'explain' => 'Selection Sort hanya menukar satu kali setelah menemukan indeks nilai minimum pada putaran tersebut.',
                        ],
                    ],
                    [
                        'slug' => 'insertion-sort',
                        'code' => '3',
                        'title' => 'Insertion Sort',
                        'desc' => 'Menyisipkan elemen ke posisi yang tepat pada bagian terurut.',
                        'complexity' => 'O(n²)',
                        'intro' => 'Insertion Sort bekerja mirip seperti saat kita mengurutkan kartu di tangan: ambil satu elemen, lalu sisipkan ke posisi yang tepat di sebelah kirinya.',
                        'points' => [
                            ['title' => 'Analogi Kartu', 'text' => 'Menyisipkan elemen baru ke posisi yang benar di antara elemen yang sudah rapi.'],
                            ['title' => 'Cepat Saat Hampir Urut', 'text' => 'Jika data sudah hampir rapi, kompleksitasnya mendekati O(n).'],
                            ['title' => 'Geser Elemen', 'text' => 'Elemen yang lebih besar digeser ke kanan untuk memberi ruang.'],
                            ['title' => 'Efisien Data Kecil', 'text' => 'Sering dipakai sebagai sub-rutin pada algoritma hybrid modern.'],
                        ],
                        'python_code' => "angka = [7, 2, 5, 1, 4]\n\nfor i in range(1, len(angka)):\n    kunci = angka[i]\n    j = i - 1\n    while j >= 0 and angka[j] > kunci:\n        angka[j + 1] = angka[j]\n        j -= 1\n    angka[j + 1] = kunci\n\nprint('Hasil urut:', angka)",
                        'terminal_out' => "Sisip 2: [2, 7, 5, 1, 4]\nSisip 5: [2, 5, 7, 1, 4]\nHasil urut: [1, 2, 4, 5, 7]",
                        'quiz' => [
                            'question' => 'Kapan Insertion Sort bekerja paling cepat dengan kompleksitas O(n)?',
                            'options' => ['Saat data terbalik total', 'Saat data sudah terurut', 'Saat semua elemen acak', 'Tidak pernah'],
                            'answer' => 1,
                            'explain' => 'Saat data sudah terurut, perulangan while tidak perlu menggeser elemen sama sekali.',
                        ],
                    ],
                    [
                        'slug' => 'merge-sort',
                        'code' => '4',
                        'title' => 'Merge Sort',
                        'desc' => 'Memecah daftar menjadi dua lalu menggabungkannya secara terurut.',
                        'complexity' => 'O(n log n)',
                        'intro' => 'Merge Sort memakai prinsip Divide and Conquer: pecah array menjadi dua bagian kecil hingga tersisa satu elemen, lalu gabungkan kembali sambil mengurutkan.',
                        'points' => [
                            ['title' => 'Divide & Conquer', 'text' => 'Membagi masalah besar menjadi sub-masalah kecil yang mudah diselesaikan.'],
                            ['title' => 'Konsisten O(n log n)', 'text' => 'Kecepatannya stabil baik pada kondisi terbaik maupun terburuk.'],
                            ['title' => 'Proses Merge', 'text' => 'Menggabungkan dua sub-array terurut dengan membandingkan elemen terdepannya.'],
                            ['title' => 'Aman untuk Data Besar', 'text' => 'Sangat andal untuk dataset besar dan struktur linked list.'],
                        ],
                        'python_code' => "def merge_sort(arr):\n    if len(arr) <= 1:\n        return arr\n    mid = len(arr) // 2\n    kiri = merge_sort(arr[:mid])\n    kanan = merge_sort(arr[mid:])\n    return sorted(kiri + kanan)\n\nprint('Hasil urut:', merge_sort([9, 3, 7, 1, 5]))",
                        'terminal_out' => "Pecah -> [9, 3] & [7, 1, 5]\nGabung terurut...\nHasil urut: [1, 3, 5, 7, 9]",
                        'quiz' => [
                            'question' => 'Strategi apa yang digunakan oleh Merge Sort?',
                            'options' => ['Greedy', 'Divide and Conquer', 'Brute Force', 'Backtracking'],
                            'answer' => 1,
                            'explain' => 'Merge Sort memecah daftar menjadi bagian kecil (divide) lalu menggabungkannya terurut (conquer).',
                        ],
                    ],
                    [
                        'slug' => 'quick-sort',
                        'code' => '5',
                        'title' => 'Quick Sort',
                        'desc' => 'Mengurutkan cepat dengan membagi data memakai nilai pivot.',
                        'complexity' => 'O(n log n)',
                        'intro' => 'Quick Sort memilih satu elemen sebagai pivot, lalu memindahkan semua nilai yang lebih kecil ke sebelah kiri pivot dan yang lebih besar ke sebelah kanan pivot.',
                        'points' => [
                            ['title' => 'Pemilihan Pivot', 'text' => 'Elemen acuan untuk memisahkan data kecil dan data besar.'],
                            ['title' => 'Partisi Cepat', 'text' => 'Mengelompokkan elemen secara efisien sebelum memanggil rekursi.'],
                            ['title' => 'Sangat Cepat di Praktik', 'text' => 'Salah satu algoritma pengurutan tercepat secara rata-rata.'],
                            ['title' => 'Hemat Memori', 'text' => 'Versi in-place hampir tidak membutuhkan ruang memori tambahan.'],
                        ],
                        'python_code' => "def quick_sort(arr):\n    if len(arr) <= 1:\n        return arr\n    pivot = arr[0]\n    kiri = [x for x in arr[1:] if x <= pivot]\n    kanan = [x for x in arr[1:] if x > pivot]\n    return quick_sort(kiri) + [pivot] + quick_sort(kanan)\n\nprint('Hasil urut:', quick_sort([6, 2, 9, 1, 5]))",
                        'terminal_out' => "Pivot=6 -> kiri:[2,1,5] kanan:[9]\nHasil urut: [1, 2, 5, 6, 9]",
                        'quiz' => [
                            'question' => 'Apa fungsi elemen pivot pada Quick Sort?',
                            'options' => ['Menghapus data duplikat', 'Menjadi acuan pembagi elemen kecil dan besar', 'Menghitung panjang array', 'Menghentikan rekursi'],
                            'answer' => 1,
                            'explain' => 'Pivot digunakan untuk mempartisi elemen yang lebih kecil ke kiri dan lebih besar ke kanan.',
                        ],
                    ],
                    [
                        'slug' => 'kuis-modul-a',
                        'code' => '6',
                        'title' => 'Kuis Materi A',
                        'desc' => 'Ujian keseluruhan modul Algoritma Sorting (Bubble, Selection, Insertion, Merge, Quick Sort).',
                        'complexity' => 'O(n log n)',
                        'intro' => 'Kuis Ujian Materi A menguji pemahaman menyeluruhmu tentang kelima algoritma pengurutan: Bubble Sort, Selection Sort, Insertion Sort, Merge Sort, dan Quick Sort.',
                        'points' => [
                            ['title' => 'Sorting Dasar O(n²)', 'text' => 'Bubble Sort, Selection Sort, dan Insertion Sort cocok untuk dataset kecil atau hampir terurut.'],
                            ['title' => 'Divide & Conquer O(n log n)', 'text' => 'Merge Sort dan Quick Sort jauh lebih cepat untuk data berskala besar.'],
                            ['title' => 'Stabilitas & Memori', 'text' => 'Merge & Insertion stabil; Bubble, Selection, Insertion bekerja in-place O(1).'],
                            ['title' => 'Evaluasi Kesiapan', 'text' => 'Selesaikan 5 soal ujian ini untuk membuka Materi B (Algoritma Searching).'],
                        ],
                        'python_code' => "data = [9, 3, 7, 1, 5]\nprint('Data awal:', data)\nprint('Hasil terurut:', sorted(data))",
                        'terminal_out' => "Data awal: [9, 3, 7, 1, 5]\nHasil terurut: [1, 3, 5, 7, 9]",
                        'quiz' => [
                            'question' => 'Algoritma sorting mana yang selalu memiliki kompleksitas waktu O(n log n) pada semua kasus?',
                            'options' => ['Bubble Sort', 'Selection Sort', 'Merge Sort', 'Insertion Sort'],
                            'answer' => 2,
                            'explain' => 'Merge Sort selalu membagi dua array dan menggabungkannya secara konsisten dalam O(n log n).',
                        ],
                    ],
                ],
            ],
            [
                'num' => 'B',
                'code' => 'MATERI B',
                'subcount' => '2 Submateri',
                'visual' => 'search',
                'title' => 'Algoritma Searching',
                'description' => 'Pahami strategi pencarian elemen secara berurutan maupun pembagian dua ruang cari.',
                'tags' => ['Linear Search', 'Binary Search'],
                'submaterials' => [
                    [
                        'slug' => 'linear-search',
                        'code' => '1',
                        'title' => 'Linear Search',
                        'desc' => 'Memeriksa elemen satu per satu dari awal hingga target ditemukan.',
                        'complexity' => 'O(n)',
                        'intro' => 'Linear Search adalah teknik pencarian paling sederhana dengan memeriksa setiap elemen secara berurutan dari indeks pertama hingga target ditemukan.',
                        'points' => [
                            ['title' => 'Tidak Harus Terurut', 'text' => 'Bisa langsung digunakan pada daftar yang masih acak.'],
                            ['title' => 'Pemeriksaan Berurutan', 'text' => 'Mengecek satu per satu dari indeks 0 sampai akhir.'],
                            ['title' => 'Implementasi Ringkas', 'text' => 'Hanya membutuhkan satu perulangan for sederhana di Python.'],
                            ['title' => 'Cocok Daftar Kecil', 'text' => 'Ideal untuk pencarian cepat pada data berukuran kecil.'],
                        ],
                        'python_code' => "data = [14, 7, 23, 9, 12]\ntarget = 9\n\nfor i, nilai in enumerate(data):\n    if nilai == target:\n        print(f'Target {target} ketemu di indeks {i}')\n        break",
                        'terminal_out' => "Cek indeks 0 (14) -> belum\nCek indeks 1 (7) -> belum\nCek indeks 2 (23) -> belum\nTarget 9 ketemu di indeks 3",
                        'quiz' => [
                            'question' => 'Apakah Linear Search mewajibkan data dalam kondisi terurut?',
                            'options' => ['Ya, wajib terurut', 'Tidak, bisa pada data acak', 'Hanya untuk angka genap', 'Harus bilangan prima'],
                            'answer' => 1,
                            'explain' => 'Linear Search memeriksa tiap elemen secara berurutan sehingga dapat dipakai pada data acak.',
                        ],
                    ],
                    [
                        'slug' => 'binary-search',
                        'code' => '2',
                        'title' => 'Binary Search',
                        'desc' => 'Membagi dua ruang pencarian pada array yang sudah terurut.',
                        'complexity' => 'O(log n)',
                        'intro' => 'Binary Search memangkas ruang pencarian menjadi setengahnya di setiap langkah dengan memeriksa elemen tengah (mid) pada daftar yang sudah terurut.',
                        'points' => [
                            ['title' => 'Wajib Data Terurut', 'text' => 'Array harus terurut terlebih dahulu agar perbandingan tengah valid.'],
                            ['title' => 'Cek Titik Tengah', 'text' => 'Menghitung mid = (low + high) // 2 di setiap iterasi.'],
                            ['title' => 'Pangkas Setengah', 'text' => 'Mengabaikan setengah bagian yang tidak mungkin berisi target.'],
                            ['title' => 'Sangat Cepat O(log n)', 'text' => 'Mencari di antara 1 juta data hanya butuh sekitar 20 langkah.'],
                        ],
                        'python_code' => "data = [3, 7, 12, 18, 24, 31]\ntarget = 18\nlow, high = 0, len(data) - 1\n\nwhile low <= high:\n    mid = (low + high) // 2\n    if data[mid] == target:\n        print(f'Ketemu di indeks {mid}')\n        break\n    elif data[mid] < target:\n        low = mid + 1\n    else:\n        high = mid - 1",
                        'terminal_out' => "mid=2 (12) < 18 -> geser kanan\nmid=4 (24) > 18 -> geser kiri\nKetemu di indeks 3",
                        'quiz' => [
                            'question' => 'Syarat utama agar Binary Search dapat berjalan dengan benar adalah...',
                            'options' => ['Data harus acak', 'Data harus sudah terurut', 'Jumlah elemen harus ganjil', 'Elemen harus negatif'],
                            'answer' => 1,
                            'explain' => 'Binary Search hanya bekerja valid jika data sudah dalam kondisi terurut.',
                        ],
                    ],
                    [
                        'slug' => 'kuis-modul-b',
                        'code' => '3',
                        'title' => 'Kuis Materi B',
                        'desc' => 'Ujian keseluruhan modul Algoritma Searching (Linear Search & Binary Search).',
                        'complexity' => 'O(log n)',
                        'intro' => 'Kuis Ujian Materi B mengevaluasi pemahamanmu dalam membandingkan strategi pencarian berurutan (Linear Search) dan pencarian bagi-dua (Binary Search).',
                        'points' => [
                            ['title' => 'Linear Search O(n)', 'text' => 'Bekerja pada data acak maupun terurut tanpa prasyarat apa pun.'],
                            ['title' => 'Binary Search O(log n)', 'text' => 'Jauh lebih cepat dengan membelah ruang pencarian menjadi dua, wajib data terurut.'],
                            ['title' => 'Nilai Kembali -1', 'text' => 'Penanda standar saat target tidak ditemukan di dalam list.'],
                            ['title' => 'Pembuka Materi C', 'text' => 'Lulus ujian ini untuk melanjutkan ke modul Graph & Tree.'],
                        ],
                        'python_code' => "data = [10, 20, 30, 40, 50]\ntarget = 30\nprint('Indeks target:', data.index(target))",
                        'terminal_out' => 'Indeks target: 2',
                        'quiz' => [
                            'question' => 'Kapan Binary Search lebih unggul daripada Linear Search?',
                            'options' => ['Saat data acak', 'Saat data sudah terurut dan berukuran besar', 'Saat data hanya 2 elemen', 'Saat tidak ada target'],
                            'answer' => 1,
                            'explain' => 'Pada data terurut berukuran besar, Binary Search hanya membutuhkan O(log n) langkah.',
                        ],
                    ],
                ],
            ],
            [
                'num' => 'C',
                'code' => 'MATERI C',
                'subcount' => '3 Submateri',
                'visual' => 'tree',
                'title' => 'Graph & Tree',
                'description' => 'Kuasai struktur pohon biner dan penelusuran simpul graf dengan BFS dan DFS.',
                'tags' => ['BFS', 'DFS', 'Binary Tree'],
                'submaterials' => [
                    [
                        'slug' => 'bfs',
                        'code' => '1',
                        'title' => 'BFS (Breadth-First Search)',
                        'desc' => 'Menelusuri simpul graf lapis demi lapis memakai antrean (Queue).',
                        'complexity' => 'O(V + E)',
                        'intro' => 'BFS menelusuri simpul graf secara melebar dari tingkat terdekat terlebih dahulu menggunakan struktur data antrean (Queue / FIFO).',
                        'points' => [
                            ['title' => 'Lapis Demi Lapis', 'text' => 'Mengunjungi semua tetangga terdekat sebelum melangkah lebih jauh.'],
                            ['title' => 'Menggunakan Queue', 'text' => 'Antrean First-In First-Out menjaga urutan kunjungan simpul.'],
                            ['title' => 'Jalur Terpendek', 'text' => 'Menemukan rute terpendek pada graf tanpa bobot.'],
                            ['title' => 'Catat Visited', 'text' => 'Mencegah simpul yang sama dikunjungi berulang kali.'],
                        ],
                        'python_code' => "from collections import deque\n\ngraf = {'A': ['B', 'C'], 'B': ['D'], 'C': ['E'], 'D': [], 'E': []}\nantrean = deque(['A'])\nhasil = []\n\nwhile antrean:\n    simpul = antrean.popleft()\n    hasil.append(simpul)\n    antrean.extend(graf[simpul])\n\nprint('Urutan BFS:', hasil)",
                        'terminal_out' => "Kunjungi A -> tambah B, C\nKunjungi B -> tambah D\nUrutan BFS: ['A', 'B', 'C', 'D', 'E']",
                        'quiz' => [
                            'question' => 'Struktur data apa yang digunakan algoritma BFS untuk menyimpan antrean simpul?',
                            'options' => ['Stack', 'Queue', 'Hash Table', 'Heap'],
                            'answer' => 1,
                            'explain' => 'BFS menggunakan Queue (FIFO) agar simpul dikunjungi lapis demi lapis.',
                        ],
                    ],
                    [
                        'slug' => 'dfs',
                        'code' => '2',
                        'title' => 'DFS (Depth-First Search)',
                        'desc' => 'Menelusuri cabang graf sedalam mungkin sebelum mundur.',
                        'complexity' => 'O(V + E)',
                        'intro' => 'DFS menelusuri satu cabang simpul sedalam mungkin sampai ujung buntu, lalu mundur (backtrack) untuk mengecek cabang lainnya.',
                        'points' => [
                            ['title' => 'Telusur Mendalam', 'text' => 'Fokus menyusuri satu jalur sampai habis sebelum berpindah cabang.'],
                            ['title' => 'Stack / Rekursi', 'text' => 'Menggunakan tumpukan (LIFO) atau pemanggilan fungsi rekursif.'],
                            ['title' => 'Cocok Untuk Labirin', 'text' => 'Sangat sering dipakai untuk mencari jalur keluar labirin atau deteksi siklus.'],
                            ['title' => 'Backtracking', 'text' => 'Kembali ke persimpangan sebelumnya jika menemui jalan buntu.'],
                        ],
                        'python_code' => "graf = {'A': ['B', 'C'], 'B': ['D'], 'C': ['E'], 'D': [], 'E': []}\nhasil = []\n\ndef dfs(simpul):\n    hasil.append(simpul)\n    for tetangga in graf[simpul]:\n        dfs(tetangga)\n\ndfs('A')\nprint('Urutan DFS:', hasil)",
                        'terminal_out' => "Masuk A -> B -> D (ujung)\nKembali ke A -> C -> E\nUrutan DFS: ['A', 'B', 'D', 'C', 'E']",
                        'quiz' => [
                            'question' => 'Bagaimana pola penelusuran algoritma DFS?',
                            'options' => ['Melebar lapis demi lapis', 'Menelusuri satu cabang sedalam mungkin lalu mundur', 'Mengurutkan simpul secara acak', 'Hanya mengunjungi root'],
                            'answer' => 1,
                            'explain' => 'DFS menelusuri cabang sedalam mungkin sebelum melakukan backtrack ke cabang lain.',
                        ],
                    ],
                    [
                        'slug' => 'binary-tree',
                        'code' => '3',
                        'title' => 'Binary Tree',
                        'desc' => 'Struktur pohon hierarkis dengan maksimal dua anak per simpul.',
                        'complexity' => 'O(log n)',
                        'intro' => 'Binary Tree adalah struktur data hierarkis di mana setiap simpul (node) memiliki maksimal dua anak: anak kiri (left) dan anak kanan (right).',
                        'points' => [
                            ['title' => 'Root & Leaf', 'text' => 'Simpul paling atas disebut Root, sedangkan simpul tanpa anak disebut Leaf.'],
                            ['title' => 'Maksimal 2 Anak', 'text' => 'Setiap simpul hanya memiliki cabang kiri dan cabang kanan.'],
                            ['title' => 'Traversal Tree', 'text' => 'Bisa dibaca dengan metode Preorder, Inorder, dan Postorder.'],
                            ['title' => 'Dasar BST', 'text' => 'Menjadi fondasi Binary Search Tree untuk pencarian data super cepat.'],
                        ],
                        'python_code' => "tree = {'nilai': 8, 'kiri': {'nilai': 4}, 'kanan': {'nilai': 12}}\n\nprint('Root:', tree['nilai'])\nprint('Anak Kiri:', tree['kiri']['nilai'])\nprint('Anak Kanan:', tree['kanan']['nilai'])",
                        'terminal_out' => "Root: 8\nAnak Kiri: 4\nAnak Kanan: 12",
                        'quiz' => [
                            'question' => 'Berapa jumlah maksimal anak yang boleh dimiliki satu simpul pada Binary Tree?',
                            'options' => ['1 anak', '2 anak', '3 anak', 'Tidak terbatas'],
                            'answer' => 1,
                            'explain' => 'Sesuai namanya (binary), setiap simpul maksimal memiliki 2 anak (kiri dan kanan).',
                        ],
                    ],
                    [
                        'slug' => 'kuis-modul-c',
                        'code' => '4',
                        'title' => 'Kuis Materi C',
                        'desc' => 'Ujian keseluruhan modul Graph & Tree (BFS, DFS, dan Binary Tree).',
                        'complexity' => 'O(V + E)',
                        'intro' => 'Kuis Ujian Materi C menguji penguasaanmu terhadap penelusuran graf BFS (Queue), DFS (Stack/Rekursi), serta struktur hierarkis Binary Tree.',
                        'points' => [
                            ['title' => 'BFS (Queue / FIFO)', 'text' => 'Menelusuri graf lapis demi lapis dan menemukan jalur terpendek tak berbobot.'],
                            ['title' => 'DFS (Stack / Rekursi)', 'text' => 'Menyelam satu cabang sedalam mungkin sebelum backtrack.'],
                            ['title' => 'Binary Tree', 'text' => 'Setiap simpul maksimal memiliki 2 anak (left & right) dengan Root di puncak.'],
                            ['title' => 'Gerbang Evaluasi Akhir', 'text' => 'Menyelesaikan ujian ini membuka Evaluasi Akhir di Modul D.'],
                        ],
                        'python_code' => "graf = {'A': ['B', 'C'], 'B': [], 'C': []}\nprint('Simpul root:', list(graf.keys())[0])\nprint('Tetangga A:', graf['A'])",
                        'terminal_out' => "Simpul root: A\nTetangga A: ['B', 'C']",
                        'quiz' => [
                            'question' => 'Apa perbedaan utama antara BFS dan DFS?',
                            'options' => ['BFS memakai Queue melebar; DFS memakai Stack/rekursi mendalam', 'Keduanya sama persis', 'DFS selalu lebih pendek jalurnya', 'BFS tidak memakai visited'],
                            'answer' => 0,
                            'explain' => 'BFS menggunakan Queue untuk melebar per lapis, sedangkan DFS menggunakan Stack/rekursi untuk menyelam dalam.',
                        ],
                    ],
                ],
            ],
            [
                'num' => 'D',
                'code' => 'EVALUASI',
                'subcount' => '1 Evaluasi',
                'visual' => 'tree',
                'title' => 'Evaluasi Akhir',
                'description' => 'Evaluasi komprehensif seluruh materi PyQuest (Sorting, Searching, Graph & Tree). Terbuka setelah seluruh materi A, B, dan C selesai.',
                'tags' => ['Sorting', 'Searching', 'Graph & Tree'],
                'submaterials' => [
                    [
                        'slug' => 'evaluasi-akhir',
                        'code' => '1',
                        'title' => 'Ujian Evaluasi Akhir',
                        'desc' => 'Ujian akhir terpadu mencakup seluruh algoritma Sorting, Searching, dan Graph & Tree.',
                        'complexity' => 'Komprehensif',
                        'intro' => 'Selamat telah mencapai tahap Evaluasi Akhir! Bagian ini menguji pemahaman menyeluruhmu terhadap seluruh kurikulum PyQuest dari Modul A hingga Modul C.',
                        'points' => [
                            ['title' => 'Penguasaan Sorting', 'text' => 'Memilih algoritma pengurutan paling tepat sesuai ukuran dan kondisi data.'],
                            ['title' => 'Penguasaan Searching', 'text' => 'Menentukan kapan memakai Linear Search O(n) dan Binary Search O(log n).'],
                            ['title' => 'Penguasaan Graph & Tree', 'text' => 'Menerapkan BFS, DFS, dan traversal Binary Tree dengan akurat.'],
                            ['title' => 'Predikat Lulus PyQuest', 'text' => 'Menyelesaikan evaluasi ini menandakan kamu telah menuntaskan seluruh kurikulum PyQuest!'],
                        ],
                        'python_code' => "kurikulum = ['Sorting', 'Searching', 'Graph & Tree']\nprint('Total modul selesai:', len(kurikulum))\nprint('Status: Siap Evaluasi Akhir PyQuest!')",
                        'terminal_out' => "Total modul selesai: 3\nStatus: Siap Evaluasi Akhir PyQuest!",
                        'quiz' => [
                            'question' => 'Kombinasi algoritma apa yang tepat untuk mencari nama pada 1 juta data acak yang akan dicari ribuan kali?',
                            'options' => ['Bubble Sort + Linear Search', 'Merge/Quick Sort + Binary Search', 'Linear Search saja', 'DFS saja'],
                            'answer' => 1,
                            'explain' => 'Urutkan sekali dengan O(n log n) lalu lakukan ribuan pencarian super cepat dengan Binary Search O(log n).',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Shared leaderboard rows backed by seeded users.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getLeaderboardData(): array
    {
        $users = User::query()->get();
        $examSlugs = ['kuis-modul-a', 'kuis-modul-b', 'kuis-modul-c', 'evaluasi-akhir'];
        $rows = [];

        foreach ($users as $u) {
            $learningDone = array_values(array_diff($u->completed_submaterials ?? [], $examSlugs));
            $doneCount = count($learningDone);
            $xp = ($doneCount * 100) + (int) ($u->game_xp ?? 0);
            $rows[] = [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'xp' => $xp,
                'done' => $doneCount.' / 10',
            ];
        }

        usort($rows, fn ($a, $b) => $b['xp'] <=> $a['xp']);

        foreach ($rows as $idx => &$row) {
            $row['rank'] = $idx + 1;
        }

        return $rows;
    }
}
