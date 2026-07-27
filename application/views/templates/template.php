<!DOCTYPE html>
<html lang="en">
<div class="loader"></div>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/assets/img/wjc.png" type="image/x-icon">
    <title>HRIS</title>

    <link href="<?php echo base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/bootstrap-icons.css') ?>">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .dashboard {
            display: flex;
            min-height: 100%;
            overflow: hidden;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            background-color: #1f2937;
            color: #fff;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
            overflow-y: auto;
            height: 100%;
            transition: width 0.3s ease;
        }

        .sidebar.minimize {
            width: 50px;
            overflow: hidden;
        }

        .minimize {
            width: 70px;
            transition: width 0.3s ease;
        }


        ::-webkit-scrollbar {
            width: 12px;
            height: 12px;
        }

        ::-webkit-scrollbar-track {
            background-color: #f1f1f1;

        }

        ::-webkit-scrollbar-thumb {
            background-color: #888;

            border: 3px solid #f1f1f1;
        }

        ::-webkit-scrollbar-thumb:hover {
            background-color: #555;
        }

        ::-webkit-scrollbar-corner {
            background-color: #f1f1f1;
        }

        .sidebar a {
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            display: block;
        }

        .sidebar a:hover {
            background-color: #3e4856;
            border-radius: 10px;
        }

        .actived {
            background-color: #3e4856;
            border-radius: 10px;
        }

        /* Mobile Header and Menu styles */
        .header-bar {
            display: none !important;
            width: 100%;
            height: 40px;
            background-color: #1f2937;
            padding: 5px;
            position: fixed;
            z-index: 100;
            top: 0;
        }

        .header-bar span {
            position: absolute;
            right: 10px;
            top: 5px; 
            color: white;
            cursor: pointer;
            margin-top: 6px;
        }

        .header-bar-menu {
            display: none !important; 
            position: absolute;
            top: 40px;
            right: 0;
            background-color: #1f2937;
            color: white;
            width: 100%;
            padding: 10px;
            height: auto;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
            z-index: 1000;
            opacity: 0; 
            transform: translateY(-10px); 
            transition: opacity 0.3s ease, transform 0.3s ease; 
        }

        .header-bar-menu.show {
            display: block !important; 
            opacity: 1;
            transform: translateY(0); 
        }

        .menu-bar {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .menu-bar a {
            padding: 10px 20px;
            color: white;
            text-decoration: none;
        }

        @media (max-width: 500px) {
            .sidebar {
                display: none !important;
            }
            .header-bar {
                display: block !important;
            }
            .header-bar-menu.show {
                display: block !important;
            }
        }

        /* Margin menu for main content layout */
        .margin-menu {
            margin-left: 270px !important;
            transition: margin-left 0.3s ease;
        }

        .margin-menu.margin-menu-hide {
            margin-left: 70px !important;
        }

        /* Minimized Sidebar Styles */
        .sidebar.minimize {
            width: 70px !important;
        }

        .sidebar.minimize .profile {
            display: none !important;
        }

        .sidebar.minimize .menu {
            padding: 10px 0 !important;
        }

        .sidebar.minimize a {
            font-size: 0 !important;
            padding: 15px 0 !important;
            text-align: center;
            width: 70px !important;
            display: block;
        }

        .sidebar.minimize a i {
            font-size: 18px !important;
            margin-right: 0 !important;
            width: 100% !important;
            display: inline-block;
            text-align: center;
        }

        .sidebar.minimize label,
        .sidebar.minimize br {
            display: none !important;
        }

        /* Slide toggle button positioning when minimized */
        .minimize-sidebar {
            position: absolute;
            padding: 10px;
            width: 30px;
            height: 20px;
            background-color: rgb(255, 255, 255);
            margin-left: 190px;
            border-radius: 5px;
            cursor: pointer;
            transition: margin-left 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 10;
        }

        .minimize-sidebar.minimize-bar {
            margin-left: 10px !important;
        }
    </style>
</head>

<body>
    <!-- < ?php echo '<pre>';print_r($_SESSION);die;?> -->
    <div class="header-bar" onclick="tmp.showMenuHeader(this, event)">
        <label style="color:white">HRIS</label>
        <span class="fa fa-bars"></span>
    </div>

    <div class="header-bar-menu">
        <div class="menu-bar">
            <a href="<?php echo base_url() . 'dashboard' ?> " style="font-size: 13px;" class="<?php echo $controller_route == 'dashboard' ? 'actived' : '' ?>"><i class="fas fa-home" style="width: 20px"></i> Dashboard </a>
            <?php
            $hasMaster = false;
            if (isset($_SESSION['akses']) && count($_SESSION['akses']) > 0) {
                foreach ($_SESSION['akses'] as $ss) {
                    if ($ss['modules_type'] === 'MASTER') {
                        $hasMaster = true;
                        break;
                    }
                }
            }
            ?>

            <?php if ($hasMaster) { ?>
                <br>
                <label style="font-weight: bold; color:#627084"> Master </label>
                <?php if (count($_SESSION['akses']) > 0) { ?>
                    <?php foreach ($_SESSION['akses'] as $ss) { ?>
                        <?php if ($ss['modules_type'] === 'MASTER') { ?>
                            <a style="font-size: 13px;" class="<?php echo $controller_route == $ss['controller_route'] ? 'actived' : '' ?>" href="<?php echo base_url() . $ss['controller_route'] ?>"><i class="<?php echo $ss['icon'] ?>" style="width: 20px"></i>
                                <?php
                                if (isset($ss['modules_name'])) {
                                    $mdl_name = $ss['modules_name'];
                                    echo (strlen($mdl_name) > 22) ? substr($mdl_name, 0, 22) . "..." : $mdl_name;
                                }
                                ?>
                            </a>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>
            <?php } ?>


            <?php
            $hasTransaction = false;
            if (isset($_SESSION['akses']) && count($_SESSION['akses']) > 0) {
                foreach ($_SESSION['akses'] as $ss) {
                    if ($ss['modules_type'] === 'TRANSACTION') {
                        $hasTransaction = true;
                        break;
                    }
                }
            }
            ?>

            <?php if ($hasTransaction) { ?>
                <br>
                <label style="font-weight: bold; color:#627084"> Transaksi </label>
                <?php if (count($_SESSION['akses']) > 0) { ?>
                    <?php foreach ($_SESSION['akses'] as $ss) { ?>
                        <?php if ($ss['modules_type'] === 'TRANSACTION') { ?>
                            <a style="font-size: 13px;" class="<?php echo $controller_route == $ss['controller_route'] ? 'actived' : '' ?>" href="<?php echo base_url() . $ss['controller_route'] ?>"><i class="<?php echo $ss['icon'] ?>" style="width: 20px"></i>

                                <?php
                                if (isset($ss['modules_name'])) {
                                    $mdl_name = $ss['modules_name'];
                                    echo (strlen($mdl_name) > 22) ? substr($mdl_name, 0, 22) . "..." : $mdl_name;
                                }
                                ?>
                            </a>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>
            <?php } ?>


            <?php
            $hasReport = false;
            if (isset($_SESSION['akses']) && count($_SESSION['akses']) > 0) {
                foreach ($_SESSION['akses'] as $ss) {
                    if ($ss['modules_type'] === 'REPORT') {
                        $hasReport = true;
                        break;
                    }
                }
            }
            ?>

            <?php if ($hasReport) { ?>
                <br>
                <label style="font-weight: bold; color:#627084"> Report </label>
                <?php foreach ($_SESSION['akses'] as $ss) { ?>
                    <?php if ($ss['modules_type'] === 'REPORT') { ?>
                        <a style="font-size: 13px;" class="<?php echo $controller_route == $ss['controller_route'] ? 'actived' : '' ?>" href="<?php echo base_url() . $ss['controller_route'] ?>">
                            <i class="<?php echo $ss['icon'] ?>" style="width: 20px"></i>
                            <?php
                            if (isset($ss['modules_name'])) {
                                $mdl_name = $ss['modules_name'];
                                echo (strlen($mdl_name) > 22) ? substr($mdl_name, 0, 22) . "..." : $mdl_name;
                            }
                            ?>
                        </a>
                    <?php } ?>
                <?php } ?>
            <?php } ?>


            <?php
            $hasRoot = false;
            if (isset($_SESSION['akses']) && count($_SESSION['akses']) > 0) {
                foreach ($_SESSION['akses'] as $ss) {
                    if ($ss['modules_type'] === 'ROOT') {
                        $hasRoot = true;
                        break;
                    }
                }
            }
            ?>

            <?php if ($hasRoot) { ?>
                <br>
                <label style="font-weight: bold; color:#627084"> ROOT </label>
                <?php foreach ($_SESSION['akses'] as $ss) { ?>
                    <?php if ($ss['modules_type'] === 'ROOT') { ?>
                        <a style="font-size: 13px;" class="<?php echo $controller_route == $ss['controller_route'] ? 'actived' : '' ?>" href="<?php echo base_url() . $ss['controller_route'] ?>">
                            <i class="<?php echo $ss['icon'] ?>" style="width: 20px"></i>
                            <?php
                            if (isset($ss['modules_name'])) {
                                $mdl_name = $ss['modules_name'];
                                echo (strlen($mdl_name) > 22) ? substr($mdl_name, 0, 22) . "..." : $mdl_name;
                            }
                            ?>
                        </a>
                    <?php } ?>
                <?php } ?>
            <?php } ?>

            <br>
            <label style="font-weight: bold; color:#627084"> Setting & Support </label>

            <a href="#" style="font-size: 13px;" base_url="<?php echo base_url() ?>" onclick="dashboard.logout(this, event)"><i class="fas fa-sign-out" style="width: 20px"></i> Logout </a>
        </div>
    </div>

    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="minimize-sidebar" onclick="tmp.slideSidebar(this, event)">
                <span class="fa fa-bars" aria-hidden="true"></span>
            </div>

            <div class="profile">
                <!-- <img src="https://md.fonnte.com/new/assets/img/logo.png" style="width: 180px"> -->
                <div style="display:flex; flex-direction:column; justify-content: left;">
                    <span style="font-size:25px; font-weight:600">HRIS</span>
                    <span style="font-size:14px; font-weight:600">PT. Wonokoyo Jaya Corp.</span>
                    <hr>
                    <div style="font-size:12px; display:flex; flex-direction:row; gap:10px">
                        <span style="width:40px">Nama</span>
                        <span>:</span>
                        <span>
                            <?php
                            if (isset($_SESSION['data'])) {
                                $dlnama = $_SESSION['data']['nama_user'];
                                echo (strlen($dlnama) > 15) ? substr($dlnama, 0, 15) . "..." : $dlnama;
                            }
                            ?>
                        </span>
                    </div>
                    <div style="font-size:12px; display:flex; flex-direction:row; gap:10px">
                        <span style="width:40px">ID</span>
                        <span>:</span>
                        <span><?php echo $_SESSION['data']['id_user']  ?></span>
                    </div>
                    <!-- <div style="font-size:12px; display:flex; flex-direction:row; gap:10px">
                        <span style="width:40px">Jabatan</span>
                        <span>:</span>
                        <span>
                            <?php
                            if (isset($_SESSION['data']['jabatan'])) {
                                $dlnama = $_SESSION['data']['jabatan'];
                                echo (strlen($dlnama) > 15) ? substr($dlnama, 0, 15) . "..." : $dlnama;
                            }
                            ?>
                        </span>
                    </div> -->
                    <!-- <div>
                        <span style="font-size: 12px; cursor:pointer; color: #5c66f1;" class="< ?php $this->uri->segment(1) == 'profile' ? 'active' : '' ?>" onclick="window.location.href='<?php echo base_url() ?>profile'">
                           Profil Saya
                        </span>
                    </div> -->


                </div>
            </div>

            <div class="menu">
                <div style="border-bottom: 1px solid #575757;"></div>


                <br>
                <!-- <label style="font-weight: bold; color:#627084"> Master Feature</label> -->
                <a href="<?php echo base_url() . 'dashboard' ?> " style="font-size: 13px;" class="<?php echo $controller_route == 'dashboard' ? 'actived' : '' ?>"><i class="fas fa-home" style="width: 20px"></i> Dashboard </a>
                <!-- <a href="#" style="font-size: 15px;"><i class="fas fa-mobile-alt" style="width: 20px"></i> Device</a>
                <a href="#" style="font-size: 15px;"><i class="fas fa-address-book" style="width: 20px"></i> Phonebook</a>
                <a href="#" style="font-size: 15px;"><i class="fas fa-history" style="width: 20px"></i> Message History</a> -->

                <?php
                $hasMaster = false;
                if (isset($_SESSION['akses']) && count($_SESSION['akses']) > 0) {
                    foreach ($_SESSION['akses'] as $ss) {
                        if ($ss['modules_type'] === 'MASTER') {
                            $hasMaster = true;
                            break;
                        }
                    }
                }
                ?>

                <?php if ($hasMaster) { ?>
                    <br>
                    <label style="font-weight: bold; color:#627084"> Master </label>
                    <?php if (count($_SESSION['akses']) > 0) { ?>
                        <?php foreach ($_SESSION['akses'] as $ss) { ?>
                            <?php if ($ss['modules_type'] === 'MASTER') { ?>
                                <a style="font-size: 13px;" class="<?php echo $controller_route == $ss['controller_route'] ? 'actived' : '' ?>" href="<?php echo base_url() . $ss['controller_route'] ?>"><i class="<?php echo $ss['icon'] ?>" style="width: 20px"></i>
                                    <?php
                                    if (isset($ss['modules_name'])) {
                                        $mdl_name = $ss['modules_name'];
                                        echo (strlen($mdl_name) > 22) ? substr($mdl_name, 0, 22) . "..." : $mdl_name;
                                    }
                                    ?>
                                </a>
                            <?php } ?>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>


                <?php
                $hasTransaction = false;
                if (isset($_SESSION['akses']) && count($_SESSION['akses']) > 0) {
                    foreach ($_SESSION['akses'] as $ss) {
                        if ($ss['modules_type'] === 'TRANSACTION') {
                            $hasTransaction = true;
                            break;
                        }
                    }
                }
                ?>

                <?php if ($hasTransaction) { ?>
                    <br>
                    <label style="font-weight: bold; color:#627084"> Transaksi </label>
                    <?php if (count($_SESSION['akses']) > 0) { ?>
                        <?php foreach ($_SESSION['akses'] as $ss) { ?>
                            <?php if ($ss['modules_type'] === 'TRANSACTION') { ?>
                                <a style="font-size: 13px;" class="<?php echo $controller_route == $ss['controller_route'] ? 'actived' : '' ?>" href="<?php echo base_url() . $ss['controller_route'] ?>"><i class="<?php echo $ss['icon'] ?>" style="width: 20px"></i>

                                    <?php
                                    if (isset($ss['modules_name'])) {
                                        $mdl_name = $ss['modules_name'];
                                        echo (strlen($mdl_name) > 22) ? substr($mdl_name, 0, 22) . "..." : $mdl_name;
                                    }
                                    ?>
                                </a>
                            <?php } ?>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>


                <?php
                $hasReport = false;
                if (isset($_SESSION['akses']) && count($_SESSION['akses']) > 0) {
                    foreach ($_SESSION['akses'] as $ss) {
                        if ($ss['modules_type'] === 'REPORT') {
                            $hasReport = true;
                            break;
                        }
                    }
                }
                ?>

                <?php if ($hasReport) { ?>
                    <br>
                    <label style="font-weight: bold; color:#627084"> Report </label>
                    <?php foreach ($_SESSION['akses'] as $ss) { ?>
                        <?php if ($ss['modules_type'] === 'REPORT') { ?>
                            <a style="font-size: 13px;" class="<?php echo $controller_route == $ss['controller_route'] ? 'actived' : '' ?>" href="<?php echo base_url() . $ss['controller_route'] ?>">
                                <i class="<?php echo $ss['icon'] ?>" style="width: 20px"></i>
                                <?php
                                if (isset($ss['modules_name'])) {
                                    $mdl_name = $ss['modules_name'];
                                    echo (strlen($mdl_name) > 22) ? substr($mdl_name, 0, 22) . "..." : $mdl_name;
                                }
                                ?>
                            </a>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>


                <?php
                $hasRoot = false;
                if (isset($_SESSION['akses']) && count($_SESSION['akses']) > 0) {
                    foreach ($_SESSION['akses'] as $ss) {
                        if ($ss['modules_type'] === 'ROOT') {
                            $hasRoot = true;
                            break;
                        }
                    }
                }
                ?>

                <?php if ($hasRoot) { ?>
                    <br>
                    <label style="font-weight: bold; color:#627084"> ROOT </label>
                    <?php foreach ($_SESSION['akses'] as $ss) { ?>
                        <?php if ($ss['modules_type'] === 'ROOT') { ?>
                            <a style="font-size: 13px;" class="<?php echo $controller_route == $ss['controller_route'] ? 'actived' : '' ?>" href="<?php echo base_url() . $ss['controller_route'] ?>">
                                <i class="<?php echo $ss['icon'] ?>" style="width: 20px"></i>
                                <?php
                                if (isset($ss['modules_name'])) {
                                    $mdl_name = $ss['modules_name'];
                                    echo (strlen($mdl_name) > 22) ? substr($mdl_name, 0, 22) . "..." : $mdl_name;
                                }
                                ?>
                            </a>
                        <?php } ?>
                    <?php } ?>
                <?php } ?>

                <br>
                <label style="font-weight: bold; color:#627084"> Setting & Support </label>
                <!-- <a href="#" style="font-size: 15px;"><i class="fas fa-home" style="width: 20px"></i> Setting</a>
            <a href="#" style="font-size: 15px;"><i class="fas fa-mobile-alt" style="width: 20px"></i> Youtube</a>
            <a href="#" style="font-size: 15px;"><i class="fas fa-address-book" style="width: 20px"></i> Support</a>
            <a href="#" style="font-size: 15px;"><i class="fas fa-history" style="width: 20px"></i> Documentation </a> -->
                <a href="#" style="font-size: 13px;" base_url="<?php echo base_url() ?>" onclick="dashboard.logout(this, event)"><i class="fas fa-sign-out" style="width: 20px"></i> Logout </a>
            </div>
        </div>


    </div>

    <!-- JavaScript Dependencies -->
    <script src="<?php echo base_url('assets/js/jquery.js') ?>"></script>
    <script src="<?php echo base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/js/script.js') ?>"></script>

</body>

</html>