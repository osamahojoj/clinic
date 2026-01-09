<nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="admin_home.php">
            <span style="color: #3498db;">✚</span> ClinicCare
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'Admin'): ?>
                    <li class="nav-item"><a class="nav-link px-3" href="admin_home.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="doctors.php">Doctors</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="users_list.php">Patients</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="appointments_list.php">Appointments</a></li>
                <?php endif; ?>
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'Patient'): ?>
                    <li class="nav-item"><a class="nav-link px-3" href="user_home.php">My Visits</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center">
                <span class="badge bg-light text-dark border me-3 px-3 py-2">👤 <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</a>
            </div>
        </div>
    </div>
</nav>