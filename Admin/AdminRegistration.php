<?php 
include("../Assets/Connection/Connection.php");
$adminid="";
$adminname="";
$adminemail="";
$adminpassword="";
if(isset($_POST['btn_submit']))

{
	$adminid=$_POST['txt_id'];
	$Name=$_POST['txt_name'];
	$Email=$_POST['txt_email'];
	$Password=$_POST['txt_password'];
if($adminid == "")
{ 
$insquery="insert into tbl_admin(admin_name,admin_email,admin_password) values('".$Name."','".$Email."','".$Password."')";
	

	if($Con->query($insquery))
	{
	?>
    <script>
	alert("Inserted");
	window.location="../Guest/Login.php";
	</script>
	<?php
    }
}
	else
	{
	$upquery="update tbl_admin set admin_name = '".$Name."',admin_email='".$Email."',admin_password='".$Password."' where admin_id='".$adminid."'";
	if($Con->query($upquery))
	{
	?>
    <script>
    alert("Updated");
    window.location="AdminRegistration.php";
    </script>
    <?php
	 }
	}
}
 
 
   if(isset($_GET['Aid']))
   {
	   $Delquery="delete from tbl_admin where admin_id='".$_GET['Aid']."'";
	   
	   if($Con->query($Delquery))
	   {?>
       <script>
       alert("Deleted");
       window.location="AdminRegistration.php"</script>
       <?php 
	   }}
   if(isset($_GET['Editid']))
   {$slquery="select * from tbl_admin where admin_id='".$_GET['Editid']."'";
   $row=$Con->query($slquery);
   $data=$row->fetch_assoc();
   $adminid=$data['admin_id'];
   $adminname=$data['admin_name'];
   $adminemail=$data['admin_email'];
   $adminpassword=$data['admin_password'];
   }
	?>
<?php 
include("AHead.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin Registration</title>
<style>
  body 
  {font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f8;
    margin: 0;
    padding: 20px;
  }
  .card {
    max-width: 600px;
    margin: 20px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.15);
    padding: 25px 30px;
  }
  .card h1 {
    text-align: center;
    color: green;
    margin-bottom: 20px;
  }
  table.form-table {
    width: 100%;
    border: none;
  }
  table.form-table td {
    padding: 10px 5px;
  }
  table.form-table input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 15px;
  }
  .btn {
    padding: 10px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    margin: 5px;
  }
  .btn-submit {
    background: #4CAF50;
    color: white;
  }
  .btn-submit:hover {
    background: #388e3c;
  }
  .btn-cancel {
    background: #f44336;
    color: white;
  }
  .btn-cancel:hover {
    background: #d32f2f;
  }
  .table-container {
    max-width: 800px;
    margin: 30px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.15);
    padding: 20px;
  }
  .table-container h2 {
    text-align: center;
    margin-bottom: 15px;
    color: #333;
  }
  table.data-table {
    width: 100%;
    border-collapse: collapse;
  }
  table.data-table th, table.data-table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
  }
  table.data-table th {
    background: #f0f0f0;
  }
  table.data-table tr:hover {
    background: #f9f9f9;
  }
  a.action-link {
    text-decoration: none;
    color: #1976d2;
    font-weight: bold;
    margin: 0 5px;
  }
  a.action-link:hover {
    color: #0d47a1;
  }
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  
  <!-- Card for Registration Form -->
  <div class="card">
    <h1>Admin Registration</h1>
    <table class="form-table">
      <tr>
        <td>Name</td>
        <td>
          <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $adminid ?>"/>
          <input type="text" name="txt_name" id="txt_name" 
                 placeholder="Enter Name" 
                 value="<?php echo $adminname ?>"  
                 title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" 
                 pattern="^[A-Z]+[a-zA-Z]*(\s[A-Z][a-zA-Z]*)*$" required/>
        </td>
      </tr>
      <tr>
        <td>Email</td>
        <td>
          <input type="email" name="txt_email" id="txt_email" 
                 placeholder="Enter Email Id"  
                 value="<?php echo $adminemail ?>"/>
        </td>
      </tr>
      <tr>
        <td>Password</td>
        <td>
          <input type="text" name="txt_password" id="txt_password" 
                 placeholder="Enter Password"  
                 value="<?php echo $adminpassword ?>"  
                 title="Must contain atleast one number and one uppercase and lowercase letter and at least 8 characters" 
                 pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required/>
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-submit"/> 
          <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" class="btn btn-cancel"/>
        </td>
      </tr>
    </table>
  </div>

  <!-- Card for Admin List -->
  <div class="table-container">
    <h2>Admin List</h2>
    <table class="data-table">
      <tr>
        <th>Sl No</th>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Actions</th>
      </tr>
      <?php 
      $selquery="select * from tbl_admin";
      $result=$Con->query($selquery);
      $i=0;
      while($data=$result->fetch_assoc())
      { $i++; ?>
      <tr>
        <td><?php echo $i;?></td>
        <td><?php echo $data['admin_name'];?></td>
        <td><?php echo $data['admin_email'];?></td>
        <td><?php echo $data['admin_password'];?></td>
        <td>
          <a href="AdminRegistration.php?Aid=<?php echo $data['admin_id'];?>" class="action-link">Delete</a> | 
          <a href="AdminRegistration.php?Editid=<?php echo $data['admin_id']?>" class="action-link">Edit</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</form>
</body>
</html>

<?php include("AFoot.php");?>