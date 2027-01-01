<?php
$akun = new User($db);
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::isAdmin()) { http_response_code(403); exit('Khusus admin'); }
    $error = $akun->create($_POST, $_POST['role'] ?? 'user');
    if ($error === '') { flash('Akun ditambahkan.'); go('dashboard/index'); }
}
$s = $db->one('SELECT COUNT(*) jenis, COALESCE(SUM(stok),0) total, COALESCE(SUM(stok<5),0) menipis FROM barang');
require __DIR__ . '/../../template/header.php';
?>
<h1 class="text-2xl font-extrabold mb-4">Dashboard</h1>
<div class="grid grid-cols-3 gap-2 mb-4 text-center">
  <?php foreach (['Jenis barang' => $s['jenis'], 'Total stok' => $s['total'], 'Stok menipis' => $s['menipis']] as $label => $nilai): ?>
  <div class="bg-white rounded-xl p-3 border-b-4 border-amber-400"><b class="text-2xl"><?= (int)$nilai ?></b><div class="text-sm"><?= $label ?></div></div>
  <?php endforeach ?>
</div>
<a class="btn mb-6" href="<?= url('barang/index') ?>">Lihat daftar barang</a>
<?php if (Auth::isAdmin()): ?>
<h2 class="text-xl font-extrabold mb-2">Daftar akun</h2>
<ul class="bg-white rounded-xl divide-y mb-6">
  <?php foreach ($akun->all() as $u): ?>
  <li class="p-4 flex justify-between items-center gap-3">
    <div><b><?= e($u['nama']) ?></b><div class="text-sm text-slate-500"><?= e($u['username']) ?>, <?= e($u['role']) ?></div></div>
    <?php if ($u['username'] !== $_SESSION['user']['username']): ?>
    <form method="post" action="<?= url('dashboard/hapus/' . $u['id']) ?>" onsubmit="return confirm('Hapus akun ini?')">
      <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>"><button class="text-red-700 underline">Hapus</button>
    </form>
    <?php endif ?>
  </li>
  <?php endforeach ?>
</ul>
<form method="post" class="bg-white rounded-xl p-4 grid gap-3 md:grid-cols-2">
  <h2 class="text-lg font-extrabold md:col-span-2">Tambah akun</h2>
  <?php if ($error): ?><p class="text-red-700 md:col-span-2"><?= e($error) ?></p><?php endif ?>
  <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
  <label>Nama<input class="in" name="nama" required></label>
  <label>Username<input class="in" name="username" required></label>
  <label>Password<input class="in" type="password" name="password" minlength="6" autocomplete="new-password" required></label>
  <label>Role<select class="in" name="role"><option>user</option><option>admin</option></select></label>
  <button class="btn md:col-span-2">Tambah akun</button>
</form>
<?php endif ?>
<?php require __DIR__ . '/../../template/footer.php';
