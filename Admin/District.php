<?php
include("../Assets/Connection/Connection.php");
include("SessionValidator.php");
$districtid="";
$districtname="";
if(isset($_POST['btn_submit']))
{
	$district=$_POST['txt_districtname'];
	$districtid=$_POST['txt_id'];
	if($districtid=="")
	{
		$insqry="insert into tbl_district(district_name) values('".$district."')";
		if($Con->query($insqry))
		{
			?>
			<script>
				alert("Inserted");
				window.location="District.php";
			</script>
			<?php
		}
	}
	else
	{
		$upQry="update tbl_district set district_name='".$district."' where district_id='".$districtid."'";
		if($Con->query($upQry))
		{
			?>
            <script>
			alert("Updated")
			window.location="District.php"
			</script>
            <?php
		}
	}
}
if(isset($_GET['Did']))
{
	$Delquery="delete from tbl_district where district_id='".$_GET['Did']."'";
	if($Con->query($Delquery))
	{
		?>
	<script>
	alert("Deleted");
	window.location="District.php";
	</script>
	<?php
	}
}
	
if(isset($_GET['Editid']))
{
	$selQry="select * from tbl_district where district_id='".$_GET['Editid']."'";
	$row=$Con->query($selQry);
	$data=$row->fetch_assoc();
	$districtid=$data['district_id'];
	$districtname=$data['district_name'];
}
?>
<?php include("AHead.php");?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>District</title>
<style>
  body {
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
  .card {
    max-width: 500px;
    margin: 20px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
    padding: 25px 30px;
  }
  .card table {
    width: 100%;
    border: none;
  }
  .card td {
    padding: 10px 8px;
  }
  .card input[type="text"] {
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
  .btn-clear {
    background: #f44336;
    color: white;
  }
  .btn-clear:hover {
    background: #d32f2f;
  }
  .table-container {
    max-width: 600px;
    margin: 40px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0px 6px 16px rgba(0,0,0,0.1);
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
<h1>District</h1>

<!-- Card for Add District Form -->
<div class="card">
<form id="form1" name="form1" method="post" action="">
  <table>
      <tr>
        <td>District Name</td>
        <td>
          <input type="hidden" name="txt_id" id ="txt_id" value="<?php echo $districtid ?>" />
          <input type="text" name="txt_districtname" id="txt_districtname" placeholder="Enter District Name" required="required" value="<?php  echo $districtname?>"/>
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="btn btn-submit" />
          <input type="reset" name="btn_clear" id="btn_clear" value="Clear" class="btn btn-clear"/>
        </td>
      </tr>
  </table>
</form>
</div>

<!-- Card for District Table -->
<div class="table-container">
  <table class="data-table">
      <tr>
        <th>SL.NO</th>
        <th>District</th>
        <th>Actions</th>
      </tr>
      <?php
      $i=0;
      $selqry="select * from  tbl_district";
      $res=$Con->query($selqry);
      while($data=$res->fetch_assoc())
      {
          $i++;
      ?>
      <tr>
        <td><?php echo $i ?></td>
        <td><?php echo $data['district_name']; ?></td>
        <td>
          <a href="District.php?Did=<?php echo $data['district_id'];?>" class="action-link">Delete</a> |
          <a href="District.php?Editid=<?php echo $data['district_id']?>" class="action-link">Edit</a>
        </td>
      </tr>
      <?php
      }
      ?>
  </table>
</div>

</body>
</html>

<?php include("AFoot.php")?>