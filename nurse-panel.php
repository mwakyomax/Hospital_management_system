<?php
session_start();
if(!isset($_SESSION['nurse_id'])) {
    header("Location: index1.php");
    exit();
}
include('func.php');
$con = mysqli_connect("localhost","root","","cbe_hms_db");
$nurse_name = $_SESSION['nurse_name'];
$assigned_to = $_SESSION['assigned_to'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Nurse Dashboard - CBE HMS</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
    <a class="navbar-brand" href="#"> CBE HMS - Nurse Panel</a>
    <a href="logout.php" class="btn btn-light">Logout</a>
</nav>
<div class="container mt-4">
    <h3>Welcome, <?php echo $nurse_name; ?> </h3>
    <p><strong>Assigned to:</strong> <?php echo $assigned_to ? $assigned_to : 'Not assigned'; ?></p>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"> My Assigned Patients</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr><th>Patient Name</th><th>Contact</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            // If assigned_to stores a patient ID or name, adjust the query.
                            // Here we assume assigned_to is a patient name or ward.
                            $query = "SELECT * FROM patreg WHERE CONCAT(fname,' ',lname) LIKE '%$assigned_to%'";
                            $result = mysqli_query($con, $query);
                            if(mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>
                                        <td>{$row['fname']} {$row['lname']}</td>
                                        <td>{$row['contact']}</td>
                                        <td><a href='view_patient.php?pid={$row['pid']}' class='btn btn-sm btn-info'>View</a></td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center'>No patients assigned yet.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header"> Today's Appointments</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead><tr><th>Patient</th><th>Doctor</th><th>Time</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php
                            $today = date('Y-m-d');
                            $app_query = "SELECT * FROM appointmenttb WHERE appdate='$today'";
                            $app_result = mysqli_query($con, $app_query);
                            if(mysqli_num_rows($app_result) > 0) {
                                while($app = mysqli_fetch_assoc($app_result)) {
                                    $status = ($app['userStatus']==1 && $app['doctorStatus']==1) ? 'Active' : 'Cancelled';
                                    echo "<tr>
                                        <td>{$app['fname']} {$app['lname']}</td>
                                        <td>{$app['doctor']}</td>
                                        <td>{$app['apptime']}</td>
                                        <td>$status</td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4'>No appointments today.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>