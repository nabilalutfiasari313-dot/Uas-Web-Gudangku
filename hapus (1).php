<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new User($db))->delete($id, $_SESSION['user']['username']);
    flash('Akun dihapus.');
}
go('dashboard/index');
