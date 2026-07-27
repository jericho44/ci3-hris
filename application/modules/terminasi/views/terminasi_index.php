<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Data Terminasi</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data parameter Jenis Terminasi dan Alasan Terminasi Karyawan.</p>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 8px;">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $this->session->flashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 8px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $this->session->flashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="terminationTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo $this->input->get('tab') !== 'reason' ? 'active' : ''; ?>" id="type-tab" data-bs-toggle="tab" data-bs-target="#type-content" type="button" role="tab">Jenis Terminasi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo $this->input->get('tab') === 'reason' ? 'active' : ''; ?>" id="reason-tab" data-bs-toggle="tab" data-bs-target="#reason-content" type="button" role="tab">Alasan Terminasi</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="terminationTabsContent">

        <!-- 1. Jenis Terminasi Tab -->
        <div class="tab-pane fade <?php echo $this->input->get('tab') !== 'reason' ? 'show active' : ''; ?>" id="type-content" role="tabpanel">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold m-0" style="color: #374151;">Daftar Jenis Terminasi</h5>
                        <button class="btn btn-primary btn-sm d-flex align-items-center gap-2" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addTypeModal">
                            <i class="bi bi-plus-lg"></i> Tambah Jenis
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Jenis</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th style="width: 150px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($termination_types)): ?>
                                    <?php $no = 1; foreach ($termination_types as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                            <td><span class="text-muted"><?php echo htmlspecialchars($row['description'] ?? '-'); ?></span></td>
                                            <td>
                                                <span class="badge <?php echo $row['status'] === '1' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'; ?>">
                                                    <?php echo $row['status'] === '1' ? 'Aktif' : 'Non-Aktif'; ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <button class="btn btn-outline-primary btn-sm btn-edit-type" data-bs-toggle="modal" data-bs-target="#editTypeModal"
                                                            data-uuid="<?php echo $row['uuid']; ?>"
                                                            data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                            data-description="<?php echo htmlspecialchars($row['description'] ?? ''); ?>">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </button>
                                                    <a href="<?php echo base_url('terminasi/delete_type/' . $row['uuid']); ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data jenis terminasi.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Alasan Terminasi Tab -->
        <div class="tab-pane fade <?php echo $this->input->get('tab') === 'reason' ? 'show active' : ''; ?>" id="reason-content" role="tabpanel">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold m-0" style="color: #374151;">Daftar Alasan Terminasi</h5>
                        <button class="btn btn-primary btn-sm d-flex align-items-center gap-2" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addReasonModal">
                            <i class="bi bi-plus-lg"></i> Tambah Alasan
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Alasan</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th style="width: 150px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($termination_reasons)): ?>
                                    <?php $no = 1; foreach ($termination_reasons as $row): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                            <td><span class="text-muted"><?php echo htmlspecialchars($row['description'] ?? '-'); ?></span></td>
                                            <td>
                                                <span class="badge <?php echo $row['status'] === '1' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'; ?>">
                                                    <?php echo $row['status'] === '1' ? 'Aktif' : 'Non-Aktif'; ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <button class="btn btn-outline-primary btn-sm btn-edit-reason" data-bs-toggle="modal" data-bs-target="#editReasonModal"
                                                            data-uuid="<?php echo $row['uuid']; ?>"
                                                            data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                            data-description="<?php echo htmlspecialchars($row['description'] ?? ''); ?>">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </button>
                                                    <a href="<?php echo base_url('terminasi/delete_reason/' . $row['uuid']); ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data alasan terminasi.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- =========================================================================
MODAL DIALOGS
========================================================================= -->

<!-- Add Type Modal -->
<div class="modal fade" id="addTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?php echo base_url('terminasi/create_type'); ?>" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Tambah Jenis Terminasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Jenis Terminasi <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: PHK, Resign" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-0">
                        <label class="form-label font-weight-bold">Keterangan</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Keterangan opsional..." style="border-radius: 8px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 6px;">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Type Modal -->
<div class="modal fade" id="editTypeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editTypeForm" action="" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Ubah Jenis Terminasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Jenis Terminasi <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_type_name" class="form-control" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-0">
                        <label class="form-label font-weight-bold">Keterangan</label>
                        <textarea name="description" id="edit_type_description" class="form-control" rows="3" style="border-radius: 8px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 6px;">Perbarui</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Add Reason Modal -->
<div class="modal fade" id="addReasonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?php echo base_url('terminasi/create_reason'); ?>" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Tambah Alasan Terminasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Alasan Terminasi <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Mengundurkan Diri Sendiri, Melanggar SP3" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-0">
                        <label class="form-label font-weight-bold">Keterangan</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Keterangan opsional..." style="border-radius: 8px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 6px;">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Reason Modal -->
<div class="modal fade" id="editReasonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editReasonForm" action="" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Ubah Alasan Terminasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Alasan Terminasi <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_reason_name" class="form-control" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-0">
                        <label class="form-label font-weight-bold">Keterangan</label>
                        <textarea name="description" id="edit_reason_description" class="form-control" rows="3" style="border-radius: 8px;"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-3 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="border-radius: 6px;">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm" style="border-radius: 6px;">Perbarui</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Javascript bindings for edit data passing -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Edit Type Bindings
    const editTypeButtons = document.querySelectorAll('.btn-edit-type');
    editTypeButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const uuid = this.getAttribute('data-uuid');
            const name = this.getAttribute('data-name');
            const desc = this.getAttribute('data-description');

            document.getElementById('editTypeForm').setAttribute('action', '<?php echo base_url("terminasi/update_type/"); ?>' + uuid);
            document.getElementById('edit_type_name').value = name;
            document.getElementById('edit_type_description').value = desc;
        });
    });

    // Edit Reason Bindings
    const editReasonButtons = document.querySelectorAll('.btn-edit-reason');
    editReasonButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const uuid = this.getAttribute('data-uuid');
            const name = this.getAttribute('data-name');
            const desc = this.getAttribute('data-description');

            document.getElementById('editReasonForm').setAttribute('action', '<?php echo base_url("terminasi/update_reason/"); ?>' + uuid);
            document.getElementById('edit_reason_name').value = name;
            document.getElementById('edit_reason_description').value = desc;
        });
    });
});
</script>
