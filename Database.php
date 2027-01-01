<?php
class Database
{
    private mysqli $conn;

    public function __construct(array $c)
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($c['host'], $c['user'], $c['pass'], $c['name']);
        $this->conn->set_charset('utf8mb4');
    }

    // Semua query memakai prepared statement
    public function run(string $sql, array $params = []): mysqli_stmt
    {
        $st = $this->conn->prepare($sql);
        if ($params) $st->bind_param(str_repeat('s', count($params)), ...$params);
        $st->execute();
        return $st;
    }

    public function all(string $sql, array $p = []): array
    {
        return $this->run($sql, $p)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function one(string $sql, array $p = []): ?array
    {
        return $this->all($sql, $p)[0] ?? null;
    }
}
