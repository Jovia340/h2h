<?php
session_start();

// Include connections
require_once 'connection.php';
require_once 'babyconnection.php';

// Check if user is logged in as Staff
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Staff") {
    header("Location: login_form.php");
    exit();
}

$enrolled_by = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $baby_firstname = $_POST['firstname'] ?? '';
    $baby_surname = $_POST['surname'] ?? '';
    $baby_dob = $_POST['DOB'] ?? '';
    $gestation_age = $_POST['gestationage'] ?? '';
    $weight_at_birth = $_POST['birthweight'] ?? '';
    $schedule = $_POST['schedule'] ?? '';
    $place_of_birth = $_POST['birthplace'] ?? '';
    $mode_of_delivery = $_POST['modeofdelivery'] ?? '';
    $mode_of_feeding = $_POST['modeoffeeding'] ?? '';
    
    // Mother information (OPTIONAL)
    $mother_firstname = $_POST['mother_firstname'] ?? '';
    $mother_surname = $_POST['mother_surname'] ?? '';
    $mother_age = $_POST['mother_age'] ?? '';
    $mother_contact = $_POST['mother_contact'] ?? '';
    
    // Father information (OPTIONAL)
    $father_firstname = $_POST['father_firstname'] ?? '';
    $father_surname = $_POST['father_surname'] ?? '';
    $father_age = $_POST['father_age'] ?? '';
    $father_contact = $_POST['father_contact'] ?? '';
    
    // Next of kin information (OPTIONAL)
    $kin_firstname = $_POST['kin_firstname'] ?? '';
    $kin_surname = $_POST['kin_surname'] ?? '';
    $kin_age = $_POST['kin_age'] ?? '';
    $kin_contact = $_POST['kin_contact'] ?? '';
    
    // Address information (REQUIRED)
    $district = $_POST['district'] ?? '';
    $subcounty = $_POST['subcounty'] ?? '';
    $parish = $_POST['parish'] ?? '';
    $village = $_POST['village'] ?? '';
    $lc1_name = $_POST['lc1_name'] ?? '';
    $lc1_contact = $_POST['lc1_contact'] ?? '';
    $directions = $_POST['directions'] ?? '';
    
    // Validate REQUIRED fields
    if (empty($baby_firstname) || empty($baby_surname) || empty($baby_dob) || empty($district)) {
        $_SESSION['error_message'] = "Please fill in all required fields (Baby name, Date of Birth, District)";
        header("Location: staff_dashboard.php");
        exit();
    }
    
    // Validate AT LEAST ONE GUARDIAN exists
    $has_mother = !empty(trim($mother_firstname)) || !empty(trim($mother_surname));
    $has_father = !empty(trim($father_firstname)) || !empty(trim($father_surname));
    $has_kin = !empty(trim($kin_firstname)) || !empty(trim($kin_surname));
    
    if (!$has_mother && !$has_father && !$has_kin) {
        $_SESSION['error_message'] = "Please provide at least one guardian (Mother, Father, or Next of Kin)";
        header("Location: staff_dashboard.php");
        exit();
    }
    
    // Start transaction
    $baby_conn->begin_transaction();
    
try {
    // 1. Insert Address (REQUIRED)
    $stmt = $baby_conn->prepare("INSERT INTO address (district, subcounty, parish, village, lc1_name, lc1_contact, detailed_directions) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $district, $subcounty, $parish, $village, $lc1_name, $lc1_contact, $directions);
    $stmt->execute();
    $address_id = $stmt->insert_id;
    $stmt->close();
    
    // 2. Insert Mother (OPTIONAL - only if data provided)
    $mother_id = null;
    if ($has_mother) {
        // Store conditional values in variables first
        $mother_fname_val = !empty($mother_firstname) ? $mother_firstname : '';
        $mother_sname_val = !empty($mother_surname) ? $mother_surname : '';
        $mother_age_val = !empty($mother_age) ? $mother_age : 0;
        $mother_contact_val = !empty($mother_contact) ? $mother_contact : '';
        
        $stmt = $baby_conn->prepare("INSERT INTO mother (first_name, surname, age, contact) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", 
            $mother_fname_val, 
            $mother_sname_val, 
            $mother_age_val, 
            $mother_contact_val
        );
        $stmt->execute();
        $mother_id = $stmt->insert_id;
        $stmt->close();
    }
    
    // 3. Insert Father (OPTIONAL - only if data provided)
    $father_id = null;
    if ($has_father) {
        // Store conditional values in variables first
        $father_fname_val = !empty($father_firstname) ? $father_firstname : '';
        $father_sname_val = !empty($father_surname) ? $father_surname : '';
        $father_age_val = !empty($father_age) ? $father_age : 0;
        $father_contact_val = !empty($father_contact) ? $father_contact : '';
        
        $stmt = $baby_conn->prepare("INSERT INTO father (first_name, surname, age, contact) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", 
            $father_fname_val, 
            $father_sname_val, 
            $father_age_val, 
            $father_contact_val
        );
        $stmt->execute();
        $father_id = $stmt->insert_id;
        $stmt->close();
    }
    
    // 4. Insert Next of Kin (OPTIONAL - only if data provided)
    $nok_id = null;
    if ($has_kin) {
        // Store conditional values in variables first
        $kin_fname_val = !empty($kin_firstname) ? $kin_firstname : '';
        $kin_sname_val = !empty($kin_surname) ? $kin_surname : '';
        $kin_age_val = !empty($kin_age) ? $kin_age : 0;
        $kin_contact_val = !empty($kin_contact) ? $kin_contact : '';
        
        $stmt = $baby_conn->prepare("INSERT INTO nextofkin (first_name, surname, age, contact) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", 
            $kin_fname_val, 
            $kin_sname_val, 
            $kin_age_val, 
            $kin_contact_val
        );
        $stmt->execute();
        $nok_id = $stmt->insert_id;
        $stmt->close();
    }
    
    // 5. Insert Baby 
    $stmt = $baby_conn->prepare("INSERT INTO baby (first_name, surname, weight_at_birth, schedule, date_of_birth, gestation_age, place_of_birth, mode_of_delivery, mode_of_feeding, mother_id, father_id, nok_id, address_id, enrolled_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    // Convert NULL values for guardian IDs
    $mother_id_param = $mother_id !== null ? $mother_id : null;
    $father_id_param = $father_id !== null ? $father_id : null;
    $nok_id_param = $nok_id !== null ? $nok_id : null;
    
    // Bind parameters - all guardian IDs can be NULL
    $stmt->bind_param("ssdssssssiiiii", 
        $baby_firstname, 
        $baby_surname, 
        $weight_at_birth, 
        $schedule, 
        $baby_dob, 
        $gestation_age, 
        $place_of_birth, 
        $mode_of_delivery, 
        $mode_of_feeding, 
        $mother_id_param,      // Can be NULL
        $father_id_param,      // Can be NULL
        $nok_id_param,         // Can be NULL
        $address_id, 
        $enrolled_by
    );
    
    $stmt->execute();
    $baby_id = $stmt->insert_id;
    $stmt->close();
    
    // Commit transaction
    $baby_conn->commit();
    
    $_SESSION['success_message'] = "Baby enrolled successfully! Record #" . $baby_id;
    header("Location: staff_dashboard.php");
    
} catch (Exception $e) {
    $baby_conn->rollback();
    $_SESSION['error_message'] = "Error enrolling baby: " . $e->getMessage();
    header("Location: staff_dashboard.php");
}

    
    exit();
} else {
    header("Location: staff_dashboard.php");
    exit();
}
?>