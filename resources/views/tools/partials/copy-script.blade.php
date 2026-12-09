<script>
function azCopyText(text, btn) {
  if (!text) return;
  const done = () => {
    if (!btn) return;
    if (btn.dataset.originalHtml === undefined) {
      btn.dataset.originalHtml = btn.innerHTML;
    }
    const original = btn.dataset.originalHtml;
    btn.textContent = 'Tersalin!';
    setTimeout(() => { btn.innerHTML = original; }, 1500);
  };
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(text).then(done).catch(() => azCopyFallback(text, done));
  } else {
    azCopyFallback(text, done);
  }
}
function azCopyFallback(text, done) {
  const ta = document.createElement('textarea');
  ta.value = text;
  ta.style.position = 'fixed';
  ta.style.opacity = '0';
  document.body.appendChild(ta);
  ta.select();
  try { document.execCommand('copy'); done(); } catch (e) {}
  document.body.removeChild(ta);
}
</script>
