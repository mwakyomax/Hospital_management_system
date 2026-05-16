<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "cbe_hms_db");
include('newfunc.php');

// ------------------- DOCTOR MANAGEMENT -------------------
if (isset($_POST['add_doctor'])) {
    $doctor = mysqli_real_escape_string($con, $_POST['doctor']);
    $dpassword = mysqli_real_escape_string($con, $_POST['dpassword']);
    $demail = mysqli_real_escape_string($con, $_POST['demail']);
    $spec = mysqli_real_escape_string($con, $_POST['special']);
    $docFees = mysqli_real_escape_string($con, $_POST['docFees']);
    
    $query = "INSERT INTO doctb (username, password, email, spec, docFees) VALUES ('$doctor','$dpassword','$demail','$spec','$docFees')";
    if (mysqli_query($con, $query)) {
        echo "<script>alert('Doctor added successfully!');</script>";
    } else {
        echo "<script>alert('Error adding doctor: " . addslashes(mysqli_error($con)) . "');</script>";
    }
}
if (isset($_POST['delete_doctor'])) {
    $demail = mysqli_real_escape_string($con, $_POST['demail']);
    $query = "DELETE FROM doctb WHERE email='$demail'";
    if (mysqli_query($con, $query)) {
        echo "<script>alert('Doctor removed successfully!');</script>";
    } else {
        echo "<script>alert('Error removing doctor: " . addslashes(mysqli_error($con)) . "');</script>";
    }
}

// ------------------- PATIENT MANAGEMENT -------------------
if (isset($_POST['add_patient'])) {
    $fname = mysqli_real_escape_string($con, $_POST['fname']);
    $lname = mysqli_real_escape_string($con, $_POST['lname']);
    $gender = mysqli_real_escape_string($con, $_POST['gender']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $assigned_doctor = mysqli_real_escape_string($con, $_POST['assigned_doctor']);
    if ($assigned_doctor === '') {
        $assigned_doctor = 'Not assigned';
    }
    mysqli_query($con, "INSERT INTO patreg (fname, lname, gender, email, contact, password, assigned_doctor) VALUES ('$fname','$lname','$gender','$email','$contact','$password','$assigned_doctor')");
    echo "<script>alert('Patient added successfully!');</script>";
}
if (isset($_POST['delete_patient'])) {
    $pid = mysqli_real_escape_string($con, $_POST['pid']);
    mysqli_query($con, "DELETE FROM patreg WHERE pid='$pid'");
    echo "<script>alert('Patient deleted!');</script>";
}

if (isset($_POST['create_bill'])) {
    $patient_id = mysqli_real_escape_string($con, $_POST['patient_id']);
    $doctor = mysqli_real_escape_string($con, $_POST['doctor']);
    $amount = mysqli_real_escape_string($con, $_POST['amount']);
    $payment_status = mysqli_real_escape_string($con, $_POST['payment_status']);
    $note = mysqli_real_escape_string($con, $_POST['note']);
    $patient = mysqli_fetch_assoc(mysqli_query($con, "SELECT fname, lname, email, contact FROM patreg WHERE pid='$patient_id'"));
    if ($patient) {
        mysqli_query($con, "INSERT INTO billing (patient_id, fname, lname, email, contact, doctor, amount, payment_status, note, created_at) VALUES ('$patient_id', '{$patient['fname']}', '{$patient['lname']}', '{$patient['email']}', '{$patient['contact']}', '$doctor', '$amount', '$payment_status', '$note', NOW())");
        echo "<script>alert('Billing record created successfully!');</script>";
    } else {
        echo "<script>alert('Selected patient not found. Please try again.');</script>";
    }
}

if (isset($_POST['update_bill_status'])) {
    $bill_id = mysqli_real_escape_string($con, $_POST['bill_id']);
    $payment_status = mysqli_real_escape_string($con, $_POST['payment_status']);
    mysqli_query($con, "UPDATE billing SET payment_status='$payment_status' WHERE id='$bill_id'");
    echo "<script>alert('Billing status updated successfully!');</script>";
}

// ------------------- NURSE MANAGEMENT -------------------
// Register nurse
if (isset($_POST['register_nurse'])) {
    $nurse_name = $_POST['nurse_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $contact = $_POST['contact'];
    mysqli_query($con, "INSERT INTO nurses (nurse_name, email, password, contact, assigned_to) VALUES ('$nurse_name', '$email', '$password', '$contact', 'Not assigned')");
    echo "<script>alert('Nurse registered successfully.');</script>";
}
// Delete nurse
if (isset($_POST['delete_nurse'])) {
    $nurse_id = $_POST['nurse_id'];
    mysqli_query($con, "DELETE FROM nurses WHERE id='$nurse_id'");
    echo "<script>alert('Nurse deleted.');</script>";
}
// Assign nurse to ward/patient with day & time
if (isset($_POST['assign_nurse'])) {
    $nurse_id = $_POST['nurse_id'];
    $day = $_POST['day'];
    $time = $_POST['time'];
    $target = mysqli_real_escape_string($con, $_POST['target']);
    $assigned_text = "Assigned to: $target | Day: $day | Time: $time";
    mysqli_query($con, "UPDATE nurses SET assigned_to='$assigned_text' WHERE id='$nurse_id'");
    echo "<script>alert('Nurse assigned successfully.');</script>";
}

// ------------------- BILLING (update payment & record patient details) -------------------
if (isset($_POST['update_payment'])) {
    $app_id = $_POST['app_id'];
    $status = $_POST['payment_status'];
    $fname = mysqli_real_escape_string($con, $_POST['fname']);
    $lname = mysqli_real_escape_string($con, $_POST['lname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    mysqli_query($con, "UPDATE appointmenttb SET payment_status='$status', fname='$fname', lname='$lname', email='$email', contact='$contact' WHERE ID='$app_id'");
    echo "<script>alert('Billing details updated successfully!');</script>";
}

// ------------------- LABORATORY -------------------
if (isset($_POST['add_lab_test'])) {
    $pid = mysqli_real_escape_string($con, $_POST['pid']);
    $test_name = mysqli_real_escape_string($con, $_POST['test_name']);
    $test_result = mysqli_real_escape_string($con, $_POST['test_result']);
    $test_date = date('Y-m-d');
    mysqli_query($con, "INSERT INTO lab_tests (pid, test_name, test_result, test_date) VALUES ('$pid', '$test_name', '$test_result', '$test_date')");
    echo "<script>alert('Lab test added.');</script>";
}

// ------------------- PHARMACY -------------------
if (isset($_POST['add_medicine'])) {
    $med_name = mysqli_real_escape_string($con, $_POST['med_name']);
    $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
    mysqli_query($con, "INSERT INTO pharmacy (med_name, quantity, price) VALUES ('$med_name', '$quantity', '$price')");
    echo "<script>alert('Medicine added.');</script>";
}
if (isset($_POST['update_medicine'])) {
    $med_id = mysqli_real_escape_string($con, $_POST['med_id']);
    $quantity = mysqli_real_escape_string($con, $_POST['quantity']);
    $price = mysqli_real_escape_string($con, $_POST['price']);
    mysqli_query($con, "UPDATE pharmacy SET quantity='$quantity', price='$price' WHERE id='$med_id'");
    echo "<script>alert('Medicine inventory updated.');</script>";
}
if (isset($_POST['delete_medicine'])) {
    $med_id = mysqli_real_escape_string($con, $_POST['med_id']);
    mysqli_query($con, "DELETE FROM pharmacy WHERE id='$med_id'");
    echo "<script>alert('Medicine removed from inventory.');</script>";
}

// ------------------- AUTO-CREATE MISSING TABLES -------------------
$create = "
CREATE TABLE IF NOT EXISTS lab_tests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pid INT NOT NULL,
    test_name VARCHAR(100) NOT NULL,
    test_result TEXT,
    test_date DATE
);
CREATE TABLE IF NOT EXISTS pharmacy (
    id INT AUTO_INCREMENT PRIMARY KEY,
    med_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2)
);
CREATE TABLE IF NOT EXISTS nurses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nurse_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    contact VARCHAR(20),
    assigned_to TEXT
);
CREATE TABLE IF NOT EXISTS billing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    fname VARCHAR(50) NOT NULL,
    lname VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    contact VARCHAR(20) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    note TEXT,
    created_at DATETIME NOT NULL
);
";
mysqli_multi_query($con, $create);
while(mysqli_next_result($con)) {;}
$columnCheck = mysqli_query($con, "SHOW COLUMNS FROM appointmenttb LIKE 'payment_status'");
if (mysqli_num_rows($columnCheck) == 0) {
    mysqli_query($con, "ALTER TABLE appointmenttb ADD payment_status VARCHAR(20) DEFAULT 'Pending'");
}
$assignedDoctorCheck = mysqli_query($con, "SHOW COLUMNS FROM patreg LIKE 'assigned_doctor'");
if (mysqli_num_rows($assignedDoctorCheck) == 0) {
    mysqli_query($con, "ALTER TABLE patreg ADD assigned_doctor VARCHAR(100) DEFAULT 'Not assigned'");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Dashboard - CBE HMS</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <style>
        /* 0.2cm gap between sidebar and main content */
        .row.custom-gap {
            margin-left: 0;
            margin-right: 0;
        }
        .row.custom-gap > [class*="col-"] {
            padding-left: 0;
            padding-right: 0;
        }
        .row.custom-gap > .col-md-3 {
            padding-right: 0.2cm;
        }
        .bg-primary {
            background: -webkit-linear-gradient(left, #3931af, #00c6ff);
        }
        .list-group-item.active {
            background-color: #342ac1;
            border-color: #007bff;
        }
        .btn-primary {
            background-color: #3c50c1;
            border-color: #3c50c1;
        }
        body {
            padding-top: 70px;
            background: #f4f7fc;
        }
        .tab-pane, .sub-tab-pane {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-top: 0;
        }
        .nav-tabs .nav-link.active {
            background-color: #3c50c1;
            color: white;
            border-color: #3c50c1;
        }
        .nav-tabs .nav-link {
            color: #3c50c1;
        }
    </style>
</head>
<body>
    <!-- Fixed Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
        <a class="navbar-brand" href="#"><i class="fa fa-user-plus"></i> CBE HMS - Admin</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid">
        <h3 class="text-center mb-4">WELCOME ADMINISTRATOR</h3>
        <div class="row custom-gap">
            <!-- SIDEBAR -->
            <div class="col-md-3">
                <div class="list-group" id="list-tab" role="tablist">
                    <a class="list-group-item list-group-item-action active" data-toggle="list" href="#dashboard">Dashboard</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#doctor">Doctor</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#patient">Patient</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#appointment">Appointment Details</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#prescription">Prescription List</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#billing">Billing</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#laboratory">Laboratory</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#pharmacy">Pharmacy</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#report">Report</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#nurse">Nurse</a>
                    <a class="list-group-item list-group-item-action" data-toggle="list" href="#queries">Queries</a>
                </div>
            </div>

            <!-- MAIN CONTENT -->
            <div class="col-md-9">
                <div class="tab-content">
                    <!-- Dashboard (unchanged) -->
                    <div class="tab-pane fade show active" id="dashboard">
                        <div class="row">
                            <div class="col-sm-4 mb-3"><div class="card text-center p-3"><i class="fa fa-users fa-2x text-primary"></i><h5>Patients</h5><h4><?php echo mysqli_num_rows(mysqli_query($con,"SELECT * FROM patreg")); ?></h4></div></div>
                            <div class="col-sm-4 mb-3"><div class="card text-center p-3"><i class="fa fa-user-md fa-2x text-primary"></i><h5>Doctors</h5><h4><?php echo mysqli_num_rows(mysqli_query($con,"SELECT * FROM doctb")); ?></h4></div></div>
                            <div class="col-sm-4 mb-3"><div class="card text-center p-3"><i class="fa fa-calendar fa-2x text-primary"></i><h5>Appointments</h5><h4><?php echo mysqli_num_rows(mysqli_query($con,"SELECT * FROM appointmenttb")); ?></h4></div></div>
                            <div class="col-sm-4 mb-3"><div class="card text-center p-3"><i class="fa fa-money fa-2x text-primary"></i><h5>Revenue (TZS)</h5><h4><?php $rev = mysqli_fetch_assoc(mysqli_query($con,"SELECT SUM(docFees) AS total FROM appointmenttb WHERE payment_status='Paid'")); echo number_format($rev['total'] ?? 0); ?></h4></div></div>
                        </div>
                    </div>

                    <!-- Doctor (List, Add, Delete) – unchanged -->
                    <div class="tab-pane fade" id="doctor">
                        <ul class="nav nav-tabs" id="doctorSubTab" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#doctorList">Doctor List</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#addDoctor">Add Doctor</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#deleteDoctor">Delete Doctor</a></li>
                        </ul>
                        <div class="tab-content mt-3">
                            <div class="tab-pane sub-tab-pane active" id="doctorList">
                                <div class="row mb-3"><div class="col-md-6"><input type="text" id="docSearch" class="form-control" placeholder="Search doctor by email"></div></div>
                                <table class="table table-hover" id="docTable"><thead><tr><th>Name</th><th>Specialization</th><th>Email</th><th>Fees (TZS)</th></tr></thead><tbody><?php $res=mysqli_query($con,"SELECT * FROM doctb"); while($row=mysqli_fetch_assoc($res)){ echo "<tr><td>{$row['username']}</td><td>{$row['spec']}</td><td>{$row['email']}</td><td>{$row['docFees']}</td></tr>"; } ?></tbody></table>
                            </div>
                            <div class="tab-pane sub-tab-pane" id="addDoctor">
                                <form method="post">
                                    <div class="form-row">
                                        <div class="form-group col-md-6"><label>Doctor Name</label><input type="text" name="doctor" class="form-control" required></div>
                                        <div class="form-group col-md-6"><label>Password</label><input type="password" name="dpassword" class="form-control" required></div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6"><label>Specialization</label><input type="text" name="special" class="form-control" placeholder="e.g., Cardiology" required></div>
                                        <div class="form-group col-md-6"><label>Email</label><input type="email" name="demail" class="form-control" required></div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6"><label>Consultancy Fees (TZS)</label><input type="text" name="docFees" class="form-control" required></div>
                                    </div>
                                    <button type="submit" name="add_doctor" class="btn btn-primary">Add Doctor</button>
                                </form>
                            </div>
                            <div class="tab-pane sub-tab-pane" id="deleteDoctor">
                                <form method="post">
                                    <div class="form-row">
                                        <div class="form-group col-md-6"><label>Doctor Email</label><input type="email" name="demail" class="form-control" required></div>
                                    </div>
                                    <button type="submit" name="delete_doctor" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete Doctor</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Patient (List, Add, Delete) -->
                    <div class="tab-pane fade" id="patient">
                        <ul class="nav nav-tabs" id="patientSubTab" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#patientList">Patient List</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#addPatient">Add Patient</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#deletePatient">Delete Patient</a></li>
                        </ul>
                        <div class="tab-content mt-3">
                            <div class="tab-pane sub-tab-pane active" id="patientList">
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead class="thead-light"><tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Contact</th><th>Assigned Doctor</th></tr></thead>
                                        <tbody><?php $res=mysqli_query($con,"SELECT * FROM patreg ORDER BY pid DESC"); while($row=mysqli_fetch_assoc($res)){ echo "<tr><td>{$row['pid']}</td><td>{$row['fname']}</td><td>{$row['lname']}</td><td>{$row['email']}</td><td>{$row['contact']}</td><td>".($row['assigned_doctor'] ? $row['assigned_doctor'] : 'Not assigned')."</td></tr>"; } ?></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane sub-tab-pane" id="addPatient">
                                <form method="post">
                                    <div class="form-row">
                                        <div class="form-group col-md-6"><label>First Name</label><input type="text" name="fname" class="form-control" required></div>
                                        <div class="form-group col-md-6"><label>Last Name</label><input type="text" name="lname" class="form-control" required></div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6"><label>Gender</label><select name="gender" class="form-control" required><option value="">Select Gender</option><option value="Male">Male</option><option value="Female">Female</option><option value="Other">Other</option></select></div>
                                        <div class="form-group col-md-6"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6"><label>Contact</label><input type="text" name="contact" class="form-control" required></div>
                                        <div class="form-group col-md-6"><label>Password</label><input type="password" name="password" class="form-control" required></div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6"><label>Assign Doctor</label>
                                            <select name="assigned_doctor" class="form-control">
                                                <option value="">Not assigned</option>
                                                <?php $doctors = mysqli_query($con, "SELECT username, email FROM doctb ORDER BY username"); while ($doc = mysqli_fetch_assoc($doctors)) { echo "<option value='" . htmlspecialchars($doc['username'], ENT_QUOTES) . "'>" . htmlspecialchars($doc['username'], ENT_QUOTES) . " (" . htmlspecialchars($doc['email'], ENT_QUOTES) . ")</option>"; } ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-6"></div>
                                    </div>
                                    <button type="submit" name="add_patient" class="btn btn-primary">Add Patient</button>
                                </form>
                            </div>
                            <div class="tab-pane sub-tab-pane" id="deletePatient">
                                <form method="post">
                                    <div class="form-row">
                                        <div class="form-group col-md-8"><label>Patient ID</label><input type="number" name="pid" class="form-control" required></div>
                                        <div class="form-group col-md-4 d-flex align-items-end"><button type="submit" name="delete_patient" class="btn btn-danger btn-block">Delete Patient</button></div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Appointment Details (unchanged) -->
                    <div class="tab-pane fade" id="appointment">
                        <table class="table"><thead><tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr></thead><tbody><?php $res=mysqli_query($con,"SELECT * FROM appointmenttb"); while($row=mysqli_fetch_assoc($res)){ $status = ($row['userStatus']==1 && $row['doctorStatus']==1)?'Active':(($row['userStatus']==0)?'Cancelled by Patient':'Cancelled by Doctor'); echo "<tr><td>{$row['ID']}</td><td>{$row['fname']} {$row['lname']}</td><td>{$row['doctor']}</td><td>{$row['appdate']}</td><td>{$row['apptime']}</td><td>$status</td></tr>"; } ?></tbody></table>
                    </div>

                    <!-- Prescription List (unchanged) -->
                    <div class="tab-pane fade" id="prescription">
                        <table class="table"><thead><tr><th>Doctor</th><th>Patient</th><th>Disease</th><th>Prescription</th></tr></thead><tbody><?php $res=mysqli_query($con,"SELECT * FROM prestb"); while($row=mysqli_fetch_assoc($res)){ echo "<tr><td>{$row['doctor']}</td><td>{$row['fname']} {$row['lname']}</td><td>{$row['disease']}</td><td>{$row['prescription']}</td></tr>"; } ?></tbody></table>
                    </div>

                    <!-- Billing -->
                    <div class="tab-pane fade" id="billing">
                        <h4>Patient Invoices & Payment Status</h4>
                        <div class="sub-tab-pane mb-4 p-3">
                            <h5>Create New Bill</h5>
                            <form method="post" class="form-inline">
                                <div class="form-group mr-2 mb-2">
                                    <label class="mr-2">Patient</label>
                                    <select name="patient_id" class="form-control" required style="min-width:180px;">
                                        <option value="">Select Patient</option>
                                        <?php $patients = mysqli_query($con, "SELECT pid, fname, lname FROM patreg ORDER BY fname, lname"); while ($patient = mysqli_fetch_assoc($patients)) { echo "<option value='{$patient['pid']}'>" . htmlspecialchars($patient['fname'] . ' ' . $patient['lname'], ENT_QUOTES) . "</option>"; } ?>
                                    </select>
                                </div>
                                <div class="form-group mr-2 mb-2">
                                    <label class="mr-2">Doctor</label>
                                    <select name="doctor" class="form-control" required style="min-width:180px;">
                                        <option value="">Select Doctor</option>
                                        <?php $doctors = mysqli_query($con, "SELECT username FROM doctb ORDER BY username"); while ($doc = mysqli_fetch_assoc($doctors)) { echo "<option value='" . htmlspecialchars($doc['username'], ENT_QUOTES) . "'>" . htmlspecialchars($doc['username'], ENT_QUOTES) . "</option>"; } ?>
                                    </select>
                                </div>
                                <div class="form-group mr-2 mb-2">
                                    <label class="mr-2">Amount</label>
                                    <input type="number" step="0.01" name="amount" class="form-control" required style="width:130px;">
                                </div>
                                <div class="form-group mr-2 mb-2">
                                    <label class="mr-2">Status</label>
                                    <select name="payment_status" class="form-control" style="width:130px;">
                                        <option value="Pending">Pending</option>
                                        <option value="Paid">Paid</option>
                                    </select>
                                </div>
                                <div class="form-group mr-2 mb-2" style="min-width:220px;">
                                    <label class="mr-2">Notes</label>
                                    <input type="text" name="note" class="form-control" placeholder="Bill description">
                                </div>
                                <button type="submit" name="create_bill" class="btn btn-success mb-2">Create Bill</button>
                            </form>
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered"><thead><tr><th>Appt ID</th><th>Patient</th><th>Email</th><th>Contact</th><th>Doctor</th><th>Amount (TZS)</th><th>Payment Status</th><th>Action</th></tr></thead><tbody><?php $bill_q = mysqli_query($con, "SELECT ID, fname, lname, email, contact, doctor, docFees, payment_status FROM appointmenttb"); while($b = mysqli_fetch_assoc($bill_q)){ $status = $b['payment_status'] ?? 'Pending'; echo "<tr><td>{$b['ID']}</td><td>{$b['fname']} {$b['lname']}</td><td>{$b['email']}</td><td>{$b['contact']}</td><td>{$b['doctor']}</td><td>{$b['docFees']}</td><td>$status</td><td><form method='post' class='form-inline'><input type='hidden' name='app_id' value='{$b['ID']}'><input type='text' name='fname' value='{$b['fname']}' class='form-control form-control-sm mr-1' style='width:100px' required><input type='text' name='lname' value='{$b['lname']}' class='form-control form-control-sm mr-1' style='width:100px' required><input type='email' name='email' value='{$b['email']}' class='form-control form-control-sm mr-1' style='width:160px' required><input type='text' name='contact' value='{$b['contact']}' class='form-control form-control-sm mr-1' style='width:120px' required><select name='payment_status' class='form-control form-control-sm mr-1'><option value='Paid' ".($status=='Paid'?'selected':'').">Paid</option><option value='Pending' ".($status=='Pending'?'selected':'').">Pending</option></select><button type='submit' name='update_payment' class='btn btn-sm btn-primary'>Save</button></form></td></tr>"; } ?></tbody></table>
                        </div>

                        <div class="table-responsive">
                            <h5>Saved Billing Records</h5>
                            <table class="table table-bordered"><thead><tr><th>Bill ID</th><th>Patient</th><th>Doctor</th><th>Amount</th><th>Status</th><th>Created</th><th>Note</th><th>Action</th></tr></thead><tbody><?php $saved_bills = mysqli_query($con, "SELECT * FROM billing ORDER BY created_at DESC"); if (mysqli_num_rows($saved_bills) > 0) { while($bill = mysqli_fetch_assoc($saved_bills)) { echo "<tr><td>{$bill['id']}</td><td>{$bill['fname']} {$bill['lname']}</td><td>{$bill['doctor']}</td><td>{$bill['amount']}</td><td>{$bill['payment_status']}</td><td>{$bill['created_at']}</td><td>{$bill['note']}</td><td><form method='post' class='form-inline'><input type='hidden' name='bill_id' value='{$bill['id']}'><select name='payment_status' class='form-control form-control-sm mr-1'><option value='Pending' ".($bill['payment_status']=='Pending'?'selected':'').">Pending</option><option value='Paid' ".($bill['payment_status']=='Paid'?'selected':'').">Paid</option></select><button type='submit' name='update_bill_status' class='btn btn-sm btn-primary'>Save</button></form></td></tr>"; } } else { echo "<tr><td colspan='8' class='text-center'>No billing records created yet.</td></tr>"; } ?></tbody></table>
                        </div>
                    </div>

                    <!-- Laboratory -->
                    <div class="tab-pane fade" id="laboratory">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="sub-tab-pane">
                                    <h5>Add Lab Test</h5>
                                    <form method="post">
                                        <div class="form-group">
                                            <label>Patient ID</label>
                                            <input type="number" name="pid" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Test Name</label>
                                            <input type="text" name="test_name" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Test Result</label>
                                            <textarea name="test_result" class="form-control" rows="3"></textarea>
                                        </div>
                                        <button type="submit" name="add_lab_test" class="btn btn-primary">Save Lab Test</button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="sub-tab-pane">
                                    <h5>Lab Test History</h5>
                                    <table class="table table-bordered">
                                        <thead><tr><th>ID</th><th>Patient ID</th><th>Patient Name</th><th>Test</th><th>Result</th><th>Date</th></tr></thead>
                                        <tbody><?php $lab_q = mysqli_query($con, "SELECT l.*, a.fname, a.lname FROM lab_tests l LEFT JOIN appointmenttb a ON l.pid=a.pid ORDER BY l.test_date DESC"); if(mysqli_num_rows($lab_q) > 0) { while($row=mysqli_fetch_assoc($lab_q)){ echo "<tr><td>{$row['id']}</td><td>{$row['pid']}</td><td>".($row['fname'] ? "{$row['fname']} {$row['lname']}" : 'Unknown')."</td><td>{$row['test_name']}</td><td>{$row['test_result']}</td><td>{$row['test_date']}</td></tr>"; } } else { echo "<tr><td colspan='6' class='text-center'>No lab tests recorded.</td></tr>"; } ?></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pharmacy -->
                    <div class="tab-pane fade" id="pharmacy">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="sub-tab-pane">
                                    <h5>Add Medicine</h5>
                                    <form method="post">
                                        <div class="form-group">
                                            <label>Medicine Name</label>
                                            <input type="text" name="med_name" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Quantity</label>
                                            <input type="number" name="quantity" class="form-control" min="1" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Price (TZS)</label>
                                            <input type="number" step="0.01" name="price" class="form-control" required>
                                        </div>
                                        <button type="submit" name="add_medicine" class="btn btn-primary">Add Medicine</button>
                                    </form>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="sub-tab-pane">
                                    <h5>Pharmacy Inventory</h5>
                                    <table class="table table-bordered">
                                        <thead><tr><th>ID</th><th>Name</th><th>Quantity</th><th>Price</th><th>Actions</th></tr></thead>
                                        <tbody><?php $ph_q = mysqli_query($con, "SELECT * FROM pharmacy ORDER BY id DESC"); if(mysqli_num_rows($ph_q) > 0) { while($row=mysqli_fetch_assoc($ph_q)){ echo "<tr><td>{$row['id']}</td><td>{$row['med_name']}</td><td>{$row['quantity']}</td><td>{$row['price']}</td><td><form method='post' class='d-inline'><input type='hidden' name='med_id' value='{$row['id']}'><button type='submit' name='delete_medicine' class='btn btn-sm btn-danger'>Delete</button></form></td></tr>"; } } else { echo "<tr><td colspan='5' class='text-center'>No medicines added yet.</td></tr>"; } ?></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Report -->
                    <div class="tab-pane fade" id="report">
                        <div class="row">
                            <div class="col-md-4 mb-3"><div class="card p-3"><h6>Total Patients</h6><h3><?php $tot = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM patreg")); echo $tot['total']; ?></h3></div></div>
                            <div class="col-md-4 mb-3"><div class="card p-3"><h6>Total Doctors</h6><h3><?php $tot = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM doctb")); echo $tot['total']; ?></h3></div></div>
                            <div class="col-md-4 mb-3"><div class="card p-3"><h6>Total Appointments</h6><h3><?php $tot = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM appointmenttb")); echo $tot['total']; ?></h3></div></div>
                            <div class="col-md-4 mb-3"><div class="card p-3"><h6>Total Lab Tests</h6><h3><?php $tot = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM lab_tests")); echo $tot['total']; ?></h3></div></div>
                            <div class="col-md-4 mb-3"><div class="card p-3"><h6>Total Medicines</h6><h3><?php $tot = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS total FROM pharmacy")); echo $tot['total']; ?></h3></div></div>
                            <div class="col-md-4 mb-3"><div class="card p-3"><h6>Revenue (Paid)</h6><h3><?php $rev = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(docFees) AS total FROM appointmenttb WHERE payment_status='Paid'")); echo number_format($rev['total'] ?? 0); ?></h3></div></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="sub-tab-pane mt-3">
                                    <h5>Recent Lab Tests</h5>
                                    <table class="table table-sm table-bordered">
                                        <thead><tr><th>ID</th><th>Patient</th><th>Test</th><th>Date</th></tr></thead>
                                        <tbody><?php $recent_lab = mysqli_query($con, "SELECT l.id, l.test_name, l.test_date, a.fname, a.lname FROM lab_tests l LEFT JOIN appointmenttb a ON l.pid=a.pid ORDER BY l.test_date DESC LIMIT 5"); if(mysqli_num_rows($recent_lab) > 0){ while($row=mysqli_fetch_assoc($recent_lab)){ echo "<tr><td>{$row['id']}</td><td>".($row['fname'] ? "{$row['fname']} {$row['lname']}" : 'Unknown')."</td><td>{$row['test_name']}</td><td>{$row['test_date']}</td></tr>"; }} else { echo "<tr><td colspan='4' class='text-center'>No lab tests found.</td></tr>"; } ?></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="sub-tab-pane mt-3">
                                    <h5>Pharmacy Stock</h5>
                                    <table class="table table-sm table-bordered">
                                        <thead><tr><th>ID</th><th>Medicine</th><th>Qty</th><th>Price</th></tr></thead>
                                        <tbody><?php $stock_q = mysqli_query($con, "SELECT * FROM pharmacy ORDER BY id DESC LIMIT 5"); if(mysqli_num_rows($stock_q) > 0){ while($row=mysqli_fetch_assoc($stock_q)){ echo "<tr><td>{$row['id']}</td><td>{$row['med_name']}</td><td>{$row['quantity']}</td><td>{$row['price']}</td></tr>"; }} else { echo "<tr><td colspan='4' class='text-center'>No pharmacy stock yet.</td></tr>"; } ?></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========== NURSE SECTION (UPDATED) ========== -->
                    <div class="tab-pane fade" id="nurse">
                        <ul class="nav nav-tabs" id="nurseSubTab" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#nurseList">Nurse List</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#registerNurse">Register Nurse</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#deleteNurse">Delete Nurse</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#assignNurse">Assign Nurse to Ward/Patient</a></li>
                        </ul>
                        <div class="tab-content mt-3">
                            <!-- Nurse List -->
                            <div class="tab-pane sub-tab-pane active" id="nurseList">
                                <table class="table table-bordered">
                                    <thead><tr><th>ID</th><th>Nurse Name</th><th>Email</th><th>Phone</th><th>Assigned To (Day/Time/Ward)</th></tr></thead>
                                    <tbody>
                                        <?php
                                        $nurse_list = mysqli_query($con, "SELECT * FROM nurses ORDER BY id DESC");
                                        if(mysqli_num_rows($nurse_list) > 0) {
                                            while($n = mysqli_fetch_assoc($nurse_list)) {
                                                echo "<tr>
                                                    <td>{$n['id']}</td>
                                                    <td>{$n['nurse_name']}</td>
                                                    <td>{$n['email']}</td>
                                                    <td>{$n['contact']}</td>
                                                    <td>{$n['assigned_to']}</td>
                                                </tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='5' class='text-center'>No nurses registered.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Register Nurse (Name, Email, Phone, Password) -->
                            <div class="tab-pane sub-tab-pane" id="registerNurse">
                                <form method="post">
                                    <div class="row">
                                        <div class="col-md-4"><label>Nurse Name *</label></div>
                                        <div class="col-md-8"><input type="text" name="nurse_name" class="form-control" required></div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-4"><label>Email *</label></div>
                                        <div class="col-md-8"><input type="email" name="email" class="form-control" required></div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-4"><label>Phone Number *</label></div>
                                        <div class="col-md-8"><input type="text" name="contact" class="form-control" required></div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-4"><label>Password *</label></div>
                                        <div class="col-md-8"><input type="password" name="password" class="form-control" required></div>
                                    </div>
                                    <button type="submit" name="register_nurse" class="btn btn-primary mt-3">Register Nurse</button>
                                </form>
                            </div>
                            <!-- Delete Nurse -->
                            <div class="tab-pane sub-tab-pane" id="deleteNurse">
                                <form method="post">
                                    <div class="row">
                                        <div class="col-md-4"><label>Nurse ID</label></div>
                                        <div class="col-md-8"><input type="number" name="nurse_id" class="form-control" required></div>
                                    </div>
                                    <button type="submit" name="delete_nurse" class="btn btn-danger mt-3" onclick="return confirm('Delete this nurse?')">Delete Nurse</button>
                                </form>
                            </div>
                            <!-- Assign Nurse to Ward/Patient with Day & Time dropdown -->
                            <div class="tab-pane sub-tab-pane" id="assignNurse">
                                <form method="post">
                                    <div class="row">
                                        <div class="col-md-4"><label>Select Nurse</label></div>
                                        <div class="col-md-8">
                                            <select name="nurse_id" class="form-control" required>
                                                <option value="">-- Choose Nurse --</option>
                                                <?php
                                                $nurses_opt = mysqli_query($con, "SELECT id, nurse_name FROM nurses");
                                                while($opt = mysqli_fetch_assoc($nurses_opt)) {
                                                    echo "<option value='{$opt['id']}'>{$opt['nurse_name']} (ID: {$opt['id']})</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-4"><label>Day (Availability)</label></div>
                                        <div class="col-md-8">
                                            <select name="day" class="form-control" required>
                                                <option value="Monday">Monday</option>
                                                <option value="Tuesday">Tuesday</option>
                                                <option value="Wednesday">Wednesday</option>
                                                <option value="Thursday">Thursday</option>
                                                <option value="Friday">Friday</option>
                                                <option value="Saturday">Saturday</option>
                                                <option value="Sunday">Sunday</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-4"><label>Time</label></div>
                                        <div class="col-md-8">
                                            <select name="time" class="form-control" required>
                                                <option value="Morning (8am-12pm)">Morning (8am-12pm)</option>
                                                <option value="Afternoon (12pm-4pm)">Afternoon (12pm-4pm)</option>
                                                <option value="Evening (4pm-8pm)">Evening (4pm-8pm)</option>
                                                <option value="Night (8pm-8am)">Night (8pm-8am)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-4"><label>Assign to (Ward/Patient)</label></div>
                                        <div class="col-md-8"><input type="text" name="target" class="form-control" placeholder="e.g., Ward A, Patient ID 10" required></div>
                                    </div>
                                    <button type="submit" name="assign_nurse" class="btn btn-success mt-3">Assign Nurse</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Queries (unchanged) -->
                    <div class="tab-pane fade" id="queries">
                        <table class="table"><thead><tr><th>Name</th><th>Email</th><th>Message</th></tr></thead><tbody><?php $res=mysqli_query($con,"SELECT * FROM contact"); while($row=mysqli_fetch_assoc($res)){ echo "<tr><td>{$row['name']}</td><td>{$row['email']}</td><td>{$row['message']}</td></tr>"; } ?></tbody></table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Doctor search filter
        $("#docSearch").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#docTable tbody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
        <?php
        // Chart data (same as before)
        $doc_names = []; $doc_app = [];
        $app_q = mysqli_query($con, "SELECT doctor, COUNT(*) as cnt FROM appointmenttb GROUP BY doctor");
        while($d = mysqli_fetch_assoc($app_q)){ $doc_names[] = $d['doctor']; $doc_app[] = $d['cnt']; }
        $months = []; $revenues = [];
        $rev_q = mysqli_query($con, "SELECT DATE_FORMAT(appdate, '%Y-%m') as mon, SUM(docFees) as total FROM appointmenttb WHERE payment_status='Paid' GROUP BY mon ORDER BY mon DESC LIMIT 6");
        $rev_data = array_reverse(mysqli_fetch_all($rev_q, MYSQLI_ASSOC));
        foreach($rev_data as $r){ $months[] = $r['mon']; $revenues[] = $r['total']; }
        ?>
        new Chart(document.getElementById('appChart').getContext('2d'), { type: 'bar', data: { labels: <?php echo json_encode($doc_names); ?>, datasets: [{ label: 'Appointments', data: <?php echo json_encode($doc_app); ?>, backgroundColor: 'rgba(54,162,235,0.6)' }] } });
        new Chart(document.getElementById('revenueChart').getContext('2d'), { type: 'line', data: { labels: <?php echo json_encode($months); ?>, datasets: [{ label: 'Revenue (TZS)', data: <?php echo json_encode($revenues); ?>, borderColor: 'green', fill: false }] } });
    </script>
</body>
</html>