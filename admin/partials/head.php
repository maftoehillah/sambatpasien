<?php
$base_path = isset($base_path) ? $base_path : '../';
$page_title = isset($page_title) ? $page_title : 'Dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0f766e">
  <link rel="icon" href="<?php echo $base_path; ?>img/logo/logo.png">
  <title><?php echo $page_title; ?> - SambatPasien</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.5.1/dist/css/tabler.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.34.1/dist/tabler-icons.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
  <style>@font-face { font-family: "Nunito"; src: url("<?php echo $base_path; ?>font/Nunito-Regular.ttf") format("truetype"); font-display: swap; }</style>
  <style>
    :root { --tblr-primary: #0f766e; --tblr-primary-rgb: 15, 118, 110; --app-ink: #172b4d; --app-line: #d8dee8; }
    html, body { min-height: 100%; }
    body { background: #f4f6f9; color: #293241; font-family: "Nunito", "Segoe UI", Arial, sans-serif; font-size: 1rem; line-height: 1.55; }
    .d-flex.min-vh-100 > .flex-fill { min-width: 0; display: flex; flex-direction: column; min-height: 100vh; }
    .d-flex.min-vh-100 > .flex-fill > main { flex: 1 0 auto; }
    .d-flex.min-vh-100 > .flex-fill > footer { flex: 0 0 auto; }
    .admin-sidebar { background: #0f766e; color: #e7fff5; min-height: 100vh; }
    .d-flex > aside.admin-sidebar { position: relative; inset: auto; width: 17.5rem; min-width: 17.5rem; flex: 0 0 17.5rem; box-shadow: 3px 0 12px rgba(31,45,61,.12); }
    .admin-sidebar .navbar-brand, .admin-sidebar .nav-link { color: #dffcf8; }
    .admin-sidebar .navbar-brand,
    .admin-sidebar .offcanvas-title,
    .navbar-brand { display: inline-flex; align-items: center; justify-content: flex-start !important; gap: .15rem; line-height: 1.25; }
    .admin-sidebar .navbar-brand { width: max-content; max-width: 100%; }
    .navbar-brand .ti,
    .admin-brand .ti,
    .navbar-brand .ti.me-2,
    .admin-brand .ti.me-2 { display: inline-flex; width: 1.2rem; justify-content: center; align-items: center; flex: 0 0 1.2rem; line-height: 1; margin-right: 0 !important; }
    .admin-sidebar .nav-link.active, .admin-sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.2); }
    .admin-sidebar .nav-link { border-radius: .45rem; margin: .25rem .7rem; padding: .85rem .9rem; font-size: 1rem; }
    .admin-sidebar .container-fluid { padding: 1.5rem .75rem; }
    .admin-sidebar .navbar-brand { min-height: 2.75rem; margin-bottom: 1.75rem !important; padding-left: .9rem; }
    .admin-brand { font-weight: 900; font-size: 1.35rem; }
    .navbar.navbar-expand-md { min-height: 4.25rem; box-shadow: 0 2px 8px rgba(31,45,61,.06); }
    main.container-fluid { width: 100%; }
    main.container-fluid > .d-flex:first-child { min-height: 3.25rem; }
    h1 { color: #172b4d; font-size: clamp(1.75rem, 3vw, 2.35rem); font-weight: 800; letter-spacing: -.035em; }
    .text-secondary { color: #52606d !important; }
    .card { border-color: #d8dee8; border-radius: .6rem; box-shadow: 0 3px 10px rgba(31, 45, 61, .08); }
    .card-body { padding: 1.5rem; }
    .card-title { font-size: 1.1rem; font-weight: 800; color: #172b4d; }
    .btn { font-size: .98rem; font-weight: 700; padding: .65rem 1rem; }
    .btn-list { gap: .5rem; }
    .table-responsive { border: 1px solid #e2e8f0; border-radius: .5rem; }
    .table { margin-bottom: 0; width: 100% !important; }
    .table > :not(caption) > * > * { padding: .9rem .75rem; }
    .table thead th { background: #f0f3f7; color: #344563; font-size: .82rem; font-weight: 800; letter-spacing: .03em; text-transform: uppercase; white-space: nowrap; }
    .table tbody td { color: #334155; }
    .table-app { table-layout: auto; }
    .table-app tbody tr { transition: background-color .15s ease; }
    .table-app tbody tr:hover { background: #f8fafc; }
    .table-app td:first-child, .table-app th:first-child { text-align: center !important; width: 4rem; }
    .table-app td:last-child, .table-app th:last-child { white-space: nowrap; }
    .table-app td .btn-list { flex-wrap: nowrap; }
    .table-app td a:not(.btn) { color: #0f766e; font-weight: 600; text-decoration: none; }
    .table-app td a:not(.btn):hover { text-decoration: underline; }
    .table-pengaduan th:nth-child(2), .table-pengaduan td:nth-child(2) { min-width: 13rem; }
    .table-pengaduan th:nth-child(3), .table-pengaduan td:nth-child(3) { white-space: nowrap; }
    .table-petugas th:nth-child(2), .table-petugas td:nth-child(2) { min-width: 10rem; }
    .table-petugas th:nth-child(3), .table-petugas td:nth-child(3) { min-width: 14rem; }
    .table-petugas th:nth-child(4), .table-petugas td:nth-child(4) { white-space: nowrap; }
    .table-pesan th:nth-child(2), .table-pesan td:nth-child(2) { min-width: 13rem; }
    .dataTable-top, .dt-layout-row:first-child { margin-bottom: 1rem; }
    .dataTable-bottom, .dt-layout-row:last-child { margin-top: 1rem; }
    .dataTable-input, .dt-search input, .dt-length select { border: 1px solid #cbd5e1; border-radius: .375rem; min-height: 2.25rem; padding: .375rem .625rem; }
    .dt-search, .dt-length { color: #64748b; font-size: .875rem; }
    .dataTable-pagination a, .dt-paging-button { border-radius: .375rem !important; }
    footer { font-size: .8125rem; }
    .dashboard-card { border-top: 0; position: relative; overflow: hidden; }
    .dashboard-card::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 4px; background: #0f766e; }
    .dashboard-card .h1 { color: var(--app-ink); font-size: 2.5rem; font-weight: 800; letter-spacing: -.04em; }
    .dashboard-card .small { color: #0f766e; font-weight: 700; text-decoration: none; }
    .dashboard-card .small:hover { text-decoration: underline; }
    .dashboard-list .list-group-item { border-color: #e5eaf0; padding: .9rem 0; }
    .dashboard-list .list-group-item:first-child { padding-top: 0; }
    .dashboard-list .list-group-item:last-child { padding-bottom: 0; border-bottom: 0; }
    .dashboard-list a { color: var(--app-ink); text-decoration: none; }
    .dashboard-list a:hover { color: #0f766e; }
    .dashboard-list .ticket { color: #64748b; font-size: .78rem; font-weight: 800; letter-spacing: .04em; }
    .priority-marker { border-left: 4px solid #f59e0b; padding-left: .75rem !important; }
    .priority-marker.high { border-left-color: #dc3545; }
    .priority-marker.low { border-left-color: #64748b; }
    .timeline { position: relative; margin-left: .5rem; padding-left: 1.75rem; }
    .timeline::before { content: ""; position: absolute; top: .4rem; bottom: .4rem; left: .35rem; width: 2px; background: #d8dee8; }
    .timeline-item { position: relative; padding-bottom: 1.25rem; }
    .timeline-item:last-child { padding-bottom: 0; }
    .timeline-item::before { content: ""; position: absolute; top: .25rem; left: -1.75rem; width: .8rem; height: .8rem; border: 3px solid #fff; border-radius: 50%; background: #0f766e; box-shadow: 0 0 0 2px #0f766e; }
    .timeline-item.pending::before { background: #fff; box-shadow: 0 0 0 2px #cbd5e1; }
    .timeline-item .timeline-title { color: var(--app-ink); font-weight: 800; }
    @media (max-width: 767.98px) { .dashboard-list .list-group-item { padding: .85rem 0; } .timeline { margin-left: .25rem; } }
    .page-kicker { color: #0f766e; font-size: .8rem; font-weight: 900; letter-spacing: .1em; text-transform: uppercase; }
    .page-heading { color: var(--app-ink); font-size: clamp(1.5rem, 2.5vw, 2rem); letter-spacing: -.035em; }
    .welcome-panel { background: linear-gradient(115deg, #0f766e, #115e59); border: 0; color: #fff; box-shadow: 0 10px 24px rgba(15, 118, 110, .16); }
    .welcome-panel .text-secondary { color: rgba(255,255,255,.76) !important; }
    .icon-stat { color: #0f766e; font-size: 2rem; }
    .form-control:focus, .btn:focus-visible, a:focus-visible { outline: 3px solid rgba(15, 118, 110, .3); outline-offset: 2px; }
    .row-cards > [class*="col-"] { display: flex; }
    .row-cards > [class*="col-"] > .card { width: 100%; }
    .table-masyarakat th,
    .table-masyarakat td { vertical-align: middle; }
    .table-masyarakat th:nth-child(1),
    .table-masyarakat td:nth-child(1) { width: 4rem; text-align: center !important; }
    .table-masyarakat th:nth-child(2),
    .table-masyarakat td:nth-child(2) { width: 13rem; text-align: left !important; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .table-masyarakat th:last-child,
    .table-masyarakat td:last-child { width: 7rem; white-space: nowrap; }
    .table-masyarakat .dt-type-numeric { text-align: left !important; }
    .section-title { color: var(--app-ink); font-size: 1.15rem; font-weight: 900; letter-spacing: -.01em; }
    .detail-card .card-header, .account-card .card-header { background: #fbfcfe; border-bottom-color: #e2e8f0; }
    .detail-list dt { color: #64748b; font-size: .82rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
    .detail-list dd { color: #172b4d; font-weight: 700; }
    .border-danger { border-color: #f0b7bd !important; }
    .admin-sidebar::after { content: ""; position: absolute; inset: auto 0 0; height: 8rem; background: linear-gradient(transparent, rgba(0,0,0,.12)); pointer-events: none; }
    .row:not(.row-cards) > [class*="col-"] { align-self: flex-start; }
    .dashboard-tools { align-items: stretch; }
    .dashboard-tools > [class*="col-"] { display: flex; align-self: stretch; }
    .dashboard-tools > [class*="col-"] > .card { width: 100%; height: auto; display: flex; flex-direction: column; }
    .dashboard-tools > [class*="col-"] > .card > .card-body { flex: 1 1 auto; }
    .action-card { min-height: 0; overflow: hidden; }
    .admin-sidebar .navbar-nav { position: relative; z-index: 1; }
    .admin-sidebar .nav-link-title { font-weight: 650; }
    .sidebar-section-label { padding: 1rem 1rem .35rem; color: rgba(231,255,245,.68); font-size: .72rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    @media (max-width: 991.98px) {
      .d-flex > aside.admin-sidebar { display: none !important; }
      .d-flex > .flex-fill { width: 100%; }
      main.container-fluid { padding: 1rem !important; }
      .card-body { padding: 1rem; }
    }
    @media (max-width: 575.98px) {
      main.container-fluid { padding: .75rem !important; }
      main.container-fluid > .d-flex:first-child { align-items: flex-start !important; flex-direction: column; }
      main.container-fluid > .d-flex:first-child .btn,
      main.container-fluid > .d-flex:first-child > a { width: 100%; }
      .table { min-width: 42rem; }
      .table-masyarakat { min-width: 48rem; }
      .table-pengaduan { min-width: 55rem; }
      .table-petugas { min-width: 56rem; }
      .table-pesan { min-width: 48rem; }
      .dt-layout-row { row-gap: .75rem; }
      .dt-search, .dt-length { width: 100%; }
      .dt-search input { width: min(100%, 16rem); }
      .detail-list dt, .detail-list dd { width: 100%; }
      .detail-list dt { margin-top: .75rem; }
      .detail-list dt:first-child { margin-top: 0; }
    }
  </style>
  <?php include __DIR__ . '/../../partials/ui.php'; ?>
</head>
<body>
