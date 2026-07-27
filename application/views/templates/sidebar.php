<!-- <div class="sidebar">
	<div style="border-radius:5px; background:linear-gradient(to left, #33ccff 0%, #0066cc 100%); display:flex; justify-content:center; align-items:center; color:#fff"> -->
<!-- <h3><b>PIUTANG</b></h3> -->
<!-- </div> -->
<div class="sidebar">
	<div class="logo-details">
		<div class="logo_name">Flowventory</div>
		<i class="bx bx-menu" onclick="navbar.openNavbar(this, event)" id="btn"></i>
	</div>

	<!-- < ?php if ($_SESSION['username'] == 'xxx') { ?>
		<a href="< ?php echo base_url() . 'dashboard' ?>">
			<div class="menu-sidebar < ?php echo $sub_title == 'Dashboard' ? 'active-menu' : '' ?>">
				<div class="icon-menu">
					<i class="fa-solid fa-gauge"></i>
				</div>
				<p>Dashboard</p>
			</div>
		</a>

		<h4 style="color:#C6C6C6"><b>Biling DOC</b></h4>

		<a href="< ?php echo base_url() . 'master_bank' ?>">
			<div class="menu-sidebar < ?php echo $sub_title == 'Master Bank' ? 'active-menu' : '' ?>">
				<div class="icon-menu">
					<i class="fas fa-university"></i>
				</div>
				<p>Master Bank</p>
			</div>
		</a>

		<a href="< ?php echo base_url() . 'master_cndn' ?>">
			<div class="menu-sidebar < ?php echo $sub_title == 'Master CN/DN' ? 'active-menu' : '' ?>">
				<div class="icon-menu">
					<i class="fa-solid fa-table-columns"></i>
				</div>
				<p>Master CN/DN</p>
			</div>
		</a>

		<a href="< ?php echo base_url() . 'keterangan_cndn' ?>">
			<div class="menu-sidebar < ?php echo $sub_title == 'Master Keterangan CN/DN' ? 'active-menu' : '' ?>">
				<div class="icon-menu">
					<i class="fa-solid fa-comment"></i>
				</div>
				<p>Keterangan CN/DN</p>
			</div>
		</a>

		<a href="< ?php echo base_url() . 'master_ttd' ?>">
			<div class="menu-sidebar < ?php echo $sub_title == 'Master Tanda Tangan' ? 'active-menu' : '' ?>">
				<div class="icon-menu">
					<i class="fa-solid fa-signature"></i>
				</div>
				<p>Master Tanda Tangan</p>
			</div>
		</a>

		<a href="< ?php echo base_url() . 'laporan_jatuh_tempo' ?>">
			<div class="menu-sidebar < ?php echo $sub_title == 'Laporan Jatuh Tempo' ? 'active-menu' : '' ?>">
				<div class="icon-menu">
					<i class="fa-regular fa-note-sticky"></i>
				</div>
				<p>Laporan Jatuh Tempo</p>
			</div>
		</a>

		<h4 style="color:#C6C6C6"><b>Laporan</b></h4>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-paper-plane"></i>
			</div>
			<p>TT Pengiriman Faktur</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-chart-line"></i>
			</div>
			<p>Analisa Pembayaran</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-chart-bar"></i>
			</div>
			<p>Analisa Piutang</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-triangle-exclamation"></i>
			</div>
			<p>Stop Order</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-receipt"></i>
			</div>
			<p>Rekap Mutasi Piutang</p>
		</div>


		<h4 style="color:#C6C6C6"><b>Utility</b></h4>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-user-lock"></i>
			</div>
			<p>Hak Akses user</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-key"></i>
			</div>
			<p>Change Password</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-screwdriver-wrench"></i>
			</div>
			<p>Tool</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-user-secret"></i>
			</div>
			<p>Komplain</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-universal-access"></i>
			</div>
			<p>App Hak Akses User</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-folder-tree"></i>
			</div>
			<p>App Master & CN/DN</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-regular fa-folder-open"></i>
			</div>
			<p>Master Koreksi</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-file-invoice-dollar"></i>
			</div>
			<p>Rincian Piutang</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-file"></i>
			</div>
			<p>CN / DN</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-file"></i>
			</div>
			<p>Pelunasan</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-file"></i>
			</div>
			<p>Pelepasan</p>
		</div>

		<div class="menu-sidebar">
			<div class="icon-menu">
				<i class="fa-solid fa-file"></i>
			</div>
			<p>Tgl Pengiriman Faktur</p>
		</div>

		<div class="menu-sidebar-intro">
			<i class="fa-solid fa-book"></i>
			<p>Documentation</p>
		</div>
	< ?php } else { ?> -->
	<!-- <h4 style="color:#C6C6C6"><b> Marketing</b></h4>
        <a href="< ?php echo base_url() . 'flow_kas'?>">
            <div class="menu-sidebar < ?php echo $sub_title == 'Flow Cash' ? 'active-menu' : '' ?>">
                <div class="icon-menu">
                    <i class="fa-solid fa-table-columns"></i>
                </div>
                <p>Flow Cash</p>
            </div>
        </a> -->

	<ul class="nav-list">
		<!-- <li>
			<a href="#">
				<i class="bx bx-grid-alt"></i>
				<span class="links_name">Dashboard</span>
			</a>
			<span class="tooltip">Dashboard</span>
		</li> -->
		<li>
			<a href="<?php echo base_url() . 'flow_kas_harian' ?>">
				<i class='bx bx-money-withdraw'></i>
				<span class="links_name">Cash Flow</span>
			</a>
			<span class="tooltip">Cash Flow</span>
		</li>
	</ul>
</div>
<!-- < ?php } ?> -->
</div>