<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Bejelentkezés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="col-md4" style="width:400px" ;>
            <h2 class="test-center mb-4">Bejelentkezés</h2>

            <?php if (session()->getFlashdata('error')): ?>
                <p style="color:red;"><?= session()->getFlashdata('error') ?></p>
            <?php endif; ?>

            <form method="post" action="<?= site_url('auth/login') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label">Felhasználónév</label>
                    <input class="form-control" type="text" name="username" required><br><br>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jelszó</label>
                    <input class="form-control" type="password" name="password" required><br><br>
                </div>
                <button class="btn btn-primary w-100" type="submit">Belépés</button>
            </form>
        </div>
    </div>
</body>

</html>