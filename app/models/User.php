<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class User extends Model
{
    /**
     * Autentikasi Login Petugas
     */
    public function login($username, $password)
    {
        $sql = "SELECT * FROM tb_users WHERE user_name = :user_name AND user_aktif = 1 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':user_name', $username);
        $stmt->execute();
        $user = $this->select($stmt);

        if ($user) {
            // Verifikasi hash bcrypt
            if (password_verify($password, $user['user_password'])) {
                return $user;
            }
            // Fallback plain text jika diubah manual di phpMyAdmin
            if ($password === $user['user_password']) {
                return $user;
            }
        }
        return false;
    }

    public function getById($id)
    {
        $sql = "SELECT user_id, user_name, user_namalengkap, user_aktif FROM tb_users WHERE user_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $this->select($stmt);
    }

    public function updateProfil($id, $namaLengkap, $username, $passwordBaru = null)
    {
        if (!empty($passwordBaru)) {
            $hash = password_hash($passwordBaru, PASSWORD_BCRYPT);
            $sql = "UPDATE tb_users SET user_namalengkap = :nama, user_name = :uname, user_password = :pass WHERE user_id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':pass', $hash);
        } else {
            $sql = "UPDATE tb_users SET user_namalengkap = :nama, user_name = :uname WHERE user_id = :id";
            $stmt = $this->db->prepare($sql);
        }
        $stmt->bindParam(':nama', $namaLengkap);
        $stmt->bindParam(':uname', $username);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
