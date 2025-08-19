<?php
require_once '../connect.php';
require_once '../navbar.php';

$db = new Connect();
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $inserted = $db->insert("materials", [
        "material_name" => $_POST['material_name'],
        "description"   => $_POST['description'],
        "add_by"        => $_SESSION['user']['id'] ?? 0
    ]);

    if ($inserted) {
        $successMessage = "Material added successfully!";
    } else {
        $successMessage = "Failed to add material.";
    }
}
?>

<div class="container mt-4">
    <h2>Add Material</h2>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            <?= $successMessage ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm mt-3">
        <div class="mb-3">
            <label class="form-label">Material Name</label>
            <input type="text" name="material_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <input type="text" name="description" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Material</button>
    </form>
</div>
<?php require_once '../footer.php';?>
