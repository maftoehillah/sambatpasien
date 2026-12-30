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
    const sempit = matchMedia('(max-width:767.98px)'), pasien = !!t.closest('.public-list-card');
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
  nav.className = 'nav nav-tabs card-header-tabs flex-wrap';
  const isi = api.column(col).data().toArray().map(String);
  ['Semua', 'Menunggu', 'Sedang ditangani', 'Selesai'].forEach(function (label, i) {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'nav-link text-nowrap' + (i ? '' : ' active');
    b.textContent = label;
    const n = document.createElement('span');
    n.className = 'badge bg-secondary-lt ms-2';
    n.textContent = i ? isi.filter((h) => h.includes('>' + label + '<')).length : isi.length;
    b.append(n);
    b.addEventListener('click', function () {
      nav.querySelectorAll('.nav-link').forEach((x) => x.classList.toggle('active', x === b));
      api.column(col).search(i ? label : '').draw();
    });
    nav.append(b);
  });
  const badan = table.closest('.card-body');
  if (!badan) return (table.closest('.table-responsive') || table).before(nav);
  const kepala = document.createElement('div');
  kepala.className = 'card-header d-block';
  kepala.append(nav);
  badan.before(kepala);
});

// Modal konfirmasi hapus: ambil form (beserta token CSRF) dari halaman hapus-*.php
document.addEventListener('click', async function (e) {
  const link = e.target.closest('a[href^="hapus-"]');
  if (!link || e.ctrlKey || e.metaKey || !window.HTMLDialogElement) return;
  e.preventDefault();
  try {
    const res = await fetch(link.href);
    const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
    const form = doc.querySelector('form[action^="del-"]');
    if (!form) throw new Error('form tidak ada');
    const info = form.closest('.card-body').querySelector('.alert span, h3');
    const dialog = document.createElement('dialog');
    dialog.className = 'ui-modal card';
    dialog.innerHTML = '<div class="card-status-top bg-danger"></div><div class="card-body text-center"><i class="ti ti-alert-triangle text-danger fs-1"></i><p class="mt-2 mb-4"></p><div class="d-flex justify-content-center gap-2"><button type="button" class="btn">Batal</button></div></div>';
    dialog.querySelector('p').textContent = info ? info.textContent.trim() : 'Hapus data ini?';
    form.setAttribute('action', new URL(form.getAttribute('action'), res.url).href);
    const actions = dialog.querySelector('.d-flex');
    actions.append(document.adoptNode(form));
    actions.querySelector('button').addEventListener('click', () => dialog.close());
    dialog.addEventListener('close', () => dialog.remove());
    document.body.append(dialog);
    dialog.showModal();
  } catch (err) {
    location.href = link.href;
  }
});

// Pesan sukses tampil sebagai toast
document.querySelectorAll('.alert-success').forEach(function (alert) {
  const toast = document.createElement('div');
  toast.className = 'toast show ui-toast';
  toast.setAttribute('role', 'status');
  toast.innerHTML = '<div class="toast-body d-flex gap-2"><i class="ti ti-circle-check text-success fs-2"></i><div></div></div>';
  toast.querySelector('.toast-body div').textContent = alert.textContent.trim();
  alert.replaceWith(toast);
  setTimeout(() => toast.remove(), 5000);
});

// Ikon pada pilihan kategori
const ikonKategori = { Pelayanan: 'heart-handshake', Antrean: 'users', Obat: 'pill', Kebersihan: 'sparkles', Fasilitas: 'building-hospital', Petugas: 'user-shield' };
document.querySelectorAll('input[name=kategori] + .form-selectgroup-label').forEach(function (label) {
  const icon = document.createElement('i');
  icon.className = 'ti ti-' + (ikonKategori[label.textContent.trim()] || 'tag') + ' me-1';
  label.prepend(icon);
});

// Breadcrumb di halaman detail, ubah, dan balas
(function () {
  const m = location.pathname.match(/(detail|ubah|balas)-(pengaduan|masyarakat|petugas)\.php$/);
  const pre = document.querySelector('.page-pretitle');
  if (!m || !pre) return;
  const nav = document.createElement('ol');
  nav.className = 'breadcrumb mb-1';
  nav.innerHTML = '<li class="breadcrumb-item"><a href="daftar-' + m[2] + '.php">Daftar ' + m[2] + '</a></li><li class="breadcrumb-item active">' + m[1][0].toUpperCase() + m[1].slice(1) + '</li>';
  pre.replaceWith(nav);
})();

// Penanda prioritas tinggi di tabel admin
document.querySelectorAll('table tbody tr').forEach(function (tr) {
  if ([...tr.cells].some((td) => td.textContent.trim() === 'Tinggi')) tr.classList.add('prio-tinggi');
});

// Tombol mode gelap di navbar
(function () {
  const bar = document.querySelector('header.navbar > div');
  if (!bar) return;
  const root = document.documentElement, b = document.createElement('button');
  b.type = 'button';
  b.className = 'btn btn-ghost-secondary btn-icon align-self-center';
  b.setAttribute('aria-label', 'Ganti mode terang atau gelap');
  const draw = () => { b.innerHTML = '<i class="ti ti-' + (root.getAttribute('data-bs-theme') === 'dark' ? 'sun' : 'moon') + '"></i>'; };
  b.addEventListener('click', function () {
    const gelap = root.getAttribute('data-bs-theme') !== 'dark';
    root.setAttribute('data-bs-theme', gelap ? 'dark' : 'light');
    try { localStorage.setItem('tema', gelap ? 'gelap' : 'terang'); } catch (e) {}
    draw();
  });
  draw();
  const menu = bar.querySelector('.public-menu'), akun = bar.querySelector('.ms-auto.dropdown');
  if (menu) menu.append(b);
  else if (akun) { akun.before(b); b.classList.add('ms-auto', 'me-2'); akun.classList.remove('ms-auto'); }
})();
