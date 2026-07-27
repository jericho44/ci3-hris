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
					</div>
					<div class="table-responsive">
						<table class="table table-hover table-striped align-middle">
							<thead class="table-light">
								<tr>
									<th style="width: 80px;">No</th>
									<th>Kode Jabatan</th>
									<th>Nama Jabatan</th>
									<th>Level Jabatan</th>
									<th>Atasan</th>
									<th>Eselon</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($jobs)): ?>
									<?php $no = 1;
									foreach ($jobs as $job): ?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td><span class="badge bg-secondary"><?php echo htmlspecialchars($job['KODEJABATAN']); ?></span></td>
											<td><strong><?php echo htmlspecialchars($job['NAMAJABATAN']); ?></strong></td>
											<td><?php echo htmlspecialchars($job['KODELEVELJABATAN'] ?: '-'); ?></td>
											<td><?php echo htmlspecialchars($job['KODEJABATANATASAN'] ?: '-'); ?></td>
											<td><?php echo htmlspecialchars($job['KODEESELON'] ?: '-'); ?></td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="6" class="text-center text-muted py-4">Belum ada data jabatan. Jalankan migrasi untuk sinkronisasi data.</td>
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
									<?php $no = 1;
									foreach ($levels as $lvl): ?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td><span class="badge bg-secondary"><?php echo htmlspecialchars($lvl['kode_level_jabatan']); ?></span></td>
											<td><strong><?php echo htmlspecialchars($lvl['nama_level_jabatan']); ?></strong></td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="3" class="text-center text-muted py-4">Belum ada data level jabatan.</td>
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
					</div>
					<div class="table-responsive">
						<table class="table table-hover table-striped align-middle">
							<thead class="table-light">
								<tr>
									<th style="width: 80px;">No</th>
									<th>Kode Persyaratan</th>
									<th>Nama Persyaratan</th>
								</tr>
							</thead>
							<tbody>
								<?php if (!empty($requirements)): ?>
									<?php $no = 1;
									foreach ($requirements as $req): ?>
										<tr>
											<td><?php echo $no++; ?></td>
											<td><span class="badge bg-secondary"><?php echo htmlspecialchars($req['kode_persyaratan']); ?></span></td>
											<td><strong><?php echo htmlspecialchars($req['nama_persyaratan']); ?></strong></td>
										</tr>
									<?php endforeach; ?>
								<?php else: ?>
									<tr>
										<td colspan="3" class="text-center text-muted py-4">Belum ada data persyaratan jabatan.</td>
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
