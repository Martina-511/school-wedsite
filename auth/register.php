<?php
session_start();
session_unset();

require_once '../connect.php';
require_once '../navbar.php';
$db = new Connect();

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $type = $_POST['type'];

    if (empty($username) || empty($email) || empty($password)) {
        $message = "<div class='alert alert-danger'>All fields are required.</div>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $insert = $db->insert("users", [
            "username" => $username,
            "email" => $email,
            "password" => $hashedPassword,
            "type" => $type
        ]);
        if ($insert) {
            $message = "<div class='alert alert-success'>Registered successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger'>Error: Could not register.</div>";
        }
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4">Register</h3>
                    <?= $message ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Type</label><br>
                            <input type="radio" name="type" value="user" checked> User
                            <input type="radio" name="type" value="admin"> Admin
                        </div>
                        <button class="btn btn-success w-100">Register</button>
                    </form>
                    <p class="mt-3">Already have an account? <a href="login.php">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../footer.php';?>

