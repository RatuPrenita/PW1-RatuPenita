<?php

require_once __DIR__ . "/config.php";

class Buku
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    function getAllBuku()
    {
        return $this->db->table('buku')->get();
    }

    function getBukuById($id)
    {
        return $this->db->table('buku')->where(['id' => $id])->get();
    }

    function addBuku($data)
    {
        return $this->db->table('buku')->insert($data);
    }

    function updateBuku($id, $data)
    {
        return $this->db->table('buku')->where(['id' => $id])->update($data);
    }

    function deleteBuku($id)
    {
        return $this->db->table('buku')->where(['id' => $id])->delete();
    }
}
?>