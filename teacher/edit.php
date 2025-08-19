<?php
session_start();
require_once '../connect.php';

$db = new Connect();
$successMessage = "";

// جلب بيانات المدرس الحالي
$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: show.php");
    exit;
}

$teacher = $db->select("SELECT * FROM teachers WHERE id = " . intval($id));
if (!$teacher) {
    header("Location: show.php");
    exit;
}

// عند التعديل
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updated = $db->update("teachers", [
        "name"         => $_POST['name'],
        "salary"       => $_POST['salary'],
        "classroom_id" => $_POST['classroom_id'] ?? null
    ], "id = " . intval($id));

    if ($updated) {
        $successMessage = "Teacher updated successfully!";
        // تحديث البيانات المعروضة
        $teacher = $db->select("SELECT * FROM teachers WHERE id = " . intval($id));
    } else {
        $successMessage = " Failed to update teacher.";
    }
}

$classrooms = $db->select("SELECT * FROM classrooms");
require_once '../navbar.php';
?>

<div class="container mt-4">
    <h2>Edit Teacher</h2>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <?= $successMessage ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm mt-3">
        <div class="mb-3">
            <label class="form-label">Teacher Name</label>
            <input type="text" name="name" class="form-control" 
                   value="<?= htmlspecialchars($teacher['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Salary</label>
            <input type="number" step="0.01" name="salary" class="form-control" 
                   value="<?= htmlspecialchars($teacher['salary']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Classroom</label>
            <select name="classroom_id" class="form-select">
                <option value="">-- Select Classroom --</option>
                <?php foreach ($classrooms as $classroom): ?>
                    <option value="<?= $classroom['id'] ?>" 
                        <?= $teacher['classroom_id'] == $classroom['id'] ? 'selected' : '' ?>>
                        <?= $classroom['classname'] ?> (Floor <?= $classroom['floor'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update Teacher</button>
        <a href="show.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php require_once '../footer.php'; ?>
