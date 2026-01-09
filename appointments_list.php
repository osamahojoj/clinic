<?php session_start(); include("connected.php");
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'Admin') { header("Location: login.php"); exit(); }
$sql = "SELECT appointments.appID, users.name as patientName, doctors.docName, appointments.Date 
        FROM appointments 
        JOIN users ON appointments.userID = users.Id 
        JOIN doctors ON appointments.docID = doctors.docID";
$result = mysqli_query($conn, $sql); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Appointments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { background: #f0f4f8; } .card { border-radius: 25px; border: none; } </style>
</head>
<body>
<?php include("navbar.php"); ?>
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Clinic Schedule</h4>
            <a href="appointment_add.php" class="btn btn-success rounded-pill px-4">New Booking</a>
        </div>
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th></tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr class="border-bottom">
                    <td><?php echo $row['appID']; ?></td>
                    <td class="fw-bold"><?php echo $row['patientName']; ?></td>
                    <td class="text-primary fw-medium">Dr. <?php echo $row['docName']; ?></td>
                    <td><span class="badge bg-light text-dark p-2 border">📅 <?php echo $row['Date']; ?></span></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>