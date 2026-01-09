<?php
session_start();
include("connected.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM users WHERE role = 'Patient'";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Patients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .table-container { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-top: 30px; }
        .custom-thead { background-color: #007bff !important; color: white !important; }
    </style>
</head>
<body>
    <?php include("navbar.php"); ?>

    <div class="container">
        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-primary fw-bold">Patients Management</h3>
                <a href="user_add.php" class="btn btn-success fw-bold shadow-sm">+ Add New Patient</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead>
                        <tr class="custom-thead text-center">
                            <th>ID</th>
                            <th>Patient Name</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)) { ?>
                        <tr class="text-center">
                            <td><?php echo $row['id']; ?></td>
                            <td class="fw-bold"><?php echo $row['name']; ?></td>
                            <td><span class="badge bg-secondary"><?php echo $row['role']; ?></span></td>
                            <td>
                                <a href="user_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary mx-1">Edit</a>
                                <a href="user_delete.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger mx-1" 
                                   onclick="return confirm('Are you sure you want to delete this patient?')">Delete</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>