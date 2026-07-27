<div class="margin-menu" style="padding: 20px; min-height: 100vh; background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-size: 24px; color: #111827; font-weight: 700;">Dashboard</h2>
            <p class="text-muted" style="font-size: 14px; margin: 0;">
                Selamat datang, <strong><?php echo htmlspecialchars($this->session->userdata('name') ?: $this->session->userdata('username')); ?></strong>
            </p>
        </div>
        <div>
            <a href="<?php echo base_url('login/logout'); ?>" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, #1e3a5f, #0ea5e9);">
                <div class="card-body text-white p-4">
                    <div style="font-size: 13px; opacity: 0.8;">Master Organisasi</div>
                    <div style="font-size: 28px; font-weight: 700; margin: 4px 0;">–</div>
                    <a href="<?php echo base_url('organisasi'); ?>" class="text-white" style="font-size: 12px; opacity: 0.75;">Lihat data →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, #064e3b, #10b981);">
                <div class="card-body text-white p-4">
                    <div style="font-size: 13px; opacity: 0.8;">Master Jabatan</div>
                    <div style="font-size: 28px; font-weight: 700; margin: 4px 0;">–</div>
                    <a href="<?php echo base_url('jabatan'); ?>" class="text-white" style="font-size: 12px; opacity: 0.75;">Lihat data →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, #4c1d95, #8b5cf6);">
                <div class="card-body text-white p-4">
                    <div style="font-size: 13px; opacity: 0.8;">Master Lokasi</div>
                    <div style="font-size: 28px; font-weight: 700; margin: 4px 0;">–</div>
                    <a href="<?php echo base_url('lokasi'); ?>" class="text-white" style="font-size: 12px; opacity: 0.75;">Lihat data →</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius: 12px; background: linear-gradient(135deg, #7c2d12, #f97316);">
                <div class="card-body text-white p-4">
                    <div style="font-size: 13px; opacity: 0.8;">Business Partner</div>
                    <div style="font-size: 28px; font-weight: 700; margin: 4px 0;">–</div>
                    <a href="<?php echo base_url('business_partner'); ?>" class="text-white" style="font-size: 12px; opacity: 0.75;">Lihat data →</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-body p-4">
            <h5 class="font-weight-bold mb-3" style="color: #374151;">Menu Master Data</h5>
            <div class="row g-2">
                <?php
                $menus = [];
                if (isset($_SESSION['akses']) && is_array($_SESSION['akses'])) {
                    foreach ($_SESSION['akses'] as $ss) {
                        if ($ss['modules_type'] === 'MASTER' && strtolower($ss['controller_route']) !== 'dashboard') {
                            $menus[] = [
                                'url'   => $ss['controller_route'],
                                'label' => $ss['modules_name'],
                                'icon'  => $ss['icon']
                            ];
                        }
                    }
                }
                foreach ($menus as $menu): ?>
                    <div class="col-md-3">
                        <a href="<?php echo base_url($menu['url']); ?>"
                           class="d-flex align-items-center gap-2 p-3 rounded-3 text-decoration-none"
                           style="background:#f3f4f6; color:#374151; transition: background 0.2s;"
                           onmouseover="this.style.background='#e5e7eb'"
                           onmouseout="this.style.background='#f3f4f6'">
                            <i class="<?php 
                                $icon = $menu['icon'] ?: 'bi-app';
                                echo (strpos($icon, 'fa') === 0 || strpos($icon, 'bi') === 0) ? $icon : 'bi ' . $icon; 
                            ?>" style="font-size: 18px; color: #6b7280;"></i>
                            <span style="font-size: 14px; font-weight: 500;"><?php echo $menu['label']; ?></span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
