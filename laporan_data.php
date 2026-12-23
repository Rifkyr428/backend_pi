<?php
// Sumber data acuan Laporan Proyek Integrasi I Mahakarya (RAB, Monetisasi, Proyeksi & Sponsor)
function mahakarya_laporan_data(): array {
    $rab_modal_awal = [
        ['kegiatan_utama' => 'Riset & Analisis Kebutuhan', 'kegiatan' => 'Penyebaran Kuesioner Online', 'barang_jasa' => 'Google Form', 'kuantitas' => 2, 'satuan' => 'Hari', 'harga_satuan' => 0, 'jumlah' => 0, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan_utama' => 'Riset & Analisis Kebutuhan', 'kegiatan' => 'Pembuatan Wireframe dan Mockup', 'barang_jasa' => 'Figma Profesional', 'kuantitas' => 2, 'satuan' => 'Bulan', 'harga_satuan' => 260000, 'jumlah' => 520000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan_utama' => 'Pengembangan Platform', 'kegiatan' => 'Database Developer', 'barang_jasa' => 'Arsitektur Database dan Sistem', 'kuantitas' => 1, 'satuan' => 'Paket', 'harga_satuan' => 1600000, 'jumlah' => 1600000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
        ['kegiatan_utama' => 'Pengembangan Platform', 'kegiatan' => 'Frontend', 'barang_jasa' => 'Frontend Development', 'kuantitas' => 1, 'satuan' => 'Paket', 'harga_satuan' => 2500000, 'jumlah' => 2500000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
        ['kegiatan_utama' => 'Pengembangan Platform', 'kegiatan' => 'Backend', 'barang_jasa' => 'Backend Development', 'kuantitas' => 1, 'satuan' => 'Paket', 'harga_satuan' => 1400000, 'jumlah' => 1400000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
        ['kegiatan_utama' => 'Testing dan Debbuging', 'kegiatan' => 'Testing dan Debbuging', 'barang_jasa' => 'Jasa Pengujian dan Perbaikan Sistem', 'kuantitas' => 1, 'satuan' => 'Paket', 'harga_satuan' => 650000, 'jumlah' => 650000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
        ['kegiatan_utama' => 'Operasional Bulanan', 'kegiatan' => 'Penyediaan Layanan Website', 'barang_jasa' => 'Domain, Hosting, dan SSL', 'kuantitas' => 1, 'satuan' => 'Paket', 'harga_satuan' => 1500000, 'jumlah' => 1500000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan_utama' => 'Operasional Bulanan', 'kegiatan' => 'Biaya Iklan Digital', 'barang_jasa' => 'Instagram Ads', 'kuantitas' => 1, 'satuan' => 'Paket', 'harga_satuan' => 600000, 'jumlah' => 600000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
        ['kegiatan_utama' => 'Operasional Bulanan', 'kegiatan' => 'Biaya Iklan Digital', 'barang_jasa' => 'TikTok Ads', 'kuantitas' => 1, 'satuan' => 'Paket', 'harga_satuan' => 900000, 'jumlah' => 900000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan_utama' => 'Operasional Bulanan', 'kegiatan' => 'Desain Poster Digital', 'barang_jasa' => 'Canva Pro', 'kuantitas' => 1, 'satuan' => 'Bulan', 'harga_satuan' => 950000, 'jumlah' => 95000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan_utama' => 'Operasional Bulanan', 'kegiatan' => 'Pembuatan Video Promosi', 'barang_jasa' => 'CapCut Pro', 'kuantitas' => 1, 'satuan' => 'Bulan', 'harga_satuan' => 35000, 'jumlah' => 35000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan_utama' => 'Operasional Bulanan', 'kegiatan' => 'Gaji Admin', 'barang_jasa' => '2 Tenaga Kerja (@Rp3.000.000)', 'kuantitas' => 2, 'satuan' => 'Tenaga Kerja', 'harga_satuan' => 3000000, 'jumlah' => 6000000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan_utama' => 'Operasional Bulanan', 'kegiatan' => 'Maintenance Website', 'barang_jasa' => 'Pengembangan dan Operasional', 'kuantitas' => 1, 'satuan' => 'Bulan', 'harga_satuan' => 400000, 'jumlah' => 400000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
        ['kegiatan_utama' => 'Belanja ATK dan Penunjang', 'kegiatan' => 'Pembelian Bahan Pakai Habis', 'barang_jasa' => 'Paket Data (2 Paket)', 'kuantitas' => 2, 'satuan' => 'Paket', 'harga_satuan' => 150000, 'jumlah' => 300000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
    ];

    $operasional_bulanan = [
        ['kegiatan' => 'Biaya Iklan Digital', 'item' => 'Instagram Ads', 'jumlah' => 600000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
        ['kegiatan' => 'Biaya Iklan Digital', 'item' => 'TikTok Ads', 'jumlah' => 900000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan' => 'Desain Poster Digital', 'item' => 'Canva Pro', 'jumlah' => 95000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan' => 'Pembuatan Video Promosi', 'item' => 'CapCut Pro', 'jumlah' => 35000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan' => 'Gaji Admin', 'item' => '2 Tenaga Kerja', 'jumlah' => 6000000, 'penanggung_jawab' => 'Anisa Dwi Safitri'],
        ['kegiatan' => 'Maintenance Website', 'item' => 'Pengembangan dan Operasional', 'jumlah' => 400000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
        ['kegiatan' => 'Belanja ATK dan Penunjang', 'item' => 'Paket Data (2 Paket)', 'jumlah' => 300000, 'penanggung_jawab' => 'Muhammad Rifky Ramadhan'],
    ];

    $proyeksi_bulanan = [
        ['bulan' => 'Jan', 'transaksi' => 180, 'komisi' => 3600000, 'biaya_layanan' => 900000, 'prioritas' => 350000, 'iklan' => 4225000, 'sponsor' => 1500000, 'total_pendapatan' => 10575000, 'biaya_operasional' => 8330000, 'laba_bersih' => 2245000, 'akumulasi_laba' => 2245000],
        ['bulan' => 'Feb', 'transaksi' => 195, 'komisi' => 3900000, 'biaya_layanan' => 975000, 'prioritas' => 525000, 'iklan' => 4680000, 'sponsor' => 3000000, 'total_pendapatan' => 13080000, 'biaya_operasional' => 8330000, 'laba_bersih' => 4750000, 'akumulasi_laba' => 6995000],
        ['bulan' => 'Mar', 'transaksi' => 190, 'komisi' => 3800000, 'biaya_layanan' => 950000, 'prioritas' => 455000, 'iklan' => 4550000, 'sponsor' => 3000000, 'total_pendapatan' => 12755000, 'biaya_operasional' => 8330000, 'laba_bersih' => 4425000, 'akumulasi_laba' => 11420000],
        ['bulan' => 'Apr', 'transaksi' => 215, 'komisi' => 4300000, 'biaya_layanan' => 1075000, 'prioritas' => 700000, 'iklan' => 5200000, 'sponsor' => 6000000, 'total_pendapatan' => 17275000, 'biaya_operasional' => 8330000, 'laba_bersih' => 8945000, 'akumulasi_laba' => 20365000],
        ['bulan' => 'Mei', 'transaksi' => 210, 'komisi' => 4200000, 'biaya_layanan' => 1050000, 'prioritas' => 875000, 'iklan' => 5525000, 'sponsor' => 6000000, 'total_pendapatan' => 17650000, 'biaya_operasional' => 8330000, 'laba_bersih' => 9320000, 'akumulasi_laba' => 29685000],
        ['bulan' => 'Jun', 'transaksi' => 240, 'komisi' => 4800000, 'biaya_layanan' => 1200000, 'prioritas' => 1050000, 'iklan' => 5850000, 'sponsor' => 7500000, 'total_pendapatan' => 20205000, 'biaya_operasional' => 8330000, 'laba_bersih' => 11875000, 'akumulasi_laba' => 41560000],
        ['bulan' => 'Jul', 'transaksi' => 255, 'komisi' => 5100000, 'biaya_layanan' => 1275000, 'prioritas' => 1225000, 'iklan' => 5980000, 'sponsor' => 7500000, 'total_pendapatan' => 21015000, 'biaya_operasional' => 8330000, 'laba_bersih' => 12685000, 'akumulasi_laba' => 54245000],
        ['bulan' => 'Agu', 'transaksi' => 275, 'komisi' => 5500000, 'biaya_layanan' => 1375000, 'prioritas' => 1400000, 'iklan' => 6110000, 'sponsor' => 6000000, 'total_pendapatan' => 20060000, 'biaya_operasional' => 8330000, 'laba_bersih' => 11730000, 'akumulasi_laba' => 65975000],
        ['bulan' => 'Sep', 'transaksi' => 270, 'komisi' => 5400000, 'biaya_layanan' => 1350000, 'prioritas' => 1330000, 'iklan' => 6045000, 'sponsor' => 7500000, 'total_pendapatan' => 21690000, 'biaya_operasional' => 8330000, 'laba_bersih' => 13360000, 'akumulasi_laba' => 79335000],
        ['bulan' => 'Okt', 'transaksi' => 295, 'komisi' => 5900000, 'biaya_layanan' => 1475000, 'prioritas' => 1575000, 'iklan' => 6240000, 'sponsor' => 7500000, 'total_pendapatan' => 22430000, 'biaya_operasional' => 8330000, 'laba_bersih' => 14100000, 'akumulasi_laba' => 93435000],
        ['bulan' => 'Nov', 'transaksi' => 310, 'komisi' => 6200000, 'biaya_layanan' => 1550000, 'prioritas' => 1680000, 'iklan' => 6370000, 'sponsor' => 7500000, 'total_pendapatan' => 23235000, 'biaya_operasional' => 8330000, 'laba_bersih' => 14905000, 'akumulasi_laba' => 108340000],
        ['bulan' => 'Des', 'transaksi' => 330, 'komisi' => 6600000, 'biaya_layanan' => 1650000, 'prioritas' => 1925000, 'iklan' => 6500000, 'sponsor' => 7500000, 'total_pendapatan' => 24175000, 'biaya_operasional' => 8330000, 'laba_bersih' => 15845000, 'akumulasi_laba' => 124185000],
    ];

    $iklan_sponsor = [
        ['id' => 'SPN-01', 'nama' => 'Bank BRI', 'tipe' => 'Sponsor', 'paket' => 'Platinum Sponsor', 'tarif_label' => 'Rp1.500.000/bulan', 'nilai_kontrak' => 1500000, 'jangkauan' => '8.500', 'status' => 'Aktif', 'periode' => '2026-01-01 s/d 2026-12-31'],
        ['id' => 'SPN-02', 'nama' => 'Gold Partner Utama', 'tipe' => 'Sponsor', 'paket' => 'Gold Sponsor', 'tarif_label' => 'Rp3.000.000/bulan', 'nilai_kontrak' => 3000000, 'jangkauan' => '6.200', 'status' => 'Aktif', 'periode' => '2026-04-01 s/d 2026-12-31'],
        ['id' => 'IKL-01', 'nama' => 'Banner Homepage Besar', 'tipe' => 'Iklan', 'paket' => 'Iklan Besar (Mingguan)', 'tarif_label' => 'Rp500.000/minggu', 'nilai_kontrak' => 2000000, 'jangkauan' => '5.400', 'status' => 'Aktif', 'periode' => '2026-11-01 s/d 2026-11-30'],
        ['id' => 'IKL-02', 'nama' => 'Banner Homepage Kecil', 'tipe' => 'Iklan', 'paket' => 'Iklan Kecil (Harian)', 'tarif_label' => 'Rp50.000/hari', 'nilai_kontrak' => 1500000, 'jangkauan' => '2.800', 'status' => 'Menunggu Approval', 'periode' => '2026-11-01 s/d 2026-11-30'],
    ];

    return [
        'tarif_monetisasi' => [
            'komisi_persen' => 10,
            'biaya_layanan_per_transaksi' => 5000,
            'iklan_kecil_per_hari' => 50000,
            'iklan_besar_per_minggu' => 500000,
            'prioritas_per_bulan' => 35000,
            'sponsor_platinum_per_bulan' => 1500000,
            'sponsor_gold_per_bulan' => 3000000,
        ],
        'ringkasan_rab' => [
            'modal_awal' => 16500000,
            'operasional_bulanan' => 8330000,
            'payback_period_bulan' => 3.57,
            'payback_period_teks' => '3,57 Bulan (sekitar 3 bulan 17 hari)',
            'bep_bulan_ke' => 4,
            'total_laba_bersih_12_bulan' => 124185000,
        ],
        'rab_modal_awal' => $rab_modal_awal,
        'operasional_bulanan' => $operasional_bulanan,
        'proyeksi_bulanan' => $proyeksi_bulanan,
        'iklan_sponsor' => $iklan_sponsor,
    ];
}
