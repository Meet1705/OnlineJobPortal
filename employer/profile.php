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

if (!isset($_SESSION['fname']))
{
    header("Location: http://localhost/job/login.php");
    die();
}
elseif($_SESSION["idtype"] != 'employer')
{
    header("Location: http://localhost/job/login.php");
    die();
}
$employer_id = $_SESSION['employer_id'];
$query = "SELECT photo FROM employer_reg WHERE employer_id = '$employer_id'";
$result = mysqli_query($con, $query);
$r = mysqli_fetch_array($result);
// $k = $r['photo'];

// Set profile image
$profile_image = (!empty($r['photo']) && $r['photo'] !== "images/") ? "http://localhost/job/" . $r['photo'] : "http://localhost/job/images/buyer.jpg";

?>

<html>

<head>

	<title>Profile Page</title>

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
		.panel-info>.panel-heading{
			color: #fff;
    		background-color: #29ca8e;
    		border-color: #000;
		}
		.row-soni{
			display: flex;
    		align-items: center;
    		justify-content: center;
    		flex-direction: column;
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
          <p><a href="home.php">Home</a> | <span>Employer Profile</span></p>
     </div>

	<?php  
								
								$str = "select * from employer_reg where employer_id=".$_SESSION['employerid'];
								$result = mysqli_query($con,$str);
								$r = mysqli_fetch_array($result);

								$a = $_SESSION["employerid"];
								$b = $_SESSION["fname"];
                                        $c = $_SESSION["lname"];
								$d = $_SESSION["address"];
								$e = $_SESSION["mobile"];
                              	     $f = $_SESSION["email"];
                              	     $g = $_SESSION["uname"];
                                        $h = $_SESSION["pincode"];
                                        $k = $r['photo'];
								$city = $r['city'];
								$state = $r['state'];


                                // select city name from city master table
                                  $city_str = "select * from citymaster where cityid=$city";
                                  $city_result = mysqli_query($con,$city_str);
                                  $city_r = mysqli_fetch_array($city_result);
  
                                  $i = $city_r["cityname"]; 
                                    
                                  
                                  // select state name from state master table
                                  $state_str = "select * from statemaster where stateid=$state";
                                  $state_result = mysqli_query($con,$state_str);
                                  $state_r = mysqli_fetch_array($state_result);
  
  
                                  $j = $state_r["statename"];
								
				
		
							?>
							<br>
							<br>
							<br>
							<br>
							<br>
							
							<div class="container">
		<div
			class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xs-offset-0 col-sm-offset-0 col-md-offset-3 col-lg-offset-3 toppad">

			<div class="panel panel-info">
				<div class="panel-heading">
					<h1 class="panel-title" align="center">Your Profile</h1>
				</div>
				<div class="panel-body">
					<div class="row-soni">
						<br>
						<?php
                              $profile_image = (!empty($r['photo']) && $r['photo'] !== "images/") ? "http://localhost/job/" . $r['photo'] : "http://localhost/job/images/buyer.jpg";
                              ?>
                              <img src="<?php echo $profile_image; ?>" height="100px">

						<br>
						<br>
						
						<div class=" col-md-9 col-lg-9 ">
	
							<table class="table table-user-information">
								
								<tbody>
									<tr>
										<th>Id </th>
										<td>
											<?php  echo $a;  ?>
										</td>
									</tr>
							

									<tr>
										<th>First Name </th>
										<td>
											<?php  echo $b;  ?>
										</td>
									</tr>

									<tr>
										<th>Last Name </th>
										<td>
											<?php  echo $c;  ?>
										</td>
									</tr>


									<tr>
										<th>Address </th>
										<td>
											<?php  echo $d;  ?>
										</td>
									</tr>


									<tr>
										<th>Mobile No </th>
										<td>
											<?php  echo $e;  ?>
										</td>
									</tr>


									<tr>
										<th>Email </th>
										<td>
											<?php  echo $f;  ?>
										</td>
									</tr>


									<tr>
										<th>User Name </th>
										<td>
											<?php  echo $g;  ?>
										</td>
									</tr>


									<tr>
										<th>Pincode </th>
										<td>
											<?php  echo $h;  ?>
										</td>
									</tr>

									<tr>
										<th>City </th>
										<td>
											<?php  echo $i;  ?>
										</td>
									</tr>

									<tr>
										<th>State </th>
										<td>
											<?php  echo $j;  ?>
										</td>
									</tr>

									

									

								</tbody>
								
							</table>
		

						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
	</div>

	<br>
	<br>
	<br>
	<br>
	<br>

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
	<script src="js/jquery.js"></script>
     <script src="js/bootstrap.min.js"></script>
     <script src="js/owl.carousel.min.js"></script>
     <script src="js/smoothscroll.js"></script>
     <script src="js/custom.js"></script>


</body>

</html>
