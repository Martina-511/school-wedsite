<?php
session_start();
require_once '../connect.php';

$db = new Connect();

if (!isset($_SESSION['user']) || $_SESSION['user']['type'] != 'admin') {
    die("<div class='alert alert-danger text-center mt-5'>Access Denied. Admins only.</div>");
}

$users = $db->getUsers();
require_once '../navbar.php';

?>

<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>All Users</h2>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th> 
                <th>Username</th>
                <th>Email</th>
                <th>Type</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $counter = 1;
            foreach ($users as $user): ?>
            <tr>
                <td><?= $counter++ ?></td> 
                <td><?= htmlspecialchars($user['username']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= ucfirst(htmlspecialchars($user['type'])) ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<?php require_once '../footer.php'; ?>
