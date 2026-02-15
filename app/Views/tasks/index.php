<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Feladatok listája</title>
</head>

<body>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="container mt-5">
        <form method="post" action="<?= site_url('auth/logout') ?>" style="display:inline;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger">Kijelentkezés</button>
        </form>


        <h1>Feladat lista</h1>
        <form class="mb-3" method="get" action="<?= site_url('tasks') ?>">
            <div class="input-group">
                <input type="text" name="q" class="form-control" placeholder="Keresés cím alapján" value="<?= isset($query) ? esc($query) : '' ?>">
                <button class="btn btn-primary" type="submit">Keresés</button>
            </div>
        </form>




        <a href="<?= site_url('tasks/new') ?>" class="btn btn-success mb-3">
            Új feladat létrehozása
        </a>

        <div class="mb-3">
            <a href="<?= site_url('tasks') ?>" class="btn btn-secondary btn-sm">Összes</a>
            <a href="<?= site_url('tasks?status=pending') ?>" class="btn btn-warning btn-sm">Függőben</a>
            <a href="<?= site_url('tasks?status=done') ?>" class="btn btn-success btn-sm">Kész</a>
        </div>



        <?php if (isset($tasks) && !empty($tasks)): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Cím</th>
                            <th>Állapot</th>
                            <th>Létrehozva</th>
                            <th>Műveletek</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td><?= esc($task['title']) ?></td>
                                <td>
                                    <button class="btn btn-sm <?= $task['status'] === 'pending' ? 'btn-warning' : 'btn-success' ?> toggle-status-btn"
                                        data-id="<?= $task['id'] ?>">
                                        <?= $task['status'] === 'pending' ? 'Függőben' : 'Kész' ?>
                                    </button>
                                </td>

                                <td><?= esc($task['created_at']) ?></td>
                                <td>
                                    <a href="<?= site_url('tasks/edit/' . $task['id']) ?>" class="btn btn-primary btn-sm">Szerkesztés</a>
                                    <form action="<?= site_url('tasks/delete/' . $task['id']) ?>" method="post" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Biztosan törlöd?')">Törlés</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p>Nincsenek feladatok.</p>
        <?php endif; ?>


        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).on('click', '.toggle-status-btn', function() {
            var button = $(this);
            var taskId = button.data('id');

            $.post('<?= site_url('tasks/toggle-status') ?>/' + taskId, {
                <?= csrf_token() ?>: '<?= csrf_hash() ?>'
            }, function(response) {
                if (response.success) {
                    if (response.status === 'pending') {
                        button.removeClass('btn-success').addClass('btn-warning').text('Függőben');
                    } else {
                        button.removeClass('btn-warning').addClass('btn-success').text('Kész');
                    }
                }
            }, 'json');
        });
    </script>
</body>




</html>