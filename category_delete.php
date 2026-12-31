
<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

// Accept POST request only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('categories.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);

if ($id > 0) {
    try {
        $stmt = $pdo->prepare(
            'DELETE FROM categories WHERE id = ?'
        );

        $stmt->execute([$id]);

        redirectTo('categories.php?status=deleted');
        exit;

    } catch (PDOException $exception) {

        error_log($exception->getMessage());

        // Category is still being used
        redirectTo('categories.php?status=used');
        exit;
    }
}

redirectTo('categories.php');
exit;
