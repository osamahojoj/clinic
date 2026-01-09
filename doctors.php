<?php
session_start();
include("connected.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM doctors");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Doctors</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; }
        .table-card { border-radius: 15px; border: none; overflow: hidden; background: white; }
        .doc-img { 
            width: 50px; 
            height: 50px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 2px solid #007bff; 
        }
    </style>
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container mt-5">
        <div class="card table-card shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold">Medical Staff Directory</h4>
                <a href="AddDoctor.php" class="btn btn-primary rounded-pill px-4">+ Add New Doctor</a>
            </div>

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td>
                            <?php if(!empty($row['docImage'])): ?>
                                <img src="<?php echo $row['docImage']; ?>" class="doc-img">
                            <?php else: ?>
                                <img src="uploads/default.png" class="doc-img" alt="No Photo">
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold text-primary">Dr. <?php echo $row['docName']; ?></td>
                        <td><span class="badge bg-light text-dark border"><?php echo $row['specialization']; ?></span></td>
                        <td class="text-end">
                            <a href="EditDoctor.php?id=<?php echo $row['docID']; ?>" class="btn btn-sm btn-outline-primary rounded-pill">Edit</a>
                            <a href="doctor_delete.php?id=<?php echo $row['docID']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Delete Doctor?')">Delete</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>