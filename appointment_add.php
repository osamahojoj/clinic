<?php
session_start();
include("connected.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'Admin') {
    header("Location: login.php");
    exit();
}

$patients = mysqli_query($conn, "SELECT Id, name FROM users WHERE role='Patient'");

$doctors  = mysqli_query($conn, "SELECT docID, docName FROM doctors");

if (isset($_POST['add'])) {
    $uid  = $_POST['userID'];
    $did  = $_POST['docID'];
    $date = $_POST['appDate'];
    
    $sql = "INSERT INTO appointments (userID, docID, Date) VALUES ('$uid', '$did', '$date')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: appointments_list.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include("navbar.php"); ?>

    <div class="container mt-5">
        <div class="card shadow p-4 mx-auto" style="max-width: 500px;">
            <h3 class="text-center text-primary mb-4">Book New Appointment</h3>
            
            <form method="post">
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Patient</label>
                    <select name="userID" class="form-select" required>
                        <option value="">-- Choose Patient --</option>
                        <?php while($p = mysqli_fetch_assoc($patients)) { ?>
                            <option value="<?php echo $p['Id']; ?>"><?php echo $p['name']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Select Doctor</label>
                    <select name="docID" class="form-select" required>
                        <option value="">-- Choose Doctor --</option>
                        <?php while($d = mysqli_fetch_assoc($doctors)) { ?>
                            <option value="<?php echo $d['docID']; ?>"><?php echo $d['docName']; ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Appointment Date</label>
                    <input type="date" name="appDate" class="form-control" required>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" name="add" class="btn btn-primary fw-bold">Save Appointment</button>
                    <a href="appointments_list.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>