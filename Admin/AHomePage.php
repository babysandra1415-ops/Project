<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
$selSeller="select COUNT(*) as total_seller from tbl_seller where seller_status=1";
$selRow=$Con->query($selSeller);
$selData=$selRow->fetch_assoc();



$selUser="select COUNT(*) as total_user from tbl_user";
$userRow=$Con->query($selUser);
$userData=$userRow->fetch_assoc();

$selInfo="select COUNT(*) as total_information from tbl_information i WHERE i.information_status=1 OR i.information_status=3";
$infoRow=$Con->query($selInfo);
$infoData=$infoRow->fetch_assoc();

$selComp="select COUNT(*) as total_complaint from tbl_complaint c WHERE c.complaint_status=1 OR c.complaint_status=2 OR c.complaint_status=0";
$compRow=$Con->query($selComp);
$compData=$compRow->fetch_assoc();


$selFeed="select COUNT(*) as total_feedback from tbl_feedback f";
$feedRow=$Con->query($selFeed);
$feedData=$feedRow->fetch_assoc();

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Oasis-Online Botanical Garden</title>
  <link rel="shortcut icon" type="image/png" href="../Assets/Templates/Main/img/core-img/favicon.ico" />
  <link rel="stylesheet" href="../Assets/Templates/Admin/assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!--  App Topstrip -->
    <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
     

    </div>
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="AHomePage.php" class="text-nowrap logo-img">
            <img src="../Assets/Templates/Main/img/core-img/oasis.png" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-6"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <iconify-icon icon="solar:menu-dots-linear" class="nav-small-cap-icon fs-4"></iconify-icon>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="AHomePage.php" aria-expanded="false">
                <i class="ti ti-atom"></i>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <!-- ---------------------------------- -->
            <!-- Dashboard -->
            <!-- ---------------------------------- -->
            <!-- <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="AdminRegistration.php" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-aperture"></i>
                  </span>
                  <span class="hide-menu">AddAdmin</span>
                </div>
                
              </a>
            </li> -->
            <li class="sidebar-item" >
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Seller</span>
                </div>
                
              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="ViewSeller.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">SellerList</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="SAccept.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Accepted</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="SReject.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Rejected</span>
                    </div>
                    
                  </a>
                </li>
               </ul>
                  <li class="sidebar-item">
              <a class="sidebar-link justify-content-between"  
                href="UserList.php" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-aperture"></i>
                  </span>
                  <span class="hide-menu">Users</span>
                </div>
                
              </a>
            </li>
             <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Blog</span>
                </div>
                
              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="Information.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">YourBlogs</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="Information.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">AddBlog</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="ViewInfo.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">BlogApproval</span>
                    </div>
                    
                  </a>
                </li>
               </ul>
            <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">Add</span>
                </div>
                
              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="Category.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Category</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="Subcategory.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Subcategory</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="Plant.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Plant</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="District.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">District</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="Place.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Place</span>
                    </div>
                    
                  </a>
                </li>
               
</ul>

 <li class="sidebar-item">
              <a class="sidebar-link justify-content-between has-arrow" href="javascript:void(0)" aria-expanded="false">
                <div class="d-flex align-items-center gap-3">
                  <span class="d-flex">
                    <i class="ti ti-layout-grid"></i>
                  </span>
                  <span class="hide-menu">More</span>
                </div>
                
              </a>
              <ul aria-expanded="false" class="collapse first-level">
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="Viewcomplaint.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Complaints</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="Viewfeedback.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">Feedback</span>
                    </div>
                    
                  </a>
                </li>
                <li class="sidebar-item">
                  <a class="sidebar-link justify-content-between"  
                    href="Repliedcomplaint.php">
                    <div class="d-flex align-items-center gap-3">
                      <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                      </div>
                      <span class="hide-menu">RepliedComplaints</span>
                    </div>
                    
                  </a>
                </li></ul>
               <li class="sidebar-item">
              <a class="sidebar-link" href="../User/Logout.php" aria-expanded="false">
                <i class="ti ti-atom"></i>
                <span class="hide-menu">Logout</span>
              </a>
            </li></nav> 

                 

            
                
            
            
            
            
            
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <div class="body-wrapper-inner">
        <div class="container-fluid">
          <!--  Row 1 -->
          <div class="row">
            
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                 
                  <div class="table-responsive mt-4">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">

                      <tbody>
                        <tr>
                          
                          
                          <td class="px-0">
                            <span class="badge bg-info">Accepted Seller</span>
                          </td>
                          <td class="px-0 text-dark fw-medium text-end">
                           <?php echo $selData['total_seller'] ?>
                          </td>
                        </tr>
                        <tr>
                          
                         
                          <td class="px-0">
                            <span class="badge text-bg-primary">Total Users</span>
                          </td>
                          <td class="px-0 text-dark fw-medium text-end">
                          <?php echo $userData['total_user'] ?>
                          </td>
                        </tr>
                        <tr>
                          
                          
                          <td class="px-0">
                            <span class="badge bg-warning">Blogs</span>
                          </td>
                          <td class="px-0 text-dark fw-medium text-end">
                             <?php echo $infoData['total_information'] ?>
                          </td>
                        </tr>
                        <tr>
                          
                          
                          <td class="px-0">
                            <span class="badge bg-danger">Unresolved complaints</span>
                          </td>
                          <td class="px-0 text-dark fw-medium text-end">
                           <?php echo $compData['total_complaint'] ?>
                          </td>
                        </tr>
                        <tr>
                          
                         
                          <td class="px-0">
                            <span class="badge bg-success">Feedbacks</span>
                          </td>
                          <td class="px-0 text-dark fw-medium text-end">
                             <?php echo $feedData['total_feedback'] ?>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            
          <div class="py-6 px-6 text-center">
            <!-- <p class="mb-0 fs-4">Design and Developed by <a href="#"
                class="pe-1 text-primary text-decoration-underline">Wrappixel.com</a> Distributed by <a href="https://themewagon.com" target="_blank" >ThemeWagon</a></p> -->
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="../Assets/Templates/Admin/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../Assets/Templates/Admin/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../Assets/Templates/Admin/assets/js/sidebarmenu.js"></script>
  <script src="../Assets/Templates/Admin/assets/js/app.min.js"></script>
  <script src="../Assets/Templates/Admin/assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../Assets/Templates/Admin/assets/libs/simplebar/dist/simplebar.js"></script>
  <script src="../Assets/Templates/Admin/assets/js/dashboard.js"></script>
  <!-- solar icons -->
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
</body>

</html>