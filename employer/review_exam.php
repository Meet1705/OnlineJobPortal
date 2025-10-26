<?php
session_start();
include 'config.php';

if (!isset($_SESSION['idtype'])) {
    header("Location: http://localhost/job/login.php");
    die();
} elseif ($_SESSION["idtype"] != 'employer') {
    header("Location: http://localhost/job/login.php");
    die();
}
$employer_id = $_SESSION['employer_id'];
$query = "SELECT photo FROM employer_reg WHERE employer_id = '$employer_id'";
$re = mysqli_query($con, $query);
$r = mysqli_fetch_array($re);

$profile_image = (!empty($r['photo']) && $r['photo'] !== "images/") ? "http://localhost/job/" . $r['photo'] : "http://localhost/job/images/buyer.jpg";

?>

<!DOCTYPE html>
<html lang="en">
<title>Exam Candidates.</title>

     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=Edge">
     <meta name="description" content="">
     <meta name="keywords" content="">
     <meta name="author" content="">
     <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

     <link rel="stylesheet" href="./css/bootstrap.min.css">
     <link rel="stylesheet" href="./css/font-awesome.min.css">
     <link rel="stylesheet" href="./css/owl.carousel.css">
     <link rel="stylesheet" href="./css/owl.theme.default.min.css">

     <!-- MAIN CSS -->
     <link rel="stylesheet" href="./css/style.css">
     <style>
          .view-btn {
    background-color: #28a745; 
    color: white; 
    border: none; 
    padding: 8px 15px; 
    font-size: 16px; 
    font-weight: bold;
    border-radius: 5px;
    cursor: pointer; 
    transition: all 0.3s ease;
}

.view-btn:hover {
    background-color: #218838;
    transform: scale(1.05); 
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
}
.selected-status {
    color: green; 
    font-weight: bold; 
}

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
<body id="top" data-spy="scroll" data-target=".navbar-collapse" data-offset="50">
     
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
            <script>
    $(document).ready(function(){
        $('.dropdown-toggle').dropdown();
    });
</script>

<div class="banner" style="margin: 70px 0 0 0;">
          <p><a href="home.php">Home</a> | <span>Review Exam</span></p>
     </div>

    <div class="container">
     
        <?php
        
        $job_query = "SELECT DISTINCT d.job_id, j.job_post FROM done_exam d 
        JOIN jobs j ON d.job_id = j.id 
        WHERE d.score <> 10 AND d.employer_id = " . $_SESSION['employerid'];

$job_result = mysqli_query($con, $job_query) or die("Query Error: " . mysqli_error($con));

while ($job = mysqli_fetch_assoc($job_result)) {
echo "<h2>" . $job['job_post'] . "</h2>";
echo "<table class='table table-bordered'>";
echo "<tr style='background: #007bff; color: #f2f2f2;'>
      <th>Id</th>
      
      <th>Candidate ID</th>
      <th>Question 1</th>
      <th>Question 2</th>
      <th>Question 3</th>
      <th>Question 4</th>
      <th>Question 5</th>
      <th>Score</th>
      <th>Candidate Status</th>
      <th>Action</th>
  </tr>";

// Exam query 
$exam_query = "SELECT * FROM done_exam WHERE score <> 10 
               AND employer_id = " . $_SESSION['employerid'] . " 
               AND job_id = " . $job['job_id'] . " 
               AND (candidate_status = 'Pending' OR candidate_status = 'selected' OR candidate_status = '' OR candidate_status IS NULL)";


$exam_result = mysqli_query($con, $exam_query);

while ($row = mysqli_fetch_assoc($exam_result)) {
  echo "<tr>";
  echo "<td>" . (isset($row['id']) ? $row['id'] : 'N/A') . "</td>";
//   echo "<td>" . (isset($row['exam_id']) ? $row['exam_id'] : 'N/A') . "</td>";
  echo "<td>" . (isset($row['candidate_id']) ? $row['candidate_id'] : 'N/A') . "</td>";
  echo "<td>" . (isset($row['que1_ans']) ? $row['que1_ans'] : 'N/A') . "</td>";
  echo "<td>" . (isset($row['que2_ans']) ? $row['que2_ans'] : 'N/A') . "</td>";
  echo "<td>" . (isset($row['que3_ans']) ? $row['que3_ans'] : 'N/A') . "</td>";
  echo "<td>" . (isset($row['que4_ans']) ? $row['que4_ans'] : 'N/A') . "</td>";
  echo "<td>" . (isset($row['que5_ans']) ? $row['que5_ans'] : 'N/A') . "</td>";
  echo "<td>" . (isset($row['score']) ? $row['score'] : 'N/A') . "</td>";
  echo "<td style='color: green; font-weight: bold;'>";
if ($row['candidate_status'] == "Selected") {
    echo "<span class='selected-status'>" . $row['candidate_status'] . "</span>";
} else {
    echo $row['candidate_status'];
}
echo "</td>";

echo '<td>
    <form action="candidate_profile.php" method="post">
        <input type="hidden" name="candidate_id" value="' . $row['candidate_id'] . '">
        <input type="hidden" name="job_id" value="' . $row['job_id'] . '">
        <input type="hidden" name="source" value="review_exam"> <!-- ✅ Source Add Karo -->
        <input type="submit" name="submit" value="View Profile" class="view-btn">
    </form>
</td>';


echo "</tr>";
}
echo "</table>";
// echo "DEBUG: SQL Query = " . $exam_query . "<br>";

}

        ?>
    </div>
</body>
</html>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/jquery.js"></script>
     <script src="js/bootstrap.min.js"></script>
     <script src="js/owl.carousel.min.js"></script>
     <script src="js/smoothscroll.js"></script>
     <script src="js/custom.js"></script>