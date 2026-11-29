<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Pelanggan extends Model
{
    public function tampil($keyword = null)
    {
        if (!empty($keyword)) {
            $sql = "SELECT * FROM tb_pelanggan 
                    WHERE pel_nama LIKE :kw OR pel_hp LIKE :kw OR pel_alamat LIKE :kw 
                    ORDER BY pel_id DESC";
            $stmt = $this->db->prepare($sql);
            $param = "%" . $keyword . "%";
            $stmt->bindParam(':kw', $param);
        } else {
            $sql = "SELECT * FROM tb_pelanggan ORDER BY pel_id DESC";
            $stmt = $this->db->prepare($sql);
        }
        $stmt->execute();
        return $this->selects($stmt);
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM tb_pelanggan WHERE pel_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $this->select($stmt);
    }

    public function simpan($data)
    {
        $sql = "INSERT INTO tb_pelanggan (pel_nama, pel_alamat, pel_hp) 
                VALUES (:pel_nama, :pel_alamat, :pel_hp)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':pel_nama', $data['pel_nama']);
        $stmt->bindParam(':pel_alamat', $data['pel_alamat']);
        $stmt->bindParam(':pel_hp', $data['pel_hp']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE tb_pelanggan 
                SET pel_nama = :pel_nama, pel_alamat = :pel_alamat, pel_hp = :pel_hp 
                WHERE pel_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':pel_nama', $data['pel_nama']);
        $stmt->bindParam(':pel_alamat', $data['pel_alamat']);
        $stmt->bindParam(':pel_hp', $data['pel_hp']);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM tb_pelanggan WHERE pel_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function totalPelanggan()
    {
        $sql = "SELECT COUNT(*) as total FROM tb_pelanggan";
        $stmt = $this->db->query($sql);
        $res = $stmt->fetch();
        return (int)($res['total'] ?? 0);
    }
}
