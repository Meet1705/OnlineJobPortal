<?php
session_start();
include 'config.php';

// Check employer login
if (!isset($_SESSION['employerid'])) {
    die("Error: Employer not logged in.");
}

$employer_id = $_SESSION['employerid'];

// If upgrading plan, set session flag
if (isset($_GET['upgrade']) && $_GET['upgrade'] == 'true') {
    $_SESSION['upgrade_plan'] = true;
}

// Store selected plan ID when clicking "Subscribe Now"
if (isset($_GET['plan_id'])) {
    $_SESSION['selected_plan_id'] = intval($_GET['plan_id']); // Store plan ID in session
}

// If employer already has an active plan, redirect to job posting
$query = "SELECT * FROM user_plans WHERE employer_id = '$employer_id' AND expiry_date > NOW() ORDER BY expiry_date DESC LIMIT 1";
$result = mysqli_query($con, $query);


if (mysqli_num_rows($result) > 0 && !isset($_SESSION['upgrade_plan'])) {
    header("Location: joblisting_step1.php");
    exit();
}
// Fetch employer profile image
$employer_id = $_SESSION['employer_id'];
$query = "SELECT photo FROM employer_reg WHERE employer_id = '$employer_id'";
$re = mysqli_query($con, $query);
$r = mysqli_fetch_array($re);

$profile_image = (!empty($r['photo']) && $r['photo'] !== "images/") ? "http://localhost/job/" . $r['photo'] : "http://localhost/job/images/buyer.jpg";

$query = "SELECT p.plan_name FROM user_plans u JOIN plans p ON u.plan_id = p.id WHERE u.employer_id = '$employer_id' AND u.expiry_date > NOW() ORDER BY u.expiry_date DESC LIMIT 1";
$result = mysqli_query($con, $query);
$active_plan = mysqli_fetch_assoc($result);

// Determine available plans based on current plan
$available_plans = [];
if ($active_plan) {
    if ($active_plan['plan_name'] == 'Basic') {
        $available_plans = ['Standard', 'Unlimited'];
    } elseif ($active_plan['plan_name'] == 'Standard') {
        $available_plans = ['Unlimited'];
    }
} else {
    $available_plans = ['Basic', 'Standard', 'Unlimited'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job portal</title>
    <link rel="stylesheet" href="./css/pricing.css">
    
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/font-awesome.min.css">
    <link rel="stylesheet" href="./css/owl.carousel.css">
    <link rel="stylesheet" href="./css/owl.theme.default.min.css">

    <link rel="stylesheet" href="css/style.css">
    <style>
        body{
            margin:0;
            padding:0;
        }
        .banner {
               height: 70px;
               background: #29ca8e;
               display: flex;
               align-items: center;
     }

     .banner p {
               font-size: 20px;
               margin-left: 285px;
               padding-top: 10px;
          }

          .banner span {
               color: #fff;
               letter-spacing: 2px;
          }

        .banner a:hover {
             color: #000;
        }
   </style>
   <style>
        .plan-container{
          transition: transform 0.3s ease-in-out;
          display: flex; 
          align-items: center; 
          background-color: transparent !important; 
          color: inherit !important; 
          text-decoration: none !important;
        }
        .plan-container:hover {
            transform: scale(1.05);
        }
     </style>

</head>
<body>
    <!-- MENU -->
<section class="navbar custom-navbar navbar-fixed-top" role="navigation">
     <div class="container">

          <div class="navbar-header">
               <button class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="icon icon-bar"></span>
                    <span class="icon icon-bar"></span>
                    <span class="icon icon-bar"></span>
               </button>

               <!-- lOGO TEXT HERE -->
               <a href="#" class="navbar-brand">Jobs Agency</a>
          </div>

            <!-- MENU LINKS -->
            <div class="collapse navbar-collapse">
               <ul class="nav navbar-nav navbar-nav-first">
                    <li><a href="home.php">Jobs</a></li>
                    <li><a href="blog-posts.php">Blog</a></li>
                    <li><a href="review_exam.php">Review Exam</a></li>
                    <li class="active"><a href="my_plan.php">My Plan</a></li>
                    <li class="dropdown ">
                         <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Setting <span class="caret"></span></a>
                         
                         <ul class="dropdown-menu">
                              <li><a href="update_detail.php">Update Details</a></li>
                              <li><a href="update_photo.php">Update Profile Photo</a></li>
                              <li><a href="change_pass.php">Forget Password</a></li>
                         </ul>
                    </li>
               </ul>
                    <ul class="nav navbar-nav navbar-right">
                    <?php
                    date_default_timezone_set("Asia/Kolkata");
                    if (isset($_SESSION['uname'])) {
                        $hour = date("H");

                        if ($hour < 12) {
                              $greeting = "Good Morning";
                        } elseif ($hour < 18) {
                              $greeting = "Good Afternoon";
                        } else {
                              $greeting = "Good Evening";
                        }

                        echo "<li class='navbar-text' style='font-size:16px; font-weight:bold; color:#333; margin-right: 75px; margin-top:24px;'>$greeting, " . htmlspecialchars($_SESSION['uname']) . "!</li>";
                    }
                    ?>  
                    <li>
                         <a href="profile.php" class="plan-container"; style="">
                              <img src="<?php echo $profile_image; ?>" alt="Profile Image"
                              style="width: 35px; height: 35px; border-radius: 50%; margin-right: 10px;">
                         </a>
                    </li>
               
            
                    <li>
                    <a href="logout.php" onclick="return confirmLogout();" 
                         style="background-color: transparent !important; color: inherit !important; text-decoration: none !important;">
                         <i class="fa fa-sign-out" style="font-size: 20px;"></i>
                    </a>
                    </li>
               </ul>
                    

               </div>
               
          </div>
</section>
<script>
          function confirmLogout() {
          var confirmAction = confirm("Are you sure you want to log out?");
          if (confirmAction) {
               window.location.href = "logout.php"; 
               return true;  
          } else {
               return false;
          }
          }
     </script>
<div class="banner" style="margin: 88px 0 0 0;">
          <p><a href="home.php">Home</a> | <span>Purchase Plan</span></p>
     </div>
        <!-- HTML Code start -->
        <section class=" content pricing-wrapper comparison-table clearfix style-3">
        <div class="container col-md-3 pricing-col list-feature">
            <div class="pricing-card" style="height:543px;">
                <div class="pricing-header">
                    <h5>Choose Your Plan</h5>
                    <p>Compare Package Feature</p>
                </div>
                <div class="pricing-feature">
                    <li><p>Email Accounts</p></li>
                    <li><p>Domains</p></li>
                    <li><p>Sub Domains</p></li>
                    <li><p>Custom Domains</p></li>
                    <li><p>Technical Support</p></li>
                    <li><p>Monthly Bandwidth</p></li>
                    <li><p>Manage Job</p></li>
                </div>
            </div>
        </div>

        <?php foreach ($available_plans as $plan): ?>
        <div class="col-md-3 pricing-col person">
            <div class="pricing-card" style="margin-left:10px;">
                <div class="pricing-header">
                    <h5><?php echo strtoupper($plan); ?></h5>
                    <div class="price-box">
                        <div class="price"> 
                            <?php echo ($plan == 'Basic') ? '190' : (($plan == 'Standard') ? '490' : '999'); ?>
                            <div class="currency">Rs.</div>
                        </div>
                    </div>
                </div>
                <div class="pricing-feature">
                    <li><p><span><?php echo ($plan == 'Basic') ? '5' : (($plan == 'Standard') ? '7' : '9'); ?></span></p></li>
                    <li><p><span><?php echo ($plan == 'Basic') ? '2' : (($plan == 'Standard') ? '3' : '5'); ?></span></p></li>
                    <li><p><span>5</span></p></li>
                    <li><p><span><?php echo ($plan == 'Basic') ? '10' : (($plan == 'Standard') ? '20' : '50'); ?></span></p></li>
                    <li><p><i class="fa <?php echo ($plan == 'Yearly') ? 'fa-check available' : 'fa-times unavailable'; ?>"></i></p></li>
                    <li><p><i class="fa <?php echo ($plan == 'Basic') ? 'fa-times unavailable' : 'fa-check available'; ?>"></i></p></li>
                    <li><p><span><?php echo ($plan == 'Basic') ? '5' : (($plan == 'Standard') ? '7' : '15'); ?></span></p></li>
                </div>
                <div class="pricing-footer">
                    <button class="btn btn-act rounded btn-line" onclick="startPayment(<?php echo ($plan == 'Basic') ? '190, 1, 30' : (($plan == 'Standard') ? '490, 2, 90' : '999, 3, 365'); ?>)">
                        <span>Subscribe Now</span>
                        <i class="fa fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </section>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        function startPayment(amount, planId, validity) {
    var options = {
        key: 'rzp_test_2k5AbBkiWZ84Re',
        amount: amount * 100,
        currency: 'INR',
        name: 'Job Agency',
        description: 'Plan Subscription',
        handler: function(response) {
            window.location.href = 'payment_success.php?payment_id=' + response.razorpay_payment_id + '&plan_id=' + planId + '&validity=' + validity;
        },
        prefill: {
            email: 'test@example.com'
        }
    };
    var rzp = new Razorpay(options);
    rzp.open();
}

    </script>
</body>
</html>
<script src="./js/jquery.js"></script>
     <script src="./js/bootstrap.min.js"></script>
     <script src="./js/owl.carousel.min.js"></script>
     <script src="./js/smoothscroll.js"></script>
     <script src="./js/custom.js"></script>