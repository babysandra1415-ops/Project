<?php 
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
$selQry="select * from tbl_seller s inner join tbl_place p on p.place_id=s.place_id inner join tbl_district d on d.district_id=p.district_id where seller_id = '".$_SESSION['sid']."'";
$row=$Con->query($selQry);
$data=$row->fetch_assoc();	


?>
<?php include("SHead.php");?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8" />
<title>Seller Profile</title>
<style>
    body {
       font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #fff;
      margin: 0;
      padding: 0;
    }

    h1 {
        text-align: center;
        margin-top: 100px; /* pushes below navbar */
        font-size: 28px;
        color: #2e7d32;
    }

    .profile-container {
        max-width: 600px;
        margin: 30px auto;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        padding: 40px 25px;
        text-align: center;
    }

    .profile-container img {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #2e7d32; /* green circle */
        margin-bottom: 15px;
    }

    .profile-container h2 {
        margin: 10px 0 20px;
        font-size: 22px;
        color: #222;
    }

    .profile-details {
        text-align: center;
        margin-top: 10px;
    }

    .profile-details p {
        margin: 10px 0;
        font-size: 16px;
        color: #555;
    }

    .profile-details strong {
        font-weight: bold;
        color: #000;
    }

    .profile-actions {
        margin-top: 25px;
    }

    .profile-actions a {
        display: inline-block;
        margin: 0 10px;
        padding: 10px 20px;
        text-decoration: none;
        color: white;
        background-color: #2e7d32;
        border-radius: 6px;
        transition: 0.3s;
        font-size: 15px;
    }

    .profile-actions a:hover {
        background-color: #1b5e20;
    }
</style>
</head>

<body>
    <h1>My Profile</h1>

    <div class="profile-container">
        <img src="../Assets/Files/Seller/Photo/<?php echo $data['seller_photo'];?>" alt="Seller Photo">
        <h2><?php echo $data['seller_name'];?></h2>

        <div class="profile-details">
            <p><strong>Email:</strong> <?php echo $data['seller_email'];?></p>
            <p><strong>Contact:</strong> <?php echo $data['seller_contact'];?></p>
            <p><strong>Address:</strong> <?php echo $data['seller_address'];?></p>
            <p><strong>District:</strong> <?php echo $data['district_name'];?></p>
            <p><strong>Place:</strong> <?php echo $data['place_name'];?></p>
        </div>

        <div class="profile-actions">
            <a href="SEditProfile.php">Edit Profile</a>
            <a href="SChangePassword.php">Change Password</a>
        </div>
    </div>
</body>
</html>


<?php include("SFoot.php");?>