<link rel="stylesheet" href="<?php echo base_url('assets/css/datatables.min.css') ?>">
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
						<button class="btn btn-primary btn-sm btn-add-org"><i class="bi bi-plus-lg"></i> Tambah Organisasi</button>
					</div>
					<div class="table-responsive">
						<table class="table table-hover table-striped align-middle" id="tableOrg">
							<thead class="table-light">
								<tr>
									<th style="width: 80px;">No</th>
									<th>Kode Org</th>
									<th>Nama Org</th>
									<th>Kode Induk</th>
									<th>Level Org</th>
									<th>Struktur SO (PDF)</th>
									<th style="width: 150px;">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($organizations)): ?>
									<?php $no = 1;
									foreach ($organizations as $org): 
										$id = $org['id'] ?? $org['ID'] ?? '';
										$kode = $org['kode_org'] ?? $org['KODEORG'] ?? '';
										$nama = $org['nama_org'] ?? $org['NAMAORG'] ?? '';
										$induk = $org['kode_induk_org'] ?? $org['KODEINDUKORG'] ?? '';
										$level = $org['kode_level_org'] ?? $org['KODELEVELORG'] ?? '';
										$pdf = $org['struktur_so_pdf'] ?? $org['STRUKTUR_SO_PDF'] ?? '';
									?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td><span class="badge bg-secondary"><?php echo htmlspecialchars($kode); ?></span></td>
											<td><strong><?php echo htmlspecialchars($nama); ?></strong></td>
											<td><?php echo htmlspecialchars($induk ?: '-'); ?></td>
											<td><?php echo htmlspecialchars($level ?: '-'); ?></td>
											<td>
												<?php if ($pdf): ?>
													<a href="<?php echo base_url('uploads/so/' . $pdf); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
														<i class="fa fa-file-pdf"></i> Lihat PDF
													</a>
												<?php else: ?>
													-
												<?php endif; ?>
											</td>
											<td>
												<button class="btn btn-sm btn-outline-primary btn-edit-org" 
														data-id="<?php echo $id; ?>"
														data-kode="<?php echo htmlspecialchars($kode); ?>"
														data-nama="<?php echo htmlspecialchars($nama); ?>"
														data-induk="<?php echo htmlspecialchars($induk); ?>"
														data-level="<?php echo htmlspecialchars($level); ?>"
														data-pdf="<?php echo htmlspecialchars($pdf); ?>">
													<i class="bi bi-pencil-square"></i> Edit
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="7" class="text-center text-muted py-4">Belum ada data organisasi. Jalankan migrasi untuk sinkronisasi data.</td>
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
						<button class="btn btn-primary btn-sm btn-add-level"><i class="bi bi-plus-lg"></i> Tambah Level</button>
					</div>
					<div class="table-responsive">
						<table class="table table-hover table-striped align-middle" id="tableLevelsOrg">
							<thead class="table-light">
								<tr>
									<th style="width: 80px;">No</th>
									<th>Kode Level</th>
									<th>Nama Level</th>
									<th style="width: 150px;">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($levels)): ?>
									<?php $no = 1;
									foreach ($levels as $lvl): 
										$id = $lvl['id'] ?? $lvl['ID'] ?? '';
										$kode = $lvl['kode_level_org'] ?? $lvl['KODELEVELORG'] ?? '';
										$nama = $lvl['nama_level_org'] ?? $lvl['NAMALEVELORG'] ?? $lvl['NAMA'] ?? '';
									?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td><span class="badge bg-secondary"><?php echo htmlspecialchars($kode); ?></span></td>
											<td><strong><?php echo htmlspecialchars($nama); ?></strong></td>
											<td>
												<button class="btn btn-sm btn-outline-primary btn-edit-level" 
														data-id="<?php echo $id; ?>"
														data-kode="<?php echo htmlspecialchars($kode); ?>"
														data-nama="<?php echo htmlspecialchars($nama); ?>">
													<i class="bi bi-pencil-square"></i> Edit
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="4" class="text-center text-muted py-4">Belum ada data level organisasi.</td>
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
						<button class="btn btn-primary btn-sm btn-add-cc"><i class="bi bi-plus-lg"></i> Tambah Cost Center</button>
					</div>
					<div class="table-responsive">
						<table class="table table-hover table-striped align-middle" id="tableCC">
							<thead class="table-light">
								<tr>
									<th style="width: 80px;">No</th>
									<th>Kode Cost Center</th>
									<th>Nama Cost Center</th>
									<th style="width: 150px;">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($cost_centers)): ?>
									<?php $no = 1;
									foreach ($cost_centers as $cc): 
										$id = $cc['id'] ?? $cc['ID'] ?? '';
										$kode = $cc['kode_cost_center'] ?? $cc['KODECOSTCENTER'] ?? '';
										$nama = $cc['nama_cost_center'] ?? $cc['NAMACOSTCENTER'] ?? '';
									?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td><span class="badge bg-secondary"><?php echo htmlspecialchars($kode); ?></span></td>
											<td><strong><?php echo htmlspecialchars($nama); ?></strong></td>
											<td>
												<button class="btn btn-sm btn-outline-primary btn-edit-cc" 
														data-id="<?php echo $id; ?>"
														data-kode="<?php echo htmlspecialchars($kode); ?>"
														data-nama="<?php echo htmlspecialchars($nama); ?>">
													<i class="bi bi-pencil-square"></i> Edit
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="4" class="text-center text-muted py-4">Belum ada data cost center.</td>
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

<!-- ==================== MODALS ==================== -->

<!-- Modal 1: Organisasi -->
<div class="modal fade" id="modalOrg" tabindex="-1" aria-labelledby="modalOrgLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form id="formOrg">
				<input type="hidden" name="is_edit" id="org_is_edit" value="0">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold" id="modalOrgLabel">Form Organisasi</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="id" id="org_id">
					<div class="row g-3">
						<div class="col-md-6">
							<label for="org_kode" class="form-label font-weight-bold">Kode Organisasi <span class="text-danger">*</span></label>
							<input type="text" class="form-control" name="kode_org" id="org_kode" required>
						</div>
						<div class="col-md-6">
							<label for="org_nama" class="form-label font-weight-bold">Nama Organisasi <span class="text-danger">*</span></label>
							<input type="text" class="form-control" name="nama_org" id="org_nama" required>
						</div>
						<div class="col-md-6">
							<label for="org_induk" class="form-label font-weight-bold">Induk Organisasi</label>
							<select class="form-select" name="kode_induk_org" id="org_induk">
								<option value="">-- Pilih Induk Organisasi --</option>
								<?php foreach ($organizations as $o): 
									$o_kode = $o['kode_org'] ?? $o['KODEORG'] ?? '';
									$o_nama = $o['nama_org'] ?? $o['NAMAORG'] ?? '';
								?>
									<option value="<?php echo htmlspecialchars($o_kode); ?>"><?php echo htmlspecialchars($o_nama); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label for="org_level" class="form-label font-weight-bold">Level Organisasi</label>
							<select class="form-select" name="kode_level_org" id="org_level">
								<option value="">-- Pilih Level Organisasi --</option>
								<?php foreach ($levels as $l): 
									$l_kode = $l['kode_level_org'] ?? $l['KODELEVELORG'] ?? '';
									$l_nama = $l['nama_level_org'] ?? $l['NAMALEVELORG'] ?? $l['NAMA'] ?? '';
								?>
									<option value="<?php echo htmlspecialchars($l_kode); ?>"><?php echo htmlspecialchars($l_nama); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-12">
							<label for="org_pdf" class="form-label font-weight-bold">Struktur SO (PDF File Name)</label>
							<input type="text" class="form-control" name="struktur_so_pdf" id="org_pdf" placeholder="contoh_file.pdf">
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal 2: Level Organisasi -->
<div class="modal fade" id="modalLevel" tabindex="-1" aria-labelledby="modalLevelLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="formLevel">
				<input type="hidden" name="is_edit" id="level_is_edit" value="0">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold" id="modalLevelLabel">Form Level Organisasi</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="id" id="level_id">
					<div class="mb-3">
						<label for="level_kode" class="form-label font-weight-bold">Kode Level <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="kode_level_org" id="level_kode" required>
					</div>
					<div class="mb-3">
						<label for="level_nama" class="form-label font-weight-bold">Nama Level <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="nama_level_org" id="level_nama" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal 3: Cost Center -->
<div class="modal fade" id="modalCC" tabindex="-1" aria-labelledby="modalCCLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="formCC">
				<input type="hidden" name="is_edit" id="cc_is_edit" value="0">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold" id="modalCCLabel">Form Cost Center</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="id" id="cc_id">
					<div class="mb-3">
						<label for="cc_kode" class="form-label font-weight-bold">Kode Cost Center <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="kode_cost_center" id="cc_kode" required>
					</div>
					<div class="mb-3">
						<label for="cc_nama" class="form-label font-weight-bold">Nama Cost Center <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="nama_cost_center" id="cc_nama" required>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Load DataTables JS -->
<script src="<?php echo base_url('assets/js/datatables.min.js') ?>"></script>
<!-- Load Bootstrap JS at the end of tab content if not loaded by template -->
<script src="<?php echo base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

<script>
$(document).ready(function() {
	// Inisialisasi DataTables untuk semua tabel
	var dtConfig = {
		"language": {
			"search": "Cari:",
			"lengthMenu": "Tampilkan _MENU_ data",
			"info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
			"infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
			"infoFiltered": "(disaring dari _MAX_ total data)",
			"zeroRecords": "Tidak ditemukan data yang cocok",
			"paginate": {
				"first": "Pertama",
				"last": "Terakhir",
				"next": "Berikutnya",
				"previous": "Sebelumnya"
			}
		}
	};
	
	var tableOrg = $('#tableOrg').DataTable(dtConfig);
	var tableLevelsOrg = $('#tableLevelsOrg').DataTable(dtConfig);
	var tableCC = $('#tableCC').DataTable(dtConfig);

	// Sesuaikan kolom ketika tab berpindah agar lebar kolom tidak rusak
	$('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
		$($.fn.dataTable.tables(true)).DataTable().columns.adjust();
	});

	var modalOrg = new bootstrap.Modal(document.getElementById('modalOrg'));
	var modalLevel = new bootstrap.Modal(document.getElementById('modalLevel'));
	var modalCC = new bootstrap.Modal(document.getElementById('modalCC'));

	// ==================== ORGANISASI ====================

	// Klik Tambah Organisasi
	$('.btn-add-org').on('click', function() {
		$('#formOrg')[0].reset();
		$('#org_is_edit').val('0');
		$('#org_id').val('');
		$('#org_kode').prop('readonly', false);
		$('#modalOrgLabel').text('Tambah Organisasi');
		modalOrg.show();
	});

	// Klik Edit Organisasi (Event Delegation)
	$('#tableOrg').on('click', '.btn-edit-org', function() {
		$('#formOrg')[0].reset();
		var btn = $(this);
		$('#org_is_edit').val('1');
		$('#org_id').val(btn.data('id'));
		$('#org_kode').val(btn.data('kode')).prop('readonly', true);
		$('#org_nama').val(btn.data('nama'));
		$('#org_induk').val(btn.data('induk'));
		$('#org_level').val(btn.data('level'));
		$('#org_pdf').val(btn.data('pdf'));
		$('#modalOrgLabel').text('Edit Organisasi');
		modalOrg.show();
	});

	// Submit Form Organisasi
	$('#formOrg').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			url: '<?php echo base_url("organisasi/save_organization"); ?>',
			type: 'POST',
			data: $(this).serialize(),
			dataType: 'json',
			success: function(res) {
				if (res.success) {
					alert(res.message);
					location.reload();
				} else {
					alert(res.message);
				}
			},
			error: function() {
				alert('Terjadi kesalahan pada server.');
			}
		});
	});

	// ==================== LEVEL ORGANISASI ====================

	// Klik Tambah Level
	$('.btn-add-level').on('click', function() {
		$('#formLevel')[0].reset();
		$('#level_is_edit').val('0');
		$('#level_id').val('');
		$('#level_kode').prop('readonly', false);
		$('#modalLevelLabel').text('Tambah Level Organisasi');
		modalLevel.show();
	});

	// Klik Edit Level (Event Delegation)
	$('#tableLevelsOrg').on('click', '.btn-edit-level', function() {
		$('#formLevel')[0].reset();
		var btn = $(this);
		$('#level_is_edit').val('1');
		$('#level_id').val(btn.data('id'));
		$('#level_kode').val(btn.data('kode')).prop('readonly', true);
		$('#level_nama').val(btn.data('nama'));
		$('#modalLevelLabel').text('Edit Level Organisasi');
		modalLevel.show();
	});

	// Submit Form Level
	$('#formLevel').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			url: '<?php echo base_url("organisasi/save_level"); ?>',
			type: 'POST',
			data: $(this).serialize(),
			dataType: 'json',
			success: function(res) {
				if (res.success) {
					alert(res.message);
					location.reload();
				} else {
					alert(res.message);
				}
			},
			error: function() {
				alert('Terjadi kesalahan pada server.');
			}
		});
	});

	// ==================== COST CENTER ====================

	// Klik Tambah Cost Center
	$('.btn-add-cc').on('click', function() {
		$('#formCC')[0].reset();
		$('#cc_is_edit').val('0');
		$('#cc_id').val('');
		$('#cc_kode').prop('readonly', false);
		$('#modalCCLabel').text('Tambah Cost Center');
		modalCC.show();
	});

	// Klik Edit Cost Center (Event Delegation)
	$('#tableCC').on('click', '.btn-edit-cc', function() {
		$('#formCC')[0].reset();
		var btn = $(this);
		$('#cc_is_edit').val('1');
		$('#cc_id').val(btn.data('id'));
		$('#cc_kode').val(btn.data('kode')).prop('readonly', true);
		$('#cc_nama').val(btn.data('nama'));
		$('#modalCCLabel').text('Edit Cost Center');
		modalCC.show();
	});

	// Submit Form Cost Center
	$('#formCC').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			url: '<?php echo base_url("organisasi/save_cost_center"); ?>',
			type: 'POST',
			data: $(this).serialize(),
			dataType: 'json',
			success: function(res) {
				if (res.success) {
					alert(res.message);
					location.reload();
				} else {
					alert(res.message);
				}
			},
			error: function() {
				alert('Terjadi kesalahan pada server.');
			}
		});
	});
});
</script>
