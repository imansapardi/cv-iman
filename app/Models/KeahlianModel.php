<?php

namespace App\Models;

use CodeIgniter\Model;

class KeahlianModel extends Model
{
    protected $table            = 'keahlian';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['biodata_id', 'nama_keahlian', 'tingkat', 'kategori'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'biodata_id'     => 'required|integer',
        'nama_keahlian'  => 'required|max_length[100]',
        'tingkat'        => 'required|in_list[Pemula,Menengah,Lanjutan,Expert]',
        'kategori'       => 'permit_empty|max_length[50]'
    ];

    protected $validationMessages = [
        'nama_keahlian' => [
            'required' => 'Nama keahlian harus diisi',
            'max_length' => 'Nama keahlian maksimal 100 karakter'
        ],
        'tingkat' => [
            'required' => 'Tingkat keahlian harus dipilih',
            'in_list' => 'Tingkat keahlian harus salah satu dari: Pemula, Menengah, Lanjutan, Expert'
        ]
    ];

    public function getKeahlianByBiodata($biodata_id)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->orderBy('tingkat', 'DESC')
                    ->orderBy('nama_keahlian', 'ASC')
                    ->findAll();
    }

    public function getKeahlianByKategori($biodata_id)
    {
        $keahlian = $this->where('biodata_id', $biodata_id)
                         ->orderBy('kategori', 'ASC')
                         ->orderBy('tingkat', 'DESC')
                         ->findAll();

        $result = [];
        foreach ($keahlian as $skill) {
            $kategori = $skill['kategori'] ?? 'Lainnya';
            $result[$kategori][] = $skill;
        }

        return $result;
    }

    public function getKeahlianByTingkat($biodata_id, $tingkat)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->where('tingkat', $tingkat)
                    ->orderBy('nama_keahlian', 'ASC')
                    ->findAll();
    }

    public function getTotalKeahlianByKategori($biodata_id)
    {
        return $this->select('kategori, COUNT(*) as total')
                    ->where('biodata_id', $biodata_id)
                    ->groupBy('kategori')
                    ->findAll();
    }
}