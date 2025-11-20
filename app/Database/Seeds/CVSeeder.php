<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CVSeeder extends Seeder
{
    public function run()
    {
        // Biodata
        $biodata = [
            'nama' => 'Iman Sapardy Lumban Gaol',
            'profesi' => 'Frontend Developer',
            'deskripsi' => 'Mahasiswa Teknik Informatika Universitas Muhammadiyah Sukabumi yang fokus di pengembangan web terutama dalam bidang Front End Development.',
            'email' => 'imansapardy@email.com',
            'telepon' => '+62 812-3456-7890',
            'alamat' => 'Sukabumi, Jawa Barat',
            'github_url' => 'https://github.com/imansapardy',
            'linkedin_url' => 'https://linkedin.com/in/imansapardy',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $this->db->table('biodata')->insert($biodata);
        $biodata_id = $this->db->insertID();

        // Pendidikan
        $pendidikan = [
            [
                'biodata_id' => $biodata_id,
                'institusi' => 'Sekolah Menengah Pertama 2 Cibadak',
                'jenjang' => 'SMP',
                'jurusan' => null,
                'tahun_mulai' => 2018,
                'tahun_selesai' => 2021,
                'deskripsi' => 'Menyelesaikan pendidikan menengah pertama',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'biodata_id' => $biodata_id,
                'institusi' => 'Sekolah Menengah Atas 1 Nagrak',
                'jenjang' => 'SMA',
                'jurusan' => 'IPA',
                'tahun_mulai' => 2021,
                'tahun_selesai' => 2023,
                'deskripsi' => 'Menyelesaikan pendidikan menengah atas dengan jurusan IPA',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'biodata_id' => $biodata_id,
                'institusi' => 'Universitas Muhammadiyah Sukabumi',
                'jenjang' => 'S1',
                'jurusan' => 'Teknik Informatika',
                'tahun_mulai' => 2023,
                'tahun_selesai' => null,
                'deskripsi' => 'Mahasiswa aktif Program Studi Teknik Informatika',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('pendidikan')->insertBatch($pendidikan);

        // Pengalaman
        $pengalaman = [
            [
                'biodata_id' => $biodata_id,
                'posisi' => 'Anggota',
                'perusahaan' => 'Himpunan SAINTEK',
                'tahun_mulai' => 2023,
                'tahun_selesai' => null,
                'deskripsi' => 'Berpartisipasi aktif dalam organisasi himpunan mahasiswa sains dan teknologi',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('pengalaman')->insertBatch($pengalaman);

        // Keahlian
        $keahlian = [
            [
                'biodata_id' => $biodata_id,
                'nama_keahlian' => 'HTML',
                'tingkat' => 'Lanjutan',
                'kategori' => 'Frontend',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'biodata_id' => $biodata_id,
                'nama_keahlian' => 'CSS',
                'tingkat' => 'Lanjutan',
                'kategori' => 'Frontend',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'biodata_id' => $biodata_id,
                'nama_keahlian' => 'JavaScript',
                'tingkat' => 'Menengah',
                'kategori' => 'Frontend',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'biodata_id' => $biodata_id,
                'nama_keahlian' => 'Laravel',
                'tingkat' => 'Menengah',
                'kategori' => 'Backend',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'biodata_id' => $biodata_id,
                'nama_keahlian' => 'CodeIgniter',
                'tingkat' => 'Menengah',
                'kategori' => 'Backend',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'biodata_id' => $biodata_id,
                'nama_keahlian' => 'MySQL',
                'tingkat' => 'Menengah',
                'kategori' => 'Database',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('keahlian')->insertBatch($keahlian);

        // Portofolio
        $portofolio = [
            [
                'biodata_id' => $biodata_id,
                'judul' => 'Web Perpustakaan SMAN 1 Nagrak',
                'deskripsi' => 'Sistem manajemen perpustakaan digital untuk SMA Negeri 1 Nagrak dengan fitur peminjaman buku online, katalog digital, dan laporan otomatis.',
                'teknologi' => 'HTML, CSS, JavaScript, PHP, MySQL',
                'link_demo' => '#',
                'link_github' => 'https://github.com/imansapardy/perpustakaan-sman1nagrak',
                'gambar' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'biodata_id' => $biodata_id,
                'judul' => 'MOOVERS Studio Website',
                'deskripsi' => 'Website company profile untuk studio kreatif MOOVERS dengan desain modern dan responsive, menampilkan portfolio dan layanan yang ditawarkan.',
                'teknologi' => 'HTML, CSS, JavaScript, Bootstrap',
                'link_demo' => '#',
                'link_github' => 'https://github.com/imansapardy/moovers-studio',
                'gambar' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];
        $this->db->table('portofolio')->insertBatch($portofolio);
    }
}