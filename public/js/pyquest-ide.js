/**
 * PyQuest Python Syntax Highlighter & Rainbow Indent Helper
 */
window.PyQuestIDE = (function () {
    const KEYWORDS = new Set([
        'def', 'return', 'if', 'elif', 'else', 'for', 'while', 'in',
        'and', 'or', 'not', 'break', 'continue', 'pass', 'import', 'from',
        'as', 'class', 'True', 'False', 'None', 'is', 'with', 'try', 'except'
    ]);
    const BUILTINS = new Set([
        'print', 'input', 'len', 'range', 'int', 'str', 'float', 'list',
        'dict', 'set', 'enumerate', 'sorted', 'min', 'max', 'sum', 'abs', 'deque'
    ]);
    const RAINBOW_COLORS = ['#3b82f6', '#f59e0b', '#10b981', '#ec4899', '#8b5cf6'];

    function escapeHtml(str) {
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function highlightTokens(code) {
        let out = '';
        let i = 0;
        while (i < code.length) {
            const ch = code[i];
            if (ch === '#') {
                out += `<span class="pq-tok-cmt">${escapeHtml(code.slice(i))}</span>`;
                break;
            }
            if (ch === '"' || ch === "'") {
                const quote = ch;
                let j = i + 1;
                while (j < code.length && code[j] !== quote) {
                    if (code[j] === '\\') j++;
                    j++;
                }
                const str = code.slice(i, j + 1);
                out += `<span class="pq-tok-str">${escapeHtml(str)}</span>`;
                i = j + 1;
                continue;
            }
            if (/[0-9]/.test(ch) && (i === 0 || !/[a-zA-Z_]/.test(code[i - 1]))) {
                let j = i;
                while (j < code.length && /[0-9.]/.test(code[j])) j++;
                out += `<span class="pq-tok-num">${escapeHtml(code.slice(i, j))}</span>`;
                i = j;
                continue;
            }
            if (/[a-zA-Z_]/.test(ch)) {
                let j = i;
                while (j < code.length && /[a-zA-Z0-9_]/.test(code[j])) j++;
                const word = code.slice(i, j);
                if (KEYWORDS.has(word)) {
                    out += `<span class="pq-tok-kw">${escapeHtml(word)}</span>`;
                } else if (BUILTINS.has(word)) {
                    out += `<span class="pq-tok-fn">${escapeHtml(word)}</span>`;
                } else {
                    out += escapeHtml(word);
                }
                i = j;
                continue;
            }
            out += escapeHtml(ch);
            i++;
        }
        return out;
    }

    function renderLineHtml(line) {
        const leadingMatch = line.match(/^( +)/);
        const spaces = leadingMatch ? leadingMatch[1] : '';
        const rest = line.slice(spaces.length);

        return escapeHtml(spaces) + highlightTokens(rest || '');
    }

    function bindEditableIde(textareaId, preId, gutterId) {
        const ta = document.getElementById(textareaId);
        const pre = document.getElementById(preId);
        const gutter = gutterId ? document.getElementById(gutterId) : null;
        if (!ta || !pre) return null;

        function sync() {
            const lines = ta.value.split('\n');
            pre.innerHTML = lines.map((ln) => renderLineHtml(ln)).join('\n') + '\n ';
            if (gutter) {
                gutter.textContent = lines.map((_, idx) => String(idx + 1)).join('\n');
                gutter.scrollTop = ta.scrollTop;
            }
            pre.scrollTop = ta.scrollTop;
            pre.scrollLeft = ta.scrollLeft;
        }

        ta.addEventListener('input', sync);
        ta.addEventListener('scroll', () => {
            if (gutter) gutter.scrollTop = ta.scrollTop;
            pre.scrollTop = ta.scrollTop;
            pre.scrollLeft = ta.scrollLeft;
        });
        ta.addEventListener('keydown', (e) => {
            if (e.key === 'Tab') {
                e.preventDefault();
                const start = ta.selectionStart;
                const end = ta.selectionEnd;
                ta.value = ta.value.substring(0, start) + '    ' + ta.value.substring(end);
                ta.selectionStart = ta.selectionEnd = start + 4;
                sync();
            }
        });

        sync();
        return sync;
    }

    /**
     * Build concise, easy-to-follow step-by-step execution trace.
     */
    function buildExecutionSteps(src) {
        const rawLines = src.split('\n')
            .map((text, i) => ({ num: i + 1, text }))
            .filter((item) => item.text.trim() !== '' && !item.text.trim().startsWith('#'));

        const vars = {};
        rawLines.forEach((item) => {
            const t = item.text.trim();
            const mArr = t.match(/^([a-zA-Z_]\w*)\s*=\s*\[([^\]]+)\]/);
            if (mArr) {
                vars[mArr[1]] = mArr[2].split(',').map((x) => x.trim()).filter(Boolean);
            }
            const mNum = t.match(/^([a-zA-Z_]\w*)\s*=\s*(-?\d+)$/);
            if (mNum) {
                vars[mNum[1]] = Number(mNum[2]);
            }
        });

        const steps = [];
        for (let idx = 0; idx < rawLines.length; idx++) {
            const item = rawLines[idx];
            const t = item.text.trim();

            const arrMatch = t.match(/^([a-zA-Z_]\w*)\s*=\s*\[([^\]]*)\]$/);
            if (arrMatch) {
                const inner = arrMatch[2].trim();
                const count = inner ? (vars[arrMatch[1]]?.length || 0) : 0;
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: count > 0
                        ? `Buat list "${arrMatch[1]}" berisi ${count} elemen: [${arrMatch[2]}].`
                        : `Siapkan list kosong "${arrMatch[1]} = []" untuk hasil.`,
                });
                continue;
            }

            const dictMatch = t.match(/^([a-zA-Z_]\w*)\s*=\s*\{(.+)\}$/);
            if (dictMatch) {
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `Buat dictionary "${dictMatch[1]}" berisi data node/tetangga.`,
                });
                continue;
            }

            const tupleMatch = t.match(/^([a-zA-Z_]\w*\s*,\s*[a-zA-Z_]\w*)\s*=\s*(.+)$/);
            if (tupleMatch) {
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `Set ${tupleMatch[1]} = ${tupleMatch[2]}.`,
                });
                continue;
            }

            const dequeMatch = t.match(/^([a-zA-Z_]\w*)\s*=\s*deque\((.+)\)$/);
            if (dequeMatch) {
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `Buat antrean FIFO "${dequeMatch[1]}" dengan isi awal ${dequeMatch[2]}.`,
                });
                continue;
            }

            const numMatch = t.match(/^([a-zA-Z_]\w*)\s*=\s*(-?\d+)$/);
            if (numMatch) {
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `Set "${numMatch[1]}" = ${numMatch[2]}.`,
                });
                continue;
            }

            // Concise enumerate(list) trace until match
            const enumMatch = t.match(/^for\s+([a-zA-Z_]\w*)\s*,\s*([a-zA-Z_]\w*)\s+in\s+enumerate\(([a-zA-Z_]\w*)\):$/);
            if (enumMatch && Array.isArray(vars[enumMatch[3]])) {
                const [, idxVar, valVar, listName] = enumMatch;
                const listArr = vars[listName];
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `enumerate(${listName}) ambil indeks (${idxVar}) & nilai (${valVar}) tiap elemen.`,
                });

                const baseIndent = item.text.search(/\S/);
                const body = [];
                let k = idx + 1;
                while (k < rawLines.length && rawLines[k].text.search(/\S/) > baseIndent) {
                    body.push(rawLines[k]);
                    k++;
                }

                const targetVal = vars.target !== undefined ? String(vars.target) : null;
                let broken = false;
                for (let i = 0; i < listArr.length && !broken; i++) {
                    const curVal = listArr[i];
                    for (const bLine of body) {
                        const bt = bLine.text.trim();
                        if (bt.startsWith('if ') && bt.includes('==') && targetVal !== null) {
                            const matched = String(curVal) === targetVal;
                            steps.push({
                                num: bLine.num,
                                text: bLine.text,
                                msg: `${idxVar}=${i}, ${valVar}=${curVal}: apakah ${curVal} == ${targetVal}? ${matched ? 'Ya (Cocok!)' : 'Bukan, lanjut.'}`,
                            });
                            if (!matched) break;
                        } else if (bt.startsWith('print(')) {
                            steps.push({
                                num: bLine.num,
                                text: bLine.text,
                                msg: `Cetak hasil: Target ${targetVal ?? curVal} ketemu di indeks ${i}.`,
                            });
                        } else if (bt === 'break') {
                            steps.push({
                                num: bLine.num,
                                text: bLine.text,
                                msg: `break: Hentikan loop karena target sudah ketemu.`,
                            });
                            broken = true;
                            break;
                        }
                    }
                }
                idx = k - 1;
                continue;
            }

            // Concise `for i in range(...)` summary (1 pass walkthrough, no repetitive spam)
            const rangeMatch = t.match(/^for\s+([a-zA-Z_]\w*)\s+in\s+range\((.+)\):$/);
            if (rangeMatch) {
                const [, loopVar, rangeExpr] = rangeMatch;
                const lenRef = rangeExpr.match(/len\(([a-zA-Z_]\w*)\)/);
                let note = `range(${rangeExpr})`;
                if (lenRef && Array.isArray(vars[lenRef[1]])) {
                    const c = vars[lenRef[1]].length;
                    note = `total ${c} tahap (dari len(${lenRef[1]}) = ${c})`;
                } else if (/^\d+$/.test(rangeExpr.trim())) {
                    note = `${rangeExpr.trim()} putaran`;
                }
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `Loop "${loopVar}" berulang ${note}.`,
                });
                continue;
            }

            if (t.startsWith('for ')) {
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `Loop untuk memeriksa tiap elemen pada "${t.slice(4, -1)}".`,
                });
                continue;
            }

            if (t.startsWith('while ')) {
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `Ulangi selama "${t.slice(6, -1).trim()}" bernilai True.`,
                });
                continue;
            }

            if (t.startsWith('from ') || t.startsWith('import ')) {
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `Impor pustaka "${t}".`,
                });
                continue;
            }

            if (t.startsWith('return ')) {
                steps.push({
                    num: item.num,
                    text: item.text,
                    msg: `Kembalikan hasil: ${t.slice(7)}.`,
                });
                continue;
            }

            if (t.startsWith('if ') || t.startsWith('elif ')) {
                steps.push({ num: item.num, text: item.text, msg: `Cek kondisi "${t.slice(0, -1)}".` });
            } else if (t === 'else:') {
                steps.push({ num: item.num, text: item.text, msg: `Cabang else: dijalankan jika kondisi sebelumnya False.` });
            } else if (t.startsWith('def ')) {
                steps.push({ num: item.num, text: item.text, msg: `Definisikan fungsi "${t.slice(4, -1)}".` });
            } else if (t.startsWith('print(')) {
                steps.push({ num: item.num, text: item.text, msg: `Cetak output ke layar.` });
            } else if (t === 'break') {
                steps.push({ num: item.num, text: item.text, msg: `break: Hentikan perulangan seketika.` });
            } else {
                steps.push({ num: item.num, text: item.text, msg: `Jalankan: ${t}.` });
            }
        }

        return steps;
    }

    return { renderLineHtml, bindEditableIde, buildExecutionSteps };
})();
