/* ═══════════════════════════════════════════
   SNIPPET EDITOR — snippet-editor.js
═══════════════════════════════════════════ */
'use strict';

/* ── رنگ‌های خط (چرخه‌ای) ───────────────────── */
const LINE_COLORS = [
  '#7aa2f7','#bb9af7','#9ece6a','#e0af68','#f7768e',
  '#7dcfff','#ff9e64','#73daca','#c0caf5','#2ac3de',
  '#a9b1d6','#b4f9f8','#d0a9f5','#cfc9c2','#41a6b5',
];

/* ── DOM refs ────────────────────────────────── */
const textarea       = document.getElementById('codeTextarea');
const highlightLayer = document.getElementById('highlightLayer');
const lineNumsEl     = document.getElementById('lineNums');
const langItems      = document.querySelectorAll('.se-lang-item');
const stripLang      = document.getElementById('stripLang');
const statusLang     = document.getElementById('statusLang');
const statusCursor   = document.getElementById('statusCursor');
const statusLines    = document.getElementById('statusLines');
const cursorInfo     = document.getElementById('cursorInfo');
const metaLines      = document.getElementById('metaLines');
const metaChars      = document.getElementById('metaChars');
const hiddenTitle    = document.getElementById('hiddenTitle');
const hiddenLang     = document.getElementById('hiddenLanguage');
const titleInput     = document.getElementById('titleInput');
const copyBtn        = document.getElementById('copyCodeBtn');
const savedBadge     = document.getElementById('savedBadge');

/* ── Helpers ─────────────────────────────────── */
const esc = s => s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
const lineColor = i => LINE_COLORS[i % LINE_COLORS.length];

/* ── Active line tracker ─────────────────────── */
function getActiveLine() {
  return textarea.value.substring(0, textarea.selectionStart).split('\n').length - 1;
}

/* ── Core render ─────────────────────────────── */
function render() {
  const lines = textarea.value.split('\n');
  const active = getActiveLine();

  /* highlight layer */
  let hlHtml = '';
  lines.forEach((line, i) => {
    const cls   = i === active ? 'se-code-line active-line' : 'se-code-line';
    const color = lineColor(i);
    hlHtml += `<span class="${cls}" style="color:${color}">${esc(line) || ' '}</span>`;
  });
  highlightLayer.innerHTML = hlHtml;

  /* line numbers */
  let numHtml = '';
  for (let i = 0; i < lines.length; i++) {
    numHtml += `<span class="se-lnum${i === active ? ' active' : ''}">${i + 1}</span>`;
  }
  lineNumsEl.innerHTML = numHtml;

  /* status / meta */
  const lc = lines.length;
  const cc = textarea.value.length;
  statusLines.textContent = `${lc} line${lc !== 1 ? 's' : ''}`;

  const mlSpan = metaLines.querySelector('span');
  const mcSpan = metaChars.querySelector('span');
  if (mlSpan) mlSpan.textContent = lc;
  if (mcSpan) mcSpan.textContent = cc;
}

/* ── Cursor status ───────────────────────────── */
function updateCursor() {
  const val    = textarea.value;
  const pos    = textarea.selectionStart;
  const before = val.substring(0, pos);
  const ln     = before.split('\n').length;
  const col    = pos - before.lastIndexOf('\n');
  const info   = `Ln ${ln}, Col ${col}`;
  statusCursor.textContent = info;
  cursorInfo.textContent   = info;
}

/* ── Sync scroll ─────────────────────────────── */
function syncScroll() {
  highlightLayer.style.transform = `translateY(-${textarea.scrollTop}px)`;
  lineNumsEl.style.transform     = `translateY(-${textarea.scrollTop}px)`;
}

/* ── Tab key → 2 spaces ─────────────────────── */
textarea.addEventListener('keydown', e => {
  if (e.key !== 'Tab') return;
  e.preventDefault();
  const s = textarea.selectionStart;
  textarea.value = textarea.value.substring(0, s) + '  ' + textarea.value.substring(textarea.selectionEnd);
  textarea.selectionStart = textarea.selectionEnd = s + 2;
  render();
  updateCursor();
});

/* ── Input / Cursor events ───────────────────── */
textarea.addEventListener('input',   () => { render(); updateCursor(); });
textarea.addEventListener('keyup',   () => { render(); updateCursor(); });
textarea.addEventListener('mouseup', () => { render(); updateCursor(); });
textarea.addEventListener('scroll',  syncScroll);

/* ── Title sync ──────────────────────────────── */
titleInput.addEventListener('input', () => {
  hiddenTitle.value = titleInput.value;
});

/* ── Language switcher ───────────────────────── */
function setLang(lang) {
  langItems.forEach(btn => {
    btn.classList.toggle('active', btn.dataset.lang === lang);
  });
  hiddenLang.value          = lang;
  stripLang.textContent     = lang;
  statusLang.textContent    = lang;
}

langItems.forEach(btn => {
  btn.addEventListener('click', () => setLang(btn.dataset.lang));
});

/* ── Copy button ─────────────────────────────── */
copyBtn.addEventListener('click', () => {
  const code = textarea.value;
  if (!code.trim()) return;

  navigator.clipboard.writeText(code).then(() => {
    copyBtn.classList.add('copied');
    const icon = copyBtn.querySelector('i');
    const span = copyBtn.querySelector('span');
    const origIcon = icon.className;
    const origText = span ? span.textContent : '';

    icon.className = 'fas fa-check';
    if (span) span.textContent = 'کپی شد';

    setTimeout(() => {
      copyBtn.classList.remove('copied');
      icon.className = origIcon;
      if (span) span.textContent = origText;
    }, 1800);
  }).catch(() => {
    /* fallback for older browsers */
    textarea.select();
    document.execCommand('copy');
  });
});

/* ── Ctrl+S → save ───────────────────────────── */
document.addEventListener('keydown', e => {
  if ((e.ctrlKey || e.metaKey) && e.key === 's') {
    e.preventDefault();
    document.getElementById('snippetForm').submit();
  }
});

/* ── Init ────────────────────────────────────── */
render();
updateCursor();