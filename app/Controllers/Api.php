<?php

namespace App\Controllers;

use App\Models\BiodataModel;
use App\Models\PendidikanModel;
use App\Models\PengalamanModel;
use App\Models\KeahlianModel;
use App\Models\PortofolioModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\RESTful\ResourceController;

class Api extends ResourceController
{
    use ResponseTrait;

    protected $biodataModel;
    protected $pendidikanModel;
    protected $pengalamanModel;
    protected $keahlianModel;
    protected $portofolioModel;

    public function __construct()
    {
        $this->biodataModel = new BiodataModel();
        $this->pendidikanModel = new PendidikanModel();
        $this->pengalamanModel = new PengalamanModel();
        $this->keahlianModel = new KeahlianModel();
        $this->portofolioModel = new PortofolioModel();

        // Enable CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
        header('Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With');
    }

    /**
     * Get all biodata
     */
    public function biodata()
    {
        try {
            $data = $this->biodataModel->first();
            if ($data) {
                return $this->respond([
                    'status' => 'success',
                    'data' => $data
                ]);
            } else {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Data biodata tidak ditemukan'
                ], 404);
            }
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all pendidikan
     */
    public function pendidikan()
    {
        try {
            $data = $this->pendidikanModel->getPendidikanByBiodata(1);
            return $this->respond([
                'status' => 'success',
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get pendidikan by ID
     */
    public function pendidikanById($id = null)
    {
        try {
            $data = $this->pendidikanModel->find($id);
            if ($data) {
                return $this->respond([
                    'status' => 'success',
                    'data' => $data
                ]);
            } else {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Data pendidikan tidak ditemukan'
                ], 404);
            }
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all pengalaman
     */
    public function pengalaman()
    {
        try {
            $data = $this->pengalamanModel->getPengalamanByBiodata(1);
            return $this->respond([
                'status' => 'success',
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get pengalaman aktif
     */
    public function pengalamanAktif()
    {
        try {
            $data = $this->pengalamanModel->getPengalamanAktif();
            return $this->respond([
                'status' => 'success',
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all keahlian
     */
    public function keahlian()
    {
        try {
            $data = $this->keahlianModel->getKeahlianByBiodata(1);
            return $this->respond([
                'status' => 'success',
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get keahlian by kategori
     */
    public function keahlianByKategori()
    {
        try {
            $data = $this->keahlianModel->getKeahlianByKategori(1);
            return $this->respond([
                'status' => 'success',
                'data' => $data,
                'total_kategori' => count($data)
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all portofolio
     */
    public function portofolio()
    {
        try {
            $data = $this->portofolioModel->getPortofolioByBiodata(1);
            return $this->respond([
                'status' => 'success',
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get portofolio with limit
     */
    public function portofolioLimit($limit = 6)
    {
        try {
            $data = $this->portofolioModel->getPortofolioWithLimit(1, $limit);
            return $this->respond([
                'status' => 'success',
                'data' => $data,
                'total' => count($data)
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get portofolio by ID
     */
    public function portofolioById($id = null)
    {
        try {
            $data = $this->portofolioModel->find($id);
            if ($data) {
                return $this->respond([
                    'status' => 'success',
                    'data' => $data
                ]);
            } else {
                return $this->respond([
                    'status' => 'error',
                    'message' => 'Data portofolio tidak ditemukan'
                ], 404);
            }
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all data in one endpoint
     */
    public function allData()
    {
        try {
            $data = [
                'biodata' => $this->biodataModel->first(),
                'pendidikan' => $this->pendidikanModel->getPendidikanByBiodata(1),
                'pengalaman' => $this->pengalamanModel->getPengalamanByBiodata(1),
                'keahlian' => $this->keahlianModel->getKeahlianByBiodata(1),
                'portofolio' => $this->portofolioModel->getPortofolioByBiodata(1)
            ];

            return $this->respond([
                'status' => 'success',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return $this->respond([
                'status' => 'error',
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle OPTIONS request for CORS
     */
    public function options()
    {
        return $this->respond(null, 200);
    }
}