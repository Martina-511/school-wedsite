<?php
session_start();
require_once '../connect.php';

$db = new Connect();

// delete للـ admin فقط
if (isset($_GET['delete']) && isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin') {
    $db->delete("students", "id = " . intval($_GET['delete']));
    header("Location: show.php");
    exit;
}

// get students
$students = $db->select("
    SELECT s.*, 
           u.username AS added_by, 
           c.classname AS classroom_name
    FROM students s
    LEFT JOIN users u ON s.user_id = u.id
    LEFT JOIN classrooms c ON s.classroom_id = c.id
");
require_once '../navbar.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Students List</h2>
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
            <a href="add.php" class="btn btn-primary">Add Student</a>
        <?php endif; ?>
    </div>

    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>First</th>
                <th>Last</th>
                <th>Email</th>
                <th>Age</th>
                <th>Added By</th>
                <th>Classroom</th>
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
                    <th class="text-center">Edit</th>
                    <th class="text-center">Delete</th>
                <?php endif; ?>
            </tr>
        </thead>
       <tbody>
    <?php if ($students): ?>
        <?php $i = 1; foreach ($students as $stu): ?>
            <tr>
                <td><?= $i++ ?></td> 
                <td><?= $stu['first_name'] ?></td>
                <td><?= $stu['last_name'] ?></td>
                <td><?= $stu['email'] ?></td>
                <td><?= $stu['age'] ?></td>
                <td><?= $stu['added_by'] ?? '—' ?></td>
                <td><?= $stu['classroom_name'] ?? '—' ?></td>

                <?php if (isset($_SESSION['user']) && $_SESSION['user']['type'] === 'admin'): ?>
                    <td class="text-center">
                        <a href="edit.php?id=<?= $stu['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                    <td class="text-center">
                        <a href="show.php?delete=<?= $stu['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="9" class="text-center">No students found</td>
        </tr>
    <?php endif; ?>
</tbody>

    </table>
</div>

<?php require_once '../footer.php'; ?>
