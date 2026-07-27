<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Lokasi</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data Negara, Provinsi, Kota, Kecamatan, Kelurahan, Lokasi Kerja, dan Kantor Pajak.</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="lokasiTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="negara-tab" data-bs-toggle="tab" data-bs-target="#negara-content" type="button" role="tab">Negara</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="provinsi-tab" data-bs-toggle="tab" data-bs-target="#provinsi-content" type="button" role="tab">Provinsi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="kota-tab" data-bs-toggle="tab" data-bs-target="#kota-content" type="button" role="tab">Kota / Kabupaten</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="kecamatan-tab" data-bs-toggle="tab" data-bs-target="#kecamatan-content" type="button" role="tab">Kecamatan</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="kelurahan-tab" data-bs-toggle="tab" data-bs-target="#kelurahan-content" type="button" role="tab">Kelurahan</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="lokasi-tab" data-bs-toggle="tab" data-bs-target="#lokasi-content" type="button" role="tab">Lokasi Kerja</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="kpp-tab" data-bs-toggle="tab" data-bs-target="#kpp-content" type="button" role="tab">Kantor Pajak</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="lokasiTabsContent">

        <!-- 1. Negara -->
        <div class="tab-pane fade show active" id="negara-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Negara</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Negara</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($countries)): ?>
                                    <?php $no = 1; foreach ($countries as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_negara']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_negara']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data negara. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Provinsi -->
        <div class="tab-pane fade" id="provinsi-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Provinsi</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Provinsi</th>
                                    <th>Negara</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($provinces)): ?>
                                    <?php $no = 1; foreach ($provinces as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_provinsi']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_provinsi']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['kode_negara'] ?: '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data provinsi.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Kota -->
        <div class="tab-pane fade" id="kota-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Kota / Kabupaten</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Kota</th>
                                    <th>Provinsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($cities)): ?>
                                    <?php $no = 1; foreach ($cities as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_kota']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_kota']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['kode_provinsi'] ?: '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data kota.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Kecamatan -->
        <div class="tab-pane fade" id="kecamatan-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Kecamatan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Kecamatan</th>
                                    <th>Kota</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($districts)): ?>
                                    <?php $no = 1; foreach ($districts as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_kecamatan']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_kecamatan']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['kode_kota'] ?: '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data kecamatan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Kelurahan -->
        <div class="tab-pane fade" id="kelurahan-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Kelurahan / Desa</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Kelurahan</th>
                                    <th>Kecamatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($subdistricts)): ?>
                                    <?php $no = 1; foreach ($subdistricts as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_kelurahan']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_kelurahan']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['kode_kecamatan'] ?: '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data kelurahan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Lokasi Kerja -->
        <div class="tab-pane fade" id="lokasi-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Lokasi Kerja</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Lokasi</th>
                                    <th>Alamat</th>
                                    <th>Kota</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($work_locations)): ?>
                                    <?php $no = 1; foreach ($work_locations as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_lokasi']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_lokasi']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['alamat'] ?: '-'); ?></td>
                                            <td><?php echo htmlspecialchars($row['kode_kota'] ?: '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data lokasi kerja.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. Kantor Pajak (KPP) -->
        <div class="tab-pane fade" id="kpp-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Kantor Pajak (KPP)</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode KPP</th>
                                    <th>Nama KPP</th>
                                    <th>Kota</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($tax_offices)): ?>
                                    <?php $no = 1; foreach ($tax_offices as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_kpp']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_kpp']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['kode_kota'] ?: '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data kantor pajak.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="<?php echo base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
