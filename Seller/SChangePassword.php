<?php
include("../Assets/Connection/Connection.php");
session_start();
if(isset($_POST['btn_submit']))
{
	$Old=$_POST['txt_opassword'];
	$New=$_POST['txt_npassword'];
	$Confirm=$_POST['txt_rpassword'];
	$selQry="select * from tbl_seller where seller_id='".$_SESSION['sid']."'";
	$row=$Con->query($selQry);
	$data=$row->fetch_assoc();
	$Pass=$data['seller_password'];
	if($Pass == $Old)
	{
		if($New == $Confirm)
		{
			$upQry="update tbl_seller set seller_password='".$New."' where seller_id='".$_SESSION['sid']."'";
			if($Con->query($upQry))
			{
				?>
                <script>
				alert("Password Changed");
				window.location="../Guest/Login.php";
                </script>
                <?php 
			}
		}
		else
		{
			?>
                <script>
				alert("Password not Changed");
				window.location="../Seller/SChangePassword.php";
                </script>
                <?php 
		}
		    }
    else
	    {
				?>
                <script>
				alert("Password incorrect");
				window.location="../Seller/SellerProfile.php";
                </script>
				<?php 
	     }	
  
	 
}
?>
<?php include("SHead.php");?>


<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Change Seller Password</title>
<style>
    body {
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #fff;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        margin-top: 100px; /* space below navbar */
        font-size: 28px;
        color: #2e7d32;
    }

    .form-container {
        max-width: 500px;
        margin: 30px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        padding: 40px 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 6px;
        color: #222;
    }

    .form-group input {
        width: 100%;
        padding: 10px;
        font-size: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        transition: 0.3s;
    }

    .form-group input:focus {
        border-color: #2e7d32;
        outline: none;
        box-shadow: 0 0 6px rgba(46,125,50,0.3);
    }

    .form-actions {
        text-align: center;
        margin-top: 25px;
    }

    .form-actions input {
        background-color: #2e7d32;
        color: white;
        padding: 10px 25px;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        margin: 0 8px;
        transition: 0.3s;
    }

    .form-actions input[type="reset"] {
        background-color: #d31f1fff;
    }

    .form-actions input:hover {
        opacity: 0.9;
    }
</style>
</head>

<body>
    <h1>Change Password</h1>

    <div class="form-container">
        <form id="form1" name="form1" method="post" action="">
            
            <div class="form-group">
                <label for="txt_opassword">Old Password</label>
                <input type="password" name="txt_opassword" id="txt_opassword" placeholder="Enter Old Password" required />
            </div>

            <div class="form-group">
                <label for="txt_npassword">New Password</label>
                <input type="password" name="txt_npassword" id="txt_npassword" 
                    placeholder="Enter New Password" 
                    title="Must contain at least one number, one uppercase, one lowercase letter, and at least 8 characters"
                    pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required />
            </div>

            <div class="form-group">
                <label for="txt_rpassword">Re-Type Password</label>
                <input type="password" name="txt_rpassword" id="txt_rpassword" placeholder="Confirm New Password" required />
            </div>

            <div class="form-actions">
                <input type="submit" name="btn_submit" id="btn_submit" value="Update" />
                <input type="reset" name="btn_reset" id="btn_reset" value="Cancel" />
            </div>
        </form>
    </div>
</body>
</html>
<?php include("SFoot.php");?>
