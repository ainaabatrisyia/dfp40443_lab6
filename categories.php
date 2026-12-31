
<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$title = 'Senarai Kategori';

$sql = 'SELECT * FROM categories ORDER BY name';
$categories = $pdo->query($sql)->fetchAll();

require __DIR__ . '/header.php';
?>

<h3 class="mb-3">Senarai Kategori</h3>

<a href="category_form.php" class="btn btn-primary mb-3">
    Tambah Kategori
</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Kategori</th>
            <th>Tindakan</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($categories as $category): ?>
        <tr>
            <td><?= escape($category['id']) ?></td>
            <td><?= escape($category['name']) ?></td>
            <td>
                <a href="category_form.php?id=<?= (int) $category['id'] ?>"
                   class="btn btn-warning btn-sm">
                    Kemas Kini
                </a>

                <a href="category_delete.php?id=<?= (int) $category['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Padam kategori ini?')">
                    Padam
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

        <?php if (count($categories) === 0): ?>
        <tr>
            <td colspan="3">Tiada kategori dijumpai.</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/footer.php'; ?>
