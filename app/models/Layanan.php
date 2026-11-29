<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Layanan extends Model
{
    public function tampil($keyword = null)
    {
        if (!empty($keyword)) {
            $sql = "SELECT * FROM tb_layanan 
                    WHERE lay_jenis LIKE :kw OR lay_harga LIKE :kw 
                    ORDER BY lay_id ASC";
            $stmt = $this->db->prepare($sql);
            $param = "%" . $keyword . "%";
            $stmt->bindParam(':kw', $param);
        } else {
            $sql = "SELECT * FROM tb_layanan ORDER BY lay_id ASC";
            $stmt = $this->db->prepare($sql);
        }
        $stmt->execute();
        return $this->selects($stmt);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM tb_layanan WHERE lay_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $this->select($stmt);
    }

    public function simpan($data)
    {
        $sql = "INSERT INTO tb_layanan (lay_jenis, lay_harga) 
                VALUES (:lay_jenis, :lay_harga)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':lay_jenis', $data['lay_jenis']);
        $stmt->bindParam(':lay_harga', $data['lay_harga'], PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE tb_layanan 
                SET lay_jenis = :lay_jenis, lay_harga = :lay_harga 
                WHERE lay_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':lay_jenis', $data['lay_jenis']);
        $stmt->bindParam(':lay_harga', $data['lay_harga'], PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM tb_layanan WHERE lay_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function totalLayanan()
    {
        $sql = "SELECT COUNT(*) as total FROM tb_layanan";
        $stmt = $this->db->query($sql);
        $res = $stmt->fetch();
        return (int)($res['total'] ?? 0);
    }
}
