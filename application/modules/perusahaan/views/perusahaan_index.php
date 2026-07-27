<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Perusahaan</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data Badan Usaha dan Perusahaan.</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="companyTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="entity-tab" data-bs-toggle="tab" data-bs-target="#entity-content" type="button" role="tab">Badan Usaha</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="company-tab" data-bs-toggle="tab" data-bs-target="#company-content" type="button" role="tab">Perusahaan</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="companyTabsContent">

        <!-- 1. Badan Usaha -->
        <div class="tab-pane fade show active" id="entity-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Badan Usaha</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Badan Usaha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($business_entities)): ?>
                                    <?php $no = 1; foreach ($business_entities as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_badan_usaha']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_badan_usaha']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data badan usaha. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Perusahaan -->
        <div class="tab-pane fade" id="company-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Perusahaan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Perusahaan</th>
                                    <th>Badan Usaha</th>
                                    <th>Alamat</th>
                                    <th>Telepon</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($companies)): ?>
                                    <?php $no = 1; foreach ($companies as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_perusahaan']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_perusahaan']); ?></strong></td>
                                            <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($row['kode_badan_usaha'] ?? '-'); ?></span></td>
                                            <td><?php echo htmlspecialchars($row['alamat'] ?? '-'); ?></td>
                                            <td><?php echo htmlspecialchars($row['telepon'] ?? '-'); ?></td>
                                            <td><?php echo htmlspecialchars($row['email'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data perusahaan. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
