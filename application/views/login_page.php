<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — HRIS</title>
    <link href="<?php echo base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #0f2942 40%, #1a4a6e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
            position: relative;
            overflow: hidden;
        }

        /* Decorative blobs */
        body::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: rgba(56, 189, 248, 0.08);
            border-radius: 50%;
            top: -150px; left: -100px;
        }
        body::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: rgba(56, 189, 248, 0.06);
            border-radius: 50%;
            bottom: -100px; right: -80px;
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 16px;
        }

        .login-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 20px;
            padding: 40px 36px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.35);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-logo .brand-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
            box-shadow: 0 8px 24px rgba(56,189,248,0.35);
        }

        .login-logo .brand-icon svg {
            width: 34px; height: 34px;
            fill: #fff;
        }

        .login-logo h1 {
            font-size: 22px;
            font-weight: 700;
            color: #f0f9ff;
            letter-spacing: 0.5px;
        }

        .login-logo p {
            font-size: 13px;
            color: rgba(255,255,255,0.5);
            margin-top: 4px;
        }

        .form-label {
            color: rgba(255,255,255,0.75);
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .form-control {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 10px;
            color: #f0f9ff;
            padding: 11px 14px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-control::placeholder { color: rgba(255,255,255,0.3); }

        .form-control:focus {
            background: rgba(255,255,255,0.12);
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56,189,248,0.15);
            color: #f0f9ff;
            outline: none;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 6px 20px rgba(56,189,248,0.3);
            margin-top: 8px;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 28px rgba(56,189,248,0.4);
        }

        .btn-login:active { transform: translateY(0); }

        .alert-error {
            background: rgba(239,68,68,0.18);
            border: 1px solid rgba(239,68,68,0.4);
            border-radius: 10px;
            color: #fca5a5;
            font-size: 13px;
            padding: 11px 14px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .divider {
            text-align: center;
            color: rgba(255,255,255,0.25);
            font-size: 12px;
            margin: 24px 0 8px;
        }

        .footer-text {
            text-align: center;
            color: rgba(255,255,255,0.3);
            font-size: 12px;
            margin-top: 28px;
        }

        .mb-4 { margin-bottom: 18px; }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <!-- Logo & Brand -->
        <div class="login-logo">
            <div class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                </svg>
            </div>
            <h1>HRIS</h1>
            <p>Human Resource Information System</p>
        </div>

        <!-- Error flash message -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                    <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
                </svg>
                <?php echo htmlspecialchars($this->session->flashdata('error')); ?>
            </div>
        <?php endif; ?>

        <!-- Form -->
        <form id="login-form" action="<?php echo base_url('login/do_login'); ?>" method="POST">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>"
                   value="<?php echo $this->security->get_csrf_hash(); ?>">

            <div class="mb-4">
                <label class="form-label" for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-control"
                    placeholder="Masukkan username"
                    value="<?php echo htmlspecialchars($this->input->post('username') ?? ''); ?>"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn-login" id="btn-submit">
                Masuk
            </button>
        </form>

        <div class="footer-text">
            &copy; <?php echo date('Y'); ?> HRIS &mdash; All rights reserved
        </div>
    </div>
</div>

<script>
    // Loading state on form submit
    document.getElementById('login-form').addEventListener('submit', function() {
        const btn = document.getElementById('btn-submit');
        btn.textContent = 'Memproses...';
        btn.disabled = true;
    });
</script>
</body>
</html>
