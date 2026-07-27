<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Business Partner</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data Agama, Hubungan Keluarga, Business Partner, dan Kategori Dokumen.</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="bpTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="agama-tab" data-bs-toggle="tab" data-bs-target="#agama-content" type="button" role="tab">Agama</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="hubungan-tab" data-bs-toggle="tab" data-bs-target="#hubungan-content" type="button" role="tab">Hubungan Keluarga</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="bpartner-tab" data-bs-toggle="tab" data-bs-target="#bpartner-content" type="button" role="tab">Business Partner</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="katdok-tab" data-bs-toggle="tab" data-bs-target="#katdok-content" type="button" role="tab">Kategori Dokumen</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="bpTabsContent">

        <!-- 1. Agama -->
        <div class="tab-pane fade show active" id="agama-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Agama</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Agama</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($religions)): ?>
                                    <?php $no = 1; foreach ($religions as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_agama']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_agama']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data agama. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Hubungan Keluarga -->
        <div class="tab-pane fade" id="hubungan-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Hubungan Keluarga</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Hubungan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($family_relations)): ?>
                                    <?php $no = 1; foreach ($family_relations as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_hubungan']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_hubungan']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data hubungan keluarga.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Business Partner -->
        <div class="tab-pane fade" id="bpartner-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Business Partner</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Partner</th>
                                    <th>Jenis</th>
                                    <th>Telepon</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($business_partners)): ?>
                                    <?php $no = 1; foreach ($business_partners as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_bpartner']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_bpartner']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['jenis_bpartner'] ?: '-'); ?></td>
                                            <td><?php echo htmlspecialchars($row['telepon'] ?: '-'); ?></td>
                                            <td><?php echo htmlspecialchars($row['email'] ?: '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data business partner.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Kategori Dokumen -->
        <div class="tab-pane fade" id="katdok-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Kategori Dokumen</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Kategori</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($document_categories)): ?>
                                    <?php $no = 1; foreach ($document_categories as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_kategori']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_kategori']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['keterangan'] ?: '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data kategori dokumen.</td></tr>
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
