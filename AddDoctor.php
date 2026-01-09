<?php
session_start();
include("connected.php");

if (isset($_POST['save_doctor'])) {
    $name = $_POST['docName'];
    $spec = $_POST['specialization'];
    
    $image_name = $_FILES['docImage']['name'];
    $image_tmp  = $_FILES['docImage']['tmp_name'];
    $folder     = "uploads/" . $image_name;      

    if (move_uploaded_file($image_tmp, $folder)) {
       
        $sql = "INSERT INTO doctors (docName, specialization, docImage) VALUES ('$name', '$spec', '$folder')";
        if (mysqli_query($conn, $sql)) {
            header("Location: doctors.php");
            exit();
        }
    } else {
        echo "Failed to upload image. Make sure 'uploads' folder exists.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Add New Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php include("navbar.php"); ?>
    <div class="container mt-5">
        <div class="card mx-auto p-4 shadow-sm" style="max-width: 500px; border-radius: 20px;">
            <h3 class="text-primary text-center mb-4">Register New Doctor</h3>
            <form action="AddDoctor.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-bold">Doctor Name</label>
                    <input type="text" name="docName" class="form-control" placeholder="Dr. Sameer" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Specialization</label>
                    <input type="text" name="specialization" class="form-control" placeholder="Dentist" required>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Doctor Photo (Choose File)</label>
                    <input type="file" name="docImage" class="form-control" accept="image/*" required>
                </div>
                <button type="submit" name="save_doctor" class="btn btn-primary w-100 fw-bold">Save and Upload</button>
            </form>
        </div>
    </div>
</body>
</html>