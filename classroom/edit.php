<?php
require_once '../connect.php';
require_once '../navbar.php';

$db = new Connect();
$id = $_GET['id'] ?? null;
if (!$id) die("No classroom ID provided");

$classroom = $db->find("classrooms", $id);
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updated = $db->update("classrooms", [
        "classname" => $_POST['classname'],
        "floor"     => $_POST['floor']
    ], "id = $id");

    if ($updated) {
        $successMessage = " Classroom updated successfully!";
        $classroom = $db->find("classrooms", $id); 
    } else {
        $successMessage = " Failed to update classroom.";
    }
}
?>

<div class="container mt-4">
    <h2>Edit Classroom</h2>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <?= $successMessage ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm mt-3">
        <div class="mb-3">
            <label class="form-label">Classroom Name</label>
            <input type="text" name="classname" class="form-control" value="<?= $classroom['classname'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Floor</label>
            <input type="text" name="floor" class="form-control" value="<?= $classroom['floor'] ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update Classroom</button>
    </form>
</div>
<?php require_once '../footer.php';?>

