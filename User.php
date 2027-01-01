<?php
class User
{
    public function __construct(private Database $db) {}

    public function all(): array
    {
        return $this->db->all('SELECT id, nama, username, role FROM users ORDER BY id');
    }

    // Mengembalikan pesan error, atau string kosong jika berhasil
    public function create(array $d, string $role): string
    {
        $nama = trim($d['nama'] ?? '');
        $username = trim($d['username'] ?? '');
        $password = $d['password'] ?? '';
        if ($nama === '' || strlen($nama) > 50) return 'Nama wajib diisi, maksimal 50 karakter.';
        if (!preg_match('/^\w{3,30}$/', $username)) return 'Username 3-30 karakter: huruf, angka, atau garis bawah.';
        if (strlen($password) < 6) return 'Password minimal 6 karakter.';
        if ($this->db->one('SELECT id FROM users WHERE username = ?', [$username])) return 'Username sudah dipakai.';
        $this->db->run('INSERT INTO users (nama, username, password, role) VALUES (?,?,?,?)',
            [$nama, $username, password_hash($password, PASSWORD_DEFAULT), $role === 'admin' ? 'admin' : 'user']);
        return '';
    }

    public function delete(int $id, string $self): void
    {
        $this->db->run('DELETE FROM users WHERE id = ? AND username <> ?', [$id, $self]);
    }
}
