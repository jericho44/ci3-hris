<div class="sidebar">
  <!-- Isi sidebar Anda di sini -->
  <div class="menu-bar">
    <!-- Transaksi -->
      <div class="menu-title">
        <h5 class="">Transaksi</h5>
      </div>
      <a href="#" class="menu-a">
        <div class="sub-menu <?php echo $sub_title == 'Batal Surat Jalan' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i>
          <p class="menu-a">Batal Surat Jalan</p>
        </div>
      </a>
      <a href="<?php echo base_url() . 'faktur' ?>"> 
        <div class="sub-menu <?php echo $sub_title == 'Faktur' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i>
          <p class="menu-a">Faktur</p>
        </div>
      </a>

      <a href="<?php echo base_url() . 'daftar_pelanggan_budidaya'?>">
        <div class="sub-menu <?php echo $sub_title == 'Daftar Pelanggan Budidaya' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i>
          <p class="menu-a">Daftar Pelanggan Budidaya</p>
        </div>
      </a>

      <a href="#">
        <div class="sub-menu <?php echo $sub_title == 'Cicilan KS' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i>
          <p class="menu-a">Cicilan KS</p>
        </div>
      </a>

      <a href="#"> 
        <div class="sub-menu <?php echo $sub_title == 'Tagihan Eskpedisi' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i>
          <p class="menu-a">Tagihan Ekspedisi</p>
        </div>
      </a>
    <!-- end Transaksi -->

    <!-- Report -->
      <div class="menu-title">
        <h5 class="">Report</h5>
      </div>
      <a href="<?php echo base_url() . 'laporan_jatuh_tempo' ?>">
        <div class="sub-menu <?php echo $sub_title == 'Laporan Jatuh Tempo' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i> 
          <p  class="menu-a">Laporan Jatuh Tempo</p>
        </div>
      </a>

      <a href="#">
        <div class="sub-menu <?php echo $sub_title == 'Laporan Faktur' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i> 
          <p class="menu-a">Laporan Faktur</p>
        </div>
      </a>

      <a href="#">
        <div class="sub-menu <?php echo $sub_title == 'Laporan Rincian' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i> 
          <p class="menu-a">Laporan Rincian</p>
        </div>
      </a>

      <a href="#" class="menu-a">
        <div class="sub-menu <?php echo $sub_title == 'Laporan Rekapitulasi' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i>
          <p class="menu-a">Laporan Rekapitulasi</p>      
        </div>
      </a>
      
      <a href="#" >
        <div class="sub-menu <?php echo $sub_title == 'Laporan Analisa' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i> 
          <p class="menu-a">Laporan Analisa</p>
        </div>
      </a>

      <a href="#">
        <div class="sub-menu <?php echo $sub_title == 'Laporan Rincian' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i> 
          <p  class="menu-a">Laporan Rincian</p> 
        </div>
      </a>

      <a href="#">
        <div class="sub-menu <?php echo $sub_title == 'Pengecekan JT Faktur' ? 'active-menu' : '' ?>">
          <i class="fa-regular fa-file"></i> 
          <p class="menu-a">Pengecekan JT Faktur</p>
        </div>
      </a>
    <!-- end Report  -->

    <!-- Konfigurasi -->
    <?php if($_SESSION['username'] == 'admin'){ ?>
      <div class="menu-title">
        <h5 class=""> Konfigurasi</h5>
      </div>
      <div class="sub-menu">
        <i class="fa-solid fa-sliders"></i>
        <a href="#" class="menu-a"> Konfigurasi User</a>
      </div>
      <div class="sub-menu">
        <i class="fa-solid fa-sliders"></i>
        <a href="#" class="menu-a"> Konfigurasi Menu</a>
      </div>
    <?php } ?>
    <!-- end Kofigurasi  -->
  </div>
</div>