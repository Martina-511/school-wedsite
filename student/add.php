<?php
session_start();
require_once '../connect.php';
require_once '../navbar.php';

$db = new Connect();
$message = "";

$classrooms = $db->select("SELECT * FROM classrooms");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user']['id'];

    $db->insert("students", [
        "first_name"   => $_POST['first_name'],
        "last_name"    => $_POST['last_name'],
        "email"        => $_POST['email'],
        "age"          => $_POST['age'],
        "classroom_id" => $_POST['classroom_id'],
        "user_id"      => $user_id
    ]);

    $message = "<div class='alert alert-success'>Student Added Successfully</div>";
}
?>

<div class="container mt-4">
    <h2>Add Student</h2>
    <?= $message ?>
    <form method="POST">
        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Age</label>
            <input type="number" name="age" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Classroom</label>
            <select name="classroom_id" class="form-control" required>
                <option value="">-- Select Classroom --</option>
                <?php foreach ($classrooms as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['classname'] ?> (Floor <?= $c['floor'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="btn btn-success">Save</button>
    </form>
</div>

<?php require_once '../footer.php'; ?>
