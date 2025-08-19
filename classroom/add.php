<?php
require_once '../connect.php';
require_once '../navbar.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = new Connect();
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user']['id'] ?? 0;

    $inserted = $db->insert("classrooms", [
        "classname" => $_POST['classname'],
        "floor"     => $_POST['floor'],
        "user_id"   => $userId  
    ]);

    if ($inserted) {
        $successMessage = "Classroom added successfully!";
    } else {
        $successMessage = "Failed to add classroom.";
    }
}
?>

<div class="container mt-4">
    <h2>Add Classroom</h2>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <?= $successMessage ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm mt-3">
        <div class="mb-3">
            <label class="form-label">Classroom Name</label>
            <input type="text" name="classname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Floor</label>
            <input type="text" name="floor" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Classroom</button>
    </form>
</div>
<?php require_once '../footer.php';?>
