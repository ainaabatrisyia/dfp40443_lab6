
<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// Get equipment ID
$id = (int) ($_GET['id'] ?? 0);

// Default item values
$item = [
    'code' => '',
    'name' => '',
    'category_id' => '',
    'quantity' => '0'
];

$error = '';

// Check existing equipment
if ($id > 0) {
    $query = $pdo->prepare(
        'SELECT * FROM equipment WHERE id = ?'
    );
    $query->execute([$id]);

    $item = $query->fetch(PDO::FETCH_ASSOC);

    if (!$item) {
        redirectTo('index.php');
        exit;
    }
}

// Get categories
$categories = $pdo->query(
    'SELECT id, name FROM categories ORDER BY name'
)->fetchAll(PDO::FETCH_KEY_PAIR);

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach (['code', 'name', 'category_id', 'quantity'] as $field) {
        $item[$field] = trim($_POST[$field] ?? '');
    }

    $values = [
        $item['code'],
        $item['name'],
        (int) $item['category_id'],
        (int) $item['quantity']
    ];

    // Validate input
    if (
        $item['code'] === '' ||
        $item['name'] === '' ||
        !ctype_digit($item['quantity']) ||
        !isset($categories[$item['category_id']])
    ) {
        $error = 'Lengkapkan semua medan dengan betul.';
    } else {

        // Update or insert
        if ($id > 0) {
            $sql = 'UPDATE equipment
                    SET code = ?, name = ?, category_id = ?, quantity = ?
                    WHERE id = ?';

            $values[] = $id;

        } else {
            $sql = 'INSERT INTO equipment
                    (code, name, category_id, quantity)
                    VALUES (?, ?, ?, ?)';
        }

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($values);

            redirectTo('index.php?status=saved');
            exit;

        } catch (PDOException $exception) {

            error_log($exception->getMessage());

            if ($exception->errorInfo[1] == 1062) {
                $error = 'Kod ini telah digunakan.';
            } else {
                $error = 'Rekod tidak dapat disimpan.';
            }
        }
    }
}

// Page title
$title = $id > 0
    ? 'Kemas Kini Peralatan'
    : 'Tambah Peralatan';

require __DIR__ . '/header.php';
?>

<!-- Display error -->
<?php if ($error !== ''): ?>
    <p class="alert alert-danger">
        <?= escape($error) ?>
    </p>
<?php endif; ?>

<!-- Equipment form -->
<form method="post" class="col-md-6">

    <label class="form-label" for="code">Kod</label>
    <input
        class="form-control mb-2"
        id="code"
        name="code"
        maxlength="20"
        required
        value="<?= escape($item['code']) ?>"
    >

    <label class="form-label" for="name">Nama</label>
    <input
        class="form-control mb-2"
        id="name"
        name="name"
        maxlength="100"
        required
        value="<?= escape($item['name']) ?>"
    >

    <label class="form-label" for="category_id">Kategori</label>
    <select
        class="form-select mb-2"
        id="category_id"
        name="category_id"
        required
    >
        <option value="">Pilih Kategori</option>

        <?php foreach ($categories as $key => $label): ?>
            <option
                value="<?= escape((string) $key) ?>"
                <?= (string) $key === (string) $item['category_id']
                    ? 'selected'
                    : '' ?>
            >
                <?= escape($label) ?>
            </option>
        <?php endforeach; ?>

    </select>

    <label class="form-label" for="quantity">Kuantiti</label>
    <input
        class="form-control mb-3"
        id="quantity"
        name="quantity"
        type="number"
        min="0"
        required
        value="<?= escape($item['quantity']) ?>"
    >

    <button type="submit" class="btn btn-primary">
        Simpan
    </button>

    <a href="index.php" class="btn btn-secondary">
        Kembali
    </a>

</form>

<?php require __DIR__ . '/footer.php'; ?>
