<?php
session_start();
if(!isset($_SESSION['nurse_id'])) {
    header("Location: index1.php");
    exit();
}
include('func.php');
$con = mysqli_connect("localhost","root","","cbe_hms_db");

if(!isset($_GET['pid']) || !is_numeric($_GET['pid'])) {
    echo "<script>alert('Invalid patient ID'); window.location.href='nurse-panel.php';</script>";
    exit();
}

$pid = intval($_GET['pid']);
$query = "SELECT * FROM patreg WHERE pid='$pid'";
$result = mysqli_query($con, $query);
if(mysqli_num_rows($result) == 0) {
    echo "<script>alert('Patient not found'); window.location.href='nurse-panel.php';</script>";
    exit();
}
$patient = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Patient - CBE HMS</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <style>
        .bg-primary { background: -webkit-linear-gradient(left, #3931af, #00c6ff); }
        body { padding-top: 70px; background: #f4f7fc; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <a class="navbar-brand" href="#"><i class="fa fa-user-plus"></i> CBE HMS - Nurse Panel</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="nurse-panel.php">Back to Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        <h3 class="text-center mb-4">Patient Details</h3>
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5>Patient Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Patient ID:</strong> <?php echo $patient['pid']; ?></p>
                        <p><strong>First Name:</strong> <?php echo htmlspecialchars($patient['fname']); ?></p>
                        <p><strong>Last Name:</strong> <?php echo htmlspecialchars($patient['lname']); ?></p>
                        <p><strong>Gender:</strong> <?php echo htmlspecialchars($patient['gender']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($patient['email']); ?></p>
                        <p><strong>Contact:</strong> <?php echo htmlspecialchars($patient['contact']); ?></p>
                        <p><strong>Assigned Doctor:</strong> <?php echo htmlspecialchars($patient['assigned_doctor'] ?? 'Not assigned'); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h5>Recent Appointments</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Appointment ID</th>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $appt_query = "SELECT ID, doctor, appdate, apptime, userStatus, doctorStatus FROM appointmenttb WHERE pid='$pid' ORDER BY appdate DESC LIMIT 5";
                        $appt_result = mysqli_query($con, $appt_query);
                        if(mysqli_num_rows($appt_result) > 0) {
                            while($appt = mysqli_fetch_assoc($appt_result)) {
                                $status = ($appt['userStatus']==1 && $appt['doctorStatus']==1) ? 'Active' : (($appt['userStatus']==0) ? 'Cancelled by Patient' : 'Cancelled by Doctor');
                                echo "<tr>
                                    <td>{$appt['ID']}</td>
                                    <td>{$appt['doctor']}</td>
                                    <td>{$appt['appdate']}</td>
                                    <td>{$appt['apptime']}</td>
                                    <td>$status</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>No appointments found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header bg-success text-white">
                <h5>Prescription History</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Disease</th>
                            <th>Allergy</th>
                            <th>Prescription</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $pres_query = "SELECT doctor, disease, allergy, prescription, appdate FROM prestb WHERE pid='$pid' ORDER BY appdate DESC LIMIT 5";
                        $pres_result = mysqli_query($con, $pres_query);
                        if(mysqli_num_rows($pres_result) > 0) {
                            while($pres = mysqli_fetch_assoc($pres_result)) {
                                echo "<tr>
                                    <td>{$pres['doctor']}</td>
                                    <td>{$pres['disease']}</td>
                                    <td>{$pres['allergy']}</td>
                                    <td>{$pres['prescription']}</td>
                                    <td>{$pres['appdate']}</td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>No prescriptions found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/js/bootstrap.min.js"></script>
</body>
</html>