<?php
session_start();
include 'config.php';

if (!isset($_SESSION['employerid'])) {
    header("Location: login.php");
    exit();
}

$employer_id = $_SESSION['employerid'];

// Fetch Employer's Active Plan
$query = "SELECT p.plan_name, p.price, u.expiry_date 
          FROM user_plans u 
          JOIN plans p ON u.plan_id = p.id 
          WHERE u.employer_id = '$employer_id' AND u.expiry_date > NOW() 
          ORDER BY u.expiry_date DESC LIMIT 1";

$result = mysqli_query($con, $query);
$active_plan = mysqli_fetch_assoc($result);
// If upgrading plan, set session flag
if (isset($_GET['upgrade']) && $_GET['upgrade'] == 'true') {
    $_SESSION['upgrade_plan'] = true;
}
// Fetch employer profile image
$employer_id = $_SESSION['employer_id'];
$query = "SELECT photo FROM employer_reg WHERE employer_id = '$employer_id'";
$re = mysqli_query($con, $query);
$r = mysqli_fetch_array($re);

$profile_image = (!empty($r['photo']) && $r['photo'] !== "images/") ? "http://localhost/job/" . $r['photo'] : "http://localhost/job/images/buyer.jpg";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Plan</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
     <link rel="stylesheet" href="./css/font-awesome.min.css">
     <link rel="stylesheet" href="./css/owl.carousel.css">
     <link rel="stylesheet" href="./css/owl.theme.default.min.css">

     <!-- MAIN CSS -->
     <link rel="stylesheet" href="./css/style.css">
    <style>
        body {
            font-family:'Nunito', sans-serif;
            
            background: #f4f4f4;
            text-align: center;
            margin:0;
            padding: 0;
        }

        .plan-container {
            background: white;
            width: 50%;
            margin: 130px auto;
            padding: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            transition: transform 0.3s ease-in-out;
        }

        .plan-container:hover {
            transform: scale(1.05);
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .plan-details {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .upgrade-btn {
            display: inline-block;
            padding: 10px 20px;
            font-size: 18px;
            color: white;
            background: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s ease-in-out;
        }

        .upgrade-btn:hover {
            background: #0056b3;
        }

        .alert {
            background: #ffcc00;
            color: #333;
            padding: 10px;
            border-radius: 5px;
            font-weight: bold;
            display: inline-block;
            margin-top: 10px;
        }

        .expired {
            color: red;
            font-weight: bold;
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
        .plan{
          transition: transform 0.3s ease-in-out;
          display: flex; 
          align-items: center; 
          background-color: transparent !important; 
          color: inherit !important; 
          text-decoration: none !important;
        }
        .plan:hover {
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
                    <li ><a href="home.php">Jobs</a></li>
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
                         <a href="profile.php" class="plan"; style="">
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
            <div class="banner" style="margin: 70px 0 0 0;">
                 <p><a href="home.php">Home</a> | <span>My Plan</span></p>
            </div>
<div class="plan-container">
    <h2>My Current Plan</h2>

    <?php if ($active_plan): ?>
    <p class="plan-details"><strong>Plan Name:</strong> <?php echo $active_plan['plan_name']; ?></p>
    <p class="plan-details"><strong>Price:</strong> Rs. <?php echo $active_plan['price']; ?></p>
    <p class="plan-details"><strong>Expiry Date:</strong> 
        <span class="<?php echo (strtotime($active_plan['expiry_date']) < time()) ? 'expired' : ''; ?>">
            <?php echo $active_plan['expiry_date']; ?>
        </span>
    </p>

    <?php if (strtotime($active_plan['expiry_date']) < time()): ?>
        <p class="alert">Your plan has expired! Please upgrade.</p>
        <a href="pricing.php?upgrade=true" class="section-btn btn btn-primary pull-center">Upgrade Plan</a>
        <?php elseif ($active_plan['plan_name'] == 'Unlimited'): ?>
    <p class="alert">You are already subscribed to the highest plan.</p>
<?php else: ?>
    <a href="pricing.php?upgrade=true" class="section-btn btn btn-primary pull-center">Upgrade Plan</a>
<?php endif; ?>

    
<?php else: ?>
    <p class="plan-details">You don't have an active plan.</p>
    <a href="pricing.php" class="upgrade-btn">Choose a Plan</a>
<?php endif; ?>

</div>

</body>
</html>
<script src="./js/jquery.js"></script>
     <script src="./js/bootstrap.min.js"></script>
     <script src="./js/owl.carousel.min.js"></script>
     <script src="./js/smoothscroll.js"></script>
     <script src="./js/custom.js"></script>