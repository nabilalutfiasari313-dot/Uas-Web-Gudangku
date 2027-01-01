<?php
if (Auth::check()) go('dashboard/index');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Pendaftaran mandiri selalu menjadi role user
    $error = (new User($db))->create($_POST, 'user');
    if ($error === '') { flash('Akun dibuat, silakan masuk.'); go('auth/login'); }
}
require __DIR__ . '/../../template/header.php';
?>
<form method="post" class="max-w-sm mx-auto mt-8 bg-white rounded-2xl p-6 border-t-8 border-blue-900 space-y-4">
  <h1 class="text-2xl font-extrabold">Buat akun</h1>
  <?php if ($error): ?><p class="text-red-700"><?= e($error) ?></p><?php endif ?>
  <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
  <label class="block">Nama<input class="in" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required></label>
  <label class="block">Username<input class="in" name="username" value="<?= e($_POST['username'] ?? '') ?>" required></label>
  <label class="block">Password<input class="in" type="password" name="password" minlength="6" required></label>
  <button class="btn w-full">Buat akun</button>
  <p class="text-center"><a class="underline" href="<?= url('auth/login') ?>">Sudah punya akun? Masuk</a></p>
</form>
<?php require __DIR__ . '/../../template/footer.php';
