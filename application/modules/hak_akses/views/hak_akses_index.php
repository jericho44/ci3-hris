<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Manajemen Hak Akses (Role & Permission)</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data Peran Pengguna, Parameter Menu, dan Matriks Izin Aksi secara Terpusat.</p>
        </div>
    </div>

    <!-- Toast Notifications -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <div id="matrixToast" class="toast align-items-center text-white bg-success border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="border-radius: 8px;">
            <div class="d-flex text-center">
                <div class="toast-body p-3 font-weight-bold" id="matrixToastMessage">
                    <i class="bi bi-check-circle-fill me-2"></i> Hak akses berhasil diperbarui.
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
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
    <ul class="nav nav-tabs mb-4" id="accessTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo $this->input->get('tab') === 'matrix' || empty($this->input->get('tab')) ? 'active' : ''; ?>" id="matrix-tab" data-bs-toggle="tab" data-bs-target="#matrix-content" type="button" role="tab">Matriks Hak Akses</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo $this->input->get('tab') === 'role' ? 'active' : ''; ?>" id="role-tab" data-bs-toggle="tab" data-bs-target="#role-content" type="button" role="tab">Daftar Peran (Roles)</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo $this->input->get('tab') === 'item' ? 'active' : ''; ?>" id="item-tab" data-bs-toggle="tab" data-bs-target="#item-content" type="button" role="tab">Daftar Menu (Items)</button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="accessTabsContent">

        <!-- 1. Matriks Hak Akses Tab -->
        <div class="tab-pane fade <?php echo $this->input->get('tab') === 'matrix' || empty($this->input->get('tab')) ? 'show active' : ''; ?>" id="matrix-content" role="tabpanel">
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
                <div class="card-body p-4 bg-light-subtle">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <label class="form-label font-weight-bold" style="color: #374151;">Pilih Peran / Role</label>
                            <select id="roleSelector" class="form-select" style="border-radius: 8px; font-weight: 600;">
                                <option value="">-- Pilih Peran --</option>
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?php echo $r['id']; ?>"><?php echo htmlspecialchars($r['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-8 text-md-end mt-3 mt-md-0">
                            <span class="text-muted" style="font-size: 13px;">
                                <i class="bi bi-info-circle-fill text-primary"></i> Akses matrix akan langsung disimpan secara real-time via AJAX setelah checkbox diklik.
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0" style="border-radius: 12px; display: none;" id="matrixTableCard">
                <div class="card-body p-4">
                    <h5 class="font-weight-bold mb-3" style="color: #374151;">Matriks Akses Modul</h5>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle" id="matrixTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Nama Menu / Alias</th>
                                    <th>Controller Route</th>
                                    <th class="text-center" style="width: 100px;">Buka (Select)</th>
                                    <th class="text-center" style="width: 100px;">Tambah (Create)</th>
                                    <th class="text-center" style="width: 100px;">Ubah (Update)</th>
                                    <th class="text-center" style="width: 100px;">Hapus (Delete)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($items as $row): ?>
                                    <tr data-item-id="<?php echo $row['id']; ?>">
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <strong><i class="<?php echo htmlspecialchars($row['icon'] ?: 'bi bi-app'); ?> me-2"></i> <?php echo htmlspecialchars($row['alias']); ?></strong>
                                        </td>
                                        <td><span class="badge bg-secondary-subtle text-secondary"><?php echo htmlspecialchars($row['controller']); ?></span></td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input matrix-checkbox" data-field="is_select" style="width: 18px; height: 18px;">
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input matrix-checkbox" data-field="is_create" style="width: 18px; height: 18px;">
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input matrix-checkbox" data-field="is_update" style="width: 18px; height: 18px;">
                                        </td>
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input matrix-checkbox" data-field="is_delete" style="width: 18px; height: 18px;">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="text-center p-5 text-muted shadow-sm card border-0 bg-white" style="border-radius: 12px;" id="matrixPlaceholder">
                <i class="bi bi-shield-lock-fill text-secondary mb-3" style="font-size: 48px;"></i>
                <h5 class="font-weight-bold">Matriks Hak Akses Belum Dimuat</h5>
                <p class="m-0">Silakan pilih salah satu Peran / Role di atas untuk menampilkan dan mengedit matriks hak akses.</p>
            </div>
        </div>

        <!-- 2. Daftar Peran (Roles) Tab -->
        <div class="tab-pane fade <?php echo $this->input->get('tab') === 'role' ? 'show active' : ''; ?>" id="role-content" role="tabpanel">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold m-0" style="color: #374151;">Daftar Peran (Roles)</h5>
                        <button class="btn btn-primary btn-sm d-flex align-items-center gap-2" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addRoleModal">
                            <i class="bi bi-plus-lg"></i> Tambah Peran
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">ID</th>
                                    <th>Nama Peran</th>
                                    <th>Deskripsi</th>
                                    <th style="width: 150px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($roles as $row): ?>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?php echo $row['id']; ?></span></td>
                                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                        <td><span class="text-muted"><?php echo htmlspecialchars($row['description'] ?? '-'); ?></span></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <button class="btn btn-outline-primary btn-sm btn-edit-role" data-bs-toggle="modal" data-bs-target="#editRoleModal"
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                        data-description="<?php echo htmlspecialchars($row['description'] ?? ''); ?>">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </button>
                                                <a href="<?php echo base_url('hak_akses/delete_role/' . $row['id']); ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menonaktifkan peran ini?')">
                                                    <i class="bi bi-trash-fill"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Daftar Menu (Items) Tab -->
        <div class="tab-pane fade <?php echo $this->input->get('tab') === 'item' ? 'show active' : ''; ?>" id="item-content" role="tabpanel">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold m-0" style="color: #374151;">Daftar Item Menu / Rute</h5>
                        <button class="btn btn-primary btn-sm d-flex align-items-center gap-2" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#addItemModal">
                            <i class="bi bi-plus-lg"></i> Tambah Item
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 60px;">ID</th>
                                    <th>Nama Menu</th>
                                    <th>Route</th>
                                    <th>Alias</th>
                                    <th>Icon</th>
                                    <th>Kategori</th>
                                    <th style="width: 150px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $row): ?>
                                    <tr>
                                        <td><span class="badge bg-secondary"><?php echo $row['id']; ?></span></td>
                                        <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                        <td><span class="badge bg-secondary-subtle text-secondary"><?php echo htmlspecialchars($row['controller']); ?></span></td>
                                        <td><strong><?php echo htmlspecialchars($row['alias']); ?></strong></td>
                                        <td>
                                            <span class="badge bg-light text-dark"><i class="<?php echo htmlspecialchars($row['icon'] ?: 'bi bi-app'); ?> me-2"></i><?php echo htmlspecialchars($row['icon']); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $row['type'] == 1 ? 'bg-primary' : 'bg-warning text-dark'; ?>">
                                                <?php echo $row['type'] == 1 ? 'MASTER' : ($row['type'] == 2 ? 'REPORT' : 'ROOT'); ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <button class="btn btn-outline-primary btn-sm btn-edit-item" data-bs-toggle="modal" data-bs-target="#editItemModal"
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                        data-controller="<?php echo htmlspecialchars($row['controller']); ?>"
                                                        data-alias="<?php echo htmlspecialchars($row['alias']); ?>"
                                                        data-icon="<?php echo htmlspecialchars($row['icon'] ?? ''); ?>"
                                                        data-type="<?php echo $row['type']; ?>">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </button>
                                                <a href="<?php echo base_url('hak_akses/delete_item/' . $row['id']); ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menonaktifkan item ini?')">
                                                    <i class="bi bi-trash-fill"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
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

<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?php echo base_url('hak_akses/create_role'); ?>" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Tambah Peran Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Peran <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Manager, Staff Admin" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-0">
                        <label class="form-label font-weight-bold">Deskripsi</label>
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

<!-- Edit Role Modal -->
<div class="modal fade" id="editRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editRoleForm" action="" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Ubah Peran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Peran <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_role_name" class="form-control" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-0">
                        <label class="form-label font-weight-bold">Deskripsi</label>
                        <textarea name="description" id="edit_role_description" class="form-control" rows="3" style="border-radius: 8px;"></textarea>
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

<!-- Add Item Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?php echo base_url('hak_akses/create_item'); ?>" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Tambah Item Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Menu Asli <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Master Organisasi" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Route Controller <span class="text-danger">*</span></label>
                        <input type="text" name="controller" class="form-control" placeholder="Contoh: organisasi" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Alias Tampilan <span class="text-danger">*</span></label>
                        <input type="text" name="alias" class="form-control" placeholder="Contoh: Organisasi" required style="border-radius: 8px;">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label font-weight-bold">Icon Class</label>
                            <input type="text" name="icon" class="form-control" placeholder="bi bi-diagram-3" style="border-radius: 8px;">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label font-weight-bold">Kategori Menu</label>
                            <select name="type" class="form-select" style="border-radius: 8px;">
                                <option value="1">MASTER</option>
                                <option value="2">REPORT</option>
                                <option value="3">ROOT</option>
                            </select>
                        </div>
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

<!-- Edit Item Modal -->
<div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editItemForm" action="" method="POST">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-0 bg-light p-3">
                    <h5 class="modal-title font-weight-bold">Ubah Item Menu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Nama Menu Asli <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_item_name" class="form-control" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Route Controller <span class="text-danger">*</span></label>
                        <input type="text" name="controller" id="edit_item_controller" class="form-control" required style="border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Alias Tampilan <span class="text-danger">*</span></label>
                        <input type="text" name="alias" id="edit_item_alias" class="form-control" required style="border-radius: 8px;">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label font-weight-bold">Icon Class</label>
                            <input type="text" name="icon" id="edit_item_icon" class="form-control" style="border-radius: 8px;">
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label font-weight-bold">Kategori Menu</label>
                            <select name="type" id="edit_item_type" class="form-select" style="border-radius: 8px;">
                                <option value="1">MASTER</option>
                                <option value="2">REPORT</option>
                                <option value="3">ROOT</option>
                            </select>
                        </div>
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

<!-- Access Matrix Logic script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelector    = document.getElementById('roleSelector');
    const matrixTableCard = document.getElementById('matrixTableCard');
    const placeholder     = document.getElementById('matrixPlaceholder');
    const toastEl         = document.getElementById('matrixToast');
    const toastMessage    = document.getElementById('matrixToastMessage');
    const toast           = new bootstrap.Toast(toastEl, { delay: 2500 });

    // 1. Dropdown Selector Event
    roleSelector.addEventListener('change', function () {
        const roleId = this.value;
        if (!roleId) {
            matrixTableCard.style.display = 'none';
            placeholder.style.display = 'block';
            return;
        }

        // Fetch current mappings via AJAX
        fetch('<?php echo base_url("hak_akses/get_role_permissions/"); ?>' + roleId)
            .then(res => res.json())
            .then(data => {
                // Reset all checkboxes to unchecked first
                const checkboxes = document.querySelectorAll('.matrix-checkbox');
                checkboxes.forEach(cb => {
                    cb.checked = false;
                });

                // Populate checkboxes
                const rows = document.querySelectorAll('#matrixTable tbody tr');
                rows.forEach(row => {
                    const itemId = row.getAttribute('data-item-id');
                    if (data[itemId]) {
                        const permissions = data[itemId];
                        const rowCheckboxes = row.querySelectorAll('.matrix-checkbox');
                        rowCheckboxes.forEach(cb => {
                            const field = cb.getAttribute('data-field');
                            if (permissions[field] === 1) {
                                cb.checked = true;
                            }
                        });
                    }
                });

                // Show matrix table
                placeholder.style.display = 'none';
                matrixTableCard.style.display = 'block';
            })
            .catch(err => {
                console.error(err);
                alert('Gagal memuat matriks hak akses.');
            });
    });

    // 2. Checkbox Click Event (AJAX Update Matrix)
    document.addEventListener('change', function (e) {
        if (e.target && e.target.classList.contains('matrix-checkbox')) {
            const cb = e.target;
            const row = cb.closest('tr');
            const itemId = row.getAttribute('data-item-id');
            const roleId = roleSelector.value;
            const field = cb.getAttribute('data-field');
            const val = cb.checked ? 1 : 0;

            const formData = new FormData();
            formData.append('role_id', roleId);
            formData.append('item_id', itemId);
            formData.append('field', field);
            formData.append('val', val);

            fetch('<?php echo base_url("hak_akses/update_matrix"); ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    toastMessage.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>' + data.message;
                    toast.show();
                } else {
                    cb.checked = !cb.checked; // Revert click if fail
                    alert(data.message || 'Gagal memperbarui hak akses');
                }
            })
            .catch(err => {
                cb.checked = !cb.checked; // Revert click if err
                console.error(err);
                alert('Koneksi bermasalah. Gagal memperbarui hak akses.');
            });
        }
    });

    // 3. Edit Role Bindings
    const editRoleButtons = document.querySelectorAll('.btn-edit-role');
    editRoleButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const desc = this.getAttribute('data-description');

            document.getElementById('editRoleForm').setAttribute('action', '<?php echo base_url("hak_akses/update_role/"); ?>' + id);
            document.getElementById('edit_role_name').value = name;
            document.getElementById('edit_role_description').value = desc;
        });
    });

    // 4. Edit Item Bindings
    const editItemButtons = document.querySelectorAll('.btn-edit-item');
    editItemButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const controller = this.getAttribute('data-controller');
            const alias = this.getAttribute('data-alias');
            const icon = this.getAttribute('data-icon');
            const type = this.getAttribute('data-type');

            document.getElementById('editItemForm').setAttribute('action', '<?php echo base_url("hak_akses/update_item/"); ?>' + id);
            document.getElementById('edit_item_name').value = name;
            document.getElementById('edit_item_controller').value = controller;
            document.getElementById('edit_item_alias').value = alias;
            document.getElementById('edit_item_icon').value = icon;
            document.getElementById('edit_item_type').value = type;
        });
    });
});
</script>
