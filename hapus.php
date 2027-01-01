<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new Barang($db))->delete($id);
    flash('Barang dihapus.');
}
go('barang/index');
