<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Final Project</title>
    <!-- Bootstrap CSS -->
    <link href="/nti/finalproject/assets/style/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <!-- Logo -->
    <a class="navbar-brand" href="">
      <?php 
        if (isset($_SESSION['user']['username'])) {
            echo htmlspecialchars($_SESSION['user']['username']);
        } else {
            echo "guste";
        }
      ?>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <!-- Left menu -->
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <!-- Home -->
        <li class="nav-item">
          <a class="nav-link" href="http://localhost/nti/finalproject/">Home</a>
        </li>

        <?php if (!isset($_SESSION['user'])): ?>
            <!-- لو مش عامل Login -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Auth</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="/nti/finalproject/auth/login.php">Login</a></li>
                <li><a class="dropdown-item" href="/nti/finalproject/auth/register.php">Register</a></li>
              </ul>
            </li>

        <?php else: ?>
            <!-- لو عامل Login -->
            <!-- Students -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Students</a>
              <ul class="dropdown-menu">
                <?php if ($_SESSION['user']['type'] === 'admin'): ?>
                  <li><a class="dropdown-item" href="/nti/finalproject/student/add.php">Add Student</a></li>
                  <li><a class="dropdown-item" href="/nti/finalproject/student/edit.php">Edit Student</a></li>
                <?php endif; ?>
                <li><a class="dropdown-item" href="/nti/finalproject/student/show.php">Show Students</a></li>
              </ul>
            </li>

            <!-- Classrooms -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Classrooms</a>
              <ul class="dropdown-menu">
                <?php if ($_SESSION['user']['type'] === 'admin'): ?>
                  <li><a class="dropdown-item" href="/nti/finalproject/classroom/add.php">Add Classroom</a></li>
                  <li><a class="dropdown-item" href="/nti/finalproject/classroom/edit.php">Edit Classroom</a></li>
                <?php endif; ?>
                <li><a class="dropdown-item" href="/nti/finalproject/classroom/show.php">Show Classrooms</a></li>
              </ul>
            </li>

            <!-- Teachers -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Teachers</a>
              <ul class="dropdown-menu">
                <?php if ($_SESSION['user']['type'] === 'admin'): ?>
                  <li><a class="dropdown-item" href="/nti/finalproject/teacher/add.php">Add Teacher</a></li>
                  <li><a class="dropdown-item" href="/nti/finalproject/teacher/edit.php">Edit Teacher</a></li>
                <?php endif; ?>
                <li><a class="dropdown-item" href="/nti/finalproject/teacher/show.php">Show Teachers</a></li>
              </ul>
            </li>

            <!-- Materials -->
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Materials</a>
              <ul class="dropdown-menu">
                <?php if ($_SESSION['user']['type'] === 'admin'): ?>
                  <li><a class="dropdown-item" href="/nti/finalproject/material/add.php">Add Material</a></li>
                  <li><a class="dropdown-item" href="/nti/finalproject/material/edit.php">Edit Material</a></li>
                <?php endif; ?>
                <li><a class="dropdown-item" href="/nti/finalproject/material/show.php">Show Materials</a></li>
              </ul>
            </li>

            <!-- لو Admin بس -->
            <?php if ($_SESSION['user']['type'] === 'admin'): ?>
              <li class="nav-item">
                <a class="nav-link" href="/nti/finalproject/auth/show.php">Show Users</a>
              </li>
            <?php endif; ?>
        <?php endif; ?>
      </ul>

      <!--  Search + Logout -->
      <form class="d-flex me-2">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>

      <?php if (isset($_SESSION['user'])): ?>
        <a href="/nti/finalproject/auth/logout.php" class="btn btn-danger">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
