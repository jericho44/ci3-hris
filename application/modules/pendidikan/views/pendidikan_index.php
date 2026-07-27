<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Pendidikan</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data Lembaga, Tingkat, Jurusan, Fakultas, dan Gelar Pendidikan.</p>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="educationTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="institution-tab" data-bs-toggle="tab" data-bs-target="#institution-content" type="button" role="tab">Lembaga</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="level-tab" data-bs-toggle="tab" data-bs-target="#level-content" type="button" role="tab">Tingkat</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="major-tab" data-bs-toggle="tab" data-bs-target="#major-content" type="button" role="tab">Jurusan</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="faculty-tab" data-bs-toggle="tab" data-bs-target="#faculty-content" type="button" role="tab">Fakultas</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="title-tab" data-bs-toggle="tab" data-bs-target="#title-content" type="button" role="tab">Gelar</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="educationTabsContent">

        <!-- 1. Lembaga -->
        <div class="tab-pane fade show active" id="institution-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Lembaga Pendidikan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Lembaga</th>
                                    <th>Alamat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($education_institutions)): ?>
                                    <?php $no = 1; foreach ($education_institutions as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_lembaga']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_lembaga']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($row['alamat'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada data lembaga pendidikan. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Tingkat -->
        <div class="tab-pane fade" id="level-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Tingkat Pendidikan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Tingkat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($education_levels)): ?>
                                    <?php $no = 1; foreach ($education_levels as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_tingkat']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_tingkat']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data tingkat pendidikan. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Jurusan -->
        <div class="tab-pane fade" id="major-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Jurusan Pendidikan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Jurusan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($education_majors)): ?>
                                    <?php $no = 1; foreach ($education_majors as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_jurusan']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_jurusan']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data jurusan pendidikan. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Fakultas -->
        <div class="tab-pane fade" id="faculty-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Fakultas</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Fakultas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($education_faculties)): ?>
                                    <?php $no = 1; foreach ($education_faculties as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_fakultas']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_fakultas']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data fakultas. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Gelar -->
        <div class="tab-pane fade" id="title-content" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title font-weight-bold mb-3" style="color: #374151;">Daftar Gelar Pendidikan</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Kode</th>
                                    <th>Nama Gelar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($education_titles)): ?>
                                    <?php $no = 1; foreach ($education_titles as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['kode_gelar']); ?></span></td>
                                            <td><strong><?php echo htmlspecialchars($row['nama_gelar']); ?></strong></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data gelar pendidikan. Jalankan migrasi untuk sinkronisasi data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
