<?php
$base_path = isset($base_path) ? $base_path : '';
$page_title = isset($page_title) ? $page_title : 'SambatPasien';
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
    :root { --tblr-primary: #0f766e; --tblr-primary-rgb: 15, 118, 110; --app-ink: #172b4d; --app-muted: #52606d; --app-line: #d8dee8; --app-surface: #ffffff; }
    html, body { min-height: 100%; }
    body { background: #f4f6f9; color: #293241; display: flex; flex-direction: column; font-family: "Nunito", "Segoe UI", Arial, sans-serif; font-size: 1rem; line-height: 1.55; }
    main.container-xl { width: 100%; flex: 1 0 auto; }
    .card { overflow: hidden; }
    .table-responsive { overflow-x: auto; }
    main.container-xl > .d-flex:first-child { min-height: 3.25rem; }
    h1 { color: #172b4d; font-size: clamp(1.75rem, 3vw, 2.35rem); font-weight: 800; letter-spacing: -.035em; }
    .text-secondary { color: #52606d !important; }
    .card { border-color: #d8dee8; border-radius: .6rem; box-shadow: 0 3px 10px rgba(31, 45, 61, .08); }
    .card-body { padding: 1.5rem; }
    .card-title { font-size: 1.1rem; font-weight: 800; color: #172b4d; }
    .btn { font-size: .98rem; font-weight: 700; padding: .65rem 1rem; }
    .btn-list { gap: .5rem; }
    .evidence-thumb { max-width: 180px; max-height: 140px; object-fit: cover; border-radius: .5rem; border: 1px solid #cbd5e1; }
    .table-responsive { border: 1px solid #e2e8f0; border-radius: .5rem; }
    .table { margin-bottom: 0; width: 100% !important; }
    .table > :not(caption) > * > * { padding: .9rem .75rem; }
    .table thead th { background: #f0f3f7; color: #344563; font-size: .82rem; font-weight: 800; letter-spacing: .03em; text-transform: uppercase; white-space: nowrap; }
    .table tbody td { color: #334155; }
    .table-app tbody tr { transition: background-color .15s ease; }
    .table-app tbody tr:hover { background: #f8fafc; }
    .table-app td:first-child, .table-app th:first-child { text-align: center !important; width: 4rem; }
    .table-app td:last-child, .table-app th:last-child { white-space: nowrap; }
    .table-app td .btn-list { flex-wrap: nowrap; }
    .table-app td a:not(.btn) { color: #0f766e; font-weight: 600; text-decoration: none; }
    .table-app td a:not(.btn):hover { text-decoration: underline; }
    .table-pengaduan th:nth-child(2), .table-pengaduan td:nth-child(2) { min-width: 14rem; }
    .table-pengaduan th:nth-child(3), .table-pengaduan td:nth-child(3) { white-space: nowrap; }
    .dataTable-top, .dt-layout-row:first-child { margin-bottom: 1rem; }
    .dataTable-bottom, .dt-layout-row:last-child { margin-top: 1rem; }
    .dataTable-input, .dt-search input, .dt-length select { border: 1px solid #cbd5e1; border-radius: .375rem; min-height: 2.25rem; padding: .375rem .625rem; }
    .dt-search, .dt-length { color: #64748b; font-size: .875rem; }
    .dataTable-pagination a, .dt-paging-button { border-radius: .375rem !important; }
    footer { font-size: .8125rem; }
    @media (max-width: 575.98px) {
      main.container-xl { padding-top: 1rem !important; }
      main.container-xl > .d-flex:first-child { align-items: flex-start !important; flex-direction: column; }
      main.container-xl > .d-flex:first-child .btn,
      main.container-xl > .d-flex:first-child > a { width: 100%; }
      .table { min-width: 42rem; }
      .table-pengaduan { min-width: 48rem; }
      .table-card-mobile .table-responsive { border: 0; overflow: visible; }
      .table-card-mobile .table { min-width: 0; }
      .table-card-mobile .table thead { display: none; }
      .table-card-mobile .table tbody,
      .table-card-mobile .table tr,
      .table-card-mobile .table td { display: block; width: 100%; }
      .table-card-mobile .table tr { border: 1px solid #d9e2ec; border-radius: .75rem; margin-bottom: .75rem; padding: .7rem; background: #fff; }
      .table-card-mobile .table td { border: 0; padding: .28rem .4rem; white-space: normal !important; }
      .table-card-mobile .table td:first-child { display: none !important; }
        .table-card-mobile .table td[data-label] { display: flex; align-items: flex-start; gap: .75rem; }
        .table-card-mobile .table td[data-label]::before { content: attr(data-label); flex: 0 0 6.25rem; color: #64748b; font-size: .72rem; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
        .table-card-mobile .table td[data-label="Judul laporan"] a { min-width: 0; overflow-wrap: anywhere; }
        .table-card-mobile .table td[data-label="Aksi"] .dropdown { margin-top: -.2rem; }
        .page-actions { width: auto; }
        .dt-layout-row { row-gap: .75rem; }
      .dt-search, .dt-length { width: 100%; }
      .dt-search input { width: min(100%, 16rem); }
      .page-actions { width: 100%; }
      .page-actions .btn { flex: 1 1 auto; }
    }
    .navbar-brand { color: #0f766e; font-weight: 900; font-size: 1.2rem; }
    .navbar.navbar-expand-md { min-height: 4.25rem; box-shadow: 0 2px 8px rgba(31,45,61,.06); }
    .navbar-nav .nav-link { font-size: .98rem; font-weight: 700; padding: .7rem .8rem; }
    .navbar-brand:hover { color: #115e59; }
    .navbar-brand { display: inline-flex; align-items: center; justify-content: flex-start !important; gap: .15rem; line-height: 1.25; }
    .navbar-brand .ti,
    .navbar-brand .ti.me-2 { display: inline-flex; width: 1.2rem; justify-content: center; align-items: center; flex: 0 0 1.2rem; line-height: 1; margin-right: 0 !important; }
    .dashboard-card { border-top: 0; position: relative; overflow: hidden; }
    .dashboard-card::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 4px; background: #0f766e; }
    .dashboard-card .h1 { color: var(--app-ink); font-size: 2.5rem; font-weight: 800; letter-spacing: -.04em; }
    .dashboard-card .small { color: #0f766e; font-weight: 700; text-decoration: none; }
    .dashboard-card .small:hover { text-decoration: underline; }
    .page-kicker { color: #0f766e; font-size: .8rem; font-weight: 900; letter-spacing: .1em; text-transform: uppercase; }
    .page-heading { color: var(--app-ink); font-size: clamp(1.5rem, 2.5vw, 2rem); letter-spacing: -.035em; }
    .welcome-panel { background: linear-gradient(115deg, #0f766e, #115e59); border: 0; color: #fff; box-shadow: 0 10px 24px rgba(15, 118, 110, .16); }
    .welcome-panel .text-secondary { color: rgba(255,255,255,.76) !important; }
    .empty-state { border: 1px dashed #b8c7d9; background: #fbfdff; border-radius: .75rem; padding: 2.5rem 1.25rem; text-align: center; }
    .section-title { color: var(--app-ink); font-size: 1.15rem; font-weight: 900; letter-spacing: -.01em; }
    .status-dot { display: inline-block; width: .5rem; height: .5rem; border-radius: 50%; margin-right: .35rem; vertical-align: .08em; }
    .status-dot.waiting { background: #e03131; }
    .status-dot.progress { background: #f59f00; }
    .status-dot.done { background: #2f9e44; }
    .action-card { border: 1px solid #cce8e5; background: linear-gradient(135deg, #f0fdfa, #fff); }
    .action-card .ti { color: #0f766e; }
    .row:not(.row-cards) > [class*="col-"] { align-self: flex-start; }
    .dashboard-tools { align-items: stretch; }
    .dashboard-tools > [class*="col-"] { display: flex; align-self: stretch; }
    .dashboard-tools > [class*="col-"] > .card { width: 100%; height: auto; display: flex; flex-direction: column; }
    .dashboard-tools > [class*="col-"] > .card > .card-body { flex: 1 1 auto; }
    .action-card { min-height: 0; overflow: hidden; }
    .login-page { min-height: 100vh; display: flex; align-items: center; }
    .login-brand { color: #0f766e; font-size: 1.5rem; font-weight: 700; }
    .form-control:focus, .form-select:focus, .btn:focus-visible, a:focus-visible { outline: 3px solid rgba(15, 118, 110, .3); outline-offset: 2px; }
    .icon-stat { color: #0f766e; font-size: 2rem; }
    .public-menu .nav-link.active { color: #0f766e; background: #e6f7f1; border-radius: .5rem; }
    .user-greeting { color: #52606d; border-left: 1px solid #d8dee8; margin-left: .35rem; padding-left: 1rem !important; }
    .next-steps .card-header { background: #f7faf9; border-bottom-color: #d8e9e2; padding: 1rem 1.5rem; }
    .public-list-card .card-header { background: #f7faf9; border-bottom-color: #d8e9e2; padding: 1rem 1.5rem; }
    .shortcut-card { display: flex; align-items: center; gap: .8rem; min-height: 4rem; padding: .8rem; border: 1px solid transparent; border-radius: .55rem; }
    .shortcut-card:hover { background: #f0faf6; border-color: #b7e4d2; }
    .public-dashboard-list .public-report-item { display: flex; justify-content: space-between; align-items: center; gap: 1rem; padding: .85rem 0; border-bottom: 1px solid #e5eaf0; color: var(--app-ink); text-decoration: none; }
    .public-dashboard-list .public-report-item:last-child { border-bottom: 0; }
    .public-dashboard-list .public-report-item:hover { color: #0f766e; }
    .public-report-item > div { min-width: 0; display: flex; flex-direction: column; gap: .15rem; }
    .public-report-item strong { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .public-report-item code { color: #64748b; font-size: .75rem; font-weight: 800; }
    .ticket-copy { display: inline-flex; align-items: center; gap: .35rem; border: 1px solid #b7e4d2; border-radius: .4rem; background: #f0fdfa; color: #0f766e; padding: .35rem .55rem; font-weight: 800; cursor: pointer; }
    .ticket-copy:hover { background: #dff7ee; }
    .status-track { display: flex; align-items: flex-start; gap: .4rem; margin: .25rem 0 1.5rem; }
    .status-track-step { flex: 1; position: relative; text-align: center; color: #94a3b8; font-size: .78rem; font-weight: 800; }
    .status-track-step::before { content: ""; display: block; width: 1rem; height: 1rem; margin: 0 auto .45rem; border: 3px solid #cbd5e1; border-radius: 50%; background: #fff; position: relative; z-index: 1; }
    .status-track-step:not(:last-child)::after { content: ""; height: 2px; background: #cbd5e1; position: absolute; top: .45rem; left: 50%; width: 100%; }
    .status-track-step.done, .status-track-step.current { color: #0f766e; }
    .status-track-step.done::before, .status-track-step.current::before { border-color: #0f766e; background: #0f766e; }
    .status-track-step.done:not(:last-child)::after { background: #0f766e; }
    .toast-copy { position: fixed; right: 1rem; bottom: 1rem; z-index: 1080; }
    .form-label { color: #293241; font-size: 1rem; font-weight: 800; }
    .form-control, .form-select { min-height: 2.75rem; border-color: #b9c3d0; font-size: 1rem; }
    textarea.form-control { min-height: 8rem; }
    .account-card { max-width: 52rem; }
    .account-card .card-header { background: #f7faf9; border-bottom-color: #d8e9e2; }
    .account-card .form-control:disabled { background: #f8fafc; color: #64748b; }
    .form-control-plaintext { color: #52606d; font-weight: 700; }
    .page-actions .btn { white-space: nowrap; }
    dl.row dt { color: #52606d; font-weight: 800; }
    dl.row dd { color: #293241; }
    @media (max-width: 575.98px) {
      .page-actions .btn { flex: 1 1 auto; }
      .account-card .card-body { padding: 1rem; }
      dl.row dt, dl.row dd { margin-bottom: .5rem; }
    }
  </style>
  <?php include __DIR__ . '/ui.php'; ?>
</head>
<body>
