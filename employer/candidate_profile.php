<?php
session_start();
include 'config.php';

// 🔹 Check if Employer is Logged In
if (!isset($_SESSION['idtype'])) {
    header("Location: http://localhost/job/login.php");
    die();
} elseif ($_SESSION["idtype"] != 'employer') {
    header("Location: http://localhost/job/login.php");
    die();
}

// 🔹 Initialize Variables
$candidate_id = '';
$job_id = '';
$source = '';

// 🔹 Check if Data is Coming from `POST`
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['candidate_id'], $_POST['job_id'])) {
    $candidate_id = intval($_POST['candidate_id']);
    $job_id = intval($_POST['job_id']);
    $source = $_POST['source'] ?? ''; // ✅ Source check
}
// 🔹 If Data is Coming from `GET` (for direct access or other page links)
elseif (isset($_GET['candidate_id'])) {
    $candidate_id = intval($_GET['candidate_id']);
} else {
    die("Error: candidate_id is missing!");
}

// 🔹 Fetch Candidate Details
$sql = "SELECT * FROM candidate_reg WHERE candidate_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $candidate_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Error: Candidate not found!");
}

$r = $result->fetch_assoc();

// 🔹 Assign Data to Variables
$f_name = $r["f_name"];
$l_name = $r["l_name"];
$email = $r["email"];
$phone = $r["phone"];
$address = $r["address"];
$city = $r["city"];
$state = $r["state"];
$pin_code = $r["pin_code"];
$username = $r['username'];
$photo = $r['photo'];

// 🔹 Fetch City Name
$city_str = "SELECT * FROM citymaster WHERE cityid=?";
$city_stmt = $con->prepare($city_str);
$city_stmt->bind_param("i", $city);
$city_stmt->execute();
$city_result = $city_stmt->get_result();
$city_r = $city_result->fetch_assoc();
$cityname = $city_r["cityname"] ?? 'Unknown';

// 🔹 Fetch State Name
$state_str = "SELECT * FROM statemaster WHERE stateid=?";
$state_stmt = $con->prepare($state_str);
$state_stmt->bind_param("i", $state);
$state_stmt->execute();
$state_result = $state_stmt->get_result();
$state_r = $state_result->fetch_assoc();
$statename = $state_r["statename"] ?? 'Unknown';

$employer_id = $_SESSION['employer_id'];
$query = "SELECT photo FROM employer_reg WHERE employer_id = '$employer_id'";
$result = mysqli_query($con, $query);
$r = mysqli_fetch_array($result);
// $k = $r['photo'];

// Set profile image
$profile_image = (!empty($r['photo']) && $r['photo'] !== "images/") ? "http://localhost/job/" . $r['photo'] : "http://localhost/job/images/buyer.jpg";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Candidate Profile</title>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/font-awesome.min.css">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="css/font-awesome.min.css">
     <link rel="stylesheet" href="css/owl.carousel.css">
     <link rel="stylesheet" href="css/owl.theme.default.min.css">

     <link rel="stylesheet" href="css/style.css">
    <style>
        .panel-info>.panel-heading { color: #fff; background-color: #29ca8e; border-color: #000; }
        .row-soni { display: flex; align-items: center; justify-content: center; flex-direction: column; }
    </style>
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
<body id="top">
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
                   <li ><a href="blog-posts.php">Blog</a></li>
                    <li class="active"><a href="review_exam.php">Review Exam</a></li>
                    <li><a href="my_plan.php">My Plan</a></li>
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
    <div class="banner" style="margin: 70px 0 0 0;">
          <p><a href="review_exam.php">Home</a> | <span>Candidate Profile</span></p>
     </div>
    <br><br><br>

    <div class="container">
        <div class="col-xs-12 col-md-6 col-lg-6 col-md-offset-3 toppad">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h1 class="panel-title" align="center"><?php echo $f_name ?>'s Profile</h1>
                </div>
                <div class="panel-body">
                    <div class="row-soni">
                        <br>
                        <center><img src="http://localhost/job/<?php echo $photo; ?>" height='100px'></center>
                        <br><br>

                        <div class="col-md-9 col-lg-9">
                            <table class="table table-user-information">
                                <tbody>
                                    <tr><th>ID</th><td><?php echo $candidate_id; ?></td></tr>
                                    <tr><th>First Name</th><td><?php echo $f_name; ?></td></tr>
                                    <tr><th>Last Name</th><td><?php echo $l_name; ?></td></tr>
                                    <tr><th>Address</th><td><?php echo $address; ?></td></tr>
                                    <tr><th>Mobile No</th><td><?php echo $phone; ?></td></tr>
                                    <tr><th>Email</th><td><?php echo $email; ?></td></tr>
                                    <tr><th>Username</th><td><?php echo $username; ?></td></tr>
                                    <tr><th>Pincode</th><td><?php echo $pin_code; ?></td></tr>
                                    <tr><th>City</th><td><?php echo $cityname; ?></td></tr>
                                    <tr><th>State</th><td><?php echo $statename; ?></td></tr>
                                </tbody>
                            </table>

                            <?php if ($source === "review_exam") { ?>
                                <form action="select_candidate.php" method="post" style="display: inline-block; margin-right: 15px;">
                                    <input type="hidden" name="candidate_id" value="<?php echo $candidate_id; ?>">
                                    <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
                                    <input type="submit" name="submit_select" value="Select" style="outline: none; color: #fff; background: #07f538; border: none; width: 85px; height: 35px; font-size: 1.5rem; border-radius: 10px;">
                                </form>

                                <form action="select_candidate.php" method="post" style="display: inline-block;">
                                    <input type="hidden" name="candidate_id" value="<?php echo $candidate_id; ?>">
                                    <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
                                    <input type="submit" name="submit_reject" value="Reject" style="outline: none; color: #fff; background: #f51f07; border: none; width: 85px; height: 35px; font-size: 1.5rem; border-radius: 10px;">
                                </form>
                            <?php } ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<script src="js/jquery.js"></script>
     <script src="js/bootstrap.min.js"></script>
     <script src="js/owl.carousel.min.js"></script>
     <script src="js/smoothscroll.js"></script>
     <script src="js/custom.js"></script>
