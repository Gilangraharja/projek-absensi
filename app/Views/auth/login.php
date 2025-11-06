<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dinas PPKBPPA</title>

    <!-- Bootstrap lokal -->
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap5/css/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/bootstrap5/css/style.css') ?>">
</head>
<body>
<div class="container-fluid vh-100">
    <div class="row h-100">
        <!-- Kiri: Form Login -->
        <div class="col-md-6 d-flex flex-column justify-content-center px-5">
            <div class="mb-4">
                <img src="<?= base_url('assets/images/logo.png'); ?>" alt="Logo" style="height:40px;">
                <p class="mt-2 small text-muted fw-semibold">
                    Dinas Pengendalian Penduduk Keluarga Berencana<br>
                    Pemberdayaan Perempuan dan Anak
                </p>
            </div>

            <h2 class="fw-bold mb-3">Sign in</h2>
            <form action="<?= base_url('auth/loginProcess'); ?>" method="post">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control py-2" id="username" name="username" placeholder="username" required value="<?= old('username'); ?>">
                </div>
                <div class="mb-4 position-relative">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control py-2" id="password" name="password" placeholder="••••••••" required>
                    <button type="button" class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-2 border-0 bg-transparent" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 rounded-pill">Sign in</button>
            </form>
        </div>

        <!-- Kanan: Info Panel -->
        <div class="col-md-6 bg-primary text-white position-relative overflow-hidden d-flex flex-column justify-content-center align-items-center">
            <!-- Navbar kanan atas -->
            <div class="position-absolute top-0 end-0 p-3 d-flex gap-2">
                <button class="btn btn-light text-primary">scan qr</button>
                <button class="btn btn-info text-white">Login</button>
            </div>

            <div class="d-flex flex-column align-items-center justify-content-center w-100 h-100">
                <div class="bg-white text-dark rounded-4 shadow p-4 mb-4 d-flex flex-column align-items-center" style="max-width: 340px;">
                    <h5 class="fw-bold mb-2 text-success">Dinas</h5>
                    <p class="small text-secondary mb-3 text-center">
                        Dinas Pengendalian Penduduk, Keluarga Berencana,<br>
                        Pemberdayaan Perempuan dan Anak
                    </p>

                    <!-- QR Code Logo (inline SVG) -->
                    <div class="mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120" role="img" aria-label="QR code">
                            <rect width="120" height="120" fill="#ffffff"/>
                            <rect x="8" y="8" width="34" height="34" fill="#0d6efd"/>
                            <rect x="78" y="8" width="34" height="34" fill="#0d6efd"/>
                            <rect x="8" y="78" width="34" height="34" fill="#0d6efd"/>
                            <rect x="44" y="44" width="8" height="8" fill="#0d6efd"/>
                            <rect x="56" y="44" width="8" height="8" fill="#0d6efd"/>
                            <rect x="44" y="56" width="8" height="8" fill="#0d6efd"/>
                            <rect x="64" y="56" width="8" height="8" fill="#0d6efd"/>
                            <rect x="56" y="64" width="8" height="8" fill="#0d6efd"/>
                        </svg>
                    </div>

                </div>

                <h4 class="fw-bold">Introducing new features</h4>
                <p class="text-light small px-4">
                    Analyzing previous trends ensures that businesses always make the right decision.
                    And as the scale of the decision and its impact magnifies...
                </p>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/bootstrap5/js/bootstrap.bundle.js') ?>"></script>
<script>
document.getElementById('togglePassword').addEventListener('click', function() {
    const password = document.getElementById('password');
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    this.querySelector('i').classList.toggle('bi-eye-slash');
});
</script>
</body>
</html>
