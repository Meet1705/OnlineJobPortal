<?php
session_start();
include 'config.php';

if (!isset($_SESSION['idtype']))
{
    header("Location: http://localhost/job/login.php");
    die();
}
elseif($_SESSION["idtype"] != 'candidate')
{
	header("Location: http://localhost/job/login.php");
    die();
}
?>

<?php
if(isset($_POST["submit"])){


    $img_loc = $_FILES['image']['tmp_name'];
    $img_name = $_FILES['image']['name'];
    $img_des = "images/".$img_name;
    move_uploaded_file($img_loc,"../images/".$img_name);

     $sql="UPDATE `candidate_reg` SET photo='$img_des' WHERE candidate_id=".$_SESSION["candidateid"];
     $result=mysqli_query($con,$sql);

     if($result){
          header("location:profile.php");
     }
     else{
          die(mysqli_error($con));
     }
}
$candidate_id = $_SESSION['candidateid'];
 $query = "SELECT photo FROM candidate_reg WHERE candidate_id = '$candidate_id'";
 $result = mysqli_query($con, $query);
 $r = mysqli_fetch_array($result);
 // $k = $r['photo'];

// Set profile image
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

    <title>Update Photo</title>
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
       
        .hidden{
          visibility: hidden;
        }
        .btn{
          border: 2px solid black;
          width: 280px;
          margin-right: 22px;
          background-color: #29ca63;
          font-weight: bold;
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
                         <?php

                         $qur123 = "select * from done_exam where score<>10 and candidate_id=" . $_SESSION['candidateid'];
                         $result_qur123 = mysqli_query($con, $qur123);

                         if ($r_qur123 = mysqli_num_rows($result_qur123) > 0) {
                              echo '<li><a href="applied_job.php">Applied Job</a></li>';
                         }
                         ?>
                         <?php


                         $qur123 = "select * from `selected_candidate` where candidate_id=" . $_SESSION['candidateid'];
                         $result_qur123 = mysqli_query($con, $qur123);

                         if ($r_qur123 = mysqli_num_rows($result_qur123) > 0) {
                              echo '<li><a href="Selected_for.php">Selected</a></li>';
                         }

                         ?>
                         
                         <li class="dropdown active">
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
               } elseif ($hour >= 12 && $hour < 18) {
                    $greeting = "Good Afternoon";
               } else {
                    $greeting = "Good Evening";
               }

               echo "<li class='navbar-text' style='font-size:16px; font-weight:bold; color:#333; margin-right: 75px; margin-top:24px;'>$greeting, " . htmlspecialchars($_SESSION['uname']) . "!</li>";
          }
          ?>

          <li>
               <a href="profile.php" class="plan-container">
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
          <p><a href="home.php">Home</a> | <span>Update Profile Image</span></p>
     </div>

     <center>
    <img onclick="myfun()" style="margin-top: 150px;" src="../images/buyer.jpg" height="300px"/>

     <form class="update-image" method="post" enctype="multipart/form-data">
          <input name="image" id="image1" placeholder="Photo" type="file" class="hidden"/><br />
          <input type="submit"  name="submit" value="Submit" class="btn btn-danger">
    </form>
     </center>
     <script>
          
          function myfun(){
               document.querySelector("#image1").click();
          }
     
     </script>
</br>
</br>
</br>
     <!-- FOOTER -->
     <footer id="footer">
          <div class="container">
               <div class="row">

                    <div class="col-md-4 col-sm-6">
                         <div class="footer-info">
                              <div class="section-title">
                                   <h2>Headquarter--Surat</h2>
                              </div>
                              <address>
                                   <p>126 Central Business Hub <br>Surat, PIN 395006</p>
                              </address>

                              <ul class="social-icon">
                                   <li><a href="https://www.linkedin.com/in/meet-gajera-0a45762b4/" class="fa fa-linkedin" attr="Linkedin icon"></a></li>
                                   <li><a href="https://github.com/Meet1705" class="fa fa-github"></a></li>
                                   <li><a href="https://www.instagram.com/meet_gajera._/" class="fa fa-instagram"></a></li>
                              </ul>

                              <div class="copyright-text"> 
                                   <p>Copyright &copy; 2024 Job Agency </p>
                                   
                              </div>
                         </div>
                    </div>

                    <div class="col-md-4 col-sm-6">
                         <div class="footer-info">
                              <div class="section-title">
                                   <h2>Contact Info</h2>
                              </div>
                              <address>
                                   <p>+91 87994 23604</p>
                                   <p><a href="mailto:contact@company.com">contactadmin@company.com</a></p>
                              </address>

                              <div class="footer_menu">
                                   <h2>Quick Links</h2>
                                   <ul>
                                        <li><a href="index.html">Home</a></li>
                                        <li><a href="about-us.html">About Us</a></li>
                                        <li><a href="terms.html">Terms & Conditions</a></li>
                                        <li><a href="contact.html">Contact Us</a></li>
                                   </ul>
                              </div>
                         </div>
                    </div>

                    <div class="col-md-4 col-sm-12">
                         <div class="footer-info newsletter-form">
                              <div class="section-title">
                                   <h2>Signup</h2>
                              </div>
                              <div>
                                   <div class="form-group">
                                        <form action="#" method="get">
                                             <input type="email" class="form-control" placeholder="Enter your email" name="email" id="email" required>
                                             <input type="submit" class="form-control" name="submit" id="form-submit" value="Send me">
                                        </form>
                                        <span><sup>*</sup> Please Note: - We do not spam your email.</span>
                                   </div>
                              </div>
                         </div>
                    </div>
                    
               </div>
          </div>
     </footer>

     <div class="modal fade bs-example-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
          <div class="modal-dialog" role="document">
               <div class="modal-content">
                    <div class="modal-header">
                         <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                         <h4 class="modal-title" id="gridSystemModalLabel">Book Now</h4>
                    </div>

                    <div class="modal-body">
                         <form action="#" id="contact-form">
                              <div class="row">
                                   <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Pick-up location" required>
                                   </div>

                                   <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Return location" required>
                                   </div>
                              </div>

                              <div class="row">
                                   <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Pick-up date/time" required>
                                   </div>

                                   <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Return date/time" required>
                                   </div>
                              </div>
                              <input type="text" class="form-control" placeholder="Enter full name" required>

                              <div class="row">
                                   <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Enter email address" required>
                                   </div>

                                   <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Enter phone" required>
                                   </div>
                              </div>
                         </form>
                    </div>

                    <div class="modal-footer">
                         <button type="button" class="section-btn btn btn-primary">Book Now</button>
                    </div>
               </div>
          </div>
     </div>

</body>
</html>