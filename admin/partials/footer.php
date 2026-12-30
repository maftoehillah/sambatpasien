</main>
<footer class="border-top bg-white py-3 text-center text-secondary small">
  SambatPasien &copy; <?php echo date('Y'); ?> - Layanan Pengaduan Pasien Puskesmas
</footer>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.5.1/dist/js/tabler.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
<script>document.querySelectorAll('table').forEach(function (table) { const dt = new DataTable(table, { order: [], language: { search: 'Cari:', lengthMenu: 'Tampilkan _MENU_', info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_',  infoEmpty: 'Menampilkan 0 data', infoFiltered: '(disaring dari _MAX_ data)', zeroRecords: 'Tidak ada laporan yang sesuai.', emptyTable: table.dataset.empty || 'Tidak ada laporan yang menunggu tanggapan.', paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' } } }); if (dt.page.info().recordsTotal <= 10) dt.table().container().classList.add('ui-ringkas'); });</script>
<script>
  document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = document.getElementById(button.getAttribute('data-password-toggle'));
      var icon = button.querySelector('i');
      if (!input) return;
      input.type = input.type === 'password' ? 'text' : 'password';
      if (icon) icon.className = input.type === 'password' ? 'ti ti-eye' : 'ti ti-eye-off';
    });
  });
</script>
</body>
</html>
