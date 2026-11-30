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
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $this->select($stmt);
    }

    public function tampil($keyword = null)
    {
        if (!empty($keyword)) {
            $sql = "SELECT user_id, user_name, user_namalengkap, user_aktif 
                    FROM tb_users 
                    WHERE user_name LIKE :kw OR user_namalengkap LIKE :kw 
                    ORDER BY user_id ASC";
            $stmt = $this->db->prepare($sql);
            $param = "%" . $keyword . "%";
            $stmt->bindParam(':kw', $param);
        } else {
            $sql = "SELECT user_id, user_name, user_namalengkap, user_aktif 
                    FROM tb_users 
                    ORDER BY user_id ASC";
            $stmt = $this->db->prepare($sql);
        }
        $stmt->execute();
        return $this->selects($stmt);
    }

    public function findByUsername($username, $excludeId = null)
    {
        if ($excludeId !== null) {
            $sql = "SELECT user_id FROM tb_users WHERE user_name = :uname AND user_id != :exclude_id LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':exclude_id', $excludeId, PDO::PARAM_INT);
        } else {
            $sql = "SELECT user_id FROM tb_users WHERE user_name = :uname LIMIT 1";
            $stmt = $this->db->prepare($sql);
        }
        $stmt->bindParam(':uname', $username);
        $stmt->execute();
        return $this->select($stmt);
    }

    public function simpan($data)
    {
        $hash = password_hash($data['user_password'], PASSWORD_BCRYPT);
        $sql = "INSERT INTO tb_users (user_name, user_password, user_namalengkap, user_aktif) 
                VALUES (:uname, :pass, :nama, :aktif)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':uname', $data['user_name']);
        $stmt->bindParam(':pass', $hash);
        $stmt->bindParam(':nama', $data['user_namalengkap']);
        $stmt->bindParam(':aktif', $data['user_aktif'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        if (!empty($data['user_password'])) {
            $hash = password_hash($data['user_password'], PASSWORD_BCRYPT);
            $sql = "UPDATE tb_users 
                    SET user_name = :uname, user_password = :pass, user_namalengkap = :nama, user_aktif = :aktif 
                    WHERE user_id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':pass', $hash);
        } else {
            $sql = "UPDATE tb_users 
                    SET user_name = :uname, user_namalengkap = :nama, user_aktif = :aktif 
                    WHERE user_id = :id";
            $stmt = $this->db->prepare($sql);
        }
        $stmt->bindParam(':uname', $data['user_name']);
        $stmt->bindParam(':nama', $data['user_namalengkap']);
        $stmt->bindParam(':aktif', $data['user_aktif'], PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM tb_users WHERE user_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function totalUsers()
    {
        $sql = "SELECT COUNT(*) as total FROM tb_users";
        $stmt = $this->db->query($sql);
        $res = $stmt->fetch();
        return (int)($res['total'] ?? 0);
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
