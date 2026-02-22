
<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if(isset($_POST['search']))
{ ?>
<li><a href="about-us.php">About us</a></li>
<?php
$sdata=$_POST['searchdata']; ?>

  
  <p>. </p>
  <p>. </p>
  <p>. </p>
  <p>. </p>
  <p>. </p>
  <h4 align="center">Result against "<?php echo $sdata;?>" </h4>
                                    <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                                        <thead>
                                            <th>ID</th>
                                            <th>Booking No</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Mobile No</th>
                                            <th>PickupLoc</th>
                                            <th>Destination</th>
                                            <th>PickupDate</th>
                                            <th>PickupTime</th>
                                            <th>DateofRequest</th>
                                            <th>Remark</th>
                                            <th>Status</th>
                                            <th>AssignTo</th>
                                            <th>UpdationDate</th>
                                        </thead>

                                       
                                        <tbody>
                                            <tr>
                                               <?php
                                               #$did=$_SESSION['vamsdid'];
$sql="SELECT * from  tblbook where BookingNumber like '$sdata%' || PhoneNumber like '$sdata%'";
$query = $dbh -> prepare($sql);
#$query-> bindParam(':did', $did, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                                        
                                        <td><?php echo htmlentities($cnt);?></td>
                                        <td><?php  echo htmlentities($row->BookingNumber);?></td>
                                        <td><?php  echo htmlentities($row->Name);?></td>                                       
                                        <td><?php  echo htmlentities($row->Email);?></td>
                                        <td><?php  echo htmlentities($row->PhoneNumber);?></td>
                                        <td><?php  echo htmlentities($row->PickupLoc);?></td>
                                        <td><?php  echo htmlentities($row->Destination);?></td>
                                        <td><?php  echo htmlentities($row->PickupDate);?></td>
                                        <td><?php  echo htmlentities($row->PickupTime);?></td>
                                        <td><?php  echo htmlentities($row->DateofRequest);?></td>

                                        <?php if($row->Remark==""){ ?>
                                        <td><?php echo "No Remark"; ?></td>
                                        <?php } 
                                        else { ?>                  
                                        <td><?php  echo htmlentities($row->Remark);?></td>
                                        <?php } ?>

                                        <?php if($row->Status==""){ ?>
                                        <td><?php echo "-"; ?></td>
                                        <?php } 
                                        else { ?>                  
                                        <td><?php  echo htmlentities($row->Status);?></td>
                                        <?php } ?>

                                        <?php if($row->AssignTo==""){ ?>
                                        <td><?php echo "Not Assign"; ?></td>
                                        <?php } 
                                        else { ?>                  
                                        <td><?php  echo htmlentities($row->AssignTo);?></td>
                                        <?php } ?>

                                        <td><?php  echo htmlentities($row->UpdationDate);?></td>
                                            </tr>
                                        <?php 
$cnt=$cnt+1;
} } else { ?>
  <tr>
   <td colspan="14">  <h4>No record found against this search</h4></td>

  </tr>
  <?php } 

}

?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
               
            </div>
        </div>
    </div>


<!-- Jquery Core Js --> 
<script src="../assets/bundles/libscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js --> 
<script src="../assets/bundles/vendorscripts.bundle.js"></script> <!-- Lib Scripts Plugin Js --> 

<!-- Jquery DataTable Plugin Js --> 
<script src="../assets/bundles/datatablescripts.bundle.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.flash.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="../assets/vendor/jquery-datatable/buttons/buttons.print.min.js"></script>

<script src="../assets/js/theme.js"></script><!-- Custom Js --> 
<script src="../assets/js/pages/tables/jquery-datatable.js"></script>
</body>
</html><?php 

?><!DOCTYPE html>
<html class="no-js" lang="zxx">
    <head>
        <!-- Basic page needs
        ============================================ -->
        
        <title>VBAMS || Search Request Form </title>
       

        <!-- ============== All CSS ================ -->
        <!-- normalize css
        ============================================ -->
        <link rel="stylesheet" href="css1/normalize.css">

        <!-- animate css
        ============================================ -->
        <link rel="stylesheet" href="css1/animate.css">

        <!-- bootstrap css
        ============================================ -->
        <link rel="stylesheet" href="css1/bootstrap.min.css">

        <!-- meanmenu css
        ============================================ -->
        <link rel="stylesheet" href="css1/meanmenu.min.css">

        <!-- font-awesome css
        ============================================ -->
        <link rel="stylesheet" href="css1/font-awesome.min.css">

        <!-- icofont css
        ============================================ -->
        <link rel="stylesheet" href="css1/icofont.css">

        <!-- change-text css
        ============================================ -->
        <link rel="stylesheet" href="css1/change-text.css">

        <!-- YTPlayer css
        ============================================ -->
        <link rel="stylesheet" href="css1/jquery.mb.YTPlayer.min.css">

        <!-- main css
        ============================================ -->
        <link rel="stylesheet" href="css1/main.css">

        <!-- owl.carousel css
        ============================================ -->
        <link rel="stylesheet" href="css1/owl.carousel.css">
        <link rel="stylesheet" href="css1/owl.theme.css">
        <link rel="stylesheet" href="css1/owl.transitions.css">

        <!-- nivo-slider css
        ============================================ -->
        <link rel="stylesheet" href="lib/css/nivo-slider.css">
        <link rel="stylesheet" href="lib/css/preview.css">

        <!-- style css
        ============================================ -->
        <link rel="stylesheet" href="style.css">

        <!-- responsive css
        ============================================ -->
        <link rel="stylesheet" href="css1/responsive.css">

        <!-- modernizr js
        ============================================ -->
        <script src="js/vendor/modernizr-2.8.3.min.js"></script>
    </head>
    <body>
        <!--[if lt IE 8]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->

     <?php include_once('includes/header.php');?>
        <!-- page title area start -->
        <div class="page-title-area overlay">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <!-- page title start -->
                        <div class="page-title">
                            <h2>Search Request</h2>
                        </div>
                        <!-- page title end -->
                        <!-- page title menu start -->
                        <div class="page-title-menu">
                            <ul>
                                <li><a href="index.php">Home</a> <span> / </span> </li>
                                <li><a href="search-request.php">Search Form</a></li>
                        
                            </ul>
                        </div>
                        <!-- page title menu end -->
                    </div>
                </div>
            </div>
        </div>
        <!-- page title area end -->
        <!-- checkout area start -->
        <div class="checkout-area section-padding">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <!-- client address start -->
                        <div class="client-address">
                            <!-- section title start -->
                            <div class="section-small-title">
                                <h3>Enter Mobile Number Or Booking Number</h3>
                        
                            </div>
                            <!-- section title start -->
                            <!-- client address form -->
                            <div class="client-address-form">
                                <form action="" method="post">

                                   <input type="text" placeholder="Search.." name="searchdata" required="true">

                                   <div class="form-btn">
                                <div class="shopping-button">
                           <div class="form-btn">
                                <button class="submit-btn"  name="search">Search Now</button>
                            </div>
                        </div>
                            </div>
                                </form>
                            </div>
                        </div>
                        <!-- client address end -->
                    </div>
                   
                </div>
            </div>
        </div>
        <!-- checkout area end -->
      <?php include_once('includes/footer.php');?>

        <!-- ============== All JS ================ -->
        <!-- jquery js
        =========================================== -->
        <script src="js/vendor/jquery-1.12.0.min.js"></script>

        <!-- bootstrap js
        =========================================== -->
        <script src="js/bootstrap.min.js"></script>

        <!-- meanmenu js
        =========================================== -->
        <script src="js/jquery.meanmenu.js"></script>

        <!-- scrollUp js
        =========================================== -->
        <script src="js/jquery.scrollUp.min.js"></script>

        <!-- wow js
        =========================================== -->
        <script src="js/wow.min.js"></script>

        <!-- owl.carousel js
        =========================================== -->
        <script src="js/owl.carousel.min.js"></script>

        <!-- change-text js
        =========================================== -->
        <script src="js/change-text.js"></script>

        <!-- YTPlayer js
        =========================================== -->
        <script src="js/jquery.mb.YTPlayer.min.js"></script>

        <!-- textillate js
        =========================================== -->
        <script src="js/jquery.lettering.js"></script>
        <script src="js/jquery.textillate.js"></script>

        <!-- nivo.slider js
        =========================================== -->
        <script src="lib/js/jquery.nivo.slider.js"></script>
        <script src="lib/home.js"></script>

        <!-- plugins js
        =========================================== -->
        <script src="js/plugins.js"></script>

        <!-- main js
        =========================================== -->
        <script src="js/main.js"></script>
    </body>
</html>