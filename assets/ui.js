(function () {
  const all = (s) => document.querySelectorAll(s);
  // Kalender dan dropdown seragam, bukan bawaan browser
  if (window.flatpickr) all('input[type=date]').forEach((i) => flatpickr(i, { locale: 'id', altInput: true, altFormat: 'j F Y', dateFormat: 'Y-m-d', maxDate: i.max || null, disableMobile: true }));
  if (window.TomSelect) all('select.form-select, .dt-length select').forEach((s) => new TomSelect(s, { controlInput: null, allowEmptyOption: true }));
  all('input[type=file]').forEach((input) => {
    const box = document.createElement('div'), text = document.createElement('span');
    const hint = 'Klik atau seret foto ke sini';
    box.className = 'ui-file';
    text.textContent = hint;
    input.before(box);
    box.append(text, input);
    input.addEventListener('change', () => { text.textContent = input.files[0] ? input.files[0].name : hint; });
  });
  // Pesan validasi berbahasa Indonesia, bukan balon bawaan browser
  const host = (el) => el.closest('.input-group') || el;
  const clear = (el) => {
    el.classList.remove('is-invalid');
    const next = host(el).nextElementSibling;
    if (next && next.classList.contains('ui-error')) next.remove();
  };
  document.addEventListener('invalid', (e) => {
    e.preventDefault();
    const el = e.target, v = el.validity, msg = document.createElement('div');
    clear(el);
    el.classList.add('is-invalid');
    msg.className = 'ui-error';
    msg.textContent = v.valueMissing ? 'Wajib diisi.' : v.typeMismatch ? 'Format email belum benar.' : v.tooShort ? 'Minimal ' + el.minLength + ' karakter.' : 'Isian belum sesuai.';
    host(el).after(msg);
    if (el.form.querySelector(':invalid') === el) el.focus();
  }, true);
  document.addEventListener('input', (e) => clear(e.target));
  // Spinner saat mengirim. Tombol tidak di-disable agar nilainya tetap terkirim
  document.addEventListener('submit', (e) => {
    if (e.target.dataset.sent) return e.preventDefault();
    e.target.dataset.sent = '1';
    if (e.submitter) e.submitter.classList.add('btn-loading');
  });
  window.addEventListener('pageshow', () => {
    all('form[data-sent]').forEach((f) => delete f.dataset.sent);
    all('.btn-loading').forEach((b) => b.classList.remove('btn-loading'));
  });
  // Label kolom untuk tampilan kartu di ponsel
  all('table.table-app').forEach((t) => {
    const heads = [...t.querySelectorAll('thead th')].map((th) => th.textContent.trim());
    const label = () => [...t.tBodies[0].rows].forEach((r) => [...r.cells].forEach((c, i) => {
      if (!c.classList.contains('dt-empty')) c.dataset.label = heads[i] || '';
    }));
    label();
    t.classList.add('ui-cards');
    new MutationObserver(label).observe(t.tBodies[0], { childList: true });
  });
})();
