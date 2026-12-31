
<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$title = 'Laporan Peralatan';

// Report by category
$sql = 'SELECT categories.name AS category,
               COUNT(equipment.id) AS total_equipment,
               SUM(equipment.quantity) AS total_quantity
        FROM categories
        LEFT JOIN equipment
        ON categories.id = equipment.category_id
        GROUP BY categories.id, categories.name
        ORDER BY categories.name';

$categoryReport = $pdo->query($sql)->fetchAll();

// Top 5 most borrowed equipment
$sql = 'SELECT equipment.code,
               equipment.name,
               SUM(loan_items.quantity) AS total_borrowed
        FROM equipment
        INNER JOIN loan_items
        ON equipment.id = loan_items.equipment_id
        GROUP BY equipment.id, equipment.code, equipment.name
        ORDER BY total_borrowed DESC
        LIMIT 5';

$topEquipment = $pdo->query($sql)->fetchAll();

require __DIR__ . '/header.php';
?>

<h3 class="mb-3">Laporan Mengikut Kategori</h3>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Kategori</th>
            <th>Jumlah Peralatan</th>
            <th>Jumlah Kuantiti</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($categoryReport as $row): ?>
        <tr>
            <td><?= escape($row['category']) ?></td>
            <td><?= escape($row['total_equipment']) ?></td>
            <td><?= escape($row['total_quantity'] ?? 0) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<hr>

<h3 class="mb-3">5 Peralatan Paling Banyak Dipinjam</h3>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Kod Peralatan</th>
            <th>Nama Peralatan</th>
            <th>Jumlah Dipinjam</th>
        </tr>
    </thead>

    <tbody>
        <?php if (count($topEquipment) > 0): ?>
            <?php foreach ($topEquipment as $row): ?>
            <tr>
                <td><?= escape($row['code']) ?></td>
                <td><?= escape($row['name']) ?></td>
                <td><?= escape($row['total_borrowed']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3">Tiada rekod pinjaman.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php require __DIR__ . '/footer.php'; ?>
