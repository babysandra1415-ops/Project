<?php 
include("../Assets/Connection/Connection.php");
session_start();

if(isset($_POST['btn_submit']))
{
	$Email=$_POST['txt_email'];
	$Password=$_POST['txt_password'];
	
	$selQry="select * from tbl_user where user_email='".$Email."' AND user_password='".$Password."'";
	$row=$Con->query($selQry);
	
	$selQry="select * from tbl_seller where seller_email='".$Email."' AND seller_password='".$Password."'";
	$Sellerrow=$Con->query($selQry);
	
	$selQry="select * from tbl_admin where admin_email='".$Email."' AND admin_password='".$Password."'";
	$Adminrow=$Con->query($selQry);
	
	if($data=$row->fetch_assoc())
	{
		$_SESSION['uid']=$data['user_id'];
		$_SESSION['uname']=$data['user_name'];
		header("location:../User/Homepage.php");
	}
	
	else if($sellerdata=$Sellerrow->fetch_assoc())
	{
		  if($sellerdata['seller_status'] == 1)
        {
            $_SESSION['sid'] = $sellerdata['seller_id'];
            $_SESSION['sname'] = $sellerdata['seller_name'];
            header("location:../Seller/SHomepage.php");
        }
        else if($sellerdata['seller_status'] == 2)
        {
           ?>
        <script>
		alert("Your registration is rejected");
		window.location="Login.php";
       </script>
        <?php
        }
        else if($sellerdata['seller_status'] == 0)
        {
           ?>
        <script>
		alert("Your registration is Pending");
		window.location="Login.php";
       </script>
        <?php
        }
	}
	else if($admindata=$Adminrow->fetch_assoc())
	{
		
		$_SESSION['aid']=$admindata['admin_id'];
		$_SESSION['aname']=$data['admin_name'];
		header("location:../Admin/AHomepage.php");
}
	
	else
	{
		?>
        <script>
		alert("Invalid Login");
		window.location="Login.php";
       </script>
        <?php
    }
}
?>
<?php include("GHead.php");?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #fff;
      margin: 0;
      padding: 0;
    }
    .login-card {
      max-width: 400px;
      margin: 80px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0px 6px 16px rgba(0,0,0,0.15);
      padding: 40px;
      text-align: center;
    }
    .login-card h1 {
      margin-bottom: 25px;
      color: #2e7d32;
      font-size: 28px;
    }
    .login-card input[type="email"],
    .login-card input[type="password"] {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }
    .login-card input[type="submit"] {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      background: #4CAF50;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 18px;
      cursor: pointer;
      transition: 0.3s;
    }
    .login-card input[type="submit"]:hover {
      background: #388e3c;
    }
    .login-card .links {
      margin-top: 20px;
      font-size: 14px;
    }
    .login-card .links a {
      color: #4CAF50;
      text-decoration: none;
      margin: 0 8px;
    }
    .login-card .links a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h1>Login</h1>
    <form action="" method="post">
      <input type="email" name="txt_email" id="txt_email" placeholder="Enter Your Email" required>
      <input type="password" name="txt_password" id="txt_password" placeholder="Enter Your Password" required>
      <input type="submit" name="btn_submit" id="btn_submit" value="Login">
    </form>
    <div class="links">
      <a href="SellerRegistration.php">New Seller</a> | 
      <a href="UserRegistration.php">New User</a>
    </div>
  </div>

</body>
</html>

<?php include("GFoot.php");?>