<?php

namespace App\Models;

use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table            = 'pengalaman';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['biodata_id', 'posisi', 'perusahaan', 'tahun_mulai', 'tahun_selesai', 'deskripsi'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'biodata_id'   => 'required|integer',
        'posisi'       => 'required|max_length[100]',
        'perusahaan'   => 'required|max_length[100]',
        'tahun_mulai'  => 'required|integer|greater_than[2000]',
    ];

    protected $validationMessages = [
        'posisi' => [
            'required' => 'Posisi harus diisi',
            'max_length' => 'Posisi maksimal 100 karakter'
        ],
        'perusahaan' => [
            'required' => 'Nama perusahaan harus diisi',
            'max_length' => 'Nama perusahaan maksimal 100 karakter'
        ]
    ];

    public function getPengalamanByBiodata($biodata_id)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->orderBy('tahun_mulai', 'DESC')
                    ->findAll();
    }

    public function getPengalamanAktif()
    {
        return $this->where('tahun_selesai IS NULL')
                    ->orderBy('tahun_mulai', 'DESC')
                    ->findAll();
    }

    public function getPengalamanTerbaru($limit = 5)
    {
        return $this->orderBy('tahun_mulai', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}