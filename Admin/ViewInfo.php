<?php 
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
if(isset($_GET['Aid']))
{
	$upQry="update tbl_information set information_status = 1 where information_id='".$_GET['Aid']."'";
	if($Con->query($upQry))
	{?>
    <script>
    alert("Accepted");
	window.location="ViewInfo.php";
    </script>
	<?php
	 }	 
}
if(isset($_GET['Rid']))
	 {$upQry="update tbl_information set information_status = 2 where information_id='".$_GET['Rid']."'";
	 if($Con->query($upQry))
	 {?>
    <script>
    alert("Rejected");
	window.location="ViewInfo.php";
    </script>
	<?php
	 }}
?>
   <?php include("AHead.php"); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>view info</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 18px; /* overall larger text */
  }

  h1 {
    text-align: center;
    font-size: 32px;
     color: #2e7d32;
    margin-bottom: 20px;
  }

  table {
    width: 50%;
    border-collapse: collapse;
    margin: 20px auto;
    font-size: 20px; /* make table text bigger */
  }

  table, th, td {
    border: 2px solid #333;
  }

  th, td {
    padding: 15px;
    text-align: center;
  }

  img {
    width: 150px; /* larger photos */
    height: auto;
    border-radius: 8px;
  }

  a {
    font-size: 18px;
    text-decoration: none;
    padding: 5px 10px;
  }

  a:hover {
    text-decoration: underline;
  }
  .action-btn {
    display: inline-block;
    padding: 8px 16px;
    margin: 2px;
    font-size: 16px;
    text-decoration: none;
    border-radius: 5px;
    color: #fff;
}

.action-btn.accept {
    background-color: #28a745; /* green */
}

.action-btn.reject {
    background-color: #dc3545; /* red */
}

.action-btn:hover {
    opacity: 0.85;
}

</style>
</head>
<br/>
<br/>
<body>
<form id="form1" name="form1" method="post" action="">
<h1>Plant Info Approval</h1>
<table>
  <tr>
    <th>SlNo</th>
    <th>Username</th>
    <th>Photo</th>
    <th>Plant Information</th>
    <th>Actions</th>
  </tr>
  <?php
  $i=0;
  $selQry="select * from tbl_information i inner join tbl_user u on i.user_id = u.user_id";
  $result=$Con->query($selQry);
  while($data=$result->fetch_assoc()) { $i++; ?>
  <tr>
    <td><?php echo $i;?></td>
    <td><?php echo $data['user_name'];?></td>
    <td><img src="../Assets/Files/Blogphoto/<?php echo $data['information_photo'];?>"></td>
    <td><?php echo $data['information_details'];?></td>
    <td>
<?php 
if ($data['information_status'] == 0) { 
?>
    <a class="action-btn accept" href="ViewInfo.php?Aid=<?php echo $data['information_id'];?>">Accept</a>
    <a class="action-btn reject" href="ViewInfo.php?Rid=<?php echo $data['information_id'];?>">Reject</a>
<?php 
} elseif ($data['information_status'] == 1) { 
    echo "<b style='color:green'>Accepted</b>";
} elseif ($data['information_status'] == 2) { 
    echo "<b style='color:red'>Rejected</b>";
} 
?>
</td>

  </tr>
  <?php } ?>
</table>

<h1>Accepted</h1>
<table>
  <tr>
    <th>SlNo</th>
    <th>Username</th>
    <th>Photo</th>
    <th>Plant Information</th>
  </tr>
  <?php
  $i=0;
  $selQry="select * from tbl_information i inner join tbl_user u on i.user_id=u.user_id where information_status='1'";
  $result=$Con->query($selQry);
  while($data=$result->fetch_assoc()) { $i++; ?>
  <tr>
    <td><?php echo $i;?></td>
    <td><?php echo  $data['user_name'];?></td>
    <td><img src="../Assets/Files/Blogphoto/<?php echo $data['information_photo'];?>"></td>
    <td><?php echo $data['information_details'];?></td>
  </tr>
  <?php } ?>
</table>

<h1>Rejected</h1>
<table>
  <tr>
    <th>SlNo</th>
    <th>Username</th>
    <th>Photo</th>
    <th>Plant Information</th>
  </tr>
  <?php
  $i=0;
  $selQry="select * from tbl_information i inner join tbl_user u on i.user_id=u.user_id where information_status='2'";
  $result=$Con->query($selQry);
  while($data=$result->fetch_assoc()) { $i++; ?>
  <tr>
    <td><?php echo $i;?></td>
    <td><?php echo  $data['user_name'];?></td>
    <td><img src="../Assets/Files/Blogphoto/<?php echo $data['information_photo'];?>"></td>
    <td><?php echo $data['information_details'];?></td>
  </tr>
  <?php } ?>
</table>
</form>
</body>
</html>

<?php include("AFoot.php");?>