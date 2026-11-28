@extends('layouts.app')

@section('title', 'Kode Editor Python – PyQuest')
@section('crumb', 'PYQUEST / KODE EDITOR')
@section('topbar_title', 'Kode Editor Python Interaktif')

@section('content')
<section class="pq-hero-banner pq-hero-dark">
    <div class="pq-banner-copy">
        <span class="pq-banner-pill">PYTHON 3 PLAYGROUND</span>
        <h2>Tulis &amp; Uji Kode<br>Python Secara Langsung.</h2>
        <p>
            Mulai dari editor kosong atau pilih kode algoritma dari materi yang sudah terbuka.
            Selesaikan materi di halaman Belajar untuk membuka kode algoritma lainnya di Kode Editor.
        </p>
    </div>
    <div class="pq-banner-flow">
        <span class="pq-flow-title">PANDUAN CEPAT KODE EDITOR</span>
        <div class="pq-flow-item">
            <span>1</span>
            <p><strong>Tulis atau Pilih:</strong> Editor mulai kosong; pilih algoritma yang sudah terbuka.</p>
        </div>
        <div class="pq-flow-item">
            <span>2</span>
            <p><strong>Jalankan Bertahap:</strong> Amati tiap baris kode dan nilai variabelnya.</p>
        </div>
        <div class="pq-flow-item">
            <span>3</span>
            <p><strong>Lihat Output:</strong> Hasil eksekusi langsung tampil di panel output kanan.</p>
        </div>
    </div>
</section>

<section class="pq-panel">
    <div class="pq-panel-head">
        <div>
            <span class="pq-eyebrow pq-eyebrow-dash">EDITOR &amp; OUTPUT PYTHON</span>
            <h3>Ruang Praktik Kode PyQuest</h3>
            <p>Kode algoritma di bawah ini terbuka secara bertahap sesuai progres belajarmu.</p>
        </div>
    </div>

    <div class="pq-term-presets" id="termPresets" style="margin-bottom: 14px;">
        <button type="button" class="pq-tab is-active" data-tpl="kosong">Kosong</button>
        @foreach ($modules as $mod)
            @foreach ($mod['submaterials'] as $sub)
                @if (empty($sub['is_exam']))
                    @if ($sub['unlocked'])
                        <button type="button" class="pq-tab" data-tpl="{{ $sub['slug'] }}">{{ $sub['title'] }}</button>
                    @else
                        <button type="button" class="pq-tab is-locked" disabled title="Selesaikan materi sebelumnya di halaman Belajar untuk membuka">🔒 {{ $sub['title'] }}</button>
                    @endif
                @endif
            @endforeach
        @endforeach
    </div>

    <div class="pq-terminal-shell">
        <div class="pq-terminal-top">
            <div class="pq-term-dots"><span></span><span></span><span></span></div>
            <span class="pq-term-title" id="playgroundFileTitle">latihan.py — Python 3</span>
            <div class="pq-term-actions">
                <button type="button" class="pq-term-reset" id="pgClearOutBtn">Bersihkan Output</button>
                <button type="button" class="pq-term-reset" id="pgStepBtn">⏯ Jalankan Bertahap</button>
                <button type="button" class="pq-term-run" id="pgRunBtn">▶ Jalankan Kode</button>
            </div>
        </div>

        <div class="pq-term-debug-popup" id="pgDebugPopup" hidden>
            <span class="pq-term-debug-badge" id="pgDebugBadge">Baris 1</span>
            <span class="pq-term-debug-msg" id="pgDebugMsg">Memeriksa baris...</span>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="pq-btn-outline" id="pgPrevStepBtn">Langkah Sebelumnya</button>
                <button type="button" class="pq-btn-primary" id="pgNextStepBtn">Langkah Berikutnya</button>
            </div>
        </div>

        <div class="pq-term-split">
            <div class="pq-term-code-wrap">
                <div class="pq-ide-wrap" id="pgIdeWrap">
                    <pre class="pq-ide-gutter" id="pgIdeGutter" aria-hidden="true">1</pre>
                    <div class="pq-ide-stage">
                        <pre class="pq-ide-pre" id="pgIdePre" aria-hidden="true"></pre>
                        <textarea id="pgEditor" class="pq-code-textarea" spellcheck="false" rows="15" placeholder="# Tulis kode Python di sini...&#10;# Klik Jalankan Kode untuk melihat hasil."></textarea>
                    </div>
                </div>
                <div class="pq-term-code-viewer" id="pgCodeViewer" hidden></div>
            </div>
            <div class="pq-terminal-output-wrap">
                <div class="pq-term-out-label">OUTPUT EKSEKUSI (PYTHON 3)</div>
                <pre id="pgOutput" class="pq-term-output">$ python latihan.py
Kode Editor siap digunakan. Tulis kode Python apa saja lalu klik "Jalankan Kode".</pre>
                <div class="pq-term-live-row" id="pgLivePromptRow" hidden>
                    <span id="pgLivePromptLabel"></span>
                    <input type="text" id="pgLiveStdinInput" class="pq-term-live-input" placeholder="Ketik nilai lalu tekan Enter...">
                </div>
            </div>
        </div>
    </div>
</section>

@php
    $algoTemplates = [];
    foreach ($modules as $mod) {
        foreach ($mod['submaterials'] as $sub) {
            if (empty($sub['is_exam']) && $sub['unlocked']) {
                $algoTemplates[$sub['slug']] = [
                    'file' => $sub['slug'] . '.py — Python 3',
                    'code' => $sub['python_code'],
                    'out' => $sub['terminal_out'],
                ];
            }
        }
    }
@endphp

<script>
document.addEventListener('DOMContentLoaded', () => {
    const algoTemplates = @json($algoTemplates);
    const templates = {
        kosong: { file: 'latihan.py — Python 3', code: '', out: '' },
        ...algoTemplates,
    };

    const editor = document.getElementById('pgEditor');
    const ideWrap = document.getElementById('pgIdeWrap');
    const output = document.getElementById('pgOutput');
    const fileTitle = document.getElementById('playgroundFileTitle');
    const codeViewer = document.getElementById('pgCodeViewer');
    const debugPopup = document.getElementById('pgDebugPopup');
    const debugBadge = document.getElementById('pgDebugBadge');
    const debugMsg = document.getElementById('pgDebugMsg');
    const prevStepBtn = document.getElementById('pgPrevStepBtn');
    const nextStepBtn = document.getElementById('pgNextStepBtn');
    const syncPgIde = window.PyQuestIDE ? window.PyQuestIDE.bindEditableIde('pgEditor', 'pgIdePre', 'pgIdeGutter') : null;

    let currentTpl = 'kosong';
    let debugSourceLines = [];
    let debugLines = [];
    let debugStep = 0;

    function exitDebug() {
        if (ideWrap) ideWrap.hidden = false;
        if (codeViewer) codeViewer.hidden = true;
        if (debugPopup) debugPopup.hidden = true;
        syncPgIde?.();
    }

    function loadTemplate(key) {
        exitDebug();
        currentTpl = key;
        const tpl = templates[key] || templates.kosong;
        if (editor) editor.value = tpl.code;
        if (fileTitle) fileTitle.textContent = tpl.file;
        syncPgIde?.();
        document.querySelectorAll('#termPresets .pq-tab:not(.is-locked)').forEach((b) => {
            b.classList.toggle('is-active', b.dataset.tpl === key);
        });
    }

    function extractVarMap(src) {
        const map = {};
        src.split('\n').forEach((ln) => {
            const mArr = ln.trim().match(/^([a-zA-Z_]\w*)\s*=\s*\[([^\]]+)\]/);
            if (mArr) {
                const items = mArr[2].split(',').map((x) => x.trim()).filter(Boolean);
                map[mArr[1]] = { type: 'list', len: items.length, raw: `[${items.join(', ')}]` };
            }
            const mNum = ln.trim().match(/^([a-zA-Z_]\w*)\s*=\s*(\d+)$/);
            if (mNum) map[mNum[1]] = { type: 'num', val: Number(mNum[2]) };
        });
        return map;
    }

    function describeLine(lineText, fullSrc) {
        const t = lineText.trim();
        const vars = extractVarMap(fullSrc || '');
        const arrMatch = t.match(/^([a-zA-Z_]\w*)\s*=\s*\[([^\]]+)\]/);
        if (arrMatch) {
            const count = arrMatch[2].split(',').filter((x) => x.trim() !== '').length;
            return `Variabel "${arrMatch[1]}" berisi ${count} elemen (len(${arrMatch[1]}) = ${count}).`;
        }
        const lenMatch = t.match(/len\(([a-zA-Z_]\w*)\)/);
        const indentLevel = Math.floor((lineText.match(/^( *)/)?.[1].length || 0) / 4);
        const depthNote = indentLevel > 0 ? ` [Di dalam blok indentasi tingkat ${indentLevel}]` : '';
        if (t.startsWith('for ') && lenMatch) {
            const vName = lenMatch[1];
            const info = vars[vName];
            if (info && info.type === 'list') {
                return `Loop for mengulang ${info.len} kali — angka ${info.len} berasal dari len(${vName}) = ${info.len} elemen ${info.raw}.${depthNote}`;
            }
            return `Loop perulangan memakai batas panjang len(${vName}) ke dalam range().${depthNote}`;
        }
        const enumMatch = t.match(/^for\s+.+\s+in\s+enumerate\(([a-zA-Z_]\w*)\)/);
        if (enumMatch) {
            const vName = enumMatch[1];
            const info = vars[vName];
            if (info && info.type === 'list') {
                return `Loop for enumerate(${vName}) mengulang ${info.len} kali (karena ${vName} berisi ${info.len} elemen: ${info.raw}).${depthNote}`;
            }
        }
        if (t.startsWith('for ') || t.startsWith('while ')) return `Menjalankan perulangan: "${t}" hingga kondisi berhenti terpenuhi.${depthNote}`;
        if (t.startsWith('if ') || t.startsWith('elif ')) return `Mengecek kondisi percabangan: "${t}". Jika True, blok di bawahnya dijalankan.${depthNote}`;
        if (t === 'else:') return `Cabang alternatif else: dijalankan jika semua kondisi if/elif di atas bernilai False.${depthNote}`;
        if (t.startsWith('def ')) return `Mendefinisikan fungsi Python "${t}" agar dapat dipanggil berulang kali.`;
        if (t.startsWith('print(')) return `Mencetak hasil ke terminal output.${depthNote}`;
        return `Mengeksekusi baris: "${t}".${depthNote}`;
    }

    function runPythonSubset(src) {
        const logs = [];
        const pyPrint = (...args) => {
            logs.push(args.map((v) => Array.isArray(v) ? `[${v.join(', ')}]` : String(v)).join(' '));
        };
        const len = (x) => x.length;
        const range = (...args) => {
            let start = 0, stop = 0, step = 1;
            if (args.length === 1) stop = args[0];
            else if (args.length === 2) [start, stop] = args;
            else [start, stop, step] = args;
            const res = [];
            for (let i = start; step > 0 ? i < stop : i > stop; i += step) res.push(i);
            return res;
        };

        const rawLines = src.replace(/\r\n/g, '\n').split('\n');
        const jsLines = [];
        const indentStack = [0];
        const declared = new Set();

        for (let idx = 0; idx < rawLines.length; idx++) {
            const raw = rawLines[idx];
            const trimmed = raw.trim();
            if (!trimmed || trimmed.startsWith('#')) continue;

            const indent = raw.search(/\S/);
            while (indent < indentStack[indentStack.length - 1]) {
                indentStack.pop();
                jsLines.push('}');
            }

            const line = trimmed
                .replace(/\bTrue\b/g, 'true')
                .replace(/\bFalse\b/g, 'false')
                .replace(/\bNone\b/g, 'null')
                .replace(/\band\b/g, '&&')
                .replace(/\bor\b/g, '||')
                .replace(/\bnot\s+/g, '!')
                .replace(/\.append\(/g, '.push(')
                .replace(/\bprint\(/g, '__print(')
                .replace(/([^\s]+)\s*\/\/\s*([^\s:]+)/g, 'Math.floor(($1)/($2))');

            if (/^for\s+([a-zA-Z_]\w*)\s+in\s+(.+):$/.test(line)) {
                const [, v, iter] = line.match(/^for\s+([a-zA-Z_]\w*)\s+in\s+(.+):$/);
                jsLines.push(`for (let ${v} of ${iter}) {`);
                indentStack.push(indent + 1);
            } else if (/^while\s+(.+):$/.test(line)) {
                const [, cond] = line.match(/^while\s+(.+):$/);
                jsLines.push(`while (${cond}) {`);
                indentStack.push(indent + 1);
            } else if (/^if\s+(.+):$/.test(line)) {
                const [, cond] = line.match(/^if\s+(.+):$/);
                jsLines.push(`if (${cond}) {`);
                indentStack.push(indent + 1);
            } else if (/^elif\s+(.+):$/.test(line)) {
                const [, cond] = line.match(/^elif\s+(.+):$/);
                jsLines.push(`else if (${cond}) {`);
                indentStack.push(indent + 1);
            } else if (line === 'else:') {
                jsLines.push('else {');
                indentStack.push(indent + 1);
            } else if (/^([a-zA-Z_]\w*)\s*,\s*([a-zA-Z_]\w*)\s*=\s*(.+)$/.test(line)) {
                const [, a, b, rhs] = line.match(/^([a-zA-Z_]\w*)\s*,\s*([a-zA-Z_]\w*)\s*=\s*(.+)$/);
                if (!declared.has(a)) { jsLines.push(`let ${a};`); declared.add(a); }
                if (!declared.has(b)) { jsLines.push(`let ${b};`); declared.add(b); }
                jsLines.push(`[${a}, ${b}] = [${rhs}];`);
            } else if (/^([^=]+)\s*,\s*([^=]+)\s*=\s*(.+)$/.test(line) && !line.startsWith('__print')) {
                const [, a, b, rhs] = line.match(/^([^=]+)\s*,\s*([^=]+)\s*=\s*(.+)$/);
                jsLines.push(`[${a.trim()}, ${b.trim()}] = [${rhs}];`);
            } else if (/^([a-zA-Z_]\w*)\s*=\s*(.+)$/.test(line) && !line.includes('==')) {
                const [, name, expr] = line.match(/^([a-zA-Z_]\w*)\s*=\s*(.+)$/);
                if (!declared.has(name)) {
                    declared.add(name);
                    jsLines.push(`let ${name} = ${expr};`);
                } else {
                    jsLines.push(`${name} = ${expr};`);
                }
            } else {
                jsLines.push(`${line};`);
            }
        }

        while (indentStack.length > 1) {
            indentStack.pop();
            jsLines.push('}');
        }

        const fn = new Function('__print', 'len', 'range', jsLines.join('\n'));
        fn(pyPrint, len, range);
        return logs;
    }

    function renderDebugStep() {
        if (!codeViewer || !debugLines.length) return;
        const cur = debugLines[debugStep];
        const tpl = templates[currentTpl] || templates.kosong;
        const fname = tpl.file.split(' ')[0];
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
        if (debugMsg) debugMsg.textContent = cur.msg || describeLine(cur.text, editor ? editor.value : '');
        if (output) {
            const logs = debugLines.slice(Math.max(0, debugStep - 4), debugStep + 1).map((s) => `Baris ${s.num}: ${s.msg || s.text.trim()}`);
            output.textContent = `$ python ${fname}\n${logs.join('\n')}`;
        }
        if (prevStepBtn) prevStepBtn.disabled = debugStep <= 0;
        if (nextStepBtn) nextStepBtn.textContent = debugStep >= debugLines.length - 1 ? 'Selesai & Jalankan' : 'Langkah Berikutnya';
    }

    loadTemplate('kosong');

    document.querySelectorAll('#termPresets .pq-tab:not(.is-locked)').forEach((btn) => {
        btn.addEventListener('click', () => loadTemplate(btn.dataset.tpl || 'kosong'));
    });

    const liveRow = document.getElementById('pgLivePromptRow');
    const liveLabel = document.getElementById('pgLivePromptLabel');
    const liveInput = document.getElementById('pgLiveStdinInput');
    let pendingPrompts = [];
    let collectedInputs = [];
    let pendingCode = '';
    let pendingFname = 'latihan.py';

    function hideLivePrompt() {
        if (liveRow) liveRow.hidden = true;
        if (liveInput) liveInput.value = '';
    }

    async function executePythonBackend(code, stdin, fname, promptEntries = []) {
        if (output) output.textContent = `$ python ${fname}\nMenjalankan di Python 3...`;
        try {
            const res = await fetch(@json(route('terminal.run')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ code, stdin }),
            });
            const data = await res.json();
            if (output) {
                let outText = data.output || '';
                if (promptEntries.length > 0) {
                    let cursor = 0;
                    const rebuilt = [];
                    promptEntries.forEach(({ rawPrompt, displayPrompt, value }) => {
                        if (rawPrompt && outText.indexOf(rawPrompt, cursor) !== -1) {
                            const idx = outText.indexOf(rawPrompt, cursor);
                            rebuilt.push(outText.slice(cursor, idx) + rawPrompt.trimEnd() + ' ' + value + '\n');
                            cursor = idx + rawPrompt.length;
                            if (outText[cursor] === '\n') cursor++;
                        } else {
                            rebuilt.push((rawPrompt || displayPrompt).trimEnd() + ' ' + value + '\n');
                        }
                    });
                    rebuilt.push(outText.slice(cursor));
                    outText = rebuilt.join('').replace(/^\n+/, '').replace(/\n{3,}/g, '\n\n');
                }
                output.textContent = `$ python ${fname}\n${outText}\n\n[Proses selesai dengan exit code ${data.exit_code ?? 0}]`;
            }
        } catch (err) {
            if (output) output.textContent = `$ python ${fname}\nGagal terhubung ke interpreter Python.`;
        }
    }

    function showNextLivePrompt() {
        if (collectedInputs.length >= pendingPrompts.length) {
            const entries = pendingPrompts.map((p, i) => ({
                rawPrompt: p.raw,
                displayPrompt: p.display,
                value: collectedInputs[i] ?? '',
            }));
            hideLivePrompt();
            executePythonBackend(pendingCode, collectedInputs.join('\n') + '\n', pendingFname, entries);
            return;
        }
        const promptObj = pendingPrompts[collectedInputs.length];
        const promptText = promptObj ? promptObj.display : 'Input:';
        if (liveLabel) liveLabel.textContent = promptText;
        if (liveRow) liveRow.hidden = false;
        if (liveInput) {
            liveInput.value = '';
            liveInput.focus();
        }
    }

    liveInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            const val = liveInput.value;
            const promptObj = pendingPrompts[collectedInputs.length];
            const promptText = promptObj ? promptObj.display : '';
            if (output) output.textContent += `\n${promptText.trimEnd()} ${val}`;
            collectedInputs.push(val);
            showNextLivePrompt();
        }
    });

    document.getElementById('pgClearOutBtn')?.addEventListener('click', () => {
        exitDebug();
        hideLivePrompt();
        if (output) output.textContent = '$ output kode editor dibersihkan.';
    });

    document.getElementById('pgStepBtn')?.addEventListener('click', () => {
        const src = editor ? editor.value : '';
        debugSourceLines = src.split('\n').map((text, i) => ({ num: i + 1, text }));
        debugLines = window.PyQuestIDE
            ? window.PyQuestIDE.buildExecutionSteps(src)
            : src.split('\n').map((text, i) => ({ num: i + 1, text })).filter((item) => item.text.trim() !== '' && !item.text.trim().startsWith('#'));
        if (!debugLines.length) {
            if (output) output.textContent = '$ Tulis kode terlebih dahulu sebelum menjalankan bertahap.';
            return;
        }
        debugStep = 0;
        if (ideWrap) ideWrap.hidden = true;
        if (codeViewer) codeViewer.hidden = false;
        if (debugPopup) debugPopup.hidden = false;
        renderDebugStep();
    });

    prevStepBtn?.addEventListener('click', () => {
        if (debugStep > 0) {
            debugStep--;
            renderDebugStep();
        }
    });

    nextStepBtn?.addEventListener('click', () => {
        if (debugStep < debugLines.length - 1) {
            debugStep++;
            renderDebugStep();
        } else {
            exitDebug();
            document.getElementById('pgRunBtn')?.click();
        }
    });

    document.getElementById('pgRunBtn')?.addEventListener('click', async () => {
        exitDebug();
        hideLivePrompt();
        if (!output) return;
        const code = editor ? editor.value : '';
        const tpl = templates[currentTpl] || templates.kosong;
        const fname = tpl.file.split(' ')[0];
        if (!code.trim()) {
            output.textContent = `$ python ${fname}\nError: Editor masih kosong.`;
            return;
        }

        const inputMatches = [...code.matchAll(/\binput\s*\(\s*(?:['"]([^'"]*)['"])?\s*\)/g)];
        if (inputMatches.length > 0) {
            pendingCode = code;
            pendingFname = fname;
            pendingPrompts = inputMatches.map((m) => ({ raw: m[1] || '', display: m[1] || 'Input:' }));
            collectedInputs = [];
            output.textContent = `$ python ${fname}`;
            showNextLivePrompt();
            return;
        }

        await executePythonBackend(code, '', fname);
    });
});
</script>
@endsection
