<?php
/**
 * File 16 — app/Views/layout/header.php
 * Kepala halaman, CSS terpusat, identitas sistem, dan navigasi.
 * Variabel: $pageTitle, $activeMenu, $user, $e (escape helper)
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($pageTitle ?? 'Campus Waste') ?> — Campus Waste & Circular Economy</title>
    <style>
        :root {
            --bg: #f4f6f3; --card: #ffffff; --ink: #1d2a22; --muted: #5f6f65;
            --line: #dfe5df; --brand: #2f7d4f; --brand-soft: #e3f1e8;
            --warn: #b7791f; --warn-soft: #fdf3e1; --bad: #b33a3a; --bad-soft: #fbe9e9;
        }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", sans-serif; background: var(--bg); color: var(--ink); }
        header.top { background: var(--brand); color: #fff; }
        .wrap { max-width: 1120px; margin: 0 auto; padding: 0 16px; }
        .top .wrap { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-top: 14px; padding-bottom: 14px; flex-wrap: wrap; }
        .brand strong { display: block; font-size: 1.05rem; }
        .brand small { opacity: .85; }
        nav a { color: #fff; text-decoration: none; padding: 8px 14px; border-radius: 8px; margin-left: 4px; }
        nav a.active, nav a:hover { background: rgba(255,255,255,.18); }
        main { padding: 24px 0 48px; }
        h1 { font-size: 1.5rem; margin: 0 0 4px; }
        h2 { font-size: 1.1rem; margin: 0 0 12px; }
        .sub { color: var(--muted); margin: 0 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: 12px; padding: 18px; margin-bottom: 20px; }
        .grid .card { margin-bottom: 0; }
        .metric .label { color: var(--muted); font-size: .85rem; }
        .metric .value { font-size: 1.8rem; font-weight: 700; margin-top: 4px; font-variant-numeric: tabular-nums; }
        .bar { height: 8px; background: var(--line); border-radius: 99px; overflow: hidden; margin-top: 8px; }
        .bar span { display: block; height: 100%; background: var(--brand); }
        .bar span.full { background: var(--bad); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .92rem; }
        th, td { text-align: left; padding: 9px 10px; border-bottom: 1px solid var(--line); white-space: nowrap; }
        th { color: var(--muted); font-weight: 600; font-size: .8rem; text-transform: uppercase; letter-spacing: .03em; }
        td.num, th.num { text-align: right; font-variant-numeric: tabular-nums; }
        .badge { display: inline-block; padding: 2px 9px; border-radius: 99px; font-size: .78rem; font-weight: 600; }
        .ok { background: var(--brand-soft); color: var(--brand); }
        .warn { background: var(--warn-soft); color: var(--warn); }
        .bad { background: var(--bad-soft); color: var(--bad); }
        .alert { border-radius: 10px; padding: 12px 14px; margin-bottom: 12px; }
        .alert.warn { border: 1px solid #f0d49c; }
        .alert.bad { border: 1px solid #efc2c2; }
        ul.log { margin: 0; padding-left: 18px; font-family: ui-monospace, monospace; font-size: .85rem; line-height: 1.7; }
        .auth { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; }
        .btn { display: inline-block; padding: 6px 12px; border: 1px solid var(--line); border-radius: 8px; color: var(--ink); text-decoration: none; background: #fff; font-size: .85rem; }
        .btn:hover { border-color: var(--brand); color: var(--brand); }
        footer { color: var(--muted); font-size: .8rem; text-align: center; padding: 16px; }
        .transaction-print { display:flex; justify-content:flex-end; margin-top:14px; }
        @media print {
            @page { size:A4 landscape; margin:14mm; }
            body { background:#fff !important; color:#111 !important; }
            header.top, footer, main.wrap > h1, main.wrap > .sub, main.wrap > .auth,
            main.wrap > .grid, main.wrap > .alert, main.wrap > .card:not(.transaction-report-card),
            .transaction-print { display:none !important; }
            main.wrap { max-width:none; padding:0; margin:0; }
            .transaction-report-card { border:0; border-radius:0; box-shadow:none; padding:0; margin:0; }
            .transaction-report-card h2 { font-size:18pt; margin:0 0 14pt; }
            .transaction-report-card .table-wrap { overflow:visible; }
            .transaction-report-card table { width:100%; font-size:9pt; }
            .transaction-report-card th, .transaction-report-card td { white-space:normal; padding:6pt; }
            .transaction-report-card tr { break-inside:avoid; }
        }
    </style>
</head>
<body>
<header class="top">
    <div class="wrap">
        <div class="brand">
            <strong>Campus Waste &amp; Circular Economy</strong>
            <small>Management System — Kelompok 4, Telkom University</small>
        </div>
        <nav>
            <a href="?action=dashboard" class="<?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="?action=report" class="<?= ($activeMenu ?? '') === 'report' ? 'active' : '' ?>">Laporan</a>
        </nav>
    </div>
</header>
<main class="wrap">
