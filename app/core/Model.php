<?php

namespace App\Core;

use PDO;
use PDOException;

class Model
{
    protected object $db;

    public function __construct()
    {
        try {
            // Coba koneksi ke database yang ditentukan
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->db = new PDO($dsn, DB_USER, DB_PASS);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            // Jika database belum ada, buat otomatis dari database.sql
            if ($e->getCode() == 1049 || strpos($e->getMessage(), 'Unknown database') !== false) {
                $this->autoInitDatabase();
            } else {
                die("<div style='font-family:sans-serif;padding:30px;background:#0b1329;color:#f1f5f9;'>
                    <h2 style='color:#38bdf8;'>CleanLuxe Database Notice</h2>
                    <p>Koneksi MySQL terputus atau layanan belum aktif di XAMPP: " . htmlspecialchars($e->getMessage()) . "</p>
                    <p><em>Pastikan modul MySQL di XAMPP Control Panel sudah berstatus <strong>Running</strong>.</em></p>
                </div>");
            }
        }
    }

    /**
     * Otomatis inisialisasi database dan tabel jika belum ada di phpMyAdmin
     */
    protected function autoInitDatabase()
    {
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $this->db = new PDO($dsn, DB_USER, DB_PASS);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            $sqlFile = ROOT . "database.sql";
            if (file_exists($sqlFile)) {
                $sqlContent = file_get_contents($sqlFile);
                $this->db->exec($sqlContent);
            }
        } catch (PDOException $ex) {
            die("Gagal inisialisasi database: " . $ex->getMessage());
        }
    }

    public function select($stmt)
    {
        return $stmt->fetch();
    }

    public function selects($stmt)
    {
        $data = [];
        while ($rows = $stmt->fetch()) {
            $data[] = $rows;
        }
        return $data;
    }

    public function query($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function lastInsertId()
    {
        return $this->db->lastInsertId();
    }
}
