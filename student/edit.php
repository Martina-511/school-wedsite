<?php
require_once '../connect.php';
require_once '../navbar.php';

$db = new Connect();
$id = $_GET['id'] ?? null;
if (!$id) die("No student ID provided");

$student = $db->find("students", $id);

$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db->update("students", [
        "first_name" => $_POST['first_name'],
        "last_name"  => $_POST['last_name'],
        "email"      => $_POST['email'],
        "age"        => $_POST['age']
    ], "id = $id");

    $successMessage = "Student updated successfully!";
}

?>
 

<div class="container mt-4">
    <h2 class="mb-4">Edit Student</h2>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $successMessage ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" value="<?= $student['first_name'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" value="<?= $student['last_name'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= $student['email'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" value="<?= $student['age'] ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Update Student</button>
    </form>
</div>

<?php require_once '../footer.php'; ?>
