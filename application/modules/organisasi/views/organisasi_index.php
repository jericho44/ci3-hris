<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Organisasi</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data Cost Center, Level Organisasi, dan Organisasi.</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="orgTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="org-tab" data-bs-toggle="tab" data-bs-target="#org-content" type="button" role="tab" aria-controls="org-content" aria-selected="true">Organisasi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="level-tab" data-bs-toggle="tab" data-bs-target="#level-content" type="button" role="tab" aria-controls="level-content" aria-selected="false">Level Organisasi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="cc-tab" data-bs-toggle="tab" data-bs-target="#cc-content" type="button" role="tab" aria-controls="cc-content" aria-selected="false">Cost Center</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="orgTabsContent">
        
        <!-- 1. Organisasi Tab -->
        <div class="tab-pane fade show active" id="org-content" role="tabpanel" aria-labelledby="org-tab">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title font-weight-bold mb-0" style="color: #374151;">Daftar Organisasi</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 80px;">No</th>
                                    <th>Kode Org</th>
                                    <th>Nama Org</th>
                                    <th>Kode Induk</th>
                                    <th>Level Org</th>
                                    <th>Struktur SO (PDF)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($organizations)): ?>
                                    <?php $no = 1; foreach ($organizations as $org): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($org['kode_org']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($org['nama_org']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($org['kode_induk_org'] ?: '-'); ?></td>
                                            <td><?php echo htmlspecialchars($org['kode_level_org'] ?: '-'); ?></td>
                                            <td>
                                                <?php if ($org['struktur_so_pdf']): ?>
                                                    <a href="<?php echo base_url('uploads/so/' . $org['struktur_so_pdf']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                        <i class="fa fa-file-pdf"></i> Lihat PDF
                                                    </a>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada data organisasi. Jalankan migrasi untuk sinkronisasi data.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Level Organisasi Tab -->
        <div class="tab-pane fade" id="level-content" role="tabpanel" aria-labelledby="level-tab">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title font-weight-bold mb-0" style="color: #374151;">Daftar Level Organisasi</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 80px;">No</th>
                                    <th>Kode Level</th>
                                    <th>Nama Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($levels)): ?>
                                    <?php $no = 1; foreach ($levels as $lvl): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($lvl['kode_level_org']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($lvl['nama_level_org']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada data level organisasi.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Cost Center Tab -->
        <div class="tab-pane fade" id="cc-content" role="tabpanel" aria-labelledby="cc-tab">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title font-weight-bold mb-0" style="color: #374151;">Daftar Cost Center</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 80px;">No</th>
                                    <th>Kode Cost Center</th>
                                    <th>Nama Cost Center</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($cost_centers)): ?>
                                    <?php $no = 1; foreach ($cost_centers as $cc): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($cc['kode_cost_center']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($cc['nama_cost_center']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada data cost center.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Load Bootstrap JS at the end of tab content if not loaded by template -->
<script src="<?php echo base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
