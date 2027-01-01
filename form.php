<?php
$model = new Barang($db);
$data = $page === 'ubah' ? $model->find($id) : ['nama' => '', 'kategori' => '', 'harga' => '', 'stok' => ''];
if (!$data) go('barang/index');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nama', 'kategori', 'harga', 'stok'] as $f) $data[$f] = trim((string)($_POST[$f] ?? ''));
    if ($data['nama'] === '' || $data['kategori'] === '' || !ctype_digit($data['harga']) || !ctype_digit($data['stok'])) {
        $error = 'Isi semua kolom. Harga dan stok harus angka bulat, minimal 0.';
    } else {
        $model->save($data, $page === 'ubah' ? $id : 0);
        flash('Barang disimpan.');
        go('barang/index');
    }
}
require __DIR__ . '/../../template/header.php';
?>
<form method="post" class="max-w-md mx-auto bg-white rounded-xl p-6 space-y-4">
  <h1 class="text-2xl font-extrabold"><?= $page === 'ubah' ? 'Ubah' : 'Tambah' ?> barang</h1>
  <?php if ($error): ?><p class="text-red-700"><?= $error ?></p><?php endif ?>
  <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">
  <?php foreach (['nama' => 'Nama barang', 'kategori' => 'Kategori', 'harga' => 'Harga (Rp)', 'stok' => 'Stok'] as $f => $label): ?>
  <label class="block"><?= $label ?><input class="in" name="<?= $f ?>" value="<?= e($data[$f]) ?>" <?= in_array($f, ['harga', 'stok']) ? 'type="number" min="0"' : '' ?> required></label>
  <?php endforeach ?>
  <button class="btn">Simpan barang</button>
  <a class="ml-3 underline" href="<?= url() ?>">Batal</a>
</form>
<?php require __DIR__ . '/../../template/footer.php';
