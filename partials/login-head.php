<?php
$base_path = isset($base_path) ? $base_path : '';
$page_title = isset($page_title) ? $page_title : 'Login';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="<?php echo $base_path; ?>img/logo/logo.png">
  <title><?php echo $page_title; ?> - SambatPasien</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.5.1/dist/css/tabler.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.34.1/dist/tabler-icons.min.css">
  <style>
    :root { --tblr-primary: #0f766e; --tblr-primary-rgb: 15, 118, 110; }
    body { background: radial-gradient(circle at 12% 8%, rgba(20,184,166,.15), transparent 28rem), linear-gradient(135deg, #eef8f7, #f7fafc 55%, #eaf2f6); color: #243b53; }
    .login-page { min-height: 100vh; display: flex; align-items: center; }
    .login-brand { color: #0f766e; font-size: 1.5rem; font-weight: 700; }
    .login-page .card { border: 1px solid #d9e2ec; border-radius: 1rem; box-shadow: 0 1.25rem 3rem rgba(16, 42, 67, .11); }
    .login-page .card-body { padding: clamp(1.25rem, 4vw, 2rem); }
    .login-brand { display: inline-flex; align-items: center; justify-content: flex-start !important; gap: .15rem; line-height: 1.25; }
    .login-brand .ti,
    .login-brand .ti.me-2 { display: inline-flex; width: 1.25rem; justify-content: center; align-items: center; flex: 0 0 1.25rem; line-height: 1; margin-right: 0 !important; }
    .btn { font-weight: 700; border-radius: .5rem; }
    .login-page .form-label { color: #334e68; font-weight: 700; }
    .login-page .form-control { min-height: 2.75rem; border-color: #bcccdc; }
    .login-page .card::before { content: ""; display: block; height: .3rem; background: linear-gradient(90deg, #0f766e, #2dd4bf); }
    .login-page .login-brand { letter-spacing: -.02em; }
    .login-shell { width: min(1100px, 100%); }
    .login-intro { min-height: 560px; padding: 3rem; border-radius: 1rem 0 0 1rem; color: #fff; background: radial-gradient(circle at 85% 15%, rgba(94,234,212,.3), transparent 16rem), linear-gradient(145deg, #0f766e, #134e4a); position: relative; overflow: hidden; }
    .login-intro::after { content: ""; position: absolute; width: 20rem; height: 20rem; right: -8rem; bottom: -9rem; border: 2rem solid rgba(255,255,255,.08); border-radius: 50%; }
    .login-intro h2 { max-width: 20rem; font-size: 2.35rem; line-height: 1.08; letter-spacing: -.05em; }
    .login-intro p { max-width: 25rem; color: rgba(255,255,255,.78); line-height: 1.7; }
    .login-benefits { position: relative; z-index: 1; margin-top: 4rem; padding: 0; list-style: none; }
    .login-benefits li { display: flex; gap: .75rem; align-items: flex-start; margin-top: 1.1rem; color: rgba(255,255,255,.9); }
    .login-benefits .ti { color: #99f6e4; font-size: 1.25rem; }
    .login-form-panel { min-height: 560px; display: flex; align-items: center; background: #fff; border-radius: 0 1rem 1rem 0; }
    @media (max-width: 767.98px) {
      .login-intro { min-height: auto; padding: 2rem 1.5rem; border-radius: 1rem 1rem 0 0; }
      .login-intro h2 { font-size: 1.8rem; }
      .login-benefits { margin-top: 1.5rem; }
      .login-form-panel { min-height: auto; border-radius: 0 0 1rem 1rem; }
    }
    .form-control:focus, .btn:focus-visible, a:focus-visible { outline: 3px solid rgba(15, 118, 110, .3); outline-offset: 2px; }
  </style>
  <?php include __DIR__ . '/ui.php'; ?>
</head>
<body>
