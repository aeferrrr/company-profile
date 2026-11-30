<?php
// ── Project Data ──────────────────────────────────────
// 1 entri = 1 project (1 card).
//
// FORMAT A — project sederhana (1 foto), sama seperti data lamamu:
//   ['category'=>'atap','image'=>'atap-sg.webp','title'=>'...','label'=>'Roofing']
//
// FORMAT B — project besar dengan banyak media & sub-bagian:
//   'sections' => [
//       'Nama Section' => [
//           'folder/foto-1.webp',                                   // foto
//           ['video'   => 'folder/tour.mp4', 'poster' => 'folder/poster.webp'], // video lokal
//           ['youtube' => 'dQw4w9WgXcQ'],                            // video YouTube (ID saja)
//       ],
//   ]
//   Tanpa nama section (cukup list)? Pakai 'media' => [ ... ].
//
// Semua path relatif terhadap public/images/projects/
//
// ── Contoh Format B (bercabang) ──────────────────────
// [
//     'category' => 'pipa',
//     'label' => 'Piping',
//     'title' => 'PT. KPCM Industrial Estate With PT. SABI TEHNIK',
//     'cover' => 'piping1.webp',
//     'sections' => [
//         'VIP Room' => [
//             'kn/vip-1.webp',
//             'kn/vip-2.webp',
//             ['video' => 'kn/vip-tour.mp4', 'poster' => 'kn/vip-tour.webp'],
//         ],
//         'Revamping' => [
//             'kn/rev-1.webp',
//             'kn/rev-2.webp',
//         ],
//         'Lobby' => [
//             'kn/lobby-1.webp',
//         ],
//     ],
// ],
//
// ── DAFTAR ISI (urutan sama dengan tombol filter) ────
//   1. Civil & Structural ............ category: civil
//   2. Architecture & Interior ....... category: architecture
//   3. Mechanical Engineering ........ category: mechanical
//   4. Electrical & Instrumentation .. category: electrical
//   5. Project Management ............ category: management
//   6. Flooring ...................... category: flooring
//   7. Design Concept ................ category: concept
//
// Format A = 1 foto  |  Format B = banyak media / bercabang
return [

    // ═════════════════════════════════════════════════════
    // 1. CIVIL & STRUCTURAL                  category: civil
    // ═════════════════════════════════════════════════════
    // CIVIL TYPE (B)
    [
        'category' => 'civil',
        'label' => 'Civil Engineering',
        'title' => 'Civil Engineering - Chipyard Area - Kertas Nusantara - Kalimantan 2025-2026',
        'cover' => 'civil-chipyard1.webp',
        'sections' => [
            'Existing Documentation' => [
                'civil-chipyard1.webp',
                'civil-chipyard2.webp',
                'civil-chipyard3.webp',
                'civil-chipyard4.webp',
                'civil-chipyard5.webp',
                'civil-chipyard6.webp',
                'civil-chipyard7.webp',
                'civil-bachingplant1.webp',
                'civil-bachingplant2.webp',
                'civil-pengukuran.webp',
            ],
            'Batching Plant' => [
                'chipyard/01_Batching_Plant/Before/H02_01_silo_dan_kantor.jpeg',
                'chipyard/01_Batching_Plant/Before/H02_02_area_tanah_dan_silo.jpeg',
                'chipyard/01_Batching_Plant/Before/H02_03_hopper_lama.jpeg',
                'chipyard/01_Batching_Plant/Before/H03_01_silo_lama.jpeg',
                'chipyard/01_Batching_Plant/Before/H03_02_loader_dan_dump_truck.jpeg',
                'chipyard/01_Batching_Plant/Before/H03_03_loader_di_area_silo.jpeg',
                'chipyard/01_Batching_Plant/Before/H04_01_panorama_batching_plant_lama.jpeg',
                'chipyard/01_Batching_Plant/Repair/H05_01_pengelasan_pelat.jpeg',
                'chipyard/01_Batching_Plant/Repair/H05_02_pengecatan_rangka_hopper.jpeg',
                'chipyard/01_Batching_Plant/Repair/H05_03_pekerjaan_malam.jpeg',
                'chipyard/01_Batching_Plant/Repair/H06_01_perbaikan_rangka_hopper.jpeg',
                'chipyard/01_Batching_Plant/Repair/H06_02_tangki_merah.jpeg',
                'chipyard/01_Batching_Plant/Repair/H06_03_pekerjaan_hopper_malam.jpeg',
                'chipyard/01_Batching_Plant/Repair/H07_01_silo_dengan_rangka_hijau.jpeg',
                'chipyard/01_Batching_Plant/Repair/H07_02_hopper_setelah_pengecatan.jpeg',
                'chipyard/01_Batching_Plant/Repair/H07_03_perbaikan_atap_kantor.jpeg',
                'chipyard/01_Batching_Plant/After/H08_01_panorama_batching_plant_setelah_perbaikan.jpeg',
            ],
            'Batching Plant Office' => [
                'chipyard/02_Kantor_Batching_Plant/H09_01_fasad_sebelum_renovasi.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H09_02_pekerjaan_kusen.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H09_03_renovasi_dinding.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H10_01_pengecatan_lis_atap.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H10_02_pengecatan_plafon.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H10_03_pekerjaan_atap.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H10_04_interior_sebelum_renovasi.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H11_01_pemasangan_rangka_kanopi.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H11_02_pekerjaan_rangka_atap.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H11_03_renovasi_kanopi.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H12_01_rangka_dinding_luar.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H12_02_dinding_setelah_pengecatan.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H12_03_pemasangan_panel_dinding.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H13_01_interior_sebelum.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H13_02_interior_setelah.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H13_03_perbaikan_plafon.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H14_01_fasad_kantor_setelah_renovasi.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H15_01_rangka_pos.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H15_02_pos_jaga.jpeg',
                'chipyard/02_Kantor_Batching_Plant/H15_03_progres_dinding_pos.jpeg',
            ],
            'Material Supply & Logistics' => [
                'chipyard/03_Material/Split_dan_Pasir/H16_01_excavator_bongkar_material_senja.jpeg',
                'chipyard/03_Material/Split_dan_Pasir/H17_01_tim_bongkar_material_malam.jpeg',
                'chipyard/03_Material/Split_dan_Pasir/H17_02_excavator_dan_truk.jpeg',
                'chipyard/03_Material/Split_dan_Pasir/H17_03_truk_material_malam.jpeg',
                'chipyard/03_Material/Loading_Jetty_KN/H18_01_excavator_loading_malam.jpeg',
                'chipyard/03_Material/Loading_Jetty_KN/H19_01_loading_agregat_malam.jpeg',
                'chipyard/03_Material/Loading_Jetty_KN/H19_02_dump_truck_bongkar.jpeg',
                'chipyard/03_Material/Loading_Jetty_KN/H19_03_stockpile_malam.jpeg',
                'chipyard/03_Material/Split_dan_Pasir/H20_01_tim_di_jetty.jpeg',
                'chipyard/03_Material/Split_dan_Pasir/H20_02_dump_truck_bongkar_split.jpeg',
                'chipyard/03_Material/Split_dan_Pasir/H20_03_excavator_di_stockpile.jpeg',
                'chipyard/03_Material/Split_dan_Pasir/H21_01_wheel_loader_stockpile.jpeg',
                'chipyard/03_Material/Semen/H22_01_crane_dan_truk_semen.jpeg',
                'chipyard/03_Material/Semen/H22_02_pengangkatan_jumbo_bag.jpeg',
                'chipyard/03_Material/Semen/H23_01_crane_di_area_penyimpanan.jpeg',
                'chipyard/03_Material/Semen/H23_02_loading_semen_ke_truk.jpeg',
                'chipyard/03_Material/Semen/H24_01_pemindahan_semen_di_gudang.jpeg',
                'chipyard/03_Material/Semen/H24_02_stok_jumbo_bag_gudang.jpeg',
                'chipyard/03_Material/Loading_Jetty_KN/H25_01_loading_jumbo_bag_malam.jpeg',
                'chipyard/03_Material/Semen/H27_01_excavator_bongkar_semen_malam.jpeg',
                'chipyard/03_Material/Semen/H27_02_excavator_di_stockpile_semen.jpeg',
                'chipyard/03_Material/Semen/H28_01_unloading_jumbo_bag.jpeg',
                'chipyard/03_Material/Semen/H29_01_penyimpanan_material_tertutup_terpal.jpeg',
                'chipyard/03_Material/Wiremesh/H30_01_kapal_pengangkut.jpeg',
                'chipyard/03_Material/Wiremesh/H30_02_stok_wiremesh_di_kapal.jpeg',
                'chipyard/03_Material/Wiremesh/H31_01_pemindahan_wiremesh_ke_chipyard.jpeg',
                'chipyard/03_Material/Wiremesh/H32_01_area_material_dan_crane.jpeg',
            ],
            'Project Team' => [
                'chipyard/04_Tim_Proyek/H26_01_tim_batching_plant_malam.jpeg',
                'chipyard/04_Tim_Proyek/H44_01_tim_chipyard_senja.jpeg',
                'chipyard/04_Tim_Proyek/H45_01_foto_bersama_tim_chipyard_malam.jpeg',
            ],
            'Chipyard Construction' => [
                'chipyard/05_Chipyard/H33_01_panorama_chipyard.jpeg',
                'chipyard/05_Chipyard/Survey/H34_01_survey_area.jpeg',
                'chipyard/05_Chipyard/Survey/H34_02_pengukuran_tim.jpeg',
                'chipyard/05_Chipyard/Survey/H34_03_pengukuran_alat_survey.jpeg',
                'chipyard/05_Chipyard/Persiapan_Lahan/H35_01_vibro_roller.jpeg',
                'chipyard/05_Chipyard/Persiapan_Lahan/H35_02_wheel_loader.jpeg',
                'chipyard/05_Chipyard/Formwork/H36_01_tim_di_jalur_bekisting.jpeg',
                'chipyard/05_Chipyard/Formwork/H36_02_bekisting_sisi.jpeg',
                'chipyard/05_Chipyard/Formwork/H36_03_bekisting_dan_wiremesh.jpeg',
                'chipyard/05_Chipyard/Joint_Checklist/H37_01_pengukuran_wiremesh.jpeg',
                'chipyard/05_Chipyard/Joint_Checklist/H37_02_inspeksi_wiremesh.jpeg',
                'chipyard/05_Chipyard/Joint_Checklist/H37_03_area_wiremesh.jpeg',
                'chipyard/05_Chipyard/Pouring/H38_01_truck_mixer_batching_plant.jpeg',
                'chipyard/05_Chipyard/Pouring/H38_02_persiapan_pengecoran.jpeg',
                'chipyard/05_Chipyard/Pouring/H38_03_pengecoran_wiremesh.jpeg',
                'chipyard/05_Chipyard/Pouring/H39_01_truck_mixer_malam.jpeg',
                'chipyard/05_Chipyard/Pouring/H39_02_pengecoran_malam.jpeg',
                'chipyard/05_Chipyard/Pouring/H39_03_tim_pengecoran_malam.jpeg',
                'chipyard/05_Chipyard/Inspeksi/H40_01_kunjungan_area_beton.jpeg',
                'chipyard/05_Chipyard/Inspeksi/H40_02_diskusi_tim_lapangan.jpeg',
                'chipyard/05_Chipyard/Inspeksi/H41_01_pengawasan_pengecoran.jpeg',
                'chipyard/05_Chipyard/Inspeksi/H41_02_pekerja_dan_truck_mixer.jpeg',
                'chipyard/05_Chipyard/Finishing/H42_01_permukaan_beton_basah.jpeg',
                'chipyard/05_Chipyard/Finishing/H42_02_penyiraman_area_beton.jpeg',
                'chipyard/05_Chipyard/Finishing/H43_01_truk_air_dan_selang.jpeg',
                'chipyard/05_Chipyard/Finishing/H43_02_penyiraman_beton.jpeg',
                'chipyard/05_Chipyard/Finishing/H43_03_truk_air_di_chipyard.jpeg',
                'chipyard/05_Chipyard/Finishing/H43_04_panorama_area_beton.jpeg',
                'chipyard/05_Chipyard/After/H46_01_north_chipyard.jpeg',
                'chipyard/05_Chipyard/After/H47_01_south_chipyard.jpeg',
            ],
            'Fly Ash Silo Foundation' => [
                'chipyard/06_Fly_Ash_Silo_Foundation/H48_01_struktur_silo_dan_pondasi.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Survey/H49_01_foto_tim_survey.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Survey/H49_02_survey_area_pabrik.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Survey/H49_03_diskusi_survey.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Excavation/H50_01_pemeriksaan_izin_galian.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Excavation/H50_02_diskusi_izin_kerja.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Excavation/H50_03_excavator_area_galian.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Excavation/H51_01_excavator_memuat_dump_truck.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Excavation/H51_02_galian_dan_truk.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Excavation/H51_03_excavator_di_tepi_galian.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Excavation/H52_01_pengukuran_galian.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Excavation/H52_02_galian_tergenang.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Dewatering/H53_01_genangan_galian.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Dewatering/H53_02_pekerja_di_tepi_genangan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Dewatering/H53_03_pengurasan_air.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Dewatering/H53_04_tim_dewatering.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H54_01_persiapan_dasar_pondasi.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H54_02_pemasangan_besi.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H54_03_progres_tulangan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H54_04_anyaman_tulangan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Pouring/H55_01_beton_di_atas_tulangan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Pouring/H55_02_truck_mixer_di_tepi_galian.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Pouring/H55_03_pengecoran_pondasi.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Pouring/H55_04_pengawasan_pengecoran.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Inspeksi/H56_01_inspeksi_pondasi.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Inspeksi/H56_02_diskusi_di_tepi_galian.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Backfill/H57_01_dump_truck_urugan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Backfill/H57_02_tanah_urugan_pondasi.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Backfill/H57_03_pekerja_meratakan_urugan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H58_01_perakitan_tulangan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H58_02_tim_pemasangan_tulangan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H58_03_pekerja_di_atas_tulangan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H59_01_area_tulangan_pondasi.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H59_02_detail_tulangan_dan_pekerja.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Rebar/H60_01_hasil_pemasangan_tulangan.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Pouring/H61_01_pengecoran_pelat_pondasi.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Pouring/H62_01_tim_pengecoran.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Pouring/H62_02_aliran_beton_truck_mixer.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Pouring/H62_03_hasil_cor_pelat.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Formwork/H63_01_bekisting_kolom.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/Formwork/H63_02_bekisting_pedestal.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/After/H64_01_hasil_pondasi_silo.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/After/H65_01_detail_pondasi_dan_pekerja.jpeg',
                'chipyard/06_Fly_Ash_Silo_Foundation/After/H65_02_struktur_silo_setelah_pekerjaan.jpeg',
            ],
            'Coal Storage Concrete' => [
                'chipyard/07_Coal_Storage_Concrete/Survey/H67_01_foto_tim_survey.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Survey/H67_02_survey_lahan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Survey/H67_03_pengukuran_lahan.jpeg',
                // 'chipyard/07_Coal_Storage_Concrete/Survey/H68_01_peta_area_coal_storage_di_monitor.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Compacting/H69_01_lahan_setelah_perataan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Compacting/H69_02_alat_berat_di_lahan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Compacting/H69_03_proses_pemadatan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Compacting/H69_04_progres_pemadatan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Formwork/H70_01_pekerjaan_bekisting.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Formwork/H70_02_area_bekisting.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Formwork/H70_03_persiapan_pelat.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Formwork/H70_04_tim_di_area_bekisting.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Checklist/H71_01_inspeksi_tulangan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Checklist/H71_02_pengukuran_bekisting.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Checklist/H71_03_inspeksi_permukaan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Checklist/H71_04_detail_pemeriksaan_tulangan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Checklist/H72_01_diskusi_tim_inspeksi.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Checklist/H72_02_koordinasi_lapangan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Pouring/H73_01_tim_pengecoran.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Pouring/H73_02_truck_mixer_di_area_cor.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Pouring/H73_03_pengecoran_pelat.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Pouring/H74_01_truck_mixer_dan_tim.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Pouring/H74_02_permukaan_beton_baru.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Pouring/H74_03_perataan_beton.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Cleaning/H75_01_pembersihan_permukaan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Cleaning/H75_02_area_beton_dan_terpal.jpeg',
                'chipyard/07_Coal_Storage_Concrete/Cleaning/H75_03_tim_pembersihan.jpeg',
                'chipyard/07_Coal_Storage_Concrete/After/H76_01_hasil_area_beton.jpeg',
                'chipyard/07_Coal_Storage_Concrete/After/H76_02_panorama_coal_storage.jpeg',
            ],
        ],
    ],
    // Civil
    ['category' => 'civil', 'image' => 'roadwork.webp', 'title' => 'Road Work - Jakarta Utara', 'label' => 'Civil Works'],
    //civil-roofing
    ['category' => 'civil', 'image' => 'atap-pungkook.webp', 'title' => 'PT Pungkook Indonesia One', 'label' => 'Roofing'],
    ['category' => 'civil', 'image' => 'atap-sg.webp', 'title' => 'PT Semarang Garment', 'label' => 'Roofing'],
    ['category' => 'civil', 'image' => 'atap-pekerjaan.webp', 'title' => 'Pekerjaan Atap', 'label' => 'Roofing'],

    // ═════════════════════════════════════════════════════
    // 2. ARCHITECTURE & INTERIOR       category: architecture
    // ═════════════════════════════════════════════════════

    // ARCHITECTURE TYPE (B) - KN
    [
        'category' => 'architecture',
        'label' => 'Architecture',
        'title' => '2026 Interior & Exterior - Kertas Nusantara - Kalimantan',
        'cover' => 'exterior-kn1.webp',
        'sections' => [
            'Exterior' => [
                'exterior-kn1.webp',
                'exterior-kn2.webp',
            ],
            'Interior' => [
                'interior-kn1.webp',
                // 'interior-kn2.webp',
                'interior-kn3.webp',
                'interior-kn4.webp',
                'interior-kn5.webp',
                'interior-kn6.webp',
                'interior-kn7.webp',
                'interior-kn8.webp',
            ],
            'VIP Room' => [
                'interior-vipkn.webp'
            ],
        ],
    ],

    // Interior
    ['category' => 'architecture', 'image' => 'interior-bidakara.webp', 'title' => 'Interior - Bidakara', 'label' => 'Interior'],

    // Architecture
    ['category' => 'architecture', 'image' => 'architecture-bungalow1.webp', 'title' => 'Seed Resort, Rote, 9 bungalows, PT Santic Sari Dewi, 2015–2016', 'label' => 'Architecture'],
    ['category' => 'architecture', 'image' => 'architecture-bungalow2.webp', 'title' => 'Sudamala Resort, Seraya, 23 bungalows, PT Griya Usaha, 2014–2015', 'label' => 'Architecture'],

    // ═════════════════════════════════════════════════════
    // 3. MECHANICAL ENGINEERING          category: mechanical
    // ═════════════════════════════════════════════════════

    // Piping
    ['category' => 'mechanical', 'image' => 'piping-balikpapan.webp', 'title' => 'Piping RDMP Balikpapan', 'label' => 'Mechanical Engineering'],

    // MECHANICAL TYPE (B)
    [
        'category' => 'mechanical',
        'label' => 'Mechanical Engineering',
        'title' => 'PT. KPCM Industrial Estate With PT. SABI TEHNIK',
        'cover' => 'sabipiping3.webp',
        'sections' => [
            'Installation' => [
                'sabipiping2.webp',
                'sabipiping3.webp',
                'sabipiping5.webp',
            ],
            'Supply' => [
                'sabipiping1.webp',
                'sabipiping4.webp',
            ],
        ],
    ],


    // ═════════════════════════════════════════════════════
    // 4. ELECTRICAL & INSTRUMENTATION    category: electrical
    // ═════════════════════════════════════════════════════

    // Electrical
    ['category' => 'electrical', 'image' => 'electrical-batara.webp', 'title' => 'Electrical, PG Rendeng', 'label' => 'Electrical'],
    ['category' => 'electrical', 'image' => 'electrical-jawapower.webp', 'title' => 'Switchgear Installation PT Jawa Power, 2021', 'label' => 'Electrical'],


    // ═════════════════════════════════════════════════════
    // 5. PROJECT MANAGEMENT              category: management
    // ═════════════════════════════════════════════════════

    // Construction
    ['category' => 'management', 'image' => 'construction1.webp', 'title' => 'Koordinasi dan Briefing Lapangan', 'label' => 'Construction & Management'],
    ['category' => 'management', 'image' => 'construction3.webp', 'title' => 'Inspeksi Struktur dan Progress Proyek', 'label' => 'Construction & Management'],


    // ═════════════════════════════════════════════════════
    // 6. FLOORING                          category: flooring
    // ═════════════════════════════════════════════════════

    // Epoxy
    ['category' => 'flooring', 'image' => 'epoxy-concrete.webp', 'title' => 'Concrete Polishing', 'label' => 'Flooring'],
    ['category' => 'flooring', 'image' => 'flooring-1.webp', 'title' => 'Area Penyimpanan', 'label' => 'Flooring'],
    ['category' => 'flooring', 'image' => 'flooring-2.webp', 'title' => 'Aplikasi Lapisan Epoxy', 'label' => 'Flooring'],


    // ═════════════════════════════════════════════════════
    // 7. DESIGN CONCEPT                     category: concept
    // ═════════════════════════════════════════════════════
    [
        'category' => 'concept',
        'label' => 'Design Concept',
        'title' => 'KS Club Cafe & Lounge 2 - Concept Design',
        'cover' => 'concept-ksclub1.webp',
        'sections' => [
            'Desain Concept' => [
                'concept-ksclub1.webp',
                'concept-ksclub2.webp',
                'concept-ksclub3.webp',
                'concept-ksclub4.webp',
            ],
        ],
    ],
    [
        'category' => 'concept',
        'label' => 'Design Concept',
        'title' => 'KS Club Cafe & Lounge - Concept Design',
        'cover' => 'concept-dasoni1.webp',
        'sections' => [
            'Desain Concept' => [
                'concept-dasoni1.webp',
                'concept-dasoni0.webp',
            ],
        ],
    ],
    [
        'category' => 'concept',
        'label' => 'Design Concept',
        'title' => 'Villa Cikeas 2013 - Concept Design',
        'cover' => 'concept-villa-pool-waterfall.webp',
        'sections' => [
            'Denah' => [
                'concept-villa-denah-lt1.webp',
            ],
            'Pool & Waterfall' => [
                'concept-villa-pool-waterfall.webp',
            ],
            'Interior' => [
                'concept-villa-dining-room.webp',
                'concept-villa-kitchen-island.webp',
                'concept-villa-zen-living1.webp',
                'concept-villa-zen-living2.webp',
                'concept-villa-guest-room.webp',
            ],
            'Lantai 2' => [
                'concept-villa-master-bedroom.webp',
                'concept-villa-master-bedroom-perspektif.webp',
                'concept-villa-kamar-reguler.webp',
                'concept-villa-kamar-reguler-perspektif.webp',
                'concept-villa-ruang-tengah-perspektif.webp',
                'concept-villa-ruang-tengah-option2.webp',
            ],
            'Toilet' => [
                'concept-villa-toilet-master.webp',
                'concept-villa-toilet-kamar-reguler.webp',
            ],
            '3D Tour' => [
                ['video' => 'concept-villa-3d-tour.webm', 'poster' => 'concept-villa-3d-tour-poster.webp'],
            ],
        ],
    ],
    // CONCEPT DESAIN TYPE (A)
    ['category' => 'concept', 'image' => 'concept-mezzanine.webp', 'title' => 'Solo - Mezzanine', 'label' => 'Design Concept'],

    // CONCEPT DESAIN TYPE (B)



    [
        'category' => 'concept',
        'label' => 'Design Concept',
        'title' => 'Project SPA and Sauna pasaraya Blok M - Concept Design',
        'cover' => 'concept-spa1.webp',
        'sections' => [
            'Lobby & Reception' => [
                'concept-spa1.webp',
                'concept-spa2.webp',
                'concept-spa3.webp',
            ],
            'Lounge & Bar' => [
                'concept-spa4.webp',
                'concept-spa5.webp',
                'concept-spa6.webp',
            ],
            'Relaxation Room' => [
                'concept-spa7.webp',
                'concept-spa8.webp',
            ],
            'Locker & Gym Area' => [
                'concept-spa9.webp',
                'concept-spa10.webp',
                'concept-spa11.webp',
            ],
            'Treatment Room' => [
                'concept-spa12.webp',
                'concept-spa13.webp',
                'concept-spa14.webp',
                'concept-spa15.webp',
            ],
            'VIP Room' => [
                'concept-spa16.webp',
                'concept-spa17.webp',
                'concept-spa18.webp',
            ],
            'Pool Area' => [
                'concept-spa19.webp',
                'concept-spa20.webp',
                'concept-spa21.webp',
            ],
            'Sauna' => [
                'concept-spa22.webp',
                'concept-spa23.webp',
                'concept-spa24.webp',
                'concept-spa25.webp',
                'concept-spa26.webp',
            ],
            'Shower & Body Scrub' => [
                'concept-spa27.webp',
                'concept-spa28.webp',
                'concept-spa29.webp',
                'concept-spa30.webp',
            ],
            'Locker Room' => [
                'concept-spa31.webp',
                'concept-spa32.webp',
                'concept-spa33.webp',
                'concept-spa34.webp',
                'concept-spa35.webp',
                'concept-spa36.webp',
            ],
        ],
    ],
    [
        'category' => 'concept',
        'label' => 'Design Concept',
        'title' => 'SK Plasma 2025 Interior Concept - Concept Design',
        'cover' => 'concept-sk1.webp',
        'sections' => [
            'Lobby & Reception' => [
                'concept-sk2.webp',
                'concept-sk3.webp',
                'concept-sk4.webp',
                'concept-sk5.webp',
                'concept-sk11.webp',
                'concept-sk12.webp',
                'concept-sk13.webp',
            ],
            'Trainee Room & Canteen' => [
                'concept-sk1.webp',
                'concept-sk6.webp',
                'concept-sk7.webp',
                'concept-sk8.webp',
                'concept-sk9.webp',
            ],
            'Meeting Room' => [
                'concept-sk10.webp',
                'concept-sk14.webp',
                'concept-sk17.webp',
                'concept-sk18.webp',
            ],
            'Ruang Direktur' => [
                'concept-sk16.webp',
                'concept-sk19.webp',
                'concept-sk20.webp',
            ],
            'Tangga' => [
                'concept-sk15.webp',
            ],
        ],
    ],
    [
        'category' => 'concept',
        'label' => 'Design Concept',
        'title' => 'Cinema Harapan Indah - Concept Design',
        'cover' => 'concept-hi1.webp',
        'sections' => [
            'Desain Concept' => [
                'concept-hi1.webp',
                'concept-hi2.webp',
            ],
        ],
    ],
];