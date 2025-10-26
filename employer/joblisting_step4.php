<?php
session_start();
include 'config.php';

if (!isset($_SESSION['idtype']))
{
    header("Location: http://localhost/job/login.php");
    die();
}
elseif($_SESSION["idtype"] != 'employer')
{
	header("Location: http://localhost/job/login.php");
    die();
}
?>

<?php

if($_SESSION["step"] > 3){
  header("location:joblisting_step5.php");
}
else if($_SESSION["step"] < 3){
  header("location:joblisting_step3.php");
}
else{


if(isset($_POST["submit"])){

    $Que2 = $_POST["Que2"];
    $que2_optA = $_POST["que2_optA"];
    $que2_optB = $_POST["que2_optB"];
    $que2_optC = $_POST["que2_optC"];
    $que2_optD = $_POST["que2_optD"];
    $que2_Ans  = $_POST["que2_ans"];

    $employer_id = $_SESSION["employerid"];
    $job_id = $_SESSION["Job_id"];
    
    $sql = "UPDATE `exam` SET `que2`='$Que2',`que2_optA`='$que2_optA',`que2_optB`='$que2_optB',`que2_optC`='$que2_optC',`que2_optD`='$que2_optD',`que2_Ans`='$que2_Ans',`step`='4' WHERE `job_id` = '$job_id' and `step`=3 and `employer_id`=".$_SESSION["employerid"];

    $result = mysqli_query($con,$sql);

     if($result){

      $sql2 = "UPDATE `jobs` SET `step`='4' WHERE `step`='3' and `employer_id`=$employer_id";
      $result2 = mysqli_query($con,$sql2);
  
        $_SESSION["step"]=4;
        header("location:joblisting_step5.php");
      }
     else{
          die(mysqli_error($con));
     }
}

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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="./css/style.css">

    <title>Job Listiing 4</title>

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
                    <li class="active"><a href="home.php">Jobs</a></li>
                    <li><a href="blog-posts.php">Blog</a></li>
                    <li><a href="review_exam.php">Review Exam</a></li>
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
          <p><a href="joblisting_step3.php">Back</a> | <span>Adding Job Details :- Step 4</span></p>
     </div>


<html>
<body>
<div class="container">
<form class="well form-horizontal" action="" method="post" id="contact_form" style="margin-top: 50px;">
<fieldset>
<legend><center><h3 class="agileits_head">Exam Details</h3></center></legend>


<div>
  <div class="form-group">
    <label class="col-md-4 control-label">Question 2</label>  
    <div class="col-md-4 inputGroupContainer">
      <div class="input-group">
        <span class="input-group-addon"><i class="glyphicon glyphicon-education"></i></span>
        <textarea style="resize:none;" name="Que2" id="" cols="30" rows="5" placeholder="Description" class="form-control" required></textarea>
      </div>
    </div>
  </div>

  <div class="form-group">
    <label class="col-md-4 control-label">Option A</label>  
    <div class="col-md-4 inputGroupContainer">
      <div class="input-group">
        <span class="input-group-addon"><i class="glyphicon glyphicon-education"></i></span>
        <input  name="que2_optA" placeholder="Job Post" class="form-control"  type="text" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <label class="col-md-4 control-label">Option B</label>  
    <div class="col-md-4 inputGroupContainer">
      <div class="input-group">
        <span class="input-group-addon"><i class="glyphicon glyphicon-education"></i></span>
        <input  name="que2_optB" placeholder="Job Post" class="form-control"  type="text" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <label class="col-md-4 control-label">Option C</label>  
    <div class="col-md-4 inputGroupContainer">
      <div class="input-group">
        <span class="input-group-addon"><i class="glyphicon glyphicon-education"></i></span>
        <input  name="que2_optC" placeholder="Job Post" class="form-control"  type="text" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <label class="col-md-4 control-label">Option D</label>  
    <div class="col-md-4 inputGroupContainer">
      <div class="input-group">
        <span class="input-group-addon"><i class="glyphicon glyphicon-education"></i></span>
        <input  name="que2_optD" placeholder="Job Post" class="form-control"  type="text" required>
      </div>
    </div>
  </div>

  <div class="form-group">
    <label class="col-md-4 control-label">Answer</label>  
    <div class="col-md-4 inputGroupContainer">
      <div class="input-group">
        <span class="input-group-addon"><i class="glyphicon glyphicon-education"></i></span>
        <input  name="que2_ans" placeholder="Job Post" class="form-control"  type="text" required>
      </div>
    </div>
  </div>
</div>

<div class="form-group">
  <label class="col-md-4 control-label"></label>
  <div class="col-md-4">
    <center>
						<input type="submit"  name="submit" value="Submit" class="btn btn-success">
					</center>
  </div>
</div>

</fieldset>
</form>

</div>
</div>
</body>
</html>


<script src="./js/jquery.js"></script>
     <script src="./js/bootstrap.min.js"></script>
     <script src="./js/owl.carousel.min.js"></script>
     <script src="./js/smoothscroll.js"></script>
     <script src="./js/custom.js"></script>

</body>

</html>
<script src="./js/jquery.js"></script>
     <script src="./js/bootstrap.min.js"></script>
     <script src="./js/owl.carousel.min.js"></script>
     <script src="./js/smoothscroll.js"></script>
     <script src="./js/custom.js"></script>