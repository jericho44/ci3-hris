<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Status</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data Jenis Karyawan, Status Kawin, dan Status Payroll.</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="statusTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="employee-tab" data-bs-toggle="tab" data-bs-target="#employee-content" type="button" role="tab">Jenis Karyawan</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="marital-tab" data-bs-toggle="tab" data-bs-target="#marital-content" type="button" role="tab">Status Kawin</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="payroll-tab" data-bs-toggle="tab" data-bs-target="#payroll-content" type="button" role="tab">Status Payroll</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="statusTabsContent">

        <!-- 1. Jenis Karyawan -->
        <div class="tab-pane fade show active" id="employee-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Jenis Karyawan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Status Karyawan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($employee_statuses)): ?>
                                    <?php $no = 1; foreach ($employee_statuses as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_status_karyawan']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_status_karyawan']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data jenis karyawan. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Status Kawin -->
        <div class="tab-pane fade" id="marital-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Status Perkawinan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Status Kawin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($marital_statuses)): ?>
                                    <?php $no = 1; foreach ($marital_statuses as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_status_kawin']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_status_kawin']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data status perkawinan. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Status Payroll -->
        <div class="tab-pane fade" id="payroll-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Status Payroll</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Status Payroll</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($payroll_statuses)): ?>
                                    <?php $no = 1; foreach ($payroll_statuses as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_status_payroll']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_status_payroll']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data status payroll. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
