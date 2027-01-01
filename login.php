<?php
if (Auth::check()) go('dashboard/index');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (Auth::login($db, trim($_POST['username'] ?? ''), $_POST['password'] ?? '')) go('dashboard/index');
    $error = 'Username atau password salah.';
}
require __DIR__ . '/../../template/header.php';
?>
<form method="post" class="max-w-sm mx-auto mt-12 bg-white rounded-2xl p-6 border-t-8 border-blue-900 space-y-4">
  <h1 class="text-3xl font-extrabold">Gudangku</h1>
  <p class="text-slate-600">Masuk untuk melihat stok barang.</p>
  <?php if ($error): ?><p class="text-red-700"><?= $error ?></p><?php endif ?>
  <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
  <label class="block">Username<input class="in" name="username" required></label>
  <label class="block">Password<input class="in" type="password" name="password" required></label>
  <button class="btn w-full">Masuk</button>
  <p class="text-center"><a class="underline" href="<?= url('auth/register') ?>">Belum punya akun? Buat akun</a></p>
</form>
<?php require __DIR__ . '/../../template/footer.php';
