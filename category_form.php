
<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$id = (int) ($_GET['id'] ?? 0);

$category = [
    'name' => ''
];

$error = '';

if ($id > 0) {
    $query = $pdo->prepare(
        'SELECT * FROM categories WHERE id = ?'
    );
    $query->execute([$id]);

    $category = $query->fetch();

    if (!$category) {
        redirectTo('categories.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $category['name'] = trim($_POST['name'] ?? '');

    if ($category['name'] === '') {
        $error = 'Sila masukkan nama kategori.';
    } else {

        if ($id > 0) {
            $sql = 'UPDATE categories SET name = ? WHERE id = ?';
            $values = [$category['name'], $id];
        } else {
            $sql = 'INSERT INTO categories (name) VALUES (?)';
            $values = [$category['name']];
        }

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($values);

            redirectTo('categories.php?status=saved');
            exit;

        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'Kategori tidak dapat disimpan.';
        }
    }
}

$title = $id > 0 ? 'Kemas Kini Kategori' : 'Tambah Kategori';

require __DIR__ . '/header.php';
?>

<h3 class="mb-3"><?= escape($title) ?></h3>

<?php if ($error !== ''): ?>
    <p class="alert alert-danger">
        <?= escape($error) ?>
    </p>
<?php endif; ?>

<form method="post" class="col-md-6">

    <label class="form-label" for="name">
        Nama Kategori
    </label>

    <input
        type="text"
        class="form-control mb-3"
        id="name"
        name="name"
        maxlength="100"
        required
        value="<?= escape($category['name']) ?>"
    >

    <button type="submit" class="btn btn-primary">
        Simpan
    </button>

    <a href="categories.php" class="btn btn-secondary">
        Kembali
    </a>

</form>

<?php require __DIR__ . '/footer.php'; ?>
