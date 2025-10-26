<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_POST['plan_id'])) {
    die("Error: Plan ID missing in POST request.");
}

$_SESSION['selected_plan_id'] = $_POST['plan_id'];

echo "Session Set: " . $_SESSION['selected_plan_id'];
exit();
if (isset($_POST['plan_id'])) {
    $_SESSION['selected_plan_id'] = $_POST['plan_id'];
    echo "Session Set: " . $_SESSION['selected_plan_id'];
} else {
    echo "Error: Plan ID missing.";
}
?>
