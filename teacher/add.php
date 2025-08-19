<?php
session_start();
require_once '../connect.php';

$db = new Connect();
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user']['id'] ?? null;

    $inserted = $db->insert("teachers", [
        "name"         => $_POST['name'],
        "salary"       => $_POST['salary'],
        "user_id"      => $userId,
        "classroom_id" => $_POST['classroom_id'] ?? null
    ]);

    if ($inserted) {
        $successMessage = "✅ Teacher added successfully!";
    } else {
        $successMessage = "❌ Failed to add teacher.";
    }
}

$classrooms = $db->select("SELECT * FROM classrooms");
require_once '../navbar.php';
?>

<div class="container mt-4">
    <h2>Add Teacher</h2>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <?= $successMessage ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm mt-3">
        <div class="mb-3">
            <label class="form-label">Teacher Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Salary</label>
            <input type="number" step="0.01" name="salary" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Classroom</label>
            <select name="classroom_id" class="form-select">
                <option value="">-- Select Classroom --</option>
                <?php foreach ($classrooms as $classroom): ?>
                    <option value="<?= $classroom['id'] ?>">
                        <?= $classroom['classname'] ?> (Floor <?= $classroom['floor'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Teacher</button>
    </form>
</div>

<?php require_once '../footer.php'; ?>
