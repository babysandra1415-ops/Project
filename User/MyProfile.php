<?php 
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
include("Head.php");
$selQry="select * from tbl_user u inner join tbl_place p on p.place_id=u.place_id inner join tbl_district d on d.district_id=p.district_id where user_id = '".$_SESSION['uid']."'";
$row=$Con->query($selQry);
$data=$row->fetch_assoc();	


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Profile</title>
  <style>
    
    h1 {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        text-align: center;
        margin-top: 100px; /* space below navbar */
        font-size: 28px;
        color: #2e7d32;
        font-size: 38px;
    }
    .profile-card {
      max-width: 600px;   /* Bigger width */
      margin: 60px auto;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0px 6px 16px rgba(0,0,0,0.15);
      text-align: center;
      padding: 40px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .profile-card img {
      width: 200px;       /* Bigger image */
      height: 200px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 20px;
      border: 4px solid #4CAF50;
    }
    .profile-card h3 {
      margin: 15px 0;
      font-size: 28px;   /* Bigger name */
      color: #222;
    }
    .profile-card p {
      margin: 8px 0;
      color: #444;
      font-size: 18px;   /* Bigger text */
    }
    .profile-card .actions a {
      margin: 15px;
      text-decoration: none;
      color: white;
      background: #4CAF50;
      padding: 12px 25px;   /* Bigger buttons */
      font-size: 16px;
      border-radius: 8px;
      transition: 0.3s;
    }
    .profile-card .actions a:hover {
      background: #388e3c;
    }
  </style>
</head>
<body>
<form action="" method="post" enctype="multipart/form-data" class="form-container">
  <h1 align="center">My Profile</h1>
  <div class="profile-card">
    <img src="../Assets/Files/User/<?php echo $data['user_photo'];?>" alt="User Photo">
    <h3><?php echo $data['user_name'];?></h3>
    <p><b>Email:</b> <?php echo $data['user_email'];?></p>
    <p><b>Contact:</b> <?php echo $data['user_contact'];?></p>
    <p><b>Address:</b> <?php echo $data['user_address'];?></p>
    <p><b>District:</b> <?php echo $data['district_name'];?></p>
    <p><b>Place:</b> <?php echo $data['place_name'];?></p>

    <div class="actions">
      <a href="EditProfile.php">Edit Profile</a>
      <a href="ChangePassword.php">Change Password</a>
    </div>
  </div>
  </form>
</body>
</html>

<?php
include("Foot.php");
?>
