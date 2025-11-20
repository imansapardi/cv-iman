<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index() 
    {
        // ========== BAGIAN FOTO PROFIL - EDIT DISINI ==========
        // Pilih salah satu opsi dibawah:
        
        // OPSI 1: Gunakan foto dari URL external (AI generated face)
        #$fotoProfil = 'https://thispersondoesnotexist.com/';
        
        // OPSI 2: Gunakan foto lokal (jika ada file di folder uploads)
        $fotoProfil = 'foto-iman.jpg'; // Ganti dengan nama file foto Anda
        
        // OPSI 3: Tidak menggunakan foto (akan menampilkan avatar)
        // $fotoProfil = null;
        
        // OPSI 4: Gunakan Gravatar berdasarkan email
        // $email = 'imansapardi@gmail.com';
        // $hash = md5(strtolower(trim($email)));
        // $fotoProfil = "https://www.gravatar.com/avatar/{$hash}?s=400&d=identicon";
        
        // OPSI 5: Gunakan placeholder dari services
        // $fotoProfil = 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=400&h=400&q=80';

        // Data statis sementara sebelum database ready
        $data = [
            'title' => 'CV Iman Sapardy - Frontend Developer',
            'biodata' => [
                'nama' => 'Iman Sapardy Lumban Gaol',
                'profesi' => 'Frontend Developer',
                'deskripsi' => 'Mahasiswa Teknik Informatika Universitas Muhammadiyah Sukabumi yang fokus di pengembangan web terutama dalam bidang Front End Development.',
                'email' => 'imansapardi@gmail.com', // DIUBAH
                'telepon' => '081374268007', // DIUBAH
                'alamat' => 'Sukabumi, Jawa Barat',
                'github_url' => 'https://github.com/imansapardy',
                'linkedin_url' => 'https://linkedin.com/in/imansapardy',
                'instagram_url' => 'https://instagram.com/imanggproo', // DITAMBAH
                'foto' => $fotoProfil // VARIABLE FOTO - EDIT DIATAS
            ],
            'pendidikan' => [
                [
                    'institusi' => 'Sekolah Menengah Pertama 2 Cibadak',
                    'jenjang' => 'SMP',
                    'jurusan' => null,
                    'tahun_mulai' => 2018,
                    'tahun_selesai' => 2021,
                    'deskripsi' => 'Menyelesaikan pendidikan menengah pertama'
                ],
                [
                    'institusi' => 'Sekolah Menengah Atas 1 Nagrak',
                    'jenjang' => 'SMA',
                    'jurusan' => 'IPA',
                    'tahun_mulai' => 2021,
                    'tahun_selesai' => 2023,
                    'deskripsi' => 'Menyelesaikan pendidikan menengah atas dengan jurusan IPA'
                ],
                [
                    'institusi' => 'Universitas Muhammadiyah Sukabumi',
                    'jenjang' => 'S1',
                    'jurusan' => 'Teknik Informatika',
                    'tahun_mulai' => 2023,
                    'tahun_selesai' => null,
                    'deskripsi' => 'Mahasiswa aktif Program Studi Teknik Informatika'
                ]
            ],
            'pengalaman' => [
                [
                    'posisi' => 'Anggota',
                    'perusahaan' => 'Himpunan SAINTEK',
                    'tahun_mulai' => 2023,
                    'tahun_selesai' => null,
                    'deskripsi' => 'Berpartisipasi aktif dalam organisasi himpunan mahasiswa sains dan teknologi'
                ]
            ],
            'keahlian' => [
                [
                    'nama_keahlian' => 'HTML',
                    'tingkat' => 'Lanjutan',
                    'kategori' => 'Frontend'
                ],
                [
                    'nama_keahlian' => 'CSS',
                    'tingkat' => 'Lanjutan',
                    'kategori' => 'Frontend'
                ],
                [
                    'nama_keahlian' => 'JavaScript',
                    'tingkat' => 'Menengah',
                    'kategori' => 'Frontend'
                ],
                [
                    'nama_keahlian' => 'Laravel',
                    'tingkat' => 'Menengah',
                    'kategori' => 'Backend'
                ],
                [
                    'nama_keahlian' => 'CodeIgniter',
                    'tingkat' => 'Menengah',
                    'kategori' => 'Backend'
                ],
                [
                    'nama_keahlian' => 'MySQL',
                    'tingkat' => 'Menengah',
                    'kategori' => 'Database'
                ]
            ],
            'portofolio' => [
                [
                    'judul' => 'Web Perpustakaan SMAN 1 Nagrak',
                    'deskripsi' => 'Sistem manajemen perpustakaan digital untuk SMA Negeri 1 Nagrak dengan fitur peminjaman buku online, katalog digital, dan laporan otomatis.',
                    'teknologi' => 'HTML, CSS, JavaScript, PHP, MySQL',
                    'link_demo' => '#',
                    'link_github' => 'https://github.com/imansapardy/perpustakaan-sman1nagrak'
                ],
                [
                    'judul' => 'MOOVERS Studio Website',
                    'deskripsi' => 'Website company profile untuk studio kreatif MOOVERS dengan desain modern dan responsive, menampilkan portfolio dan layanan yang ditawarkan.',
                    'teknologi' => 'HTML, CSS, JavaScript, Bootstrap',
                    'link_demo' => '#',
                    'link_github' => 'https://github.com/imansapardy/moovers-studio'
                ]
            ]
        ];

        return view('home', $data);
    }

    /**
     * Method untuk handle upload foto
     */
    public function uploadPhoto()
    {
        if ($this->request->getMethod() === 'post') {
            $file = $this->request->getFile('foto');
            
            if ($file->isValid() && !$file->hasMoved()) {
                // Validasi file
                $validationRule = [
                    'foto' => [
                        'label' => 'Image File',
                        'rules' => [
                            'uploaded[foto]',
                            'is_image[foto]',
                            'mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]',
                            'max_size[foto,2048]', // 2MB
                        ],
                    ],
                ];
                
                if (!$this->validate($validationRule)) {
                    $data = ['errors' => $this->validator->getErrors()];
                    return view('upload_form', $data);
                }

                // Generate nama file unik
                $newName = 'foto-iman.' . $file->getClientExtension(); // Nama tetap: foto-iman.jpg
                
                // Pindahkan file ke folder uploads (replace jika sudah ada)
                if (file_exists(ROOTPATH . 'public/uploads/profiles/' . $newName)) {
                    unlink(ROOTPATH . 'public/uploads/profiles/' . $newName);
                }
                $file->move(ROOTPATH . 'public/uploads/profiles/', $newName);
                
                session()->setFlashdata('success', 'Foto profil berhasil diupload!');
                return redirect()->to('/');
            } else {
                $data = ['errors' => ['File tidak valid atau sudah dipindahkan']];
                return view('upload_form', $data);
            }
        }
        
        // Tampilkan form upload
        return view('upload_form');
    }

    // Simple API endpoints
    public function apiBiodata()
    {
        $data = [
            'nama' => 'Iman Sapardy Lumban Gaol',
            'profesi' => 'Frontend Developer',
            'deskripsi' => 'Mahasiswa Teknik Informatika Universitas Muhammadiyah Sukabumi yang fokus di pengembangan web terutama dalam bidang Front End Development.',
            'email' => 'imansapardi@gmail.com', // DIUBAH
            'telepon' => '081374268007', // DIUBAH
            'alamat' => 'Sukabumi, Jawa Barat',
            'github_url' => 'https://github.com/imansapardy',
            'linkedin_url' => 'https://linkedin.com/in/imansapardy',
            'instagram_url' => 'https://instagram.com/imanggproo' // DITAMBAH
        ];
        
        return $this->response->setJSON($data);
    }

    public function apiPendidikan()
    {
        $data = [
            [
                'institusi' => 'Sekolah Menengah Pertama 2 Cibadak',
                'jenjang' => 'SMP',
                'jurusan' => null,
                'tahun_mulai' => 2018,
                'tahun_selesai' => 2021,
                'deskripsi' => 'Menyelesaikan pendidikan menengah pertama'
            ],
            [
                'institusi' => 'Sekolah Menengah Atas 1 Nagrak',
                'jenjang' => 'SMA',
                'jurusan' => 'IPA',
                'tahun_mulai' => 2021,
                'tahun_selesai' => 2023,
                'deskripsi' => 'Menyelesaikan pendidikan menengah atas dengan jurusan IPA'
            ],
            [
                'institusi' => 'Universitas Muhammadiyah Sukabumi',
                'jenjang' => 'S1',
                'jurusan' => 'Teknik Informatika',
                'tahun_mulai' => 2023,
                'tahun_selesai' => null,
                'deskripsi' => 'Mahasiswa aktif Program Studi Teknik Informatika'
            ]
        ];
        
        return $this->response->setJSON($data);
    }
}