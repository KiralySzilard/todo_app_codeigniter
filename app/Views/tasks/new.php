<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Új Feladat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">
    <div class="container vh-100 d-flex align-items-center justify-content-center">
        <div class="col-md4" style="width:400px">

            <div class="card shadow p-4">
                <h1 classs="text-center mb-4">Új feladat</h1>

                <?php if (isset($validation)): ?>
                    <div class="alert alert-danger">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>


                <form method="post" action="<?= site_url('tasks/create') ?>">

                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Cím:</label><br>
                        <input class="form-control" type="text" name="title"><br><br>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Leírás:</label><br>
                        <textarea class="form-control" name="description"></textarea><br><br>
                    </div>
                    <div class="col-md-6 mx-auto">
                        <label class="form-label fw-semibold">Állapot:</label><br>
                        <select class="form-select shadow-sm" name="status">
                            <option value="pending">Pending</option>
                            <option value="done">Done</option>
                        </select><br><br>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Mentés</button>

                </form>
            </div>
        </div>
    </div>
</body>

</html>