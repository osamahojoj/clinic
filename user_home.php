<?php 
session_start(); 
include("connected.php"); 

if (!isset($_SESSION['username'])) { 
    header("Location: login.php"); 
    exit(); 
} 

$userID = $_SESSION['id']; 

$sql = "SELECT doctors.docName, appointments.Date 
        FROM appointments 
        JOIN doctors ON appointments.docID = doctors.docID 
        WHERE appointments.userID = '$userID'
        ORDER BY appointments.Date ASC";

$result = mysqli_query($conn, $sql); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Appointments Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fdfdfd; padding-top: 50px; }
        .container { max-width: 800px; }
        
        .custom-table {
            width: 100%;
            background-color: white;
            border: 1px solid #dee2e6;     
            border-collapse: collapse;
        }
        
        .custom-table th {
            background-color: #f8f9fa     
            border: 1px solid #dee2e6;      
            padding: 12px 15px;
            font-weight: bold;
            color: #333;
        }
        
        .custom-table td {
            border: 1px solid #dee2e6;        
            padding: 12px 15px;
            color: #555;
        }

        .custom-table tr:hover {
            background-color: #f1f1f1;       
        }
    </style>
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">
    <div class="mb-4">
        <h4 class="fw-bold">Welcome, <?php echo $_SESSION['username']; ?></h4>
        <p class="text-muted small">Your scheduled medical appointments are listed below:</p>
    </div>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <table class="custom-table shadow-sm">
            <thead>
                <tr>
                    <th>Doctor Name</th>
                    <th>Appointment Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td class="fw-bold text-primary">Dr. <?php echo $row['docName']; ?></td>
                    <td><?php echo $row['Date']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info text-center mt-4">
            No appointments found in your record.
        </div>
    <?php endif; ?>
</div>

</body>
</html>