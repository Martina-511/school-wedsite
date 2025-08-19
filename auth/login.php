<?php
session_start();
require_once '../connect.php';

$db = new Connect();
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $user = $db->login($email, $password);
    if ($user) {
        $_SESSION['user'] = [
            'id'       => $user['id'],
            'username' => $user['username'], 
            'email'    => $user['email'],
            'type'     => $user['type']   
        ];
        
        header("Location: http://localhost/nti/finalproject/");
        exit;
    } else {
        $message = "<div class='alert alert-danger'>Invalid Email or Password</div>";
    }
}
require_once '../navbar.php';

?>


<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4">Login</h3>
                    <?= $message ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-primary w-100">Login</button>
                    </form>
                    <p class="mt-3">Don’t have an account? <a href="register.php">Register</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../footer.php'; ?>
