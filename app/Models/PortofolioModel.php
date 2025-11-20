<?php

namespace App\Models;

use CodeIgniter\Model;

class PortofolioModel extends Model
{
    protected $table            = 'portofolio';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['biodata_id', 'judul', 'deskripsi', 'teknologi', 'link_demo', 'link_github', 'gambar'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'biodata_id' => 'required|integer',
        'judul'      => 'required|max_length[100]',
        'deskripsi'  => 'required',
        'teknologi'  => 'permit_empty|max_length[255]',
        'link_demo'  => 'permit_empty|valid_url|max_length[255]',
        'link_github'=> 'permit_empty|valid_url|max_length[255]',
        'gambar'     => 'permit_empty|max_length[255]'
    ];

    protected $validationMessages = [
        'judul' => [
            'required' => 'Judul portofolio harus diisi',
            'max_length' => 'Judul portofolio maksimal 100 karakter'
        ],
        'deskripsi' => [
            'required' => 'Deskripsi portofolio harus diisi'
        ],
        'link_demo' => [
            'valid_url' => 'Link demo harus berupa URL yang valid'
        ],
        'link_github' => [
            'valid_url' => 'Link GitHub harus berupa URL yang valid'
        ]
    ];

    public function getPortofolioByBiodata($biodata_id)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getPortofolioWithLimit($biodata_id, $limit = 6)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function getPortofolioByTeknologi($biodata_id, $teknologi)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->like('teknologi', $teknologi)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function searchPortofolio($biodata_id, $keyword)
    {
        return $this->where('biodata_id', $biodata_id)
                    ->groupStart()
                    ->like('judul', $keyword)
                    ->orLike('deskripsi', $keyword)
                    ->orLike('teknologi', $keyword)
                    ->groupEnd()
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getTotalPortofolio($biodata_id)
    {
        return $this->where('biodata_id', $biodata_id)->countAllResults();
    }
}