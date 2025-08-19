<?php
require_once '../connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = new Connect();

// delete للـ admin فقط
if (isset($_GET['delete']) && isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin') {
    $db->delete("classrooms", "id = " . intval($_GET['delete']));
    header("Location: show.php");
    exit;
}

$classrooms = $db->select("
    SELECT classrooms.*, users.username 
    FROM classrooms
    LEFT JOIN users ON classrooms.user_id = users.id
    ORDER BY classrooms.id DESC
");

require_once '../navbar.php';
?>

<div class="container mt-4">
    <h2>All Classrooms</h2>

    <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
        <a href="add.php" class="btn btn-primary mb-3">+ Add Classroom</a>
    <?php endif; ?>

    <table class="table table-bordered table-striped shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Classroom Name</th>
                <th>Floor</th>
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
        foreach ($classrooms as $room): ?>
            <tr>
                <td><?= $counter++ ?></td> 
                <td><?= htmlspecialchars($room['classname']) ?></td>
                <td><?= htmlspecialchars($room['floor']) ?></td>
                <td><?= htmlspecialchars($room['username'] ?? 'Unknown') ?></td>

                <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
                    <td>
                        <a href="edit.php?id=<?= $room['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                    <td>
                        <a href="show.php?delete=<?= $room['id'] ?>" 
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
