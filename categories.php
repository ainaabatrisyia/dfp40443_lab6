
<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$title = 'Senarai Kategori';

// Get category list
$sql = 'SELECT * FROM categories ORDER BY name';
$categories = $pdo->query($sql)->fetchAll();

// Status messages
$status = $_GET['status'] ?? '';
$message = '';

if ($status === 'saved') {
    $message = 'Kategori berjaya disimpan.';
} elseif ($status === 'deleted') {
    $message = 'Kategori berjaya dipadam.';
} elseif ($status === 'used') {
    $message = 'Kategori masih digunakan oleh peralatan dan tidak boleh dipadam.';
}

require __DIR__ . '/header.php';
?>

<h3 class="mb-3">Senarai Kategori</h3>

<?php if ($message !== ''): ?>
    <div class="alert alert-info">
        <?= escape($message) ?>
    </div>
<?php endif; ?>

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
                <a
                    href="category_form.php?id=<?= (int) $category['id'] ?>"
                    class="btn btn-warning btn-sm">
                    Kemas Kini
                </a>

                <form
                    method="post"
                    action="category_delete.php"
                    class="d-inline"
                    onsubmit="return confirm('Padam kategori ini?')">

                    <button
                        type="submit"
                        name="id"
                        value="<?= (int) $category['id'] ?>"
                        class="btn btn-danger btn-sm">
                        Padam
                    </button>

                </form>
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
