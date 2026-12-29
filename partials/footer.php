</main>
<footer class="border-top bg-white py-3">
  <div class="container-xl text-center text-secondary small">
    SambatPasien &copy; <?php echo date('Y'); ?> - Layanan Pengaduan Pasien Puskesmas
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.5.1/dist/js/tabler.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
<script>document.querySelectorAll('table').forEach(function (table) { const dt = new DataTable(table, { language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_',  infoEmpty: 'Menampilkan 0 data', emptyTable: '<div class="empty"><div class="empty-icon"><i class="ti ti-clipboard-off"></i></div><p class="empty-title">Belum ada laporan</p></div>', infoFiltered: '(disaring dari _MAX_ data)', zeroRecords: 'Belum ada laporan yang sesuai.', emptyTable: 'Belum ada laporan untuk ditampilkan.', paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' } } }); if (dt.page.info().recordsTotal <= 10) dt.table().container().classList.add('ui-ringkas'); });</script>
<script>
  document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = document.getElementById(button.getAttribute('data-password-toggle'));
      var icon = button.querySelector('i');
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      if (icon) icon.className = input.type === 'password' ? 'ti ti-eye' : 'ti ti-eye-off';
      button.setAttribute('aria-label', input.type === 'password' ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
    });
  });
</script>
<script>
  document.querySelectorAll('[data-copy-ticket]').forEach(function (button) {
    button.addEventListener('click', function () {
      var value = button.getAttribute('data-copy-ticket');
      if (!navigator.clipboard) return;
      navigator.clipboard.writeText(value).then(function () {
        var toast = document.createElement('div');
        toast.className = 'alert alert-success toast-copy shadow-sm';
        toast.innerHTML = '<i class="ti ti-check me-2"></i>Nomor tiket berhasil disalin.';
        document.body.appendChild(toast);
        setTimeout(function () { toast.remove(); }, 2200);
      });
    });
  });
</script>
</body>
</html>
