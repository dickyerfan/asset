-- Mapping golongan aset ke blok Jurnal Umum.
-- Urutan mengikuti jurnal aplikasi lama (Bangunan, Peralatan, Kendaraan,
-- Inventaris, Pengolahan, Sumber, Pompa, Transmisi & Distribusi).
-- Tanah tidak disusutkan sehingga tidak punya blok jurnal.

DELETE FROM asset_baru_perkiraan;

INSERT INTO asset_baru_perkiraan (kategori, nama_perkiraan, golongan, kelompok, urutan) VALUES
('Bangunan',              'Akumulasi Penyusutan Gedung',              'Bangunan/Gedung',                    NULL, 1),
('Peralatan',             'Akumulasi Penyusutan Peralatan',           'Peralatan/Perlengkapan',             NULL, 2),
('Kendaraan',             'Akumulasi Penyusutan Kendaraan',           'Kendaraan/Alat Angkut',              NULL, 3),
('Inventaris',            'Akumulasi Penyusutan Inventaris',          'Inventaris/Perabotan Kantor',        NULL, 4),
('Pengolahan',            'Akumulasi Penyusutan Pengolahan',          'Instalasi Pengolahan Air',           NULL, 5),
('Sumber',                'Akumulasi Penyusutan Sumber',              'Instalasi Sumber',                   NULL, 6),
('Pompa',                 'Akumulasi Penyusutan Pompa',               'Instalasi Pompa',                    NULL, 7),
('Transmisi & Distribusi','Akumulasi Penyusutan Transmisi & Distribusi','Instalasi Transmisi & Distribusi', NULL, 8);
