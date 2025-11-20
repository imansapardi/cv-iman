<?php

namespace App\Models;

use CodeIgniter\Model;

class PendidikanModel extends Model
{
    protected $table            = 'pendidikan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['biodata_id', 'institusi', 'jenjang', 'jurusan', 'tahun_mulai', 'tahun_selesai', 'deskripsi'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getPendidikanByBiodata($biodata_id)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->orderBy('tahun_mulai', 'DESC')
                    ->findAll();
    }
}