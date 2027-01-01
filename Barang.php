<?php
class Barang
{
    public function __construct(private Database $db) {}

    private function where(string $q, string $kat): array
    {
        $sql = ' WHERE nama LIKE ?'; $p = ["%$q%"];
        if ($kat !== '') { $sql .= ' AND kategori = ?'; $p[] = $kat; }
        return [$sql, $p];
    }

    public function count(string $q, string $kat): int
    {
        [$w, $p] = $this->where($q, $kat);
        return (int)$this->db->one("SELECT COUNT(*) n FROM barang$w", $p)['n'];
    }

    public function list(string $q, string $kat, int $limit, int $offset): array
    {
        [$w, $p] = $this->where($q, $kat);
        return $this->db->all("SELECT * FROM barang$w ORDER BY id DESC LIMIT " . $limit . " OFFSET " . $offset, $p);
    }

    public function categories(): array
    {
        return array_column($this->db->all('SELECT DISTINCT kategori FROM barang ORDER BY kategori'), 'kategori');
    }

    public function find(int $id): ?array { return $this->db->one('SELECT * FROM barang WHERE id = ?', [$id]); }

    public function save(array $d, int $id = 0): void
    {
        $p = [$d['nama'], $d['kategori'], $d['harga'], $d['stok']];
        if ($id) $this->db->run('UPDATE barang SET nama=?, kategori=?, harga=?, stok=? WHERE id=?', [...$p, $id]);
        else $this->db->run('INSERT INTO barang (nama, kategori, harga, stok) VALUES (?,?,?,?)', $p);
    }

    public function delete(int $id): void { $this->db->run('DELETE FROM barang WHERE id = ?', [$id]); }
}
