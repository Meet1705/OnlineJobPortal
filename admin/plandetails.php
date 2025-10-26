<?php
session_start();
if (!isset($_SESSION['name'])) {
   header("Location: http://localhost/job/admin/dashboard.php");
   die();
} elseif ($_SESSION["type"] != 'admin') {
   header("Location: http://localhost/job/admin/dashboard.php");
   die();
}
?>
<!DOCTYPE HTML>
<html>

<head>
   <title>Pending Employer</title>
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

   <link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
   <!-- Custom CSS -->
   <link href="css/style.css" rel='stylesheet' type='text/css' />
   <link rel="stylesheet" type="text/css" href="css/table-style.css" />
   <link rel="stylesheet" href="css/morris.css" type="text/css" />
   <!-- Graph CSS -->
   <link href="css/font-awesome.css" rel="stylesheet">
   <!-- jQuery -->
   <script src="js/jquery-2.1.4.min.js"></script>
   <!-- //jQuery -->
   <link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css' />
   <link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
   <link rel="stylesheet" href="css/icon-font.min.css" type='text/css' />
   <!-- site css -->
   <link rel="stylesheet" href="style.css" />
   <link rel="stylesheet" href="css/style.css" />
   <link rel="stylesheet" href="css/style1.css" />
   <!-- responsive css -->
   <link rel="stylesheet" href="css/responsive.css" />
   <!-- color css -->
   <link rel="stylesheet" href="css/colors.css" />
   <!-- select bootstrap -->
   <link rel="stylesheet" href="css/bootstrap-select.css" />
   <!-- scrollbar css -->
   <link rel="stylesheet" href="css/perfect-scrollbar.css" />
   <!-- custom css -->
   <link rel="stylesheet" href="css/custom.css" />
   <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
      table th,
      table td {
         padding: 5px 10px;
         text-align: left;
      }
   </style>
</head>

<body class="dashboard dashboard_1">
   <div class="full_container">
      <div class="inner_container">
         <!-- Sidebar  -->
         <nav id="sidebar">
            <div class="sidebar_blog_1">
               <div class="sidebar-header">
                  <div class="logo_section">
                     <a href="index.php"><img class="logo_icon img-responsive" src="images/logo/logo_icon.png" alt="#" /></a>
                  </div>
               </div>
               <div class="sidebar_user_info">
                  <div class="icon_setting"></div>
                  <div class="user_profle_side">
                     <div class="user_img"><img class="img-responsive" src="images/layout_img/logo.png" alt="#" /></div>
                     <div class="user_info">
                        <h6>Admin </h6>
                        <p><span class="online_animation"></span> Online</p>
                     </div>
                  </div>
               </div>
            </div>
            <div class="sidebar_blog_2">
               <h4>Build Your Career..! <span> 😀 </span></h4>
               <ul class="list-unstyled components">
                  <li class="active"><a href="dashboard.php"><i class="fa fa-dashboard yellow_color"></i> <span>Dashboard</span></a></li>

                  <li><a href="widgets.php"><i class="fa fa-user orange_color"></i> <span>Admin Profile</span></a></li>
                  <li>
                     <a href="#apps" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-list-ul blue2_color"></i> <span>Master</span></a>
                     <ul class="collapse list-unstyled" id="apps">
                        <li><a href="state.php">> <span>State Master</span></a></li>
                        <li><a href="city.php">> <span>City Master</span></a></li>

                     </ul>
                  </li>


                  <li class="active">
                     <a href="#additional_page" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-clone yellow_color"></i> <span>Pending Request</span></a>
                     <ul class="collapse list-unstyled" id="additional_page">
                        
                        <li>
                           <a href="panding_employer.php">> <span>Panding Employer</span></a>
                        </li>
                     </ul>
                  </li>


                  <li>
                     <a href="#element" data-toggle="collapse" aria-expanded="false" class="dropdown-toggle"><i class="fa fa-list-ul "></i> <span>Reports</span></a>
                     <ul class="collapse list-unstyled" id="element">
                        <li><a href="reg_candidate.php">> <span>Registered Candidate</span></a></li>
                        <li><a href="reg_employer.php">> <span>Registered Employer</span></a></li>
                        <li><a href="apply.php">> <span>Apply Job</span></a></li>

                     </ul>
                  </li>
                  <li>
                        <a href="plandetails.php">
                        <i class="fa fa-wallet white_color"></i> <span>Plan Details</span></a>
                     </li>
                  <li><a href="media_gallery.php"><i class="fa fa-object-group blue2_color"></i> <span>Job Listing</span></a></li>

                  <li>
                     <a href="contactmessages.php">
                        <i class="fa fa-paper-plane red_color"></i> <span>Feedback</span></a>
                  </li>

                  <li><a href="logout.php"><i class="fa fa-sign-out"></i> <span>Log-Out</span></a></li>
               </ul>
            </div>
         </nav>
         <!-- end sidebar -->
         <!-- right content -->
         <div id="content">
            <!-- topbar -->
            <div class="topbar">
               <nav class="navbar navbar-expand-lg navbar-light">
                  <div class="full">
                     <button type="button" id="sidebarCollapse" class="sidebar_toggle"><i class="fa fa-bars"></i></button>
                     <div class="logo_section">
                        <br>
                        <h1 class="text-center" style="font-style: italic; color:white">Job Needers</h1>
                     </div>
                     <div class="right_topbar">
                        <div class="icon_info">
                           <ul>
                              <li><a href="contactmessages.php"><i class="fa fa-envelope-o"></i></a></li>
                              <li><a href="logout.php"><i class="fa fa-sign-out"></i></a></li>
                           </ul>

                        </div>
                     </div>
                  </div>
               </nav>
            </div>


            <!-- jQuery -->
            <script src="js/jquery.min.js"></script>
            <script src="js/popper.min.js"></script>
            <script src="js/bootstrap.min.js"></script>
            <!-- wow animation -->
            <script src="js/animate.js"></script>
            <!-- select country -->
            <script src="js/bootstrap-select.js"></script>
            <!-- owl carousel -->
            <script src="js/owl.carousel.js"></script>
            <!-- chart js -->
            <script src="js/Chart.min.js"></script>
            <script src="js/Chart.bundle.min.js"></script>
            <script src="js/utils.js"></script>
            <script src="js/analyser.js"></script>
            <!-- nice scrollbar -->
            <script src="js/perfect-scrollbar.min.js"></script>
            <script>
               var ps = new PerfectScrollbar('#sidebar');
            </script>
            <!-- custom js -->
            <script src="js/chart_custom_style1.js"></script>
            <script src="js/custom.js"></script>
</body>

</html>
<ol class="breadcrumb">
   <li class="breadcrumb-item"><a style='background: #fff !important;' href="dashboard.php">Home</a><i class="fa fa-angle-right"></i>Plan Details</li>
</ol>
<div class="grid-form1">
   <h3 id="form-horizontal">Plan Details</h3>
   <?php include 'config.php';
   $totalPlansQuery = "SELECT COUNT(*) AS total_plans FROM user_plans"; 
   $totalPlansResult = mysqli_query($con, $totalPlansQuery);
   $totalPlansRow = mysqli_fetch_assoc($totalPlansResult);
   $totalPlansCount = $totalPlansRow['total_plans'];
   echo "<h4 style='text-align:right'>Number of Plan Details found: $totalPlansCount</h4>";   ?>
   <hr>
   <div class="tab-conten">
      <form class="form-horizontal" method="post" action="addebook.php">

      </form>



      <div class="container">
    <div class="row">
        <div class="col m-auto">
            <div class="card mt-5">
                <b>
                    <table id="table">
                        <tr>
                            <th> Employer ID </th>
                            <th> Plan ID</th>
                            <th> Employer Name </th>
                            <th> Payment ID</th>
                            <th> Plan Name</th>
                            <th> Purchase Date</th>
                            <th> Expiry Date</th>
                        </tr>

                        <?php

                        $query = "SELECT up.employer_id, er.f_name, er.l_name, up.plan_id, up.payment_id, up.purchase_date, up.expiry_date, p.plan_name 
                                  FROM user_plans up
                                  JOIN employer_reg er ON up.employer_id = er.employer_id
                                  JOIN plans p ON up.plan_id = p.id";
                        
                        $result = mysqli_query($con, $query);

                        while ($row = mysqli_fetch_array($result)) {
                            echo "<tr>";
                            echo "<td>" . $row['employer_id'] . "</td>";
                            echo "<td>" . $row['plan_id'] . "</td>";
                            echo "<td>" . $row['f_name'] . " " . $row['l_name'] . "</td>"; // Employer Name (First + Last)
                            echo "<td>" . $row['payment_id'] . "</td>";
                            echo "<td>" . $row['plan_name'] . "</td>";
                            echo "<td>" . $row['purchase_date'] . "</td>";
                            echo "<td>" . $row['expiry_date'] . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </table>
                </b>
            </div>
        </div>
    </div>
</div>
