<?php
session_start();
if(!isset($_SESSION["user_id"])||$_SESSION["role"]!="Staff"){
    header("Location: login_form.php");
    exit();
}

// Display messages
if(isset($_SESSION['success_message'])) {
    echo '<div style="background: #d4edda; color: #155724; padding: 10px; margin: 10px; border-radius: 5px;">' 
         . htmlspecialchars($_SESSION['success_message']) . '</div>';
    unset($_SESSION['success_message']);
}

if(isset($_SESSION['error_message'])) {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 10px; margin: 10px; border-radius: 5px;">' 
         . htmlspecialchars($_SESSION['error_message']) . '</div>';
    unset($_SESSION['error_message']);
}

// Generate ID for display
$id_no = "BABY" . date('Ymd') . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - Hospital to Home</title>
    <link rel="stylesheet" href="staffdashboard.css">
</head>
<body>
    <div class="container">
        <!-- Top Header -->
        <header class="main-header">
            <h1>Hospital to Home</h1>
            <div class="user-info">
                <div class="user-details">
                    <span class="user-name"><?php echo $_SESSION['fullname']; ?></span>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    Log out
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Navigation Menu - Matches the image -->
            <div class="navigation-section">
                <div class="nav-title">Babies Enrollment</div>
                <nav class="nav-menu">
                    <a href="staff_dashboard.php" class="nav-link active">Babies Enrollment</a>
                    <a href="asqs.php" class="nav-link">ASQs</a>
                    <a href="discharge_checklist.php" class="nav-link">Discharge Checklist</a>
                    <a href="patient_register.php" class="nav-link">Patient Register</a>
                    <a href="death_incidence.php" class="nav-link">Death Incidence Form</a>
                    <a href="reports.php" class="nav-link">Reports</a>
                </nav>
            </div>

            <!-- Form Area -->

            <form class="enrollment-form" id="babyEnrollmentForm" method="POST" action="processenrollment.php">
                <!-- Baby Section -->
                <div class="form-section">
                    <h3 class="section-title">Baby</h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label>Id no.:</label>
                            <div class="readonly-value"></div>
                        </div>

                        <div class="form-field">
                            <label>First Name:</label>
                            <input type="text" name="firstname" placeholder="" required>
                        </div>
                        
                        <div class="form-field">
                            <label>Surname:</label>
                            <input type="text" name="surname" placeholder="" required>
                        </div>

                        <div class="form-field">
                            <label>Date of Birth:</label>
                            <input type="text" name="DOB" placeholder="" required>
                        </div>

                        <div class="form-field">
                            <label>Gestation age at birth:</label>
                            <input type="text" name="gestationage" placeholder="" required>
                        </div>

                        <div class="form-field">
                            <label>Weight at Birth:</label>
                            <input type="text" name="birthweight" placeholder="" required>
                        </div>
                        
                        <div class="form-field">
                            <label>Schedule:</label>
                            <input type="text" name="schedule" placeholder="" required>
                        </div>
    
                        <div class="form-field">
                            <label>Place of birth:</label>
                            <input type="text" name="birthplace" placeholder="" required>
                        </div>
                        
                        <div class="form-field">
                            <label>Mode of delivery:</label>
                            <input type="text" name="modeofdelivery" placeholder="" required>
                        </div>

                        <div class="form-field">
                            <label>Mode of feeding:</label>
                            <input type="text" name="modeoffeeding" placeholder="" required>
                        </div>
                    </div>
                </div>

                <!-- Mother Section -->
                <div class="form-section">
                    <h3 class="section-title">Mother</h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label>First Name:</label>
                            <input type="text" name="mother_firstname" placeholder="">
                        </div>

                        <div class="form-field">
                            <label>Surname:</label>
                            <input type="text" name="mother_surname" placeholder="">
                        </div>

                        <div class="form-field">
                            <label>Age:</label>
                            <input type="text" name="mother_age" placeholder="">
                        </div>

                        <div class="form-field">
                            <label>Contact:</label>
                            <input type="text" name="mother_contact" placeholder="">
                        </div>
                    </div>
                </div>

                <!-- Father Section -->
                <div class="form-section">
                    <h3 class="section-title">Father</h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label>First Name:</label>
                            <input type="text" name="father_firstname" placeholder="">
                        </div>

                        <div class="form-field">
                            <label>Surname:</label>
                            <input type="text" name="father_surname" placeholder="">
                        </div>

                        <div class="form-field">
                            <label>Age:</label>
                            <input type="text" name="father_age" placeholder="">
                        </div>

                        <div class="form-field">
                            <label>Contact:</label>
                            <input type="text" name="father_contact" placeholder="">
                        </div>
                    </div>
                </div>

                <!-- Next of Kin Section -->
                <div class="form-section">
                    <h3 class="section-title">Next of Kin (Friend)</h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label>First Name:</label>
                            <input type="text" name="kin_firstname" placeholder="">
                        </div>

                        <div class="form-field">
                            <label>Surname:</label>
                            <input type="text" name="kin_surname" placeholder="">
                        </div>

                        <div class="form-field">
                            <label>Age:</label>
                            <input type="text" name="kin_age" placeholder="">
                        </div>

                        <div class="form-field">
                            <label>Contact:</label>
                            <input type="text" name="kin_contact" placeholder="">
                        </div>
                    </div>
                </div>

                <!-- Address Section -->
                <div class="form-section">
                    <h3 class="section-title">Address</h3>
                    <div class="form-grid">
                        <div class="form-field">
                            <label>District:</label>
                            <input type="text" name="district" placeholder="" required>
                        </div>

                        <div class="form-field">
                            <label>Subcounty:</label>
                            <input type="text" name="subcounty" placeholder="" required>
                        </div>

                        <div class="form-field">
                            <label>Parish:</label>
                            <input type="text" name="parish" placeholder="" required>
                        </div>

                        <div class="form-field">
                            <label>Village:</label>
                            <input type="text" name="village" placeholder="" required>
                        </div>

                        <div class="form-field">
                            <label>LC1's Name:</label>
                            <input type="text" name="lc1_name" placeholder="" required>
                        </div>

                        <div class="form-field">
                            <label>Contact:</label>
                            <input type="text" name="lc1_contact" placeholder="" required>
                        </div>
                    </div>
                </div>

                <!-- Detailed Directions -->
                <div class="form-section">
                    <div class="form-grid">
                        <div class="form-field full-width">
                            <label>Detailed directions to temporary Home:</label>
                            <input type="text" name="directions" placeholder="">
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="form-buttons">
                    <button type="button" class="btn-clear">CLEAR FORM</button>
                    <button type="submit" class="btn-enroll">ENROLL</button>
                </div>
            </form>
        </main>
    </div>

<script>
    // Clear form functionality
    document.querySelector('.btn-clear').addEventListener('click', function() {
        if (confirm('Are you sure you want to clear the entire form?')) {
            document.getElementById('babyEnrollmentForm').reset();
        }
    });

    document.getElementById('babyEnrollmentForm').addEventListener('submit', function(e) {
    // Check at least one guardian is provided
    const motherFirst = document.querySelector('input[name="mother_firstname"]').value.trim();
    const motherLast = document.querySelector('input[name="mother_surname"]').value.trim();
    const fatherFirst = document.querySelector('input[name="father_firstname"]').value.trim();
    const fatherLast = document.querySelector('input[name="father_surname"]').value.trim();
    const kinFirst = document.querySelector('input[name="kin_firstname"]').value.trim();
    const kinLast = document.querySelector('input[name="kin_surname"]').value.trim();
    
    const hasMother = motherFirst !== '' || motherLast !== '';
    const hasFather = fatherFirst !== '' || fatherLast !== '';
    const hasKin = kinFirst !== '' || kinLast !== '';
    
    if (!hasMother && !hasFather && !hasKin) {
        e.preventDefault();
        alert('Please provide at least one guardian (Mother, Father, or Next of Kin)');
        return false;
    }
    
    return true;
  });
    
</script>
</body>
</html>