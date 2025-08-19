<?php
session_start();
require_once '../connect.php';

$db = new Connect();

// delete للـ admin فقط
if (isset($_GET['delete']) && isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin') {
    $db->delete("materials", "id = " . intval($_GET['delete']));
    header("Location: show.php");
    exit;
}

$materials = $db->select("
    SELECT materials.*, users.username 
    FROM materials
    LEFT JOIN users ON materials.add_by = users.id
    ORDER BY materials.id DESC
");
require_once '../navbar.php';
?>

<div class="container mt-4">
    <h2>All Materials</h2>

    <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
        <a href="add.php" class="btn btn-primary mb-3">+ Add Material</a>
    <?php endif; ?>

    <table class="table table-bordered table-striped shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Material Name</th>
                <th>Description</th>
                <th>Added By</th>
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
                    <th>Edit</th>
                    <th>Delete</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
        <?php 
        $counter = 1;
        foreach ($materials as $mat): ?>
            <tr>
                <td><?= $counter++ ?></td>
                <td><?= $mat['material_name'] ?></td>
                <td><?= $mat['description'] ?></td>
                <td><?= $mat['username'] ?? 'Unknown' ?></td>

                <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
                    <td>
                        <a href="edit.php?id=<?= $mat['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                    <td>
                        <a href="show.php?delete=<?= $mat['id'] ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Are you sure?')">
                           Delete
                        </a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../footer.php'; ?>
