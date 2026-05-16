<html>
<head>
    <title>HMS</title>
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png" />
    <link rel="stylesheet" type="text/css" href="style1.css">
    <link href="https://fonts.googleapis.com/css?family=IBM+Plex+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-control {
            border-radius: 0.75rem;
        }
        /* Map container */
        .map-container {
            margin-top: 30px;
            margin-bottom: 50px;
            background: #fff;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .map-container iframe {
            width: 100%;
            height: 450px;
            border: 0;
            border-radius: 8px;
        }
        .directions-btn {
            margin-top: 15px;
            text-align: right;
        }
        /* Hospital info sections */
        .info-section {
            background: white;
            border-radius: 10px;
            padding: 30px 20px;
            margin-top: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            height: 100%;
        }
        .info-section i {
            font-size: 48px;
            color: #3c50c1;
            margin-bottom: 20px;
        }
        .info-section h4 {
            margin-bottom: 15px;
            font-weight: 600;
        }
        .info-section p {
            color: #555;
            line-height: 1.6;
        }
        /* Footer styles - line removed */
        footer {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 40px 0 20px;
            margin-top: 30px;
        }
        footer a {
            color: #3498db;
            text-decoration: none;
        }
        footer a:hover {
            color: #fff;
            text-decoration: underline;
        }
        .footer-links {
            list-style: none;
            padding-left: 0;
        }
        .footer-links li {
            margin-bottom: 8px;
        }
        /* No border-top on copyright */
        .copyright {
            padding-top: 20px;
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
        }
        @media (max-width: 768px) {
            .map-container iframe {
                height: 300px;
            }
            .info-section {
                margin-bottom: 20px;
            }
        }
    </style>
    <script>
        var check = function() {
            if (document.getElementById('password').value == document.getElementById('cpassword').value) {
                document.getElementById('message').style.color = '#5dd05d';
                document.getElementById('message').innerHTML = 'Matched';
            } else {
                document.getElementById('message').style.color = '#f55252';
                document.getElementById('message').innerHTML = 'Not Matching';
            }
        }
        function alphaOnly(event) {
            var key = event.keyCode;
            return ((key >= 65 && key <= 90) || key == 8 || key == 32);
        }
        function checklen() {
            var pass1 = document.getElementById("password");  
            if(pass1.value.length < 6) {  
                alert("Password must be at least 6 characters long. Try again!");  
                return false;  
            }  
        }
       function getDirections() {
    var destination = "CBE+Dodoma,Tanzania";
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;
            window.open("https://www.google.com/maps/dir/" + lat + "," + lng + "/" + destination);
        }, function() {
            // If geolocation fails or user denies, just open directions without start point
            window.open("https://www.google.com/maps/dir//" + destination);
        });
    } else {
        // Browser doesn't support geolocation
        window.open("https://www.google.com/maps/dir//" + destination);
    }
}
    </script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand js-scroll-trigger" href="#" style="margin-top: 10px;margin-left:-65px;font-family: 'IBM Plex Sans', sans-serif;"><h4><i class="fa fa-user-plus" aria-hidden="true"></i>&nbsp CBE HMS</h4></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item" style="margin-right: 40px;"><a class="nav-link js-scroll-trigger" href="index.php" style="color: white;"><h6>HOME</h6></a></li>
                <li class="nav-item" style="margin-right: 40px;"><a class="nav-link js-scroll-trigger" href="services.html" style="color: white;"><h6>ABOUT US</h6></a></li>
                <li class="nav-item"><a class="nav-link js-scroll-trigger" href="contact.html" style="color: white;"><h6>CONTACT</h6></a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container register" style="font-family: 'IBM Plex Sans', sans-serif;">
    <div class="row">
        <div class="col-md-3 register-left" style="margin-top: 10%;right: 5%">
            <h3>Welcome to CBE Hospital Management system<br>for Better Health Care and Services</h3>
        </div>
        <div class="col-md-9 register-right" style="margin-top: 40px;left: 80px;">
            <!-- TABS: Patient, Doctor, Administrator, Nurse -->
            <ul class="nav nav-tabs nav-justified" id="myTab" role="tablist" style="width: 50%;">
                <li class="nav-item"><a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab">Patient</a></li>
                <li class="nav-item"><a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab">Doctor</a></li>
                <li class="nav-item"><a class="nav-link" id="admin-tab" data-toggle="tab" href="#admin" role="tab">Administrator</a></li>
                <li class="nav-item"><a class="nav-link" id="nurse-tab" data-toggle="tab" href="#nurse" role="tab">Nurse</a></li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <!-- PATIENT REGISTRATION TAB -->
                <div class="tab-pane fade show active" id="home" role="tabpanel">
                    <h3 class="register-heading">Register as Patient</h3>
                    <form method="post" action="func2.php">
                        <div class="row register-form">
                            <div class="col-md-6">
                                <div class="form-group"><input type="text" class="form-control" placeholder="First Name *" name="fname" onkeydown="return alphaOnly(event);" required/></div>
                                <div class="form-group"><input type="email" class="form-control" placeholder="Your Email *" name="email" /></div>
                                <div class="form-group"><input type="password" class="form-control" placeholder="Password *" id="password" name="password" onkeyup='check();' required/></div>
                                <div class="form-group">
                                    <div class="maxl">
                                        <label class="radio inline"><input type="radio" name="gender" value="Male" checked> <span> Male </span></label>
                                        <label class="radio inline"><input type="radio" name="gender" value="Female"> <span>Female </span></label>
                                    </div>
                                    <a href="index1.php">Already have an account?</a>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group"><input type="text" class="form-control" placeholder="Last Name *" name="lname" onkeydown="return alphaOnly(event);" required/></div>
                                <div class="form-group"><input type="tel" minlength="10" maxlength="10" name="contact" class="form-control" placeholder="Your Phone *" /></div>
                                <div class="form-group"><input type="password" class="form-control" id="cpassword" placeholder="Confirm Password *" name="cpassword" onkeyup='check();' required/><span id='message'></span></div>
                                <input type="submit" class="btnRegister" name="patsub1" onclick="return checklen();" value="Register"/>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- DOCTOR LOGIN TAB -->
                <div class="tab-pane fade" id="profile" role="tabpanel">
                    <h3 class="register-heading">Login as Doctor</h3>
                    <form method="post" action="func1.php">
                        <div class="row register-form">
                            <div class="col-md-6"><div class="form-group"><input type="text" class="form-control" placeholder="User Name *" name="username3" required/></div></div>
                            <div class="col-md-6"><div class="form-group"><input type="password" class="form-control" placeholder="Password *" name="password3" required/></div>
                            <input type="submit" class="btnRegister" name="docsub1" value="Login"/></div>
                        </div>
                    </form>
                </div>
                <!-- ADMIN LOGIN TAB -->
                <div class="tab-pane fade" id="admin" role="tabpanel">
                    <h3 class="register-heading">Login as Admin</h3>
                    <form method="post" action="func3.php">
                        <div class="row register-form">
                            <div class="col-md-6"><div class="form-group"><input type="text" class="form-control" placeholder="User Name *" name="username1" required/></div></div>
                            <div class="col-md-6"><div class="form-group"><input type="password" class="form-control" placeholder="Password *" name="password2" required/></div>
                            <input type="submit" class="btnRegister" name="adsub" value="Login"/></div>
                        </div>
                    </form>
                </div>
                <!-- NURSE LOGIN TAB -->
                <div class="tab-pane fade" id="nurse" role="tabpanel">
                    <h3 class="register-heading">Login as Nurse</h3>
                    <form method="post" action="func_nurse.php">
                        <div class="row register-form">
                            <div class="col-md-6"><div class="form-group"><input type="email" class="form-control" placeholder="Email *" name="nurse_email" required/></div></div>
                            <div class="col-md-6"><div class="form-group"><input type="password" class="form-control" placeholder="Password *" name="nurse_password" required/></div>
                            <input type="submit" class="btnRegister" name="nursesub" value="Login"/></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== TWO SECTIONS ABOUT THE HOSPITAL ========== -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="info-section">
                <i class="fa fa-heartbeat"></i>
                <h4>Our Mission</h4>
                <p style="text-align: left;">
    ✔ To provide compassionate, high-quality healthcare services accessible to all. <br>
    ✔ We combine modern medical technology with a patient-centered approach to promote wellness and save lives.
</p>
            </div>
        </div>
        <div class="col-md-6">
    <div class="info-section">
        <i class="fa fa-stethoscope"></i>
        
        <h4>Why Choose Us</h4>

        <p style="text-align: left;">
    ✔ 24/7 emergency care <br>
    ✔ Experienced doctors & nurses <br>
    ✔ Affordable treatment plans <br>
    ✔ Fully equipped laboratory & pharmacy <br>
    ✔ Online appointment & bill tracking
</p>
    </div>
</div>
    </div>

    <!-- ========== GOOGLE MAP SECTION ========== -->
    <div class="row">
        <div class="col-12">
            <div class="map-container">
                <h4 class="mb-3"><i class="fa fa-map-marker"></i> Our Location – CBE Dodoma</h4>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.641641374708!2d35.7589025!3d-6.178700300000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x184de5465dedc769%3A0xafc333897f8dae02!2sCollege%20of%20Business%20Education!5e0!3m2!1sen!2stz!4v1778567417837!5m2!1sen!2stz" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" 
                    width="600" 
                    height="450" 
                    style="border:0; width:100%;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
                <div class="directions-btn">
                    <button class="btn btn-primary btn-lg" onclick="getDirections()">
                        <i class="fa fa-location-arrow"></i> Get Directions to CBE Hms, Dodoma
                    </button>
                </div>
                <p class="text-muted mt-2 text-center">
                    <i class="fa fa-info-circle"></i> Click "Get Directions" to plan your route from your current location or any address.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- ========== FOOTER (line removed, columns arranged well) ========== -->
<footer>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 text-center">
                <h5>Contact Us</h5>
                <p><i class="fa fa-map-marker"></i> CBE Dodoma, Tanzania</p>
                <p><i class="fa fa-phone"></i> +255 123 456 789</p>
                <p><i class="fa fa-envelope"></i> info@cbehms.ac.tz</p>
            </div>
            <div class="col-md-5 text-center">
                <h5>Quick Links</h5>
                <ul class="footer-links" style="display: inline-block; text-align: left;">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="services.html">About Us</a></li>
                    <li><a href="contact.html">Contact</a></li>
                    <li><a href="index1.php">Patient Login</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            &copy; <?php echo date('Y'); ?> CBE Hospital Management System. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>