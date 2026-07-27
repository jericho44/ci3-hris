# Catatan Progress: Porting Master Data eabsensi-aot → fresh

> Terakhir diperbarui: 2026-07-24

---

## ✅ Selesai

### 1. Modul Organisasi (`application/modules/organisasi/`)
| Komponen | File |
|---|---|
| SQL Schema | [create_master_tables.sql](file:///C:/laragon/www/fresh/database/migrations/create_master_tables.sql) |
| Models | `M_org_level`, `M_organization`, `M_cost_center` |
| Libraries | `OrgLevelResource`, `OrgResource`, `CostCenterResource` |
| Controllers | `Api.php`, `Organisasi.php` |
| Views | `organisasi_index.php` (3 tab) |
| Tabel MySQL | `org_levels`, `organizations`, `cost_centers` |
| Oracle Source | `M_LEVELORGANISASI`, `M_ORGANISASI`, `M_COSTCENTER` |

---

### 2. Modul Jabatan (`application/modules/jabatan/`)
| Komponen | File |
|---|---|
| SQL Schema | [create_master_tables.sql](file:///C:/laragon/www/fresh/database/migrations/create_master_tables.sql) |
| Models | `M_job_level`, `M_job`, `M_job_requirement` |
| Libraries | `JobLevelResource`, `JobResource`, `JobRequirementResource` |
| Controllers | `Api.php`, `Jabatan.php` |
| Views | `jabatan_index.php` (3 tab) |
| Tabel MySQL | `job_levels`, `jobs`, `job_requirements` |
| Oracle Source | `M_LEVELJABATAN`, `M_JABATAN`, `M_PERSYARATAN` |

---

### 3. Modul Lokasi (`application/modules/lokasi/`)
| Komponen | File |
|---|---|
| SQL Schema | [create_location_tables.sql](file:///C:/laragon/www/fresh/database/migrations/create_location_tables.sql) |
| Models | `M_country`, `M_province`, `M_city`, `M_district`, `M_subdistrict`, `M_work_location`, `M_tax_office` |
| Libraries | `CountryResource`, `ProvinceResource`, `CityResource`, `DistrictResource`, `SubdistrictResource`, `WorkLocationResource`, `TaxOfficeResource` |
| Controllers | `Api.php`, `Lokasi.php` |
| Views | `lokasi_index.php` (7 tab) |
| Tabel MySQL | `countries`, `provinces`, `cities`, `districts`, `subdistricts`, `work_locations`, `tax_offices` |
| Oracle Source | `M_NEGARA`, `M_PROPINSI`, `M_KOTA`, `M_KECAMATAN`, `M_KELURAHAN`, `M_LOKASI`, `M_KPP` |

---

### 4. Modul Business Partner (`application/modules/business_partner/`)
| Komponen | File |
|---|---|
| SQL Schema | [create_business_partner_tables.sql](file:///C:/laragon/www/fresh/database/migrations/create_business_partner_tables.sql) |
| Models | `M_religion`, `M_family_relation`, `M_business_partner`, `M_document_category` |
| Libraries | `ReligionResource`, `FamilyRelationResource`, `BusinessPartnerResource`, `DocumentCategoryResource` |
| Controllers | `Api.php`, `Business_partner.php` |
| Views | `business_partner_index.php` (4 tab) |
| Tabel MySQL | `religions`, `family_relations`, `business_partners`, `document_categories` |
| Oracle Source | `M_AGAMA`, `M_RELASI`, `M_BPARTNER`, `M_KATDOK` |

---

## ⏳ Belum Dikerjakan

| No | Modul | Sub-data |
|---|---|---|
| 5 | Status | Jenis Karyawan, Status Kawin, Status Payroll |
| 6 | Pendidikan | Lembaga, Tingkat, Jurusan, Fakultas, Gelar |
| 7 | Perusahaan | Badan Usaha, Perusahaan |
| 8 | Jam Kerja & Kalender Libur | Paket Jam Kerja, Jam Kerja Khusus, Kalender Libur |
| 9 | Terminasi | Jenis Terminasi, Alasan Terminasi |
| 10 | Kompensasi & Penghargaan | Jenis Kompensasi, Jenis Penghargaan |

---

## Infrastruktur Pendukung

| File | Keterangan |
|---|---|
| [Migrate.php](file:///C:/laragon/www/fresh/application/controllers/Migrate.php) | Script migrasi Oracle → MySQL (interaktif, review dulu sebelum run) |
| [database.php](file:///C:/laragon/www/fresh/application/config/database.php) | Konfigurasi DB MySQL (`hris`) & Oracle (`hris` group) |

### Cara Jalankan Migrasi Data Manual (CLI)
```bash
# Cek status semua tabel
php index.php migrate

# Per tabel (setelah SQL schema dieksekusi di MySQL)
php index.php migrate run M_LEVELORGANISASI
php index.php migrate run M_ORGANISASI
php index.php migrate run M_COSTCENTER
php index.php migrate run M_LEVELJABATAN
php index.php migrate run M_JABATAN
php index.php migrate run M_PERSYARATAN

php index.php migrate run M_NEGARA
php index.php migrate run M_PROPINSI
php index.php migrate run M_KOTA
php index.php migrate run M_KECAMATAN
php index.php migrate run M_KELURAHAN
php index.php migrate run M_LOKASI
php index.php migrate run M_KPP

php index.php migrate run M_AGAMA
php index.php migrate run M_RELASI
php index.php migrate run M_BPARTNER
php index.php migrate run M_KATDOK
```

### SQL Schema yang Perlu Dieksekusi di MySQL (`hris`)
1. [create_master_tables.sql](file:///C:/laragon/www/fresh/database/migrations/create_master_tables.sql) — Organisasi & Jabatan
2. [create_location_tables.sql](file:///C:/laragon/www/fresh/database/migrations/create_location_tables.sql) — Lokasi
3. [create_business_partner_tables.sql](file:///C:/laragon/www/fresh/database/migrations/create_business_partner_tables.sql) — Business Partner

---

## Arsitektur HMVC yang Digunakan

```
application/modules/<nama_modul>/
├── controllers/
│   ├── Api.php              ← REST API endpoint (JSON, JWT-protected)
│   └── <NamaModul>.php      ← Web controller (session auth)
├── models/
│   └── M_<entity>.php       ← Model per tabel
├── libraries/
│   └── <Entity>Resource.php ← API transformer (extends BaseResource)
└── views/
    └── <modul>_index.php    ← Tampilan web (tab layout)
```

> [!NOTE]
> Semua query migrasi **TIDAK dijalankan otomatis**. Review file SQL dan Migrate.php terlebih dahulu sebelum eksekusi.
