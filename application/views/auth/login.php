<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan Buku Digital</title>
    <link href="<?= base_url('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card { border: none; border-radius: 12px; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card shadow p-4">
                <div class="text-center mb-3">
                    <i class="bi bi-book-half" style="font-size: 2.5rem; color:#1e3c72;"></i>
                    <h4 class="mt-2 mb-0">Perpustakaan Digital</h4>
                    <small class="text-muted">Silakan login untuk melanjutkan</small>
                </div>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger py-2"><?= $this->session->flashdata('error') ?></div>
                <?php endif; ?>

                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger py-2"><?= validation_errors() ?></div>
                <?php endif; ?>

                <form action="<?= site_url('auth/login') ?>" method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= set_value('username') ?>" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <p class="text-center text-muted mt-3 mb-0" style="font-size: .85rem;">
                    Default: admin / admin123
                </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
