<?php
session_start();
include 'config.php';

// Employer ID from session
if (!isset($_SESSION["employerid"])) {
    header("Location: login.php"); // Agar employer login nahi hai to login page pe bhejo
    exit();
}

$employer_id = $_SESSION["employerid"];

// Check if employer has an active plan
$checkPlanQuery = "SELECT * FROM user_plans 
                   WHERE employer_id = '$employer_id' 
                   AND expiry_date >= CURDATE() 
                   AND payment_status = 'completed' 
                   LIMIT 1";
$planResult = mysqli_query($con, $checkPlanQuery);

if (mysqli_num_rows($planResult) > 0) {
    // Active plan hai, to job listing step 1 pe bhejo
    header("Location: joblisting_step1.php");
} else {
    // Plan nahi hai ya expire ho gaya hai, to pricing page pe bhejo
    header("Location: pricing.php");
}
exit();
?>
