<?php
session_start();
require_once '../connect.php';

$db = new Connect();

// delete بس للـ admin
if (isset($_GET['delete']) && isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin') {
    $db->delete("teachers", "id = " . intval($_GET['delete']));
    header("Location: show.php");
    exit;
}

$teachers = $db->select("
    SELECT t.*, u.username, c.classname 
    FROM teachers t
    LEFT JOIN users u ON t.user_id = u.id
    LEFT JOIN classrooms c ON t.classroom_id = c.id
    ORDER BY t.id DESC
");

require_once '../navbar.php';
?>

<div class="container mt-4">
    <h2>All Teachers</h2>
    
    <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
        <a href="add.php" class="btn btn-primary mb-3">+ Add Teacher</a>
    <?php endif; ?>

   <table class="table table-bordered table-striped shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Teacher Name</th>
            <th>Salary</th>
            <th>Classroom</th>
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
    foreach ($teachers as $teacher): ?>
        <tr>
            <td><?= $counter++ ?></td>
            <td><?= $teacher['name'] ?></td>
            <td><?= $teacher['salary'] ?></td>
            <td><?= $teacher['classname'] ?? '—' ?></td>
            <td><?= $teacher['username'] ?? 'Unknown' ?></td>

            <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
                <td>
                    <a href="edit.php?id=<?= $teacher['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                </td>
                <td>
                    <a href="show.php?delete=<?= $teacher['id'] ?>" 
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
