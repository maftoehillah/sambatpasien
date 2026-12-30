(function () {
  const all = (s) => document.querySelectorAll(s);
  // Kalender dan dropdown seragam, bukan bawaan browser
  if (window.flatpickr) all('input[type=date]').forEach((i) => flatpickr(i, { locale: 'id', altInput: true, altFormat: 'j F Y', dateFormat: 'Y-m-d', maxDate: i.max || null, disableMobile: true, monthSelectorType: 'static' }));
  if (window.TomSelect) all('select.form-select, .dt-length select').forEach((s) => new TomSelect(s, { controlInput: null, allowEmptyOption: true }));
  // Tombol lihat kata sandi untuk kolom yang belum punya
  all('input[type=password]').forEach((i) => {
    if (i.closest('.input-group')) return;
    const g = document.createElement('div'), b = document.createElement('button');
    g.className = 'input-group input-group-flat';
    b.type = 'button'; b.className = 'btn'; b.setAttribute('aria-label', 'Tampilkan kata sandi'); b.innerHTML = '<i class="ti ti-eye"></i>';
    b.addEventListener('click', () => { i.type = i.type === 'password' ? 'text' : 'password'; });
    i.before(g); g.append(i, b);
  });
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
    // Daftar pasien cukup ramping: tetap tabel mulai 768px
    const sempit = matchMedia('(max-width:767.98px)'), pasien = t.id === 'tabel-pengaduan';
    const mode = () => t.classList.toggle('ui-cards', !pasien || sempit.matches);
    sempit.addEventListener('change', mode);
    mode();
    new MutationObserver(label).observe(t.tBodies[0], { childList: true });
  });
})();

(function(){function p(){document.querySelectorAll('.badge').forEach(function(b){var t=b.textContent.trim().toLowerCase();if(t==='menunggu')b.classList.add('st-wait');if(t==='sedang ditangani')b.classList.add('st-work');});}
function go(){p();new MutationObserver(p).observe(document.body,{childList:true,subtree:true});}
document.readyState==='loading'?document.addEventListener('DOMContentLoaded',go):go();})();

// Filter status (segmented control) di atas tabel pengaduan
document.querySelectorAll('table').forEach(function (table) {
  if (!window.DataTable || !DataTable.isDataTable(table)) return;
  const api = new DataTable.Api(table);
  const col = api.columns().header().toArray().findIndex((th) => th.textContent.trim() === 'Status');
  if (col < 0) return;
  const nav = document.createElement('div');
  nav.className = 'btn-group mb-3 flex-wrap';
  ['Semua', 'Menunggu', 'Sedang ditangani', 'Selesai'].forEach(function (label, i) {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'btn btn-outline-primary' + (i ? '' : ' active');
    b.textContent = label;
    b.addEventListener('click', function () {
      nav.querySelectorAll('.btn').forEach((x) => x.classList.toggle('active', x === b));
      api.column(col).search(i ? label : '').draw();
    });
    nav.append(b);
  });
  (table.closest('.table-responsive') || table).before(nav);
});
