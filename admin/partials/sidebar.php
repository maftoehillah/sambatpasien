<div class="d-flex min-vh-100">
  <aside class="admin-sidebar navbar navbar-vertical navbar-expand-lg d-none d-lg-flex">
    <div class="container-fluid flex-column align-items-stretch">
      <a class="navbar-brand admin-brand mb-4 px-3" href="<?php echo $base_path; ?>admin/<?php echo $_SESSION['level'] == 'Admin' ? 'index-admin.php' : 'index-petugas.php'; ?>" aria-label="SambatPasien, dashboard <?php echo strtolower(e($_SESSION['level'] ?? '')); ?>">
        <i class="ti ti-heart-handshake me-2"></i>SambatPasien
      </a>
      <div class="navbar-nav flex-column w-100">
        <?php include __DIR__ . '/../../admin/menu.php'; ?>
      </div>
    </div>
  </aside>
  <div class="offcanvas offcanvas-start admin-sidebar" tabindex="-1" id="admin-menu" aria-labelledby="admin-menu-title">
    <div class="offcanvas-header">
      <h2 class="offcanvas-title admin-brand" id="admin-menu-title"><i class="ti ti-heart-handshake me-2"></i>SambatPasien</h2>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
    </div>
    <div class="offcanvas-body">
      <nav class="navbar-nav flex-column w-100"><?php include __DIR__ . '/../../admin/menu.php'; ?></nav>
    </div>
  </div>
  <div class="flex-fill">
