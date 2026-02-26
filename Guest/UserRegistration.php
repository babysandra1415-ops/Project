<?php
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit']))
{
	$Name=$_POST['txt_name'];
	$Email=$_POST['txt_email'];
	$Contact=$_POST['txt_contact'];
	$Address=$_POST['txt_address'];
	$Gender=$_POST['rb_gender'];
	$DOB=$_POST['txt_dob'];
	$District=$_POST['sel_district'];
	$Place=$_POST['sel_place'];
	$Photo=$_FILES['file_photo']['name'];
	$Path=$_FILES['file_photo']['tmp_name'];
	move_uploaded_file($Path,"../Assets/Files/User/".$Photo);
	$Password   = $_POST['txt_password'];
    $Repassword = $_POST['txt_repassword'];

    if ($Password == $Repassword) {

        //Check if email or contact already exist
        $checkQry = "SELECT * FROM tbl_user WHERE user_email='$Email' OR user_contact='$Contact'";
        $checkRes = $Con->query($checkQry);

        if ($checkRes->num_rows > 0) {
            ?>
            <script>
                alert("Email or Contact already exists! Please use a different one.");
                window.location = "UserRegistration.php";
            </script>
            <?php
        } else {
            $insquery = "INSERT INTO tbl_user(user_name,user_email,user_contact,user_address,user_gender,user_dob,place_id,user_photo,user_password) 
                         VALUES('$Name','$Email','$Contact','$Address','$Gender','$DOB','$Place','$Photo','$Password')";
            
            if ($Con->query($insquery)) {
                ?>
                <script>
                    alert("Inserted Successfully");
                    window.location = "UserRegistration.php";
                </script>
                <?php
            }
        }

    } else {
        ?>
        <script>
            alert("Confirm Password Again!");
            window.location = "UserRegistration.php";
        </script>
        <?php
    }
}
?>
<?php include("GHead.php");?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Registration</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #fff;
        margin: 0;
        padding: 0;
    }
    h1 {
        text-align: center;
        color: #2e7d32;
        margin-top: 30px;
        margin-bottom: 20px;
    }
    .form-container {
        width: 50%;
        max-width: 650px;
        margin: 0 auto 50px auto;
        background: #f9f9f9;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    td {
        padding: 12px 8px;
        vertical-align: middle;
    }
    td:first-child {
        font-weight: bold;
        color: #333;
        width: 35%;
    }
    input[type="text"], 
    input[type="email"], 
    input[type="password"], 
    input[type="date"], 
    select, textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        transition: border 0.3s ease;
    }
    input[type="text"]:focus, 
    input[type="email"]:focus, 
    input[type="password"]:focus, 
    input[type="date"]:focus, 
    select:focus, 
    textarea:focus {
        border: 1px solid #2e7d32;
    }
    textarea {
        resize: none;
    }
    input[type="file"] {
        font-size: 14px;
    }
    input[type="radio"] {
        margin-right: 6px;
    }
    label {
        margin-right: 15px;
        font-size: 14px;
        color: #444;
    }
    .btn-container {
        text-align: center;
        margin-top: 20px;
    }
    input[type="submit"], 
    input[type="reset"] {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        margin: 0 10px;
        transition: background 0.3s ease;
    }
    input[type="submit"] {
        background: #2e7d32;
        color: #fff;
    }
    input[type="submit"]:hover {
        background: #1b5e20;
    }
    input[type="reset"] {
        background: #ccc;
        color: #333;
    }
    input[type="reset"]:hover {
        background: #999;
        color: #fff;
    }
</style>
</head>

<body>
<h1>User Registration</h1>
<div class="form-container">
<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
  <table>
    <tr>
      <td>Name</td>
      <td><input type="text" name="txt_name" id="txt_name" 
        title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
        pattern="^[A-Z]+[a-zA-Z]*(\s[A-Z][a-zA-Z]*)*$" 
        placeholder="Enter Your Name" required/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><input type="email" name="txt_email" id="txt_email" placeholder="Enter Email" required/></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><input type="text" name="txt_contact"  
        title="Phone number with 7-9 and remaining 9 digit with 0-9" 
        pattern="[7-9]{1}[0-9]{9}" 
        placeholder="Enter Phone Number" required/></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><textarea name="txt_address" id="txt_address" cols="30" rows="5" placeholder="Enter Your Address" required></textarea></td>
    </tr>
    <tr>
      <td>Gender</td>
      <td>
        <input type="radio" name="rb_gender" value="Male" required/> Male
        <input type="radio" name="rb_gender" value="Female" required/> Female
      </td>
    </tr>
    <tr>
      <td>DOB</td>
      <td><input type="date" name="txt_dob" id="txt_dob" required/></td>
    </tr>
    <tr>
      <td>District</td>
      <td>
        <select name="sel_district" id="sel_district" onChange="getPlace(this.value)" required>
            <option value="">SELECT</option>
            <?php
                $selQry="select * from tbl_district";
                $row=$Con->query($selQry);
                while($data=$row->fetch_assoc())
                {
            ?>
            <option value="<?php echo $data['district_id']?>"><?php echo $data['district_name']?></option>
            <?php }?>
        </select>
      </td>
    </tr>
    <tr>
      <td>Place</td>
      <td>
        <select name="sel_place" id="sel_place" required>
            <option value="">SELECT</option>
        </select>
      </td>
    </tr>
    <tr>
      <td>Photo</td>
      <td><input type="file" name="file_photo" id="file_photo" required/></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><input type="password" name="txt_password" id="txt_password"  
        title="Must contain atleast one number and one uppercase and lowercase letter and  atleat 8 characters" 
        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
        placeholder="Enter Password" required/></td>
    </tr>
    <tr>
      <td>Re-Password</td>
      <td><input type="password" name="txt_repassword" id="txt_repassword" placeholder="Confirm Your Password" required/></td>
    </tr>
  </table>
  <div class="btn-container">
      <input type="submit" name="btn_submit" id="btn_submit" value="Sign Up" /> 
      <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" />
  </div>
</form>
</div>
</body>
</html>

<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/Ajaxpages/Ajaxplace.php?did=" + did,
      success: function (result) {

        $("#sel_place").html(result);
      }
    });
  }
</script>
<?php include("GFoot.php");?>