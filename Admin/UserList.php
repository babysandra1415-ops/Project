<?php 
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
?>
<?php include("AHead.php");?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User List</title>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fff;
    margin: 0;
    padding: 20px;
  }
  h1 {
    text-align: center;
    color: #2e7d32;
    margin-bottom: 25px;
  padding: 20px;
  }
  .table-container {
    max-width:60%;
    margin: 0 auto 40px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
    padding: 30px;
    overflow-x: auto;
  }
  table {
    width: 90%;
    border-collapse: collapse;
    min-width: 1000px;
  }
  th, td {
    border: 1px solid #ccc;
    padding: 12px;
    text-align: center;
    font-size: 15px;
  }
  th {
    background-color: #f0f0f0;
    font-weight: bold;
  }
  tr:hover {
    background-color: #f1f1f1;
  }
  img {
    border-radius: 8px;
    object-fit: cover;
  }
</style>
</head>

<body>
<form action="" method="post">
  <h1>User List</h1>
  <div class="table-container">
    <table>
      <tr>
        <th>Sl No.</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Address</th>
        <th>Gender</th>
        <th>DOB</th>
        <th>District</th>
        <th>Place</th>
        <th>Photo</th>
      </tr>
      <?php $i=0; 
      $Selquery="select * from tbl_user u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id ";
      $result=$Con->query($Selquery);
      while($data=$result->fetch_assoc())
      { $i++; ?>
      <tr>
        <td><?php echo $i?></td>
        <td><?php echo $data['user_name']?></td>
        <td><?php echo $data['user_email']?></td>
        <td><?php echo $data['user_contact']?></td>
        <td><?php echo $data['user_address']?></td>
        <td><?php echo $data['user_gender']?></td>
        <td><?php echo $data['user_dob']?></td>
        <td><?php echo $data['district_name']?></td>
        <td><?php echo $data['place_name']?></td>
        <td><img src="../Assets/Files/User/<?php echo $data['user_photo'];?>" height="100" width="75"/></td>
      </tr>
      <?php } ?>
    </table>
  </div>
</form>
</body>
</html>

<?php include("AFoot.php");?>