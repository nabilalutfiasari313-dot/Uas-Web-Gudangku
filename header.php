<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gudangku</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<style>body{font-family:'Plus Jakarta Sans',sans-serif}
.in{width:100%;border:1px solid #cbd5e1;border-radius:.5rem;padding:.65rem .8rem;background:#fff}
.btn{display:inline-block;background:#1e3a8a;color:#fff;font-weight:600;border-radius:.5rem;padding:.65rem 1.1rem;text-align:center}</style>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen">
<?php if (Auth::check()): ?>
<header class="bg-blue-900 text-white border-b-4 border-amber-400">
  <div class="max-w-4xl mx-auto px-4 py-4 flex justify-between items-center gap-3">
    <a href="<?= url() ?>" class="text-xl font-extrabold">Gudangku</a>
    <div class="text-sm text-right"><?= e($_SESSION['user']['nama']) ?> (<?= e($_SESSION['user']['role']) ?>)
      <a class="ml-3 underline" href="<?= url('dashboard/index') ?>">Dashboard</a>
      <a class="ml-3 underline" href="<?= url('auth/logout') ?>">Keluar</a></div>
  </div>
</header>
<?php endif ?>
<main class="max-w-4xl mx-auto p-4">
<?php if (!empty($_SESSION['flash'])): ?>
<p class="mb-4 rounded-lg bg-amber-100 border border-amber-400 p-3"><?= e($_SESSION['flash']) ?></p>
<?php unset($_SESSION['flash']); endif ?>
