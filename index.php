<?php
require_once 'navbar.php';
?>

<div class="container mt-4">

    <!--  Slider -->
    <div id="mainCarousel" class="carousel slide mb-5 shadow-lg rounded" data-bs-ride="carousel">
        <div class="carousel-inner rounded">
            <div class="carousel-item active">
                <img src="assets/images/s1.png" class="d-block w-100" alt="Classroom" height="450">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100 bg-dark bg-opacity-50">
                    <h2 class="fw-bold display-6">Join Us Today!</h2>
                    <p class="lead">Create your account and start exploring.</p>
                    <a href="http://localhost/nti/finalproject/auth/register.php" class="btn btn-primary btn-sm shadow">Register</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="assets/images/s3.jpeg" class="d-block w-100" alt="Teacher" height="450">
            </div>
            <div class="carousel-item">
                <img src="assets/images/s4.jpeg" class="d-block w-100" alt="Students" height="450">
            </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <?php if (isset($_SESSION['user']) && in_array($_SESSION['user']['type'], ['admin', 'user'])): ?>
    <!-- Cards Section -->
    <h2 class="text-center mb-4 fw-bold">About Us</h2>
    <div class="row g-4">

        <!-- Classrooms -->
        <div class="col-12 col-md-3">
            <div class="card shadow-sm border-0 h-100 text-center hover-card medium-card">
                <img src="assets/images/cc.jpeg" class="card-img-top" alt="Classrooms" height="180">
                <div class="card-body p-3">
                    <h5 class="card-title fw-bold mb-2">
                        <i class="bi bi-house-door me-1 text-primary"></i>Classrooms
                    </h5>
                    <p class="card-text">Explore all classrooms in the school.</p>
                    <a href="classroom/show.php" class="btn btn-outline-primary btn-sm">Go</a>
                </div>
            </div>
        </div>

        <!-- Teachers -->
        <div class="col-12 col-md-3">
            <div class="card shadow-sm border-0 h-100 text-center hover-card medium-card">
                <img src="assets/images/ct.jpeg" class="card-img-top" alt="Teachers" height="180">
                <div class="card-body p-3">
                    <h5 class="card-title fw-bold mb-2">
                        <i class="bi bi-person-badge me-1 text-success"></i>Teachers
                    </h5>
                    <p class="card-text">Meet and manage teachers.</p>
                    <a href="teacher/show.php" class="btn btn-outline-success btn-sm">Go</a>
                </div>
            </div>
        </div>

        <!-- Students -->
        <div class="col-12 col-md-3">
            <div class="card shadow-sm border-0 h-100 text-center hover-card medium-card">
                <img src="assets/images/cs.jpeg" class="card-img-top" alt="Students" height="180">
                <div class="card-body p-3">
                    <h5 class="card-title fw-bold mb-2">
                        <i class="bi bi-people-fill me-1 text-warning"></i>Students
                    </h5>
                    <p class="card-text">View student information easily.</p>
                    <a href="student/show.php" class="btn btn-outline-warning btn-sm">Go</a>
                </div>
            </div>
        </div>

        <!-- Materials -->
        <div class="col-12 col-md-3">
            <div class="card shadow-sm border-0 h-100 text-center hover-card medium-card">
                <img src="assets/images/cm.jpeg" class="card-img-top" alt="Materials" height="180">
                <div class="card-body p-3">
                    <h5 class="card-title fw-bold mb-2">
                        <i class="bi bi-book-half me-1 text-info"></i>Materials
                    </h5>
                    <p class="card-text">Browse study materials.</p>
                    <a href="material/show.php" class="btn btn-outline-info btn-sm">Go</a>
                </div>
            </div>
        </div>

    </div>
    <?php endif; ?>

</div>

<style>
.hover-card {
    transition: transform 0.3s, box-shadow 0.3s;
}
.hover-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.medium-card {
    max-width: 100%;
    border-radius: 12px;
}
</style>

<?php require_once 'footer.php'; ?>
