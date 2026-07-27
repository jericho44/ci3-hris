<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Jam Kerja & Libur</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data Paket Jam Kerja, Jam Kerja Khusus, dan Kalender Hari Libur.</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="workTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="workhour-tab" data-bs-toggle="tab" data-bs-target="#workhour-content" type="button" role="tab">Paket Jam Kerja</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="special-tab" data-bs-toggle="tab" data-bs-target="#special-content" type="button" role="tab">Jam Kerja Khusus</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="holiday-tab" data-bs-toggle="tab" data-bs-target="#holiday-content" type="button" role="tab">Kalender Libur</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="workTabsContent">

        <!-- 1. Paket Jam Kerja -->
        <div class="tab-pane fade show active" id="workhour-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Paket Jam Kerja</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Paket</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Pulang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($work_hours)): ?>
                                    <?php $no = 1; foreach ($work_hours as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_jam_kerja']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_jam_kerja']); ?></strong></td>
                                            <td><span class="badge bg-success-subtle text-success"><?php echo htmlspecialchars($row['jam_masuk']); ?></span></td>
                                            <td><span class="badge bg-danger-subtle text-danger"><?php echo htmlspecialchars($row['jam_pulang']); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data paket jam kerja. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Jam Kerja Khusus -->
        <div class="tab-pane fade" id="special-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Jam Kerja Khusus</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Jam Kerja Khusus</th>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Pulang</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($special_work_hours)): ?>
                                    <?php $no = 1; foreach ($special_work_hours as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_jam_kerja_khusus']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_jam_kerja_khusus']); ?></strong></td>
                                            <td><strong><?php echo htmlspecialchars($row['tanggal']); ?></strong></td>
                                            <td><span class="badge bg-success-subtle text-success"><?php echo htmlspecialchars($row['jam_masuk']); ?></span></td>
                                            <td><span class="badge bg-danger-subtle text-danger"><?php echo htmlspecialchars($row['jam_pulang']); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data jam kerja khusus. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Kalender Libur -->
        <div class="tab-pane fade" id="holiday-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Hari Libur & Cuti Bersama</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Tanggal</th>
                                    <th>Keterangan Hari Libur</th>
                                    <th>Kategori</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($calendar_holidays)): ?>
                                    <?php $no = 1; foreach ($calendar_holidays as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><strong class="text-danger"><?php echo htmlspecialchars($row['tanggal']); ?></strong></td>
                                            <td><strong><?php echo htmlspecialchars($row['keterangan']); ?></strong></td>
                                            <td><span class="badge bg-warning text-dark"><?php echo htmlspecialchars($row['kategori'] ?? 'LIBUR_NASIONAL'); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data hari libur. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
