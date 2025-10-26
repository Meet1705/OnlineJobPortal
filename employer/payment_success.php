<?php
session_start();
include 'config.php';

// Check if payment details are set
if (!isset($_GET['payment_id']) || !isset($_GET['plan_id']) || !isset($_GET['validity'])) {
    die("Error: Missing payment details.");
}

$payment_id = $_GET['payment_id'];
$plan_id = intval($_GET['plan_id']); // Ensure it's an integer
$validity = intval($_GET['validity']); // Get validity in days

// Check employer login
if (!isset($_SESSION['employerid'])) {
    die("Error: Employer not logged in.");
}

$employer_id = $_SESSION['employerid'];

// Save selected plan in session
$_SESSION['selected_plan_id'] = $plan_id;

// Check if employer already has an active plan
$check_query = "SELECT * FROM user_plans WHERE employer_id = '$employer_id' AND expiry_date > NOW() LIMIT 1";
$check_result = mysqli_query($con, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    // ✅ Employer already has a plan, so update the existing record
    $query = "UPDATE user_plans 
              SET plan_id = '$plan_id', 
                  payment_id = '$payment_id',
                  purchase_date = NOW(), 
                  expiry_date = DATE_ADD(NOW(), INTERVAL $validity DAY),
                  payment_status = 'completed'
              WHERE employer_id = '$employer_id'";
} else {
    // ✅ First-time purchase, insert a new record
    $query = "INSERT INTO user_plans (employer_id, plan_id, payment_id, purchase_date, expiry_date, payment_status) 
              VALUES ('$employer_id', '$plan_id', '$payment_id', NOW(), DATE_ADD(NOW(), INTERVAL $validity DAY), 'completed')";
}

mysqli_query($con, $query);

// ✅ Check if upgrading plan
if (isset($_SESSION['upgrade_plan']) && $_SESSION['upgrade_plan'] === true) {
    unset($_SESSION['upgrade_plan']); // Reset upgrade session
    header("Location: my_plan.php"); // Redirect to My Plan page after upgrade
} else {
    header("Location: joblisting_step1.php"); // Redirect to Job Posting for first-time purchase
}
exit();
?>
