<?php 
include("../Assets/Connection/Connection.php");
session_start();
$selQry="select * from tbl_user u where user_id = '".$_SESSION['uid']."'";
$row=$Con->query($selQry);
$data=$row->fetch_assoc();	

if(isset($_POST['btn_submit']))
{
	$Name=$_POST['txt_name'];
	$Email=$_POST['txt_email'];
	$Contact=$_POST['txt_contact'];
	$Address=$_POST['txt_address'];
  	$photo=$data['user_photo'];

	if (!empty($_FILES["txt_photo"]["name"])) {
		$photo = $_FILES["txt_photo"]["name"];
		$path  = "../Assets/Files/User/" . $photo;
		move_uploaded_file($_FILES["txt_photo"]["tmp_name"], $path);
	}

	$upQry="update tbl_user set user_name='".$Name."',user_email='".$Email."',user_contact='".$Contact."',user_address='".$Address."',user_photo='".$photo."' WHERE user_id='".$_SESSION['uid']."'";
	if($Con->query($upQry))
	{
		?>
		<script>
			alert("Updated");
			window.location="MyProfile.php";
		</script>
		<?php
	}
	else
	{
		?>
		<script>
			alert("Updation Failed");
			window.location="EditProfile.php";
		</script>
		<?php
	}
}
?>

<?php include("Head.php");?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Edit User Profile</title>
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background-color: #fff;
        margin: 0;
        padding: 0;
    }

    h1 {
        text-align: center;
        margin-top: 100px; /* below navbar */
        font-size: 38px;
        color: #2e7d32;
    }

    .form-container {
        max-width: 600px;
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
        transition: 0.3s;
    }

    .form-actions input:hover {
        background-color: #1b5e20;
    }

    img {
        border-radius: 8px;
        margin-top: 10px;
    }
</style>
</head>

<body>
    <h1>Edit Profile</h1>

    <div class="form-container">
        <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
            
            <div class="form-group">
                <label for="txt_name">Name</label>
                <input name="txt_name" type="text" 
                    value="<?php echo $data['user_name'];?>" 
                    title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"
                    pattern="^[A-Z]+[a-zA-Z]*(\s[A-Z][a-zA-Z]*)*$" 
                    placeholder="Enter new name" required />
            </div>

            <div class="form-group">
                <label for="txt_email">Email</label>
                <input name="txt_email" type="email" 
                    value="<?php echo $data['user_email'];?>" 
                    placeholder="Enter new email" required />
            </div>

            <div class="form-group">
                <label for="txt_contact">Contact</label>
                <input name="txt_contact" type="text" 
                    value="<?php echo $data['user_contact'];?>" 
                    title="Phone number with 7-9 and remaining 9 digits with 0-9"
                    pattern="[7-9]{1}[0-9]{9}" id="txt_contact" 
                    placeholder="Enter new contact" required />
            </div>

            <div class="form-group">
                <label for="txt_photo">Photo</label>
                <input type="file" name="txt_photo"><br>
                <img src="../Assets/Files/User/<?php echo $data['user_photo']; ?>" width="100" height="100">
            </div>

            <div class="form-group">
                <label for="txt_address">Address</label>
                <input name="txt_address" type="text" 
                    value="<?php echo $data['user_address'];?>" 
                    placeholder="Enter new address" required/>
            </div>

            <div class="form-actions">
                <input type="submit" name="btn_submit" id="btn_submit" value="Update" />
            </div>
        </form>
    </div>
</body>
</html>

<?php include("Foot.php");?>
