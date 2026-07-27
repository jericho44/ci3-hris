<link rel="stylesheet" href="<?php echo base_url('assets/css/datatables.min.css') ?>">
<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
	<div class="d-flex justify-content-between align-items-center mb-4">
		<div>
			<h2 class="text-dark font-weight-bold" style="font-size: 24px; color: #111827;">Master Jabatan</h2>
			<p class="text-muted" style="font-size: 14px; margin: 0;">Mengelola data Jabatan, Level Jabatan, dan Persyaratan Jabatan.</p>
		</div>
	</div>

	<!-- Navigation Tabs -->
	<ul class="nav nav-tabs mb-4" id="jobTabs" role="tablist">
		<li class="nav-item" role="presentation">
			<button class="nav-link active" id="job-tab" data-bs-toggle="tab" data-bs-target="#job-content" type="button" role="tab" aria-controls="job-content" aria-selected="true">Jabatan</button>
		</li>
		<li class="nav-item" role="presentation">
			<button class="nav-link" id="level-tab" data-bs-toggle="tab" data-bs-target="#level-content" type="button" role="tab" aria-controls="level-content" aria-selected="false">Level Jabatan</button>
		</li>
		<li class="nav-item" role="presentation">
			<button class="nav-link" id="req-tab" data-bs-toggle="tab" data-bs-target="#req-content" type="button" role="tab" aria-controls="req-content" aria-selected="false">Persyaratan Jabatan</button>
		</li>
	</ul>

	<!-- Tab Contents -->
	<div class="tab-content" id="jobTabsContent">

		<!-- 1. Jabatan Tab -->
		<div class="tab-pane fade show active" id="job-content" role="tabpanel" aria-labelledby="job-tab">
			<div class="card shadow-sm border-0">
				<div class="card-body p-4">
					<div class="d-flex justify-content-between align-items-center mb-3">
						<h5 class="card-title font-weight-bold mb-0" style="color: #374151;">Daftar Jabatan</h5>
						<button class="btn btn-primary btn-sm btn-add-job"><i class="bi bi-plus-lg"></i> Tambah Jabatan</button>
					</div>
					<div class="table-responsive">
						<table class="table table-hover table-striped align-middle" id="tableJobs">
							<thead class="table-light">
								<tr>
									<th style="width: 80px;">No</th>
									<th>Kode Jabatan</th>
									<th>Nama Jabatan</th>
									<th>Level Jabatan</th>
									<th>Atasan</th>
									<th>Eselon</th>
									<th style="width: 150px;">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($jobs)): ?>
									<?php $no = 1;
									foreach ($jobs as $job): 
										$id = $job['id'] ?? $job['ID'] ?? '';
										$kode = $job['kode_jabatan'] ?? $job['KODEJABATAN'] ?? '';
										$nama = $job['nama_jabatan'] ?? $job['NAMAJABATAN'] ?? '';
										$level = $job['kode_level_jabatan'] ?? $job['KODELEVELJABATAN'] ?? '';
										$atasan = $job['kode_jabatan_atasan'] ?? $job['KODEJABATANATASAN'] ?? '';
										$org = $job['kode_org'] ?? $job['KODEORG'] ?? '';
										$perusahaan = $job['kode_perusahaan'] ?? $job['KODEPERUSAHAAN'] ?? '';
										$eselon = $job['kode_eselon'] ?? $job['KODEESELON'] ?? '';
										$posisi = $job['jumlah_posisi'] ?? $job['JUMLAH_POSISI'] ?? $job['JMLPOSISI'] ?? '';
									?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td><span class="badge bg-secondary"><?php echo htmlspecialchars($kode); ?></span></td>
											<td><strong><?php echo htmlspecialchars($nama); ?></strong></td>
											<td><?php echo htmlspecialchars($level ?: '-'); ?></td>
											<td><?php echo htmlspecialchars($atasan ?: '-'); ?></td>
											<td><?php echo htmlspecialchars($eselon ?: '-'); ?></td>
											<td>
												<button class="btn btn-sm btn-outline-primary btn-edit-job" 
														data-id="<?php echo $id; ?>"
														data-kode="<?php echo htmlspecialchars($kode); ?>"
														data-nama="<?php echo htmlspecialchars($nama); ?>"
														data-level="<?php echo htmlspecialchars($level); ?>"
														data-atasan="<?php echo htmlspecialchars($atasan); ?>"
														data-org="<?php echo htmlspecialchars($org); ?>"
														data-perusahaan="<?php echo htmlspecialchars($perusahaan); ?>"
														data-eselon="<?php echo htmlspecialchars($eselon); ?>"
														data-posisi="<?php echo htmlspecialchars($posisi); ?>">
													<i class="bi bi-pencil-square"></i> Edit
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="7" class="text-center text-muted py-4">Belum ada data jabatan. Jalankan migrasi untuk sinkronisasi data.</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<!-- 2. Level Jabatan Tab -->
		<div class="tab-pane fade" id="level-content" role="tabpanel" aria-labelledby="level-tab">
			<div class="card shadow-sm border-0">
				<div class="card-body p-4">
					<div class="d-flex justify-content-between align-items-center mb-3">
						<h5 class="card-title font-weight-bold mb-0" style="color: #374151;">Daftar Level Jabatan</h5>
						<button class="btn btn-primary btn-sm btn-add-level"><i class="bi bi-plus-lg"></i> Tambah Level</button>
					</div>
					<div class="table-responsive">
						<table class="table table-hover table-striped align-middle" id="tableLevels">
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
										$kode = $lvl['kode_level_jabatan'] ?? $lvl['KODELEVELJABATAN'] ?? '';
										$nama = $lvl['nama_level_jabatan'] ?? $lvl['NAMALEVELJABATAN'] ?? '';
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
										<td colspan="4" class="text-center text-muted py-4">Belum ada data level jabatan.</td>
									</tr>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>

		<!-- 3. Persyaratan Jabatan Tab -->
		<div class="tab-pane fade" id="req-content" role="tabpanel" aria-labelledby="req-tab">
			<div class="card shadow-sm border-0">
				<div class="card-body p-4">
					<div class="d-flex justify-content-between align-items-center mb-3">
						<h5 class="card-title font-weight-bold mb-0" style="color: #374151;">Daftar Persyaratan Jabatan</h5>
						<button class="btn btn-primary btn-sm btn-add-requirement"><i class="bi bi-plus-lg"></i> Tambah Persyaratan</button>
					</div>
					<div class="table-responsive">
						<table class="table table-hover table-striped align-middle" id="tableRequirements">
							<thead class="table-light">
								<tr>
									<th style="width: 80px;">No</th>
									<th>Kode Persyaratan</th>
									<th>Nama Persyaratan</th>
									<th style="width: 150px;">Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($requirements)): ?>
									<?php $no = 1;
									foreach ($requirements as $req): 
										$id = $req['id'] ?? $req['ID'] ?? '';
										$kode = $req['kode_persyaratan'] ?? $req['KODEPERSYARATAN'] ?? '';
										$nama = $req['nama_persyaratan'] ?? $req['NAMAPERSYARATAN'] ?? '';
									?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td><span class="badge bg-secondary"><?php echo htmlspecialchars($kode); ?></span></td>
											<td><strong><?php echo htmlspecialchars($nama); ?></strong></td>
											<td>
												<button class="btn btn-sm btn-outline-primary btn-edit-requirement" 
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
										<td colspan="4" class="text-center text-muted py-4">Belum ada data persyaratan jabatan.</td>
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

<!-- Modal 1: Jabatan -->
<div class="modal fade" id="modalJob" tabindex="-1" aria-labelledby="modalJobLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<form id="formJob">
				<input type="hidden" name="is_edit" id="job_is_edit" value="0">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold" id="modalJobLabel">Form Jabatan</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="id" id="job_id">
					<div class="row g-3">
						<div class="col-md-6">
							<label for="job_kode" class="form-label font-weight-bold">Kode Jabatan <span class="text-danger">*</span></label>
							<input type="text" class="form-control" name="kode_jabatan" id="job_kode" required>
						</div>
						<div class="col-md-6">
							<label for="job_nama" class="form-label font-weight-bold">Nama Jabatan <span class="text-danger">*</span></label>
							<input type="text" class="form-control" name="nama_jabatan" id="job_nama" required>
						</div>
						<div class="col-md-6">
							<label for="job_level" class="form-label font-weight-bold">Level Jabatan</label>
							<select class="form-select" name="kode_level_jabatan" id="job_level">
								<option value="">-- Pilih Level --</option>
								<?php foreach ($levels as $l): 
									$l_kode = $l['kode_level_jabatan'] ?? $l['KODELEVELJABATAN'] ?? '';
									$l_nama = $l['nama_level_jabatan'] ?? $l['NAMALEVELJABATAN'] ?? '';
								?>
									<option value="<?php echo htmlspecialchars($l_kode); ?>"><?php echo htmlspecialchars($l_nama); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label for="job_atasan" class="form-label font-weight-bold">Atasan</label>
							<select class="form-select" name="kode_jabatan_atasan" id="job_atasan">
								<option value="">-- Pilih Atasan --</option>
								<?php foreach ($jobs as $j): 
									$j_kode = $j['kode_jabatan'] ?? $j['KODEJABATAN'] ?? '';
									$j_nama = $j['nama_jabatan'] ?? $j['NAMAJABATAN'] ?? '';
								?>
									<option value="<?php echo htmlspecialchars($j_kode); ?>"><?php echo htmlspecialchars($j_nama); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label for="job_org" class="form-label font-weight-bold">Organisasi</label>
							<select class="form-select" name="kode_org" id="job_org">
								<option value="">-- Pilih Organisasi --</option>
								<?php foreach ($organizations as $o): 
									$o_kode = $o['kode_org'] ?? $o['KODEORG'] ?? '';
									$o_nama = $o['nama_org'] ?? $o['NAMAORG'] ?? '';
								?>
									<option value="<?php echo htmlspecialchars($o_kode); ?>"><?php echo htmlspecialchars($o_nama); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label for="job_perusahaan" class="form-label font-weight-bold">Perusahaan</label>
							<select class="form-select" name="kode_perusahaan" id="job_perusahaan">
								<option value="">-- Pilih Perusahaan --</option>
								<?php foreach ($companies as $c): 
									$c_kode = $c['kode_perusahaan'] ?? $c['KODEPERUSAHAAN'] ?? '';
									$c_nama = $c['nama_perusahaan'] ?? $c['NAMAPERUSAHAAN'] ?? '';
								?>
									<option value="<?php echo htmlspecialchars($c_kode); ?>"><?php echo htmlspecialchars($c_nama); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label for="job_eselon" class="form-label font-weight-bold">Eselon</label>
							<input type="text" class="form-control" name="kode_eselon" id="job_eselon">
						</div>
						<div class="col-md-6">
							<label for="job_posisi" class="form-label font-weight-bold">Jumlah Posisi</label>
							<input type="number" class="form-control" name="jumlah_posisi" id="job_posisi" min="1">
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

<!-- Modal 2: Level Jabatan -->
<div class="modal fade" id="modalLevel" tabindex="-1" aria-labelledby="modalLevelLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="formLevel">
				<input type="hidden" name="is_edit" id="level_is_edit" value="0">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold" id="modalLevelLabel">Form Level Jabatan</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="id" id="level_id">
					<div class="mb-3">
						<label for="level_kode" class="form-label font-weight-bold">Kode Level <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="kode_level_jabatan" id="level_kode" required>
					</div>
					<div class="mb-3">
						<label for="level_nama" class="form-label font-weight-bold">Nama Level <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="nama_level_jabatan" id="level_nama" required>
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

<!-- Modal 3: Persyaratan Jabatan -->
<div class="modal fade" id="modalRequirement" tabindex="-1" aria-labelledby="modalRequirementLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="formRequirement">
				<input type="hidden" name="is_edit" id="req_is_edit" value="0">
				<div class="modal-header">
					<h5 class="modal-title font-weight-bold" id="modalRequirementLabel">Form Persyaratan Jabatan</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<input type="hidden" name="id" id="req_id">
					<div class="mb-3">
						<label for="req_kode" class="form-label font-weight-bold">Kode Persyaratan <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="kode_persyaratan" id="req_kode" required>
					</div>
					<div class="mb-3">
						<label for="req_nama" class="form-label font-weight-bold">Nama Persyaratan <span class="text-danger">*</span></label>
						<input type="text" class="form-control" name="nama_persyaratan" id="req_nama" required>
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
	
	var tableJobs = $('#tableJobs').DataTable(dtConfig);
	var tableLevels = $('#tableLevels').DataTable(dtConfig);
	var tableReqs = $('#tableRequirements').DataTable(dtConfig);

	// Sesuaikan kolom ketika tab berpindah agar lebar kolom tidak rusak
	$('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
		$($.fn.dataTable.tables(true)).DataTable().columns.adjust();
	});

	var modalJob = new bootstrap.Modal(document.getElementById('modalJob'));
	var modalLevel = new bootstrap.Modal(document.getElementById('modalLevel'));
	var modalReq = new bootstrap.Modal(document.getElementById('modalRequirement'));

	// ==================== JABATAN ====================

	// Klik Tambah Jabatan
	$('.btn-add-job').on('click', function() {
		$('#formJob')[0].reset();
		$('#job_is_edit').val('0');
		$('#job_id').val('');
		$('#job_kode').prop('readonly', false);
		$('#modalJobLabel').text('Tambah Jabatan');
		modalJob.show();
	});

	// Klik Edit Jabatan (Event Delegation)
	$('#tableJobs').on('click', '.btn-edit-job', function() {
		$('#formJob')[0].reset();
		var btn = $(this);
		$('#job_is_edit').val('1');
		$('#job_id').val(btn.data('id'));
		$('#job_kode').val(btn.data('kode')).prop('readonly', true);
		$('#job_nama').val(btn.data('nama'));
		$('#job_level').val(btn.data('level'));
		$('#job_atasan').val(btn.data('atasan'));
		$('#job_org').val(btn.data('org'));
		$('#job_perusahaan').val(btn.data('perusahaan'));
		$('#job_eselon').val(btn.data('eselon'));
		$('#job_posisi').val(btn.data('posisi'));
		$('#modalJobLabel').text('Edit Jabatan');
		modalJob.show();
	});

	// Submit Form Jabatan
	$('#formJob').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			url: '<?php echo base_url("jabatan/save_job"); ?>',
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

	// ==================== LEVEL JABATAN ====================

	// Klik Tambah Level
	$('.btn-add-level').on('click', function() {
		$('#formLevel')[0].reset();
		$('#level_is_edit').val('0');
		$('#level_id').val('');
		$('#level_kode').prop('readonly', false);
		$('#modalLevelLabel').text('Tambah Level Jabatan');
		modalLevel.show();
	});

	// Klik Edit Level (Event Delegation)
	$('#tableLevels').on('click', '.btn-edit-level', function() {
		$('#formLevel')[0].reset();
		var btn = $(this);
		$('#level_is_edit').val('1');
		$('#level_id').val(btn.data('id'));
		$('#level_kode').val(btn.data('kode')).prop('readonly', true);
		$('#level_nama').val(btn.data('nama'));
		$('#modalLevelLabel').text('Edit Level Jabatan');
		modalLevel.show();
	});

	// Submit Form Level
	$('#formLevel').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			url: '<?php echo base_url("jabatan/save_level"); ?>',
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

	// ==================== PERSYARATAN JABATAN ====================

	// Klik Tambah Persyaratan
	$('.btn-add-requirement').on('click', function() {
		$('#formRequirement')[0].reset();
		$('#req_is_edit').val('0');
		$('#req_id').val('');
		$('#req_kode').prop('readonly', false);
		$('#modalRequirementLabel').text('Tambah Persyaratan Jabatan');
		modalReq.show();
	});

	// Klik Edit Persyaratan (Event Delegation)
	$('#tableRequirements').on('click', '.btn-edit-requirement', function() {
		$('#formRequirement')[0].reset();
		var btn = $(this);
		$('#req_is_edit').val('1');
		$('#req_id').val(btn.data('id'));
		$('#req_kode').val(btn.data('kode')).prop('readonly', true);
		$('#req_nama').val(btn.data('nama'));
		$('#modalRequirementLabel').text('Edit Persyaratan Jabatan');
		modalReq.show();
	});

	// Submit Form Persyaratan
	$('#formRequirement').on('submit', function(e) {
		e.preventDefault();
		$.ajax({
			url: '<?php echo base_url("jabatan/save_requirement"); ?>',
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
