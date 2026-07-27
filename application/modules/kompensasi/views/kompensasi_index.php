<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Kompensasi & Penghargaan</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data parameter Jenis Kompensasi Karyawan dan Jenis Penghargaan.</p>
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
    <ul class="nav nav-tabs mb-4" id="compensationTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo $this->input->get('tab') !== 'award' ? 'active' : ''; ?>" id="compensation-tab" data-bs-toggle="tab" data-bs-target="#compensation-content" type="button" role="tab">Jenis Kompensasi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo $this->input->get('tab') === 'award' ? 'active' : ''; ?>" id="award-tab" data-bs-toggle="tab" data-bs-target="#award-content" type="button" role="tab">Jenis Penghargaan</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="compensationTabsContent">

        <!-- 1. Jenis Kompensasi Tab -->
        <div class="tab-pane fade <?php echo $this->input->get('tab') !== 'award' ? 'show active' : ''; ?>" id="compensation-content" role="tabpanel">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold m-0" style="color: #374151;">Daftar Jenis Kompensasi</h5>
                        <button class="btn btn-primary btn-sm d-flex align-items-center gap-2" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addCompensationModal">
                            <i class="bi bi-plus-lg"></i> Tambah Kompensasi
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Kompensasi</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th style="width: 150px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($compensation_types)): ?>
                                    <?php $no = 1; foreach ($compensation_types as $row): ?>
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
                                                    <button class="btn btn-outline-primary btn-sm btn-edit-compensation" data-bs-toggle="modal" data-bs-target="#editCompensationModal"
                                                            data-uuid="<?php echo $row['uuid']; ?>"
                                                            data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                            data-description="<?php echo htmlspecialchars($row['description'] ?? ''); ?>">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </button>
                                                    <a href="<?php echo base_url('kompensasi/delete_compensation/' . $row['uuid']); ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data jenis kompensasi.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Jenis Penghargaan Tab -->
        <div class="tab-pane fade <?php echo $this->input->get('tab') === 'award' ? 'show active' : ''; ?>" id="award-content" role="tabpanel">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold m-0" style="color: #374151;">Daftar Jenis Penghargaan</h5>
                        <button class="btn btn-primary btn-sm d-flex align-items-center gap-2" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addAwardModal">
                            <i class="bi bi-plus-lg"></i> Tambah Penghargaan
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Penghargaan</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th style="width: 150px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($award_types)): ?>
                                    <?php $no = 1; foreach ($award_types as $row): ?>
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
                                                    <button class="btn btn-outline-primary btn-sm btn-edit-award" data-bs-toggle="modal" data-bs-target="#editAwardModal"
                                                            data-uuid="<?php echo $row['uuid']; ?>"
                                                            data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                            data-description="<?php echo htmlspecialchars($row['description'] ?? ''); ?>">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </button>
                                                    <a href="<?php echo base_url('kompensasi/delete_award/' . $row['uuid']); ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data jenis penghargaan.</td></tr>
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

<!-- Add Compensation Modal -->
<div class="modal fade" id="addCompensationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?php echo base_url('kompensasi/create_compensation'); ?>" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Tambah Jenis Kompensasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Jenis Kompensasi <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Tunjangan Makan, Bonus Lembur" required style="border-radius: 8px;">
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

<!-- Edit Compensation Modal -->
<div class="modal fade" id="editCompensationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editCompensationForm" action="" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Ubah Jenis Kompensasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Jenis Kompensasi <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_comp_name" class="form-control" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-0">
                        <label class="form-label font-weight-bold">Keterangan</label>
                        <textarea name="description" id="edit_comp_description" class="form-control" rows="3" style="border-radius: 8px;"></textarea>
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

<!-- Add Award Modal -->
<div class="modal fade" id="addAwardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?php echo base_url('kompensasi/create_award'); ?>" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Tambah Jenis Penghargaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Jenis Penghargaan <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Karyawan Teladan, Long Service Award" required style="border-radius: 8px;">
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

<!-- Edit Award Modal -->
<div class="modal fade" id="editAwardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editAwardForm" action="" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Ubah Jenis Penghargaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Jenis Penghargaan <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_award_name" class="form-control" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-0">
                        <label class="form-label font-weight-bold">Keterangan</label>
                        <textarea name="description" id="edit_award_description" class="form-control" rows="3" style="border-radius: 8px;"></textarea>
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
    // Edit Compensation Bindings
    const editCompButtons = document.querySelectorAll('.btn-edit-compensation');
    editCompButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const uuid = this.getAttribute('data-uuid');
            const name = this.getAttribute('data-name');
            const desc = this.getAttribute('data-description');

            document.getElementById('editCompensationForm').setAttribute('action', '<?php echo base_url("kompensasi/update_compensation/"); ?>' + uuid);
            document.getElementById('edit_comp_name').value = name;
            document.getElementById('edit_comp_description').value = desc;
        });
    });

    // Edit Award Bindings
    const editAwardButtons = document.querySelectorAll('.btn-edit-award');
    editAwardButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const uuid = this.getAttribute('data-uuid');
            const name = this.getAttribute('data-name');
            const desc = this.getAttribute('data-description');

            document.getElementById('editAwardForm').setAttribute('action', '<?php echo base_url("kompensasi/update_award/"); ?>' + uuid);
            document.getElementById('edit_award_name').value = name;
            document.getElementById('edit_award_description').value = desc;
        });
    });
});
</script>
