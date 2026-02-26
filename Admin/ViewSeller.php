<?php 
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");

?>
<?php include("AHead.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Seller List</title>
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
    max-width: 60%;
    margin: 0 auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
    padding: 30px;
    overflow-x: auto;
  }
  table {
    width: 100%;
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
  a {
    text-decoration: none;
    color: #1565c0;
  }
  a:hover {
    text-decoration: underline;
  }
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
  <h1>Seller List</h1>
  <div class="table-container">
    <table>
      <tr>
        <th>SlNo</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Address</th>
        <th>Email</th>
        <th>Photo</th>
        <th>Proof</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
      </tr>
      <?php 
      $i=0;
      $selQry="select * from tbl_seller s inner join tbl_place p on s.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id";
      $result=$Con->query($selQry);
      while($data=$result->fetch_assoc())
      {$i++; 
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['seller_name'];?></td>
        <td><?php echo $data['seller_contact'];?></td>
        <td><?php echo $data['seller_address'];?></td>
        <td><?php echo $data['seller_email'];?></td>
        <td><img src="../Assets/Files/Seller/Photo/<?php echo $data['seller_photo'];?>" height="100" width="75"/></td>
        <td><img src="../Assets/Files/Seller/Proof/<?php echo $data['seller_proof'];?>" height="100" width="75"/></td>
        <td><?php echo $data['district_name'];?></td>
        <td><?php echo $data['place_name'];?></td>
        <td>
          <?php 
          if ($data['seller_status'] == 0) { 
              // Pending -> show Accept & Reject
          ?>
                <a href="SAccept.php?Aid=<?php echo $data['seller_id'];?>">Accept</a> | 
                <a href="SReject.php?Did=<?php echo $data['seller_id'];?>">Reject</a>
          <?php 
          } elseif ($data['seller_status'] == 1) { 
              // Already Accepted
              echo "<b style='color:green'>Accepted</b>";
          } elseif ($data['seller_status'] == 2) { 
              // Already Rejected
              echo "<b style='color:red'>Rejected</b>";
          } 
          ?>
        </td>
      </tr>
      <?php 
      }
      ?>
    </table>
  </div>
</form>
</body>
</html>

<?php include("AFoot.php");?>