<?php
require_once '../connect.php';
require_once '../navbar.php';

$db = new Connect();
$id = $_GET['id'] ?? null;
if (!$id) die("No material ID provided");

$material = $db->find("materials", $id);
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updated = $db->update("materials", [
        "material_name" => $_POST['material_name'],
        "description"   => $_POST['description']
    ], "id = $id");

    if ($updated) {
        $successMessage = "Material updated successfully!";
        $material = $db->find("materials", $id);
    } else {
        $successMessage = "Failed to update material.";
    }
}
?>

<div class="container mt-4">
    <h2>Edit Material</h2>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <?= $successMessage ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm mt-3">
        <div class="mb-3">
            <label class="form-label">Material Name</label>
            <input type="text" name="material_name" class="form-control" value="<?= $material['material_name'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <input type="text" name="description" class="form-control" value="<?= $material['description'] ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update Material</button>
    </form>
</div>
<?php require_once '../footer.php';?>
