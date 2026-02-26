<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
?>

<?php include("AHead.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Replied Complaints</title>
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
    margin: 0 auto 40px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
    padding: 20px;
    overflow-x: auto;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    min-width: 800px;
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
</style>
</head>

<body>
<form action="" method="post">
  <h1>Replied Complaints</h1>
  <div class="table-container">
    <table>
      <tr>
        <th>SlNo.</th>
        <th>User Details</th>
        <th>Title</th>
        <th>Content</th>
        <th>Date</th>
        <th>Reply</th>
      </tr>
      <?php 
      $i=0;
      $selQry="select * from tbl_complaint c inner join tbl_user u on c.user_id=u.user_id WHERE c.complaint_status=3 OR c.complaint_status=2 ORDER BY c.complaint_date ASC";
      $result=$Con->query($selQry);
      while($data=$result->fetch_assoc())
      { $i++; ?>
      <tr>
        <td><?php echo $i;?></td>
        <td><?php echo $data['user_name'];?><br />
        <?php echo $data['user_email'];?></td>
        <td><?php echo $data['complaint_title'];?></td>
        <td><?php echo $data['complaint_content'];?></td>
        <td><?php echo $data['complaint_date'];?></td>
        <td><?php echo $data['complaint_reply'];?></td>
      </tr>
      <?php } ?>
    </table>
  </div>
</form>
</body>
</html>


<?php include("AFoot.php");?>