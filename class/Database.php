<?php
/**
 * Class Database - koneksi dan operasi database berbasis MySQLi (Modul bagian 5.2).
 *
 * Semua nilai dari pengguna dikirim lewat prepared statement (bind_param),
 * bukan digabung langsung ke string SQL. Nama tabel/kolom tidak bisa menjadi
 * parameter, sehingga dibatasi lewat daftar $schema di bawah.
 */
class Database
{
    protected $conn;

    // Whitelist tabel dan kolom yang boleh dipakai method get/find/insert/update/delete.
    // Tambahkan tabel baru di sini jika membuat modul baru.
    protected $schema = [
        "users"   => ["id", "nama", "email"],
        "artikel" => ["id", "judul", "isi", "created_at"],
    ];

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        // PHP 8.1+ melempar mysqli_sql_exception saat gagal konek, bukan mengisi connect_error.
        // Kedua kasus diubah menjadi RuntimeException agar pesan ke pengguna tetap aman.
        try {
            $this->conn = new mysqli(
                $config["host"], $config["username"],
                $config["password"], $config["db_name"]
            );
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            throw new RuntimeException("Koneksi database gagal.");
        }

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    /** Hanya untuk SQL statis (tanpa input pengguna). */
    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // ---- Method contoh dari modul (tabel users) ----

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // ---- Method umum (dipakai module/artikel) ----

    /** Ambil semua baris dari tabel, urut id terbaru dulu. */
    public function get($table)
    {
        $this->checkTable($table);
        $result = $this->conn->query("SELECT * FROM `$table` ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** Ambil satu baris berdasarkan id, atau null jika tidak ada. */
    public function find($table, $id)
    {
        $this->checkTable($table);
        $stmt = $this->conn->prepare("SELECT * FROM `$table` WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /** INSERT: $data berformat ["kolom" => nilai]. */
    public function insert($table, array $data)
    {
        $this->checkColumns($table, $data);
        $cols  = implode(", ", array_map(fn($c) => "`$c`", array_keys($data)));
        $marks = implode(", ", array_fill(0, count($data), "?"));

        $stmt = $this->conn->prepare("INSERT INTO `$table` ($cols) VALUES ($marks)");
        $this->bind($stmt, array_values($data));
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** UPDATE satu baris berdasarkan id. */
    public function update($table, $id, array $data)
    {
        $this->checkColumns($table, $data);
        $set = implode(", ", array_map(fn($c) => "`$c` = ?", array_keys($data)));

        $stmt = $this->conn->prepare("UPDATE `$table` SET $set WHERE id = ?");
        $this->bind($stmt, array_merge(array_values($data), [$id]));
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** DELETE satu baris berdasarkan id. */
    public function delete($table, $id)
    {
        $this->checkTable($table);
        $stmt = $this->conn->prepare("DELETE FROM `$table` WHERE id = ?");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function close()
    {
        $this->conn->close();
    }

    // ---- Helper internal ----

    private function checkTable($table)
    {
        if (!isset($this->schema[$table])) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
    }

    private function checkColumns($table, array $data)
    {
        $this->checkTable($table);
        if (!$data) {
            throw new InvalidArgumentException("Data kosong.");
        }
        foreach (array_keys($data) as $col) {
            if (!in_array($col, $this->schema[$table], true)) {
                throw new InvalidArgumentException("Kolom tidak diizinkan.");
            }
        }
    }

    /** Pasang parameter ke prepared statement; tipe ditentukan dari nilai (i/d/s). */
    private function bind(mysqli_stmt $stmt, array $values)
    {
        $types = "";
        foreach ($values as $v) {
            $types .= is_int($v) ? "i" : (is_float($v) ? "d" : "s");
        }
        $stmt->bind_param($types, ...$values);
    }
}
?>
