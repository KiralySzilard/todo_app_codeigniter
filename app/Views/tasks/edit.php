<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Feladat szerkesztese</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-4">

                <div class="card shadow p-4">
                    <h1 class="text-center mb-4">Feladat szerkesztése</h1>

                    <?php if (session()->has('errors')): ?>
                        <div class="alert alert-danger">
                            <ul>
                                <?php foreach (session('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('tasks/update/' . $task['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label">Cím</label>
                            <input class="form-control" type="text" name="title" value="<?= esc($task['title']) ?>" required minlength="5">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Leírás</label>
                            <textarea class="form-control" name="description"><?= esc($task['description']) ?></textarea>
                        </div>
                        <div class="col-md-6 mx-auto">
                            <label class="form-label fw-semibold">Állapot</label>
                            <select class="form-select shadow-sm" name="status">
                                <option value="pending" <?= $task['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="done" <?= $task['status'] === 'done' ? 'selected' : '' ?>>Done</option>
                            </select><br><br>
                        </div>

                        <button class="btn btn-primary w-100" type="submit">Mentés</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</body>

</html>